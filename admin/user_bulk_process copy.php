<?php
set_time_limit(0);
require '../config/config.php';
require GLOBAL_FUNC;
require CL_SESSION_PATH;
require CONNECT_PATH;
require ISLOGIN;
require API_PATH; ## API data
require JWT_PATH; ## jwt autoload file
require UPLOAD_HANDLER;

function upload_log($file_path, $log)
{
    file_put_contents($file_path, $log, FILE_APPEND);
}

##
$uploader = new UploaderHandler();

$uploader->sizeLimit = CSV_SIZE; ## Specify max file size in bytes.
$uploader->uploadDirectory = CSV_PATH; ## Specify directory upload file.
$uploader->inputFileName = "addBulkUser"; ## Specify input Filename.
$uploader->allowedExtensions = ['csv']; ## Specify allowed extension(s).

$method = get_request_method();
$session_class->session_close();

function get_request_method()
{
    global $HTTP_RAW_POST_DATA;

    if (isset($HTTP_RAW_POST_DATA)) {
        parse_str($HTTP_RAW_POST_DATA, $_POST);
    }

    if (isset($_POST["_method"]) && $_POST["_method"] != null) {
        return $_POST["_method"];
    }

    return $_SERVER["REQUEST_METHOD"];
}

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

if ($method == "POST") {
    header("Content-Type: text/plain");

    $response = array('status' => false, 'msg_error' => "Request Error");

    $result = $uploader->handleFileUpload();

    ## To return a name used for uploaded file you can use the following line.
    $result["uploadName"] = $uploader->getUploadName();

    if (!empty($result["error"])) {
        $response["status"] = false;
        $response["msg_error"] = $result["error"];
        echo json_encode($response);
        exit();
    }

    ## na finish na iupload both chunked and not
    if ((isset($result["success"])) || ($result["uploadName"] != "")) {

        $file = $uploader->getTargetFilePath();
        if (($handle = fopen($file, "r")) !== FALSE) {
            $total_count = $row_number = $success_count = $error_count = 0;
            $file_logs = "";
            $bulk_process = false;
            $time_id = "UPLOAD_USER_" . time();
            $file_path = LOGS_PATH . $time_id . ".txt";
            $new_line = "\r\n";
            $limitDate = date('Y-m-d', strtotime('-15 years'));
            $process_flag = 2;

            $duplicates = $counter = $general_id_array = $user_header = $credentials_log = $curl_log = $error_found = array();
            $accessLimit = $maxLimit = $duplicateSystem = $users_process = $login_process = $db_count = $error_header = $error_process = false;

            $required_header = array('GENERAL ID', 'USERNAME',  'FIRST NAME', 'LAST NAME', 'EMAIL ADDRESS', 'POSITION', 'SYSTEM ACCESS', 'SYSTEM USER ROLE', 'PASSWORD', 'STATUS');
            $not_required = array('MIDDLE NAME', 'SUFFIX', 'BIRTH DATE', 'SEX', 'LOCKED');

            $system_access_flag = array();
            if ($g_user_role == "REGISTRAR") {
                $system_access_flag = REGISTRAR_SYSTEM_ACCESS;
            } else if ($g_user_role == "VPAA") {
                $system_access_flag = VPAA_SYSTEM_ACCESS;
            } else {
                $system_access_flag = SYSTEM_ACCESS;
            }

            $fixed_header = array_merge($required_header, $not_required);
            $system_keys =  array_keys($system_access_flag);

            $collect_user = [];
            while (($column = fgetcsv($handle, 0, ",")) !== FALSE) {
                $user_id_last = 0;
                $bulk_process = true;
                $remarks = $table_class = "";
                $duplicate_users = $duplicate_login = $blank = false;
                $data = $user_data = $found_header_error = array();

                foreach ($column as $index => $value) {
                    $column[$index] = trim($value);
                    if (!mb_check_encoding($column, 'UTF-8')) {
                        $column[$index] =  utf8_encode($value);
                    }
                }

                if ($total_count == 0) {
                    $column = array_map('strtoupper', $column);
                    foreach ($fixed_header as $index => $header) {
                        $key =  array_search($header, $column, true);  //search column no. 
                        if ($key !== false) { //if found in csv header
                            $user_header[$header] = $key;
                        } else if (in_array($header, $required_header)) { //check if required header
                            array_push($found_header_error, $header);
                            $error_header = true;
                        } else { //assign blank value for unimportant column
                            $user_header[$header] = false;
                        }
                    }

                    $total_count++;
                    if ($error_header) {
                        break;
                    }

                    continue;
                }

                foreach ($user_header as $header => $key) {
                    $user_data[$header] = ($key === false) ? '' : $column[$key]; ## assign row to correct column header
                }

                $column = array();
                $column = $user_data;

                ## check if the file data are empty (not including header) [if true, return error or break]
                if (empty($column['GENERAL ID']) && empty($column['USERNAME']) && empty($column['FIRST NAME']) && empty($column['MIDDLE NAME']) && empty($column['LAST NAME']) && empty($column['SUFFIX']) && empty($column['EMAIL ADDRESS']) && empty($column['POSITION']) && empty($column['SYSTEM ACCESS']) && empty($column['SYSTEM USER ROLE']) && empty($column['PASSWORD'])) {
                    break;
                }

                ## increment row number
                $row_number++;

                ## check if the required field are empty [if true, return error]
                foreach ($column as $index => $value) {
                    if (in_array($index, $not_required)) {
                        continue;
                    } else if (trim($value) == "") {
                        $blank = true;
                        $error_found['msg'] = "Empty Required Column Value";
                        $error_found['data'] =  json_encode(array('GENERAL ID' => $column['GENERAL ID'], 'SYSTEM ACCESS' => $column['SYSTEM ACCESS'], 'SYSTEM USER ROLE' => $column['SYSTEM USER ROLE']));
                        $file_logs = $total_count . "::DATA:" . $error_found['data'] . "::MSG:" . $error_found['msg'] . "::STATUS:FAILED" . $new_line;
                        upload_log($file_path, $file_logs);
                        $total_count++;
                        $blank = true;
                        break;
                    }
                }

                ## check if the $error_header AND $blank are not false [true - do the process, false - return error]
                if ($error_header === false && $blank === false) {

                    ## duplicate user role 
                    $db_user_id = 0;
                    $db_password = '';
                    $duplicate_system = '';
                    $old_array_data = array();
                    $db_username = $column['USERNAME'];
                    $sys_role = $column['SYSTEM ACCESS'];


                    $default_query_id = "SELECT tbl_users.id,tbl_users.general_id,tbl_login.username,tbl_login.password,tbl_login.system_type,tbl_login.system_role,tbl_login.status,tbl_login.locked FROM users AS tbl_users LEFT JOIN (SELECT user_id,username,password,system_type, system_role,status,locked FROM login ) AS tbl_login ON tbl_login.user_id = tbl_users.id WHERE tbl_users.general_id = '" . escape($db_connect, $column['GENERAL ID']) . "' ";
                    if ($query_id = call_mysql_query($default_query_id)) {
                        if ($num_id = call_mysql_num_rows($query_id)) {
                            while ($data_id = call_mysql_fetch_array($query_id)) {
                                $db_user_id = $data_id['id'];
                                $db_password = $data_id['password'];
                                $duplicate_users = true;
                                if ($data_id['system_type'] == $sys_role and $column['SYSTEM USER ROLE'] == $system_access_flag[$sys_role]['role'][$data_id['system_role']]) {
                                    $duplicate_system = $sys_role;
                                    break;
                                }
                            }
                        }
                        mysqli_free_result($query_id);
                    }

                    ## check if the username is exists [if true, return error]
                    $default_query_username = "SELECT username FROM login WHERE username = '" . escape($db_connect, $column['USERNAME']) . "' AND user_id != '" . escape($db_connect, $db_user_id) . "' ";
                    if ($query_username = call_mysql_query($default_query_username)) {
                        if ($num_username = call_mysql_num_rows($query_username)) {
                            $error_found['msg'] = "Username already exists";
                            $error_found['data'] =  json_encode(array('GENERAL ID' => $column['GENERAL ID'], 'SYSTEM ACCESS' => $column['SYSTEM ACCESS'], 'SYSTEM USER ROLE' => $column['SYSTEM USER ROLE']));
                            $file_logs = $total_count . "::DATA:" . $error_found['data'] . "::MSG:" . $error_found['msg'] . "::STATUS:FAILED" . $new_line;
                            upload_log($file_path, $file_logs);
                            $total_count++;
                            continue;
                        }
                        mysqli_free_result($query_username);
                    }

                    ## check if the email is exists [if true, return error]
                    $default_query_id = "SELECT email FROM users WHERE email = '" . escape($db_connect, $column['EMAIL ADDRESS']) . "' AND general_id != '" . escape($db_connect, $column['GENERAL ID']) . "' ";
                    if ($query_id = call_mysql_query($default_query_id)) {
                        if ($num_id = call_mysql_num_rows($query_id)) {
                            $error_found['msg'] = "Email Address already exists";
                            $error_found['data'] =  json_encode(array('GENERAL ID' => $column['GENERAL ID'], 'SYSTEM ACCESS' => $column['SYSTEM ACCESS'], 'SYSTEM USER ROLE' => $column['SYSTEM USER ROLE']));
                            $file_logs = $total_count . "::DATA:" . $error_found['data'] . "::MSG:" . $error_found['msg'] . "::STATUS:FAILED" . $new_line;
                            upload_log($file_path, $file_logs);
                            $total_count++;
                            continue;
                        }
                        mysqli_free_result($query_id);
                    }

                    if (!empty($column['BIRTH DATE'])) {
                        if (!validateDate($column['BIRTH DATE'], 'Y-m-d')) {
                            $error_found['msg'] = "Invalid Birth Date Format";
                            $error_found['data'] =  json_encode(array('GENERAL ID' => $column['GENERAL ID'], 'SYSTEM ACCESS' => $column['SYSTEM ACCESS'], 'SYSTEM USER ROLE' => $column['SYSTEM USER ROLE']));
                            $file_logs = $total_count . "::DATA:" . $error_found['data'] . "::MSG:" . $error_found['msg'] . "::STATUS:FAILED" . $new_line;
                            upload_log($file_path, $file_logs);
                            $total_count++;
                            continue;
                        }

                        ## check if the birth_date is greater than the limitDate (-15Y) [if true, return error]
                        if ($column['BIRTH DATE'] > $limitDate) {
                            $error_found['msg'] = "Invalid Birth Date";
                            $error_found['data'] =  json_encode(array('GENERAL ID' => $column['GENERAL ID'], 'SYSTEM ACCESS' => $column['SYSTEM ACCESS'], 'SYSTEM USER ROLE' => $column['SYSTEM USER ROLE']));
                            $file_logs = $total_count . "::DATA:" . $error_found['data'] . "::MSG:" . $error_found['msg'] . "::STATUS:FAILED" . $new_line;
                            upload_log($file_path, $file_logs);
                            $total_count++;
                            continue;
                        }
                    }


                    if (!empty($column['SEX'])) {
                        ## check if the sex is not in SEX array [if true, return error]
                        if (!in_array($column['SEX'], array_keys(SEX))) {
                            $error_found['msg'] = "Invalid Sex";
                            $error_found['data'] =  json_encode(array('GENERAL ID' => $column['GENERAL ID'], 'SYSTEM ACCESS' => $column['SYSTEM ACCESS'], 'SYSTEM USER ROLE' => $column['SYSTEM USER ROLE']));
                            $file_logs = $total_count . "::DATA:" . $error_found['data'] . "::MSG:" . $error_found['msg'] . "::STATUS:FAILED" . $new_line;
                            upload_log($file_path, $file_logs);
                            $total_count++;
                            continue;
                        }
                    }


                    ## check if the email is not email format [if true, return error]
                    if (!preg_match("/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/", $column['EMAIL ADDRESS'])) {
                        $error_found['msg'] = "Invalid Email Address";
                        $error_found['data'] =  json_encode(array('GENERAL ID' => $column['GENERAL ID'], 'SYSTEM ACCESS' => $column['SYSTEM ACCESS'], 'SYSTEM USER ROLE' => $column['SYSTEM USER ROLE']));
                        $file_logs = $total_count . "::DATA:" . $error_found['data'] . "::MSG:" . $error_found['msg'] . "::STATUS:FAILED" . $new_line;
                        upload_log($file_path, $file_logs);
                        $total_count++;
                        continue;
                    }

                    $status_array = ['Active', 'Deactivated', 'Delete'];
                    if (!in_array($column['STATUS'], $status_array)) {
                        $error_found['msg'] = "Invalid Status";
                        $error_found['data'] =  json_encode(array('GENERAL ID' => $column['GENERAL ID'], 'SYSTEM ACCESS' => $column['SYSTEM ACCESS'], 'SYSTEM USER ROLE' => $column['SYSTEM USER ROLE']));
                        $file_logs = $total_count . "::DATA:" . $error_found['data'] . "::MSG:" . $error_found['msg'] . "::STATUS:FAILED" . $new_line;
                        upload_log($file_path, $file_logs);
                        $total_count++;
                        continue;
                    }

                    $status_lock = ['', '0', '1'];
                    if (!in_array($column['LOCKED'], $status_lock)) {
                        $error_found['msg'] = "Invalid Locked Value";
                        $error_found['data'] =  json_encode(array('GENERAL ID' => $column['GENERAL ID'], 'SYSTEM ACCESS' => $column['SYSTEM ACCESS'], 'SYSTEM USER ROLE' => $column['SYSTEM USER ROLE']));
                        $file_logs = $total_count . "::DATA:" . $error_found['data'] . "::MSG:" . $error_found['msg'] . "::STATUS:FAILED" . $new_line;
                        upload_log($file_path, $file_logs);
                        $total_count++;
                        continue;
                    }

                    if (!in_array($sys_role, $system_keys)) {
                        $error_found['msg'] = "Invalid System Access";
                        $error_found['data'] =  json_encode(array('GENERAL ID' => $column['GENERAL ID'], 'SYSTEM ACCESS' => $column['SYSTEM ACCESS'], 'SYSTEM USER ROLE' => $column['SYSTEM USER ROLE']));
                        $file_logs = $total_count . "::DATA:" . $error_found['data'] . "::MSG:" . $error_found['msg'] . "::STATUS:FAILED" . $new_line;
                        upload_log($file_path, $file_logs);
                        $total_count++;
                        continue;
                    }


                    $system_user_role_upper = strtoupper($column['SYSTEM USER ROLE']);
                    $roles_upper = array_map('strtoupper', $system_access_flag[$sys_role]['role']);
                    if (!in_array($system_user_role_upper, $roles_upper)) {
                        $error_found['msg'] = "Invalid System User Role";
                        $error_found['data'] = json_encode([
                            'GENERAL ID' => $column['GENERAL ID'],
                            'SYSTEM ACCESS' => $column['SYSTEM ACCESS'],
                            'SYSTEM USER ROLE' => $column['SYSTEM USER ROLE']
                        ]);
                        $file_logs = $total_count . "::DATA:" . $error_found['data'] . "::MSG:" . $error_found['msg'] . "::STATUS:FAILED" . $new_line;
                        upload_log($file_path, $file_logs);
                        $total_count++;
                        continue;
                    }

                    $array_sys_role = array_search($system_user_role_upper, $roles_upper);


                    $password_error  = false;
                    $password_len = strlen($column['PASSWORD']);
                    $update_password = $column['PASSWORD'];

                    if ($password_len <= 7) {
                        $password_error =  true;
                    }

                    if ($duplicate_users) {
                        if ($column['PASSWORD'] == "****") {
                            $password_error =  false;
                            $update_password = "";
                        } else {
                            $update_password = ", password = '" . escape($db_connect, set_password($column['PASSWORD'])) . "'";
                        }
                    } else {
                        $password = escape($db_connect, set_password($column['PASSWORD']));
                    }

                    if ($duplicate_system != true) {
                        if ($column['PASSWORD'] == "****") {
                            $password = escape($db_connect, $db_password);
                        } else {
                            $password = escape($db_connect, set_password($column['PASSWORD']));
                        }
                    }

                    if ($password_error === false) {
                        $update_password = $update_password;
                    } else {
                        $error_found['msg'] = "Password Invalid Length (8 chars min. length)";
                        $error_found['data'] =  json_encode(array('GENERAL ID' => $column['GENERAL ID'], 'SYSTEM ACCESS' => $column['SYSTEM ACCESS'], 'SYSTEM USER ROLE' => $column['SYSTEM USER ROLE']));
                        $file_logs = $total_count . "::DATA:" . $error_found['data'] . "::MSG:" . $error_found['msg'] . "::STATUS:FAILED" . $new_line;
                        upload_log($file_path, $file_logs);
                        $total_count++;
                        continue;
                    }

                    $users_flag = false;
                    $login_flag = false;

                    if ($duplicate_users === true) { #updating only users
                        $sql1 = "UPDATE users SET general_id = '" . escape($db_connect, $column['GENERAL ID']) . "', first_name = '" . escape($db_connect, $column['FIRST NAME']) . "', middle_name = '" . escape($db_connect, $column['MIDDLE NAME']) . "', last_name = '" . escape($db_connect, $column['LAST NAME']) . "', suffix = '" . escape($db_connect, $column['SUFFIX']) . "', birth_date = '" . escape($db_connect, $column['BIRTH DATE']) . "', sex = '" . escape($db_connect, $column['SEX']) . "', email = '" . escape($db_connect, $column['EMAIL ADDRESS']) . "', position = '" . escape($db_connect, $column['POSITION']) . "' WHERE id = '" . escape($db_connect, $db_user_id) . "' ";
                        if ($result1 = call_mysql_query($sql1)) {
                            $users_flag = true;
                        } else {
                            $error_found['msg'] = "Failed to Update this user";
                            $error_found['data'] =  json_encode(array('GENERAL ID' => $column['GENERAL ID'], 'SYSTEM ACCESS' => $column['SYSTEM ACCESS'], 'SYSTEM USER ROLE' => $column['SYSTEM USER ROLE']));
                            $file_logs = $total_count . "::DATA:" . $error_found['data'] . "::MSG:" . $error_found['msg'] . "::STATUS:FAILED" . "::" . $sql1 . $new_line;
                            upload_log($file_path, $file_logs);
                            $total_count++;
                            continue;
                        }
                    } else { #insert users
                        ## insert on users
                        $sql1 = "INSERT INTO users (general_id,first_name,middle_name,last_name,suffix,birth_date,sex,email,position) VALUES ('" . escape($db_connect, $column['GENERAL ID']) . "','" . escape($db_connect, $column['FIRST NAME']) . "','" . escape($db_connect, $column['MIDDLE NAME']) . "','" . escape($db_connect, $column['LAST NAME']) . "','" . escape($db_connect, $column['SUFFIX']) . "','" . escape($db_connect, $column['BIRTH DATE']) . "','" . escape($db_connect, $column['SEX']) . "','" . escape($db_connect, $column['EMAIL ADDRESS']) . "','" . escape($db_connect, $column['POSITION']) . "')";
                        if ($result1 = call_mysql_query($sql1)) {
                            $users_flag = true;
                            $user_id_last = $db_connect->insert_id;
                        } else {
                            $error_found['msg'] = "Failed to Add this user";
                            $error_found['data'] =  json_encode(array('GENERAL ID' => $column['GENERAL ID'], 'SYSTEM ACCESS' => $column['SYSTEM ACCESS'], 'SYSTEM USER ROLE' => $column['SYSTEM USER ROLE']));
                            $file_logs = $total_count . "::DATA:" . $error_found['data'] . "::MSG:" . $error_found['msg'] . "::STATUS:FAILED" . "::" . $sql1 . $new_line;
                            upload_log($file_path, $file_logs);
                            $total_count++;
                            continue;
                        }
                    }

                    #overrride db user id based on update or insert
                    $db_user_id = (empty($user_id_last)) ? $db_user_id : $user_id_last;
                    $collect_user[$column['GENERAL ID']] = $db_user_id;
                    if ($duplicate_system != '') { #update to login db
                        ## update on login
                        $sql1 = "UPDATE login SET username = '" . escape($db_connect, $column['USERNAME']) . "', system_type = '" . escape($db_connect, $column['SYSTEM ACCESS']) . "', system_role = '" . escape($db_connect, $array_sys_role) . "', status = '" . escape($db_connect, $column['STATUS']) . "',locked = '" . escape($db_connect, $column['LOCKED']) . "'" . $update_password . " WHERE user_id = '" . escape($db_connect, $db_user_id) . "' AND system_type = '" . escape($db_connect, $column['SYSTEM ACCESS']) . "' AND system_role = '" . escape($db_connect, $array_sys_role) . "'";
                        // var_dump($sql1);
                        // exit();
                        if ($result1 = call_mysql_query($sql1)) {
                            $login_flag = true;
                        } else {
                            $error_found['msg'] = "Failed to Update this user login";
                            $error_found['data'] =  json_encode(array('GENERAL ID' => $column['GENERAL ID'], 'SYSTEM ACCESS' => $column['SYSTEM ACCESS'], 'SYSTEM USER ROLE' => $column['SYSTEM USER ROLE']));
                            $file_logs = $total_count . "::DATA:" . $error_found['data'] . "::MSG:" . $error_found['msg'] . "::STATUS:FAILED" . "::" . $sql1 . $new_line;
                            upload_log($file_path, $file_logs);
                            $total_count++;
                            continue;
                        }
                    } else {
                        ## insert on users
                        $sql1 = "INSERT INTO login (user_id,username,password,system_type,system_role) VALUES ('" . escape($db_connect, $db_user_id) . "','" . escape($db_connect, $column['USERNAME']) . "','" . $password . "','" . escape($db_connect, $column['SYSTEM ACCESS']) . "','" . escape($db_connect, $array_sys_role) . "')";
                        if ($result1 = call_mysql_query($sql1)) {
                            $login_flag = true;
                        } else {
                            $error_found['msg'] = "Failed to Add this user login";
                            $error_found['data'] =  json_encode(array('GENERAL ID' => $column['GENERAL ID'], 'SYSTEM ACCESS' => $column['SYSTEM ACCESS'], 'SYSTEM USER ROLE' => $column['SYSTEM USER ROLE']));
                            $file_logs = $total_count . "::DATA:" . $error_found['data'] . "::MSG:" . $error_found['msg'] . "::STATUS:FAILED" . "::" . $sql1 . $new_line;
                            upload_log($file_path, $file_logs);
                            $total_count++;
                            continue;
                        }
                    }

                    if ($users_flag === true && $login_flag === true) {
                        $array_sys_role = array_search($column['SYSTEM USER ROLE'], $system_access_flag[$sys_role]['role']);
                        $unique_data = $column['SYSTEM ACCESS'] . '_' . $column['GENERAL ID'] . '_' . $array_sys_role;
                        $unique_id = $column['SYSTEM ACCESS'];

                        if ($unique_id != 'E-GURO++') {
                            $column_data = array('general_id' => $column['GENERAL ID'], 'first_name' => $column['FIRST NAME'], 'middle_name' => $column['MIDDLE NAME'], 'last_name' => $column['LAST NAME'], 'suffix' => $column['SUFFIX'], 'sex' => $column['SEX'], 'birth_date' => $column['BIRTH DATE'], 'email' => $column['EMAIL ADDRESS'], 'position' => $column['POSITION'], 'system_role' => $array_sys_role, 'username' => $column['USERNAME'], 'password' => $column['PASSWORD']);

                            $curl_log[$unique_id][$unique_data] = $column_data;
                            // if (isset($curl_log[$unique_id])) {
                            //     $curl_log[$unique_id][$unique_data] = $data;
                            // } else {
                            //     $curl_log[$unique_id][$unique_data] = $data;
                            // }
                        }

                        $error_found['msg'] = "NONE";
                        $error_found['data'] =  json_encode(array('GENERAL ID' => $column['GENERAL ID'], 'SYSTEM ACCESS' => $column['SYSTEM ACCESS'], 'SYSTEM USER ROLE' => $column['SYSTEM USER ROLE']));
                        $file_logs = $total_count . "::DATA:" . $error_found['data'] . "::MSG:" . $error_found['msg'] . "::STATUS:SUCCESS" . $new_line;
                        upload_log($file_path, $file_logs);
                    }
                } else {
                    // $error_found['msg'] = "Mismatch number Column";
                    // $error_found['data'] =  json_encode(array('GENERAL ID' => $column['GENERAL ID'], 'SYSTEM ACCESS' => $column['SYSTEM ACCESS'], 'SYSTEM USER ROLE' => $column['SYSTEM USER ROLE']));
                    // $file_logs = $total_count . "::DATA:" . $error_found['data'] . "::MSG:" . $error_found['msg'] . "::STATUS:FAILED" . $new_line;
                    // upload_log($file_path, $file_logs);
                    // $total_count++;
                    // $blank = true;
                    // continue;
                }

                $total_count++;
            }

            $api_array = [];
            $default_query_system = "SELECT system_type,public_key,secret_key FROM system_key";
            if ($query_system = call_mysql_query($default_query_system)) {
                if ($num_system = call_mysql_num_rows($query_system)) {
                    while ($data_system = call_mysql_fetch_array($query_system)) {
                        $id = sha1($data_system['system_type']);
                        $api_array[$id] = ["public" => $data_system['public_key'], "secret" => $data_system['secret_key']];
                    }
                }
            }
            mysqli_free_result($query_system);

            $collect_api_data = [];
            ## check if the $curl_log is not empty [if true, do the curl]
            if (!empty($curl_log)) {
                foreach ($curl_log as $index => $curl_data) {
                    ## check if the system_type is exists on the system_type db [true - get data, false - return error]
                    $id_sys = sha1($index);
                    $public_key = $api_array[$id_sys]['public'];
                    $secret_key = $api_array[$id_sys]['secret'];


                    $api_url =  $system_access_flag[$index]['link']['bulk_user'];
                    if (empty($api_url)) {
                        continue;
                    }

                    $system_access = array(
                        'system_access' => $index
                    );

                    $chunks = array_chunk($curl_data, 10);
                    foreach ($chunks as $chunk) {
                        $response_api = array();

                        try {
                            $en = encrypted_data($secret_key, json_encode($chunk));
                            $response_api = curl_request($api_url, $system_access, $en);
                        } catch (Exception $e) { // Also tried JwtException
                            error_log($e);
                        }

                        ## no response continue;
                        if (empty($response_api)) {
                            error_log('Error API: No data received');
                            ## insert in log db
                            data_log_new('INSERT_DATA', $s_user_id, json_encode($system_access), $en, $process_flag);
                            continue;
                        }

                        ## decode the JSON response
                        $result_json = json_decode($response_api, true);
                        ## check if there's an error in decoding json [if true, return continue]
                        if (json_last_error() != JSON_ERROR_NONE) {
                            error_log('Error API:' . json_last_error() . "DATA: " . $response_api);

                            ## insert in log db
                            data_log_new('INSERT_DATA', $s_user_id, json_encode($system_access), $en, $process_flag);
                            continue;
                        }

                        ## encounter error
                        if (isset($result_json['error_msg'])) {
                            error_log($result_json['error_msg']);
                            $result_json['response_status'] = 0;
                            ## insert in log db
                            data_log_new('INSERT_DATA', $s_user_id, json_encode($system_access), $en, $process_flag);
                            continue;
                        }

                        ## check if the response_status is equal to 0 [if true, continue]
                        if (isset($result_json['response_status']) && $result_json['response_status'] === 0) {
                            ## insert in log db
                            data_log_new('INSERT_DATA', $s_user_id, json_encode($system_access), $en, $process_flag);
                            continue;
                        }

                        $data = array();
                        if (isset($result_json['curl_response'])) {
                            ## use try-catch in decoding the jwt
                            try {
                                $decoded = decrypted_data($secret_key, $result_json['curl_response']);
                            } catch (Exception $e) {
                                error_log('Error JWT:' . $e . "DATA: " . $result_json['curl_response']);

                                ## insert in log db
                                data_log_new('INSERT_DATA', $s_user_id, json_encode($system_access), $en, $process_flag);
                                continue;
                            }

                            $curl_system_type = $result_json['system_access'];
                            $data = json_decode($decoded);
                            // $data = (array) $decoded;
                        }

                        foreach ($data as $value) {
                            $msg_response = isset($value->msg_response) ? trim($value->msg_response) : '';
                            $system_id = isset($value->system_id) ? trim($value->system_id) : '';
                            $general_id = isset($value->general_id) ? trim($value->general_id) : '';
                            $system_role = isset($value->user_role) ? trim($value->user_role) : 0;
                            $db_userid = 0;

                            if ($msg_response != 'SUCCESS') {
                                error_log('Error DATA: ' . $msg_response);
                                continue;
                            }

                            if (empty($system_id)) {
                                continue;
                            } else {
                                $db_userid = isset($collect_user[$general_id]) ? $collect_user[$general_id] : 0;

                                ## update the ref_id in login db
                                $update_query = call_mysql_query("UPDATE login SET ref_id = '" . escape($db_connect, $system_id) . "' WHERE user_id = '" . escape($db_connect, $db_userid) . "' AND system_type = '" . escape($db_connect, $curl_system_type) . "' AND system_role = '" . escape($db_connect, $system_role) . "'");
                            }
                        }
                    }



                    // ## OLD
                    // try {
                    //     $jwt_data = JWT::encode($curl_data, $secret_key, JWT_ALG);
                    //     $response_api = curl_request($api_url, $system_access, $jwt_data);
                    // } catch (Exception $e) { // Also tried JwtException
                    //     error_log($e);
                    // }

                    // ## no response continue;
                    // if (empty($response_api)) {
                    //     error_log('Error API: No data received');
                    //     ## insert in log db
                    //     data_log_new('INSERT_DATA', $s_user_id, json_encode($system_access), $jwt_data, $process_flag);
                    //     continue;
                    // }

                    // ## decode the JSON response
                    // $result_json = json_decode($response_api, true);
                    // ## check if there's an error in decoding json [if true, return continue]
                    // if (json_last_error() != JSON_ERROR_NONE) {
                    //     error_log('Error API:' . json_last_error() . "DATA: " . $response_api);

                    //     ## insert in log db
                    //     data_log_new('INSERT_DATA', $s_user_id, json_encode($system_access), $jwt_data, $process_flag);
                    //     continue;
                    // }

                    // ## encounter error
                    // if (isset($result_json['error_msg'])) {
                    //     error_log($result_json['error_msg']);
                    //     $result_json['response_status'] = 0;
                    //     ## insert in log db
                    //     data_log_new('INSERT_DATA', $s_user_id, json_encode($system_access), $jwt_data, $process_flag);
                    //     continue;
                    // }

                    // ## check if the response_status is equal to 0 [if true, continue]
                    // if (isset($result_json['response_status']) && $result_json['response_status'] === 0) {
                    //     ## insert in log db
                    //     data_log_new('INSERT_DATA', $s_user_id, json_encode($system_access), $jwt_data, $process_flag);
                    //     continue;
                    // }

                    // $data = array();
                    // if (isset($result_json['curl_response'])) {
                    //     ## use try-catch in decoding the jwt
                    //     try {
                    //         $decoded = JWT::decode($result_json['curl_response'], new Key($secret_key, JWT_ALG));
                    //     } catch (Exception $e) {
                    //         error_log('Error JWT:' . $e . "DATA: " . $result_json['curl_response']);

                    //         ## insert in log db
                    //         data_log_new('INSERT_DATA', $s_user_id, json_encode($system_access), $jwt_data, $process_flag);
                    //         continue;
                    //     }

                    //     $curl_system_type = $result_json['system_access'];
                    //     $data = (array) $decoded;
                    // }

                    // foreach ($data as $value) {
                    //     $msg_response = isset($value->msg_response) ? trim($value->msg_response) : '';
                    //     $system_id = isset($value->system_id) ? trim($value->system_id) : '';
                    //     $general_id = isset($value->general_id) ? trim($value->general_id) : '';

                    //     if ($msg_response != 'SUCCESS') {
                    //         error_log('Error DATA: ' . $msg_response);
                    //         continue;
                    //     }

                    //     if (empty($system_id)) {
                    //         continue;
                    //     } else {
                    //         $db_userid = isset($collect_user[$general_id]) ? $collect_user[$general_id] : 0;

                    //         ## update the ref_id in login db
                    //         $update_query = call_mysql_query("UPDATE login SET ref_id = '" . escape($db_connect, $system_id) . "' WHERE user_id = '" . escape($db_connect, $db_userid) . "' AND system_type = '" . escape($db_connect, $curl_system_type) . "'");
                    //     }
                    // }

                    // var_dump($update_query);
                    // exit();
                }
            }

            ## check if the bulk_process is equal to false [if true, return error]
            if ($bulk_process == false) {
                $response["status"] = false;
                $response["msg_error"] = "Could not process the file";
                echo json_encode($response);
                exit();
            }

            ## check if the row_number is still 0 or empty [if true, return error]
            if (empty($row_number)) {
                fclose($handle);
                $response['status'] = false;
                $response['msg_error'] = "CSV file data is empty, please input another file.";
                echo json_encode($response);
                exit();
            }

            fclose($handle);

            $path = LOGS_PATH . "summary_users.log";

            activity_log_new("Bulk Add/Update Users [" . $time_id . "]");
            update_summary_logs($path, $time_id, trim($g_general_id), trim($g_fullname));

            $result = tailCustom($path, 20);
            $record = array();
            if (!empty($result)) {
                $record = explode("\n", $result);
            }

            $response["status"] = true;
            $response["msg_error"] = "";
            $response["upload_record"] = json_encode($record);
            echo json_encode($response);
            exit();
        } else {
            $response["status"] = false;
            $response["msg_error"] = "Could not open the file";
            echo json_encode($response);
            exit();
        }
    }

    echo json_encode($response);
    exit();
} else if ($method == "DELETE") { ## for delete file requests
    //result = $uploader->handleDelete(join(DIRECTORY_SEPARATOR,array(DOMAIN_PATH,'upload','csv')));
    //echo json_encode($result);
} else {
    include HTTP_401;
    exit();
}
