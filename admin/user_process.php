<?php
defined('DOMAIN_PATH') || define('DOMAIN_PATH', dirname(__DIR__, 1));
require DOMAIN_PATH . '/config/config.php';
require GLOBAL_FUNC;
require CL_SESSION_PATH;
require CONNECT_PATH;
require ISLOGIN;
require API_PATH; // API data
require JWT_PATH; // jwt autoload file

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

$system_auth_login = $session_class->getValue(SYSTEM_ACCESS['E-GURO++']['auth']);
if (!($system_auth_login == PUBLIC_KEY)) {
    include HTTP_401;
    exit();
}

$limitDate = date('Y-m-d', strtotime('-15 years'));

if (!in_array(trim($_SERVER['REQUEST_METHOD']), array('POST', 'GET'))) {
    include HTTP_401;
    exit();
}

$system_access_flag = array();
if ($g_user_role == "REGISTRAR") {
    $system_access_flag = REGISTRAR_SYSTEM_ACCESS;
} else if ($g_user_role == "VPAA") {
    $system_access_flag = VPAA_SYSTEM_ACCESS;
} else {
    $system_access_flag = SYSTEM_ACCESS;
}

function encoding($value)
{
    return mb_detect_encoding($value, ['ISO-8859-1', 'Windows-1252', 'UTF-8'], true);
}

## user table
if (isset($_GET['table']) && $_GET['table'] == 'users') { // USERS
    $sorters = array();
    $orderby = "tbl_users.id DESC";
    $sql_where = "";
    $sql_conds = "";
    $sql_where_array = array();
    $to_encode = array();
    $output = "";
    $total_query = 0;

    $table = "login";

    ## for deactivate status
    $deact_status = array();
    $default_select = "SELECT user_id,status FROM " . $table . " ";
    if ($select = call_mysql_query($default_select)) {
        if ($num_select =  call_mysql_num_rows($select)) {
            while ($data_select = call_mysql_fetch_array($select)) {
                $deact_status[$data_select['user_id']][] = $data_select['status'];
            }
        }
    }

    $dbfield = array('tbl_users.id', 'user_id', 'username', 'status', 'locked', 'system_type', 'system_role', 'tbl_users.id', 'tbl_users.general_id', 'tbl_users.first_name', 'tbl_users.middle_name', 'tbl_users.last_name', 'tbl_users.suffix', 'tbl_users.birth_date', 'tbl_users.sex', 'tbl_users.email', 'tbl_users.recovery_email', 'tbl_users.position');
    $dborig = array('tbl_users.id', 'user_id', 'username', 'status', 'locked', 'system_type', 'system_role', 'tbl_users.id', 'tbl_users.general_id', 'tbl_users.first_name', 'tbl_users.middle_name', 'tbl_users.last_name', 'tbl_users.suffix', 'tbl_users.birth_date', 'tbl_users.sex', 'tbl_users.email', 'tbl_users.recovery_email', 'tbl_users.position');
    $sql_where = "status != 2";
    $field_query = implode(", ", $dbfield);
    if (count($sql_where_array) > 0) {
        $sql_where = implode(" AND ", $sql_where_array);
    }
    $sql_conds = (empty($sql_where)) ? '' : 'WHERE ' . $sql_where;

    $join = "as tbl_login LEFT JOIN (SELECT `id`,`general_id`,`first_name`,`middle_name`,`last_name`,`suffix`,`birth_date`,`sex`,`email`,`recovery_email`,`position` FROM users) as tbl_users ON tbl_login.user_id = tbl_users.id";

    $default_query = "SELECT " . $field_query . " FROM " . $table . " as tbl_login " . $join . " " . $sql_conds . " ORDER BY " . $orderby;
    if ($query = call_mysql_query($default_query)) {
        if ($num = call_mysql_num_rows($query)) {
            while ($data = call_mysql_fetch_array($query)) {
                $data = array_html($data);
                $data['deact_status'] = !in_array('0', $deact_status[$data['id']]) ? 1 : 0;
                $data['id'] = encrypted_string($data['id']);
                $data['user_id'] = encrypted_string($data['user_id']);
                $data['name'] = $data['first_name'] . " " . ($data['middle_name'] != '' ? $data['middle_name'] . ' ' : '') . $data['last_name'] . " " . $data['suffix'];
                $data['role'] = $system_access_flag[$data['system_type']]['role'][$data['system_role']];

                if ($data['status'] == 1) {
                    $data['account_status'] = 'Deactivated';
                } elseif ($data['locked'] == 1) {
                    $data['account_status'] = 'Locked';
                } elseif ($data['status'] == 0 && $data['locked'] == 0) {
                    $data['account_status'] = 'Active';
                }

                $to_encode[] = $data;
            }
        }
        mysqli_free_result($query);
    }
    $output = json_encode(["data" => $to_encode, "last_page" => 0]);
    echo $output;
    exit();
}

## add user
if (isset($_POST['actionSubmit']) && $_POST['actionSubmit'] == 'submitUser') {
    $system_array = isset($_POST['system_info']) ? trim($_POST['system_info']) : '';
    $general_id = isset($_POST['general_id']) ? trim($_POST['general_id']) : '';
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $first_name = isset($_POST['first_name']) ? trim($_POST['first_name']) : '';
    $middle_name = isset($_POST['middle_name']) ? trim($_POST['middle_name']) : '';
    $last_name = isset($_POST['last_name']) ? trim($_POST['last_name']) : '';
    $suffix = isset($_POST['suffix']) ? trim($_POST['suffix']) : '';
    $birth_date = isset($_POST['birth_date']) ? trim($_POST['birth_date']) : '';
    $sex = isset($_POST['sex']) ? trim($_POST['sex']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $position = isset($_POST['position']) ? trim($_POST['position']) : '';

    $output = array("msg_status" => "msg_error", "msg_span" => "_system", "msg_response" => "Request Error, please try again.");
    $user_id_last = "";
    $login_id_last = array();
    $error_process = false;

    ## check if the system_array is empty [if true, return error]
    if (empty($system_array)) {
        $output['msg_status'] = "msg_error";
        $output['msg_span'] = "_system";
        $output['msg_response'] = "Required Field(s) cannot be empty.";
        echo json_encode($output);
        exit();
    }

    ## check if the required input(s) is empty [if true, return error]
    if (empty($general_id) || empty($username) || empty($first_name) || empty($last_name) || empty($email) || empty($position)) {
        $output['msg_status'] = "msg_error";
        $output['msg_span'] = "_user";
        $output['msg_response'] = "Required Field(s) cannot be empty.";
        echo json_encode($output);
        exit();
    }

    ## decode json
    $system_data = json_decode($system_array, true);

    ## check if the json_last_error() is not equal to JSON_ERROR_NONE (error encountered) [if true, return error]
    if (json_last_error() != JSON_ERROR_NONE) {
        $output['msg_status'] = "msg_error";
        $output['msg_span'] = "_system";
        $output['msg_response'] = "Server JSON Error.";
        echo json_encode($output);
        exit();
    }

    ## set total_data value 
    $total_data = count($system_data);

    ## check if the system type and system role are allowed
    $combinedValues = $system_data_array = $counter = array();
    $duplicateFound = $accessLimit = $maxLimit = false;
    $row = 0;

    foreach ($system_data as $row => $data) {
        $system_type = trim($data['systemAccess']);
        $role = trim($data['systemUserRole']);
        $system_role = $system_access_flag[$system_type]['role'][$role] ?? null;
        $row = $row;

        if (!$system_access_flag[$system_type] || !array_key_exists($role, $system_access_flag[$system_type]['role'])) {
            $output['msg_status'] = "msg_error";
            $output['msg_span'] = "_system";
            $output['msg_response'] = "Invalid System Access or User Role.";
            $output['row_count'] = "#" . $row + 1;
            echo json_encode($output);
            exit();
        }

        $combinedValue = $system_type . '_' . $role;
        if (in_array($combinedValue, $combinedValues)) {
            ## check if the duplicateFound is true [have duplicate] [if true, return error]
            $output['msg_status'] = "msg_error";
            $output['msg_span'] = "_system";
            $output['msg_response'] = "System Access [" . $system_type . "] and System User Role have duplicate entries.";
            $output['row_count'] = "#" . ($row + 1);
            echo json_encode($output);
            exit();
        }
        $combinedValues[] = $combinedValue;
    }

    if (!empty($birth_date)) {
        if ($birth_date == "0000-00-00") {
        } else {
            ## check if the birth_date is not valid date format [if true, return error]
            if (!validateDate($birth_date, 'Y-m-d')) {
                $output['msg_status'] = "msg_error";
                $output['msg_span'] = "_birth_date";
                $output['msg_response'] = "Invalid Birth Date.";
                echo json_encode($output);
                exit();
            }

            ## check if the birth_date is greater than the limitDate (-15Y) [if true, return error]
            if ($birth_date > $limitDate) {
                $output['msg_status'] = "msg_error";
                $output['msg_span'] = "_birth_date";
                $output['msg_response'] = "Invalid Birth Date.";
                echo json_encode($output);
                exit();
            }
        }
    }

    if (!empty($sex)) {
        ## check if the sex is not in SEX array [if true, return error]
        if (!in_array($sex, array_keys(SEX))) {
            $output['msg_status'] = "msg_error";
            $output['msg_span'] = "_sex";
            $output['msg_response'] = "Invalid Sex.";
            echo json_encode($output);
            exit();
        }
    }

    ## check if the email is not email format [if true, return error]s
    if (!preg_match("/^[\p{L}0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/u", $email)) {
        $output['msg_status'] = "msg_error";
        $output['msg_span'] = "_email";
        $output['msg_response'] = "Invalid Email Address.";
        echo json_encode($output);
        exit();
    }


    ## check if the general_id is exists [if true, return error]
    $default_query_id = "SELECT general_id FROM users WHERE general_id = '" . escape($db_connect, $general_id) . "'";
    if ($query_id = call_mysql_query($default_query_id)) {
        if ($num_id = call_mysql_num_rows($query_id)) {
            $output['msg_status'] = "msg_error";
            $output['msg_span'] = "_general_id";
            $output['msg_response'] = "General ID already exists.";
            echo json_encode($output);
            exit();
        }
    }

    ## check if the username is exists [if true, return error]
    $default_query_username = "SELECT username FROM login WHERE username = '" . escape($db_connect, $username) . "' ";
    if ($query_username = call_mysql_query($default_query_username)) {
        if ($num_username = call_mysql_num_rows($query_username)) {
            $output['msg_status'] = "msg_error";
            $output['msg_span'] = "_username";
            $output['msg_response'] = "Username already exists.";
            echo json_encode($output);
            exit();
        }
    }

    ## check if the email is exists [if true, return error]
    $default_query_id = "SELECT email FROM users WHERE email = '" . escape($db_connect, $email) . "' ";
    if ($query_id = call_mysql_query($default_query_id)) {
        if ($num_id = call_mysql_num_rows($query_id)) {
            $output['msg_status'] = "msg_error";
            $output['msg_span'] = "_email";
            $output['msg_response'] = "Email Address already exists.";
            echo json_encode($output);
            exit();
        }
    }

    ## set data_log
    $data_log = array('general_id' => $general_id, 'username' => $username, 'first_name' => $first_name, 'middle_name' => $middle_name, 'last_name' => $last_name, 'suffix' => $suffix, 'birth_date' => $birth_date, 'sex' => $sex, 'email' => $email, 'position' => $position, 'system_access' => $system_data);

    $first_name = mb_strtoupper($first_name, encoding($first_name));
    $middle_name = mb_strtoupper($middle_name, encoding($middle_name));
    $last_name = mb_strtoupper($last_name, encoding($last_name));
    $suffix = mb_strtoupper($suffix, encoding($suffix));

    ## insert
    ## start the transaction
    $db_connect->begin_transaction();
    try {
        ## insert data in users db
        $insert_sql1 = "INSERT INTO users (general_id,first_name,middle_name,last_name,suffix,birth_date,sex,email,img,position) VALUES ('" . escape($db_connect, $general_id) . "','" . escape($db_connect, $first_name) . "','" . escape($db_connect, $middle_name) . "','" . escape($db_connect, $last_name) . "','" . escape($db_connect, $suffix) . "','" . escape($db_connect, $birth_date) . "','" . escape($db_connect, $sex) . "','" . escape($db_connect, $email) . "','" . escape($db_connect, IMG_DEFAULT) . "','" . escape($db_connect, $position) . "')";
        if ($insert1 = mysqli_query($db_connect, $insert_sql1)) {
            $user_id_last = $db_connect->insert_id;
        }

        ## generate and encrypt password
        $inputpassword = password_generate();
        $password = set_password($inputpassword);

        ## insert data in login db
        // var_dump($system_data);
        // exit();
        foreach ($system_data as $data) {
            $system_type = trim($data['systemAccess']);
            $system_role = trim($data['systemUserRole']);
            $public_key = "";
            $secret_key = "";

            $ref_id = ($system_type == 'E-GURO++' ? "'" . escape($db_connect, $user_id_last) . "'" : '0');
            $insert_sql2 = "INSERT INTO login (user_id,ref_id,username,password,system_type,system_role) VALUES ('" . escape($db_connect, $user_id_last) . "','" . escape($db_connect, $ref_id) . "','" . escape($db_connect, $username) . "','" . escape($db_connect, $password) . "','" . escape($db_connect, $system_type) . "','" . escape($db_connect, $system_role) . "')";
            if ($insert2 = mysqli_query($db_connect, $insert_sql2)) {
                ## check if system_type is not equal to E-GURO++ [if true, do the process]
                if ($system_type != 'E-GURO++' || $system_type != 'LMS') {
                    ## check if the system_type is exists on the system_type db [true - get data, false - return error]
                    $default_query_system = "SELECT system_type,public_key,secret_key FROM system_key WHERE system_type = '" . escape($db_connect, $system_type) . "'";
                    if ($query_system = call_mysql_query($default_query_system)) {
                        if ($num_system = call_mysql_num_rows($query_system)) {
                            while ($data_system = call_mysql_fetch_array($query_system)) {
                                $public_key = $data_system['public_key'];
                                $secret_key = $data_system['secret_key'];
                            }
                        } else {
                            error_log('Error SYSTEM_KEY: No data output');
                            continue;
                        }
                    } else {
                        error_log('Error SQL: Request Error');
                        continue;
                    }

                    $api_url =  $system_access_flag[$system_type]['link']['create_user'];

                    $system_access = array(
                        'system_access' => $system_type
                    );

                    $encoded_data = array(
                        'general_id' => $general_id,
                        'f_name' => $first_name,
                        'm_name' => $middle_name,
                        'l_name' => $last_name,
                        'suffix' => $suffix,
                        'birth_date' => $birth_date,
                        'sex' => $sex,
                        'email' => $email,
                        'recovery_email' => '',
                        'position' => $position,
                        'user_role' => $system_role,
                        'username' => $username,
                        'password' => $password,
                        'action' => 'create_user'
                    );

                    // $jwt_data = JWT::encode($encoded_data, $secret_key, JWT_ALG);
                    $en = encrypted_data($secret_key, json_encode($encoded_data));
                    $response_api = curl_request($api_url, $system_access, $en);

                    ## no response continue;
                    if (empty($response_api)) {
                        error_log('Error API: No data received');
                        continue;
                    }


                    ## decode the JSON response
                    $result_json = json_decode($response_api, true);
                    ## check if there's an error in decoding json [if true, return continue]
                    if (json_last_error() != JSON_ERROR_NONE) {
                        error_log('Error API:' . json_last_error() . "DATA: " . $response_api);
                        continue;
                    }

                    ## encounter error
                    if (isset($response_api['error_msg'])) {
                        error_log($response_api['error_msg']);
                        $result_json['response_status'] = 0;
                        continue;
                    }

                    if (!isset($result_json['response_status'])) {
                        continue;
                    }

                    ## check if the response_status is equal to 0 [if true, continue]
                    if ($result_json['response_status'] === 0) {
                        continue;
                    }

                    $data = array();
                    if (isset($result_json['curl_response'])) {
                        ## use try-catch in decoding the jwt
                        try {
                            $decoded = decrypted_data($secret_key, $result_json['curl_response']);
                        } catch (Exception $e) {
                            error_log('Error JWT:' . $e . "DATA: " . $result_json['curl_response']);
                            continue;
                        }
                        $data = json_decode($decoded);
                        $data = $data->data;
                    }

                    $system_id = isset($data->system_id) ? trim($data->system_id) : 0;
                    $system_role = isset($data->user_role) ? trim($data->user_role) : '';

                    if (empty($system_id)) {
                        error_log('Error SYSTEM_ID: No data received');
                        continue;
                    } else {
                        ## update the ref_id in login db
                        $update_query = call_mysql_query("UPDATE login SET ref_id = '" . escape($db_connect, $system_id) . "' WHERE user_id = '" . escape($db_connect, $user_id_last) . "' AND system_type = '" . escape($db_connect, $system_type) . "' AND system_role = '" . escape($db_connect, $system_role) . "'");
                    }
                }
            }
        }

        $log = json_encode($data_log);
        activity_log_new("SUCCESS - ADD USER ACCOUNT - Details:" . $log);

        $output['msg_status'] = "msg_success";
        $output['msg_span'] = "";
        $output['msg_response'] = "Added Successfully";
        $output['password'] = $inputpassword;

        ## if everything is successful, commit the transaction
        $db_connect->commit();
    } catch (Exception $e) {
        ## if an error occurs, roll back the transaction
        $db_connect->rollback();

        $log = json_encode($data_log);
        activity_log_new("FAILED - ADD USER ACCOUNT - Details:" . $log);

        $output['msg_status'] = "msg_error";
        $output['msg_span'] = "_users";
        $output['msg_response'] = "Adding failed, please try again.";
    }

    echo json_encode($output);
    exit();
}

## update account information
if (isset($_POST['update_info']) && $_POST['update_info'] == 'update_info') {
    $output = array("msg_status" => false, "msg_span" => "_system", "msg_response" => "Request Error, please try again.");
    $user_id = isset($_POST['user_idInfo']) ? trim($_POST['user_idInfo']) : '';
    $general_id = isset($_POST['generalIDInfo']) ? trim($_POST['generalIDInfo']) : '';
    $username = isset($_POST['userNameInfo']) ? trim($_POST['userNameInfo']) : '';
    $position = isset($_POST['posInfo']) ? trim($_POST['posInfo']) : '';
    $f_name = isset($_POST['fNameInfo']) ? trim($_POST['fNameInfo']) : '';
    $m_name = isset($_POST['mNameInfo']) ? trim($_POST['mNameInfo']) : '';
    $l_name = isset($_POST['lNameInfo']) ? trim($_POST['lNameInfo']) : '';
    $suffix = isset($_POST['suffInfo']) ? trim($_POST['suffInfo']) : '';
    $birth_date = isset($_POST['birthDateInfo']) ? trim($_POST['birthDateInfo']) : '';
    $sex = isset($_POST['sexInfo']) ? trim($_POST['sexInfo']) : '';
    $email = isset($_POST['emailAddress']) ? trim($_POST['emailAddress']) : '';
    $recovery_email = isset($_POST['recoveryEmailInfo']) ? trim($_POST['recoveryEmailInfo']) : '';
    $new_data = "";
    $old_data = "";
    $process_flag = 1;
    $new_array_data = array();
    $old_array_data = array();
    $system_roles = array();

    if (empty($user_id)) {
        $output['msg_span'] = "_msg";
        $output['msg_response'] = 'Invalid data';
        echo json_encode($output);
        exit();
    }

    $user_id = decrypted_string($user_id);

    if (!is_digit($user_id)) {
        $output['msg_span'] = "";
        $output['msg_response'] = 'Invalid data';
        echo json_encode($output);
        exit();
    }

    if (empty($general_id) || empty($username) || empty($position) || empty($f_name) || empty($l_name) || empty($email)) {
        $output['msg_span'] = "_msg";
        $output['msg_response'] = 'Required Field(s) cannot be empty.';
        echo json_encode($output);
        exit();
    }

    ## check if the suffix is not in SUFFIX array AND not empty [if true, return error]
    if (!in_array($suffix, SUFFIX) && $suffix != '') {
        $output['msg_span'] = "_suffInfo";
        $output['msg_response'] = "Invalid Suffix.";
        echo json_encode($output);
        exit();
    }

    if (!empty($birth_date)) {
        if ($birth_date == "0000-00-00") {
        } else {
            ## check if the birth_date is not valid date format [if true, return error]
            if (!validateDate($birth_date, 'Y-m-d')) {
                $output['msg_span'] = "_birthDateInfo";
                $output['msg_response'] = "Invalid Birth Date.";
                echo json_encode($output);
                exit();
            }

            ## check if the birth_date is greater than the limitDate (-15Y) [if true, return error]
            if ($birth_date > $limitDate) {
                $output['msg_span'] = "_birthDateInfo";
                $output['msg_response'] = "Invalid Birth Date.";
                echo json_encode($output);
                exit();
            }
        }
    }

    if (!empty($sex)) {
        ## check if the sex is not in SEX array [if true, return error]
        if (!in_array($sex, array_keys(SEX))) {
            $output['msg_span'] = "_sexInfo";
            $output['msg_response'] = "Invalid Sex.";
            echo json_encode($output);
            exit();
        }
    }

    ## check if the email is not email format [if true, return error]s
    if (!preg_match("/^[\p{L}0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/u", $email)) {
        $output['msg_status'] = "msg_error";
        $output['msg_span'] = "_email";
        $output['msg_response'] = "Invalid Email Address.";
        echo json_encode($output);
        exit();
    }

    if (!empty($recovery_email)) {
        ## check if the email is not email format [if true, return error]s
        if (!preg_match("/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/", $recovery_email)) {
            $output['msg_span'] = "_recoveryEmailInfo";
            $output['msg_response'] = "Invalid Recovery Email Address.";
            echo json_encode($output);
            exit();
        }
    }


    ## set new array data
    $new_array_data = array('user_id' => $user_id, 'general_id' => $general_id, 'username' => $username, 'position' => $position, 'first_name' => $f_name, 'middle_name' => $m_name, 'last_name' => $l_name, 'suffix' => $suffix, 'birth_date' => $birth_date, 'sex' => $sex, 'email' => $email, 'recovery_email' => $recovery_email);

    ## encrypt new_data
    $new_data = sha1($general_id . $username . $position . $f_name . $m_name . $l_name . $suffix . $birth_date . $sex . $email . $recovery_email);

    ## select data [users - left join - login]
    $default_query = "SELECT general_id,first_name,middle_name,last_name,suffix,birth_date,sex,email,position,recovery_email,tbl_login.user_id,tbl_login.username FROM users as tbl_user LEFT JOIN (SELECT user_id,username FROM login) as tbl_login ON tbl_user.id = tbl_login.user_id WHERE id = '" . escape($db_connect, $user_id) . "' LIMIT 1";
    if ($query = call_mysql_query($default_query)) {
        if ($num = call_mysql_num_rows($query)) {
            while ($data = call_mysql_fetch_array($query)) {
                $old_array_data = $data;
                ## encrypt old_data
                $old_data = sha1($data['general_id'] . $data['username'] . $data['position'] . $data['first_name'] . $data['middle_name'] . $data['last_name'] . $data['suffix'] . $data['birth_date'] . $data['sex'] . $data['email'] . $data['recovery_email']);
            }
        } else {
            $output['msg_response'] = "Invalid Account.";
            echo json_encode($output);
            exit();
        }
    } else {
        $output['msg_response'] = "Invalid Account.";
        echo json_encode($output);
        exit();
    }
    mysqli_free_result($query);

    ## select data [login]
    $default_query_system = "SELECT ref_id,system_type,system_role FROM login WHERE user_id = '" . escape($db_connect, $user_id) . "'";
    if ($query_system = call_mysql_query($default_query_system)) {
        if ($num_system = call_mysql_num_rows($query_system)) {
            while ($data_system = call_mysql_fetch_array($query_system)) {
                $system_roles[] = $data_system;
            }
        } else {
            $output['msg_response'] = "Invalid Account.";
            echo json_encode($output);
            exit();
        }
    } else {
        $output['msg_response'] = "Invalid Account.";
        echo json_encode($output);
        exit();
    }

    ## check if the new_data is equal to old_data [if true, return error]
    if ($new_data === $old_data) {
        $output['msg_span'] = "_msg";
        $output['msg_response'] = "You haven't changed any of the information.";
        echo json_encode($output);
        exit();
    }

    ## check if the general_id is already exists [if true, return error]
    $query_general_id = "SELECT general_id FROM users WHERE general_id = '" . escape($db_connect, $general_id) . "' AND  id != '" . escape($db_connect, $user_id) . "'";
    if ($query_general_id = call_mysql_query($query_general_id)) {
        if ($num_general_id = call_mysql_num_rows($query_general_id)) {
            $output['msg_span'] = "_generalIDInfo";
            $output['msg_response'] = 'General ID already exists.';
            echo json_encode($output);
            exit();
        }
        mysqli_free_result($query_general_id);
    }

    ## check if the username is already exists [if true, return error]
    $query_username = "SELECT username FROM login WHERE username = '" . escape($db_connect, $username) . "' AND  user_id != '" . escape($db_connect, $user_id) . "'";
    if ($query_username = call_mysql_query($query_username)) {
        if ($num_username = call_mysql_num_rows($query_username)) {
            $output['msg_span'] = "_userNameInfo";
            $output['msg_response'] = 'Username already exists.';
            echo json_encode($output);
            exit();
        }
        mysqli_free_result($query_username);
    }

    ## check if the email is already exists [if true, return error]
    $query_email = "SELECT email FROM users WHERE email = '" . escape($db_connect, $email) . "' AND  id != '" . escape($db_connect, $user_id) . "'";
    if ($query_email = call_mysql_query($query_email)) {
        if ($num_email = call_mysql_num_rows($query_email)) {
            $output['msg_span'] = "_emailAddressInfo";
            $output['msg_response'] = 'Email Address already exists.';
            echo json_encode($output);
            exit();
        }
        mysqli_free_result($query_email);
    }

    if (!empty($recovery_email)) {
        ## check if the recovery_email is already exists [if true, return error]
        $query_recovery = "SELECT recovery_email FROM users WHERE (recovery_email = '" . escape($db_connect, $recovery_email) . "' OR email = '" . escape($db_connect, $recovery_email) . "') AND id != '" . escape($db_connect, $user_id) . "'";
        if ($query_recovery = call_mysql_query($query_recovery)) {
            if ($num_recovery = call_mysql_num_rows($query_recovery)) {
                $output['msg_span'] = "_recoveryEmailInfo";
                $output['msg_response'] = 'Recovery Email Address already exists.';
                echo json_encode($output);
                exit();
            }
            mysqli_free_result($query_recovery);
        }
    }

    $f_name = mb_strtoupper($f_name, encoding($f_name));
    $m_name = mb_strtoupper($m_name, encoding($m_name));
    $l_name = mb_strtoupper($l_name, encoding($l_name));
    $suffix = mb_strtoupper($suffix, encoding($suffix));

    $success_flag = false;
    ## update
    ## start the transaction
    $db_connect->begin_transaction();
    try {
        ## update on users
        $sql1 = "UPDATE users SET general_id = '" . escape($db_connect, $general_id) . "', position = '" . escape($db_connect, $position) . "', first_name = '" . escape($db_connect, $f_name) . "', middle_name = '" . escape($db_connect, $m_name) . "', last_name = '" . escape($db_connect, $l_name) . "', suffix = '" . escape($db_connect, $suffix) . "', birth_date = '" . escape($db_connect, $birth_date) . "', sex = '" . escape($db_connect, $sex) . "', email = '" . escape($db_connect, $email) . "', recovery_email = '" . escape($db_connect, $recovery_email) . "' WHERE id = '" . escape($db_connect, $user_id) . "' ";
        $result1 = call_mysql_query($sql1);

        ## update on login
        $sql2 = "UPDATE login SET username = '" . escape($db_connect, $username) . "' WHERE user_id = '" . escape($db_connect, $user_id) . "'";
        $result2 = call_mysql_query($sql2);

        $success_flag = true;

        ## if everything is successful, commit the transaction
        $db_connect->commit();
    } catch (Exception $e) {
        ## if an error occurs, roll back the transaction
        $db_connect->rollback();

        $output['msg_status'] = false;
        $output['msg_span'] = "_msg";
        $output['msg_response'] = $e->getMessage();
        echo json_encode($output);
        exit();
    }

    if ($success_flag) {
        $public_key = "";
        $secret_key = "";

        foreach ($system_roles as $row) {
            if ($row['ref_id'] != 0 && ($row['system_type'] != 'E-GURO++' || $row['systemAccess'] != 'LMS')) {
                ## check if the system_type is exists on the system_type db [if true, get data]
                $default_query_system = "SELECT system_type,public_key,secret_key FROM system_key WHERE system_type = '" . escape($db_connect, $row['system_type']) . "'";
                if ($query_system = call_mysql_query($default_query_system)) {
                    if ($num_system = call_mysql_num_rows($query_system)) {
                        while ($data_system = call_mysql_fetch_array($query_system)) {
                            $public_key = $data_system['public_key'];
                            $secret_key = $data_system['secret_key'];
                        }
                    }
                    mysqli_free_result($query_system);
                }

                $api_url =  $system_access_flag[$row['system_type']]['link']['update_user'];

                $system_access = array(
                    'system_access' => $row['system_type']
                );

                $encoded_data = array(
                    'ref_id' => $row['ref_id'],
                    'general_id' => $general_id,
                    'f_name' => $f_name,
                    'm_name' => $m_name,
                    'l_name' => $l_name,
                    'suffix' => $suffix,
                    'birth_date' => $birth_date,
                    'sex' => $sex,
                    'username' => $username,
                    'email' => $email,
                    'recovery_email' => $recovery_email,
                    'position' => $position,
                    'action' => 'update_user'
                );

                // $jwt_data = JWT::encode($encoded_data, $secret_key, JWT_ALG);
                $en = encrypted_data($secret_key, json_encode($encoded_data));
                $response_api = curl_request($api_url, $system_access, $en);

                ## no response continue;
                if (empty($response_api)) {
                    error_log('Error API: No data received');

                    ## insert in log db
                    data_log_new('INSERT_DATA', $user_id, json_encode($system_access), $en, $process_flag);

                    ## insert in activity_log db
                    $log = json_encode(get_array_changes($new_array_data, $old_array_data));
                    activity_log_new("FAILED - UPDATE INFORMATION [GENERAL_ID - " . $general_id . ", SYSTEM_ACCESS - " . $row['system_type'] . "] - Details:" . $log);
                    continue;
                }

                ## decode the JSON response
                $result_json = json_decode($response_api, true);

                ## check if there's an error in decoding json [if true, return error]
                if (json_last_error() != JSON_ERROR_NONE) {
                    error_log('Error API:' . json_last_error() . "DATA: " . $response_api);

                    ## insert in log db
                    data_log_new('INSERT_DATA', $user_id, json_encode($system_access), $en, $process_flag);

                    ## insert in activity_log db
                    $log = json_encode(get_array_changes($new_array_data, $old_array_data));
                    activity_log_new("FAILED - UPDATE INFORMATION [GENERAL_ID - " . $general_id . ", SYSTEM_ACCESS - " . $row['system_type'] . "] - Details:" . $log);
                    continue;
                }

                ## encounter error
                if (isset($response_api['error_msg'])) {
                    error_log($response_api['error_msg']);

                    ## insert in log db
                    data_log_new('INSERT_DATA', $user_id, json_encode($system_access), $en, $process_flag);

                    ## insert in activity_log db
                    $log = json_encode(get_array_changes($new_array_data, $old_array_data));
                    activity_log_new("FAILED - UPDATE INFORMATION [GENERAL_ID - " . $general_id . ", SYSTEM_ACCESS - " . $row['system_type'] . "] - Details:" . $log);
                    continue;
                }

                if (!isset($result_json['response_status'])) {
                    continue;
                }

                ## check if the response_status is equal to 0 [if true, return error]
                if ($result_json['response_status'] === 0) {
                    ## insert in log db
                    data_log_new('INSERT_DATA', $user_id, json_encode($system_access), $en, $process_flag);

                    ## insert in activity_log db
                    $log = json_encode(get_array_changes($new_array_data, $old_array_data));
                    activity_log_new("FAILED - UPDATE INFORMATION [GENERAL_ID - " . $general_id . ", SYSTEM_ACCESS - " . $row['system_type'] . "] - Details:" . $log);
                } elseif ($result_json['response_status'] === 1) {
                    ## insert in activity_log db
                    $log = json_encode(get_array_changes($new_array_data, $old_array_data));
                    activity_log_new("SUCCESS - UPDATE INFORMATION [GENERAL_ID - " . $general_id . ", SYSTEM_ACCESS - " . $row['system_type'] . "] - Details:" . $log);
                }
            }
        }

        $output['msg_status'] = true;
        $output['msg_span'] = "";
        $output['msg_response'] = "Updated Successfully";
    }


    echo json_encode($output);
    exit();
}

## add user system account
if (isset($_POST['actionAddacc']) && $_POST['actionAddacc'] == 'submitAddacc') {
    $output = array("msg_status" => false, "msg_span" => "_systems", "msg_response" => "Request Error, please try again.");

    $user_id = isset($_POST['user_idinfo']) ? trim($_POST['user_idinfo']) : '';
    $system_array = isset($_POST['system_info']) ? trim($_POST['system_info']) : '';

    $user_id_last = "";
    $login_id_last = array();
    $error_process = false;

    if (empty($user_id)) {
        $output['msg_response'] = 'Invalid data';
        echo json_encode($output);
        exit();
    }

    $user_id = decrypted_string($user_id);

    if (!is_digit($user_id)) {
        $output['msg_response'] = 'Invalid data';
        echo json_encode($output);
        exit();
    }

    ## check if the system_array is empty [if true, return error]
    if (empty($system_array)) {
        $output['msg_response'] = "Required Field(s) cannot be empty.";
        echo json_encode($output);
        exit();
    }

    ## decode json
    $system_data = json_decode($system_array, true);

    ## check if the json_last_error() is not equal to JSON_ERROR_NONE (error encountered) [if true, return error]
    if (json_last_error() != JSON_ERROR_NONE) {
        $output['msg_response'] = "Server JSON Error.";
        echo json_encode($output);
        exit();
    }

    ## set total_data value 
    $total_data = count($system_data);

    ## check if the system type and system role are allowed
    $db_combinedValues = $system_data_array = $db_counter = array();
    $duplicateFound = $accessLimit = $maxLimit = false;
    $username = "";
    $password = "";
    $flag_already = false;
    $default_query = "SELECT username,password,system_type,system_role FROM login WHERE user_id = '" . escape($db_connect, $user_id) . "' ";
    if ($query = call_mysql_query($default_query)) {
        if ($num = call_mysql_num_rows($query)) {
            while ($data = call_mysql_fetch_array($query)) {
                $flag_already = true;
                $username = $data['username'];
                $password = $data['password'];
                $db_combinedValues[] = $data['system_type'] . "_" . $data['system_role'];

                if (isset($db_counter[$data['system_type']])) {
                    $db_counter[$data['system_type']]++;
                } else {
                    $db_counter[$data['system_type']] = 1;
                }
            }
        }
        mysqli_free_result($query);
    }


    if (empty($username)) {
        $default_query = "SELECT id,email,general_id FROM users WHERE id = '" . escape($db_connect, $user_id) . "' ";
        if ($query = call_mysql_query($default_query)) {
            if ($num = call_mysql_num_rows($query)) {
                while ($data = call_mysql_fetch_array($query)) {
                    $username = $data['email'];
                    $password = set_password($data['general_id']);
                }
            }
        }
        mysqli_free_result($query);
    }



    if (empty($username)) {
        $output['msg_response'] = "Account Invalid!";
        echo json_encode($output);
        exit();
    }

    ## validation
    foreach ($system_data as $row => $data) {
        $system_type = isset($data['systemAccess']) ? trim($data['systemAccess']) : '';
        $role = isset($data['systemUserRole']) ? trim($data['systemUserRole']) : '';

        if (empty($system_type) || empty($role)) {
            $output['msg_response'] = "Required Field(s) cannot be empty.";
            echo json_encode($output);
            exit();
        }

        $system_role = $system_access_flag[$system_type]['role'][$role] ?? null;
        if (!$system_access_flag[$system_type] || !array_key_exists($role, $system_access_flag[$system_type]['role'])) {
            $output['msg_span'] = "_systems";
            $output['msg_response'] = "Invalid System Access or User Role.";
            $output['row_count'] = "#" . $row + 1;
            echo json_encode($output);
            exit();
        }

        $combinedValue = $system_type . '_' . $role;
        if (in_array($combinedValue, $db_combinedValues)) {
            ## check if the duplicateFound is true [have duplicate] [if true, return error]
            $output['msg_span'] = "_systems";
            $output['msg_response'] = "System Account [" . $system_type . "] already exists.";
            $output['row_count'] = "#" . ($row + 1);
            echo json_encode($output);
            exit();
        }
        $db_combinedValues[] = $combinedValue;

        $duplicate_account = "SELECT user_id,system_type,system_role FROM login WHERE user_id = '" . escape($db_connect, $user_id) . "' AND system_type = '" . escape($db_connect, $system_type) . "' AND system_role = '" . escape($db_connect, $system_role) . "' ";
        if ($query_acc = call_mysql_query($duplicate_account)) {
            if ($num_ids = call_mysql_num_rows($query_acc)) {
                $output['msg_span'] = "_systems";
                $output['msg_response'] = "System Account [" . $system_type . "] already exists.";
                $output['row_count'] = "#" . ($row + 1);
                echo json_encode($output);
                exit();
            }
        }
    }


    $user_id_last = "";
    $general_id = "";
    $first_name = "";
    $middle_name = "";
    $last_name = "";
    $suffix = "";
    $birth_date = "";
    $sex = "";
    $email = "";
    $position = "";
    $default_query = "SELECT id,general_id,first_name,middle_name,last_name,suffix,birth_date,sex,email,position FROM users WHERE id = '" . escape($db_connect, $user_id) . "' LIMIT 1";
    if ($query = call_mysql_query($default_query)) {
        if ($num = call_mysql_num_rows($query)) {
            while ($data = call_mysql_fetch_array($query)) {
                $user_id_last = $data['id'];
                $general_id = $data['general_id'];
                $first_name = $data['first_name'];
                $middle_name = $data['middle_name'];
                $last_name = $data['last_name'];
                $suffix = $data['suffix'];
                $birth_date = $data['birth_date'];
                $sex = $data['sex'];
                $email = $data['email'];
                $position = $data['position'];
            }
        }
    }
    mysqli_free_result($query);

    ## insert
    ## start the transaction
    $db_connect->begin_transaction();
    $success_flag = false;
    try {
        foreach ($system_data as $data) {
            $system_type = trim($data['systemAccess']);
            $system_role = trim($data['systemUserRole']);

            ## insert data in login db
            $ref_id = $system_type == 'E-GURO++' ? escape($db_connect, $user_id) : '0';
            $insert_sql = "INSERT INTO login (user_id,ref_id,username,password,system_type,system_role) VALUES ('" . escape($db_connect, $user_id) . "','" . $ref_id . "','" . escape($db_connect, $username) . "','" . escape($db_connect, $password) . "','" . escape($db_connect, $system_type) . "','" . escape($db_connect, $system_role) . "')";
            if ($insert_query = mysqli_query($db_connect, $insert_sql)) {
                $login_id_last[] = $db_connect->insert_id;
            }
        }

        $log = json_encode(array('USER_ID' => $user_id, 'SYSTEM_TYPE' => $system_type, 'SYSTEM_ROLE' => $system_role, 'DATE_TIME' => DATE_TIME));
        activity_log_new("SUCCESS - ADD SYSTEM ACCOUNT [USER_ID - " . $user_id . "] - Details:" . $log);

        $output['msg_status'] = true;
        $output['msg_span'] = ($flag_already) ? '' : "Default password is same as General ID field value";
        $output['msg_response'] = "Added Successfully";
        $success_flag = true;

        ## if everything is successful, commit the transaction
        $db_connect->commit();
    } catch (Exception $e) {
        ## if an error occurs, roll back the transaction
        $db_connect->rollback();
        $success_flag = false;

        $log = json_encode(array('USER_ID' => $user_id, 'USERNAME' => $username, 'SYSTEM_TYPE' => $system_type, 'SYSTEM_ROLE' => $system_role, 'DATE_TIME' => DATE_TIME));
        activity_log_new("FAILED - ADD SYSTEM ACCOUNT [USER_ID - " . $user_id . "] - Details:" . $log);

        $output['msg_response'] = "Adding failed, please try again.";
        echo json_encode($output);
        exit();
    }

    if ($success_flag) {
        foreach ($system_data as $row) {
            if ($row['systemAccess'] != 'E-GURO++' || $row['systemAccess'] != 'LMS') {
                ## check if the system_type is exists on the system_type db [if true, get data]
                $public_key = "";
                $secret_key = "";
                $default_query_system = "SELECT system_type,public_key,secret_key FROM system_key WHERE system_type = '" . escape($db_connect, $row['systemAccess']) . "'";
                if ($query_system = call_mysql_query($default_query_system)) {
                    if ($num_system = call_mysql_num_rows($query_system)) {
                        while ($data_system = call_mysql_fetch_array($query_system)) {
                            $public_key = $data_system['public_key'];
                            $secret_key = $data_system['secret_key'];
                        }
                    }
                    mysqli_free_result($query_system);
                }

                $api_url =  $system_access_flag[$row['systemAccess']]['link']['create_user'];

                $system_access = array(
                    'system_access' => $row['systemAccess']
                );

                $encoded_data = array(
                    'general_id' => $general_id,
                    'f_name' => $first_name,
                    'm_name' => $middle_name,
                    'l_name' => $last_name,
                    'suffix' => $suffix,
                    'birth_date' => $birth_date,
                    'sex' => $sex,
                    'email' => $email,
                    'recovery_email' => '',
                    'position' => $position,
                    'user_role' => $row['systemUserRole'],
                    'username' => $username,
                    'password' => $password,
                    'action' => 'create_user'
                );

                // $jwt_data = JWT::encode($encoded_data, $secret_key, JWT_ALG);
                $en = encrypted_data($secret_key, json_encode($encoded_data));
                $response_api = curl_request($api_url, $system_access, $en);


                // var_dump($response_api);
                // exit();

                ## no response continue;
                if (empty($response_api)) {
                    error_log('Error API: No data received');
                    continue;
                }

                ## decode the JSON response
                $result_json = json_decode($response_api, true);

                ## check if there's an error in decoding json [if true, return error]
                if (json_last_error() != JSON_ERROR_NONE) {
                    error_log('Error API:' . json_last_error() . "DATA: " . $response_api);
                    continue;
                }

                ## encounter error
                if (isset($response_api['error_msg'])) {
                    error_log($response_api['error_msg']);
                    continue;
                }

                if (!isset($result_json['response_status'])) {
                    continue;
                }

                ## check if the response_status is equal to 0 [if true, continue]
                if ($result_json['response_status'] === 0) {
                    continue;
                }

                $data = array();
                if (isset($result_json['curl_response'])) {
                    ## use try-catch in decoding the jwt
                    // try {
                    //     $decoded = decrypted_data($secret_key, $result_json['curl_response']);
                    // } catch (Exception $e) {
                    //     error_log('Error JWT:' . $e . "DATA: " . $result_json['curl_response']);
                    //     continue;
                    // }

                    $decoded = decrypted_data($secret_key, $result_json['curl_response']);
                    $data = json_decode($decoded);
                    $data = $data->data;
                }



                $system_id = isset($data->system_id) ? trim($data->system_id) : 0;
                $system_role = isset($data->user_role) ? trim($data->user_role) : '';

                if (empty($system_id)) {
                    error_log('Error SYSTEM_ID: No data received');
                    continue;
                } else {
                    ## update the ref_id in login db
                    $update_query = call_mysql_query("UPDATE login SET ref_id = '" . escape($db_connect, $system_id) . "' WHERE user_id = '" . escape($db_connect, $user_id_last) . "' AND system_type = '" . escape($db_connect, $system_type) . "' AND system_role = '" . escape($db_connect, $row['systemUserRole']) . "'");
                }
            }
        }
    }

    echo json_encode($output);
    exit();
}

## delete account
if (isset($_POST['actionDelete']) && $_POST['actionDelete'] == 'submitDelete') {
    $output = array("msg_status" => false, "msg_response" => "Request Error, please try again.");
    $user_id = isset($_POST['user_id']) ? trim($_POST['user_id']) : '';
    $system_type = isset($_POST['system_type']) ? trim($_POST['system_type']) : '';
    $system_role = isset($_POST['system_role']) ? trim($_POST['system_role']) : '';

    if (empty($user_id) || empty($system_type) || empty($system_role)) {
        $output['msg_span'] = "_msg";
        $output['msg_response'] = 'Invalid data';
        echo json_encode($output);
        exit();
    }

    $user_id = decrypted_string($user_id);

    if (!is_digit($user_id)) {
        $output['msg_response'] = 'Invalid data';
        echo json_encode($output);
        exit();
    }

    $systemroles = array_search($system_role, $system_access_flag[$system_type]['role']);

    $username = "";
    $general_id = "";
    $default_query = "SELECT tbl_l.id,tbl_l.user_id,tbl_l.username,tbl_u.general_id FROM login as tbl_l LEFT JOIN (SELECT id,general_id FROM users) as tbl_u ON tbl_l.user_id = tbl_u.id WHERE user_id = '" . escape($db_connect, $user_id) . "' AND system_type = '" . escape($db_connect, $system_type) . "' AND system_role = '" . escape($db_connect, $systemroles) . "' LIMIT 1";
    if ($query = call_mysql_query($default_query)) {
        if ($num = call_mysql_num_rows($query)) {
            if ($data = call_mysql_fetch_array($query)) {
                $username = $data['username'];
                $general_id = $data['general_id'];
            }
        } else {
            $output['msg_response'] = 'Invalid data';
            echo json_encode($output);
            exit();
        }
    }

    // $success_flag = false;
    $default_query = "DELETE FROM login WHERE user_id = '" . escape($db_connect, $user_id) . "' AND system_type = '" . escape($db_connect, $system_type) . "' AND system_role = '" . escape($db_connect, $systemroles) . "'";
    if ($query = call_mysql_query($default_query)) {
        $log = json_encode(array('USER_ID' => $user_id, 'SYSTEM_TYPE' => $system_type, 'DATE_TIME' => DATE_TIME));
        activity_log_new("SUCCESS - DELETED ACCOUNT [USER_ID - " . $user_id . "] - Details:" . $log);
        $output['msg_status'] = true;
        $output['msg_response'] = 'Successfully Deleted';
        echo json_encode($output);
        exit();
        // $success_flag = true;
    } else {
        $log = json_encode(array('USER_ID' => $user_id, 'SYSTEM_TYPE' => $system_type, 'DATE_TIME' => DATE_TIME));
        activity_log_new("FAILED - DELETED ACCOUNT [USER_ID - " . $user_id . "] - Details:" . $log);
        $output['msg_response'] = 'Failed to Delete';
        echo json_encode($output);
        exit();
    }

    // if ($success_flag == true && ($system_type != 'E-GURO++' || $system_type != 'LMS')) {
    //     ## check if the system_type is exists on the system_type db [if true, get data]
    //     $public_key = "";
    //     $secret_key = "";
    //     $default_query_system = "SELECT system_type,public_key,secret_key FROM system_key WHERE system_type = '" . escape($db_connect, $system_type) . "'";
    //     if ($query_system = call_mysql_query($default_query_system)) {
    //         if ($num_system = call_mysql_num_rows($query_system)) {
    //             while ($data_system = call_mysql_fetch_array($query_system)) {
    //                 $public_key = $data_system['public_key'];
    //                 $secret_key = $data_system['secret_key'];
    //             }
    //         }
    //         mysqli_free_result($query_system);
    //     }

    //     $api_url =  $system_access_flag[$system_type]['link']['delete_user'];

    //     $system_access = array(
    //         'system_access' => $system_type
    //     );

    //     $encoded_data = array(
    //         'general_id' => $general_id,
    //         'user_role' => $systemroles,
    //         'username' => $username,
    //         'action' => 'delete_user'
    //     );

    //     // $jwt_data = JWT::encode($encoded_data, $secret_key, JWT_ALG);
    //     $en = encrypted_data($secret_key, json_encode($encoded_data));
    //     $response_api = curl_request($api_url, $system_access, $en);


    //     var_dump($response_api);
    //     exit();
    // }
}

## deactivate account
if (isset($_POST['actionDeactivate']) && $_POST['actionDeactivate'] == 'submitDeactivate') {
    $output = array("msg_status" => false, "msg_response" => "Request Error, please try again.");
    $user_id = isset($_POST['user_id']) ? trim($_POST['user_id']) : '';
    $system_type = isset($_POST['system_type']) ? trim($_POST['system_type']) : '';
    $system_role = isset($_POST['system_role']) ? trim($_POST['system_role']) : '';

    if (empty($user_id)) {
        $output['msg_span'] = "_msg";
        $output['msg_response'] = 'Invalid data';
        echo json_encode($output);
        exit();
    }

    if (empty($system_type) || empty($system_role)) {
        $output['msg_response'] = 'Invalid data';
        echo json_encode($output);
        exit();
    }

    $user_id = decrypted_string($user_id);
    $array_sys_role = array_search($system_role, $system_access_flag[$system_type]['role']);

    if (!is_digit($user_id)) {
        $output['msg_response'] = 'Invalid data';
        echo json_encode($output);
        exit();
    }

    $delete_query = "UPDATE login SET status = '1' WHERE user_id = '" . escape($db_connect, $user_id) . "' AND system_type = '" . escape($db_connect, $system_type) . "' AND system_role = '" . escape($db_connect, $array_sys_role) . "' LIMIT 1";
    if ($update_status = call_mysql_query($delete_query)) {
        $log = json_encode(array('USER_ID' => $user_id, 'SYSTEM_TYPE' => $system_type, 'DATE_TIME' => DATE_TIME));
        activity_log_new("SUCCESS - DEACTIVATE ACCOUNT [USER_ID - " . $user_id . "] - Details:" . $log);
        $output['msg_status'] = true;
        $output['msg_response'] = 'Deactivate Account Successfully';
        echo json_encode($output);
        exit();
    } else {
        $log = json_encode(array('USER_ID' => $user_id, 'SYSTEM_TYPE' => $system_type, 'DATE_TIME' => DATE_TIME));
        activity_log_new("Failed - DEACTIVATE ACCOUNT [USER_ID - " . $user_id . "] - Details:" . $log);
        $output['msg_response'] = 'Deactivate Account Failed';
        echo json_encode($output);
        exit();
    }
}

## activate account
if (isset($_POST['actionActivate']) && $_POST['actionActivate'] == 'submitActivate') {
    $output = array("msg_status" => false, "msg_response" => "Request Error, please try again.");
    $user_id = isset($_POST['user_id']) ? trim($_POST['user_id']) : '';
    $system_type = isset($_POST['system_type']) ? trim($_POST['system_type']) : '';
    $system_role = isset($_POST['system_role']) ? trim($_POST['system_role']) : '';

    if (empty($user_id)) {
        $output['msg_span'] = "_msg";
        $output['msg_response'] = 'Invalid data';
        echo json_encode($output);
        exit();
    }

    if (empty($system_type) || empty($system_role)) {
        $output['msg_response'] = 'Invalid data';
        echo json_encode($output);
        exit();
    }

    $user_id = decrypted_string($user_id);
    $array_sys_role = array_search($system_role, $system_access_flag[$system_type]['role']);

    if (!is_digit($user_id)) {
        $output['msg_response'] = 'Invalid data';
        echo json_encode($output);
        exit();
    }

    $delete_query = "UPDATE login SET status = '0' WHERE user_id = '" . escape($db_connect, $user_id) . "' AND system_type = '" . escape($db_connect, $system_type) . "' AND system_role = '" . escape($db_connect, $array_sys_role) . "' LIMIT 1";
    if ($update_status = call_mysql_query($delete_query)) {
        $log = json_encode(array('USER_ID' => $user_id, 'SYSTEM_TYPE' => $system_type, 'DATE_TIME' => DATE_TIME));
        activity_log_new("SUCCESS - ACTIVATE ACCOUNT [USER_ID - " . $user_id . "] - Details:" . $log);
        $output['msg_status'] = true;
        $output['msg_response'] = 'Activate Account Successfully';
        echo json_encode($output);
        exit();
    } else {
        $log = json_encode(array('USER_ID' => $user_id, 'SYSTEM_TYPE' => $system_type, 'DATE_TIME' => DATE_TIME));
        activity_log_new("FAILED - ACTIVATE ACCOUNT [USER_ID - " . $user_id . "] - Details:" . $log);
        $output['msg_response'] = 'Activate Account Failed';
        echo json_encode($output);
        exit();
    }
}

## reset password
if (isset($_POST['actionReset']) && $_POST['actionReset'] == 'submitReset') {
    $output = array("msg_status" => false, "msg_password" => "invalid", "msg_response" => "Request Error, please try again.");
    $user_id = isset($_POST['user_id']) ? trim($_POST['user_id']) : '';

    if (empty($user_id)) {
        $output['msg_span'] = "_msg";
        $output['msg_response'] = 'Invalid data';
        echo json_encode($output);
        exit();
    }

    $user_id = decrypted_string($user_id);

    if (!is_digit($user_id)) {
        $output['msg_response'] = 'Invalid data';
        echo json_encode($output);
        exit();
    }

    $password_generate = password_generate();
    $password = set_password($password_generate);

    $default_query = "UPDATE login SET locked = '0',password = '" . escape($db_connect, $password) . "' WHERE user_id = '" . escape($db_connect, $user_id) . "'";
    if ($query = call_mysql_query($default_query)) {
        $log = json_encode(array('USER_ID' => $user_id, 'DATE_TIME' => DATE_TIME));
        activity_log_new("SUCCESS - RESET ACCOUNT PASSWORD [USER_ID - " . $user_id . "] - Details:" . $log);
        $output['msg_status'] = true;
        $output['msg_password'] = $password_generate;
        $output['msg_response'] = 'Password Reset Successfully';
        echo json_encode($output);
        exit();
    } else {
        $log = json_encode(array('USER_ID' => $user_id, 'DATE_TIME' => DATE_TIME));
        activity_log_new("FAILED - RESET ACCOUNT PASSWORD [USER_ID - " . $user_id . "] - Details:" . $log);
        $output['msg_response'] = 'Password Reset Failed';
        echo json_encode($output);
        exit();
    }
}

## unlock account
if (isset($_POST['actionUnlock']) && $_POST['actionUnlock'] == 'submitUnlock') {
    $output = array("msg_status" => false, "msg_response" => "Request Error, please try again.");
    $user_id = isset($_POST['user_id']) ? trim($_POST['user_id']) : '';

    if (empty($user_id)) {
        $output['msg_response'] = 'Invalid data';
        echo json_encode($output);
        exit();
    }

    $user_id = decrypted_string($user_id);

    if (!is_digit($user_id)) {
        $output['msg_response'] = 'Invalid data';
        echo json_encode($output);
        exit();
    }

    $default_query = "UPDATE login SET locked = '0' WHERE user_id = '" . escape($db_connect, $user_id) . "'";
    if ($query = call_mysql_query($default_query)) {
        $log = json_encode(array('USER_ID' => $user_id, 'DATE_TIME' => DATE_TIME));
        activity_log_new("SUCCESS - UNLOCK ACCOUNT [USER_ID - " . $user_id . "] - Details:" . $log);
        $output['msg_status'] = true;
        $output['msg_response'] = 'Unlocked Successfully';
        echo json_encode($output);
        exit();
    } else {
        $log = json_encode(array('USER_ID' => $user_id, 'DATE_TIME' => DATE_TIME));
        activity_log_new("FAILED - UNLOCK ACCOUNT [USER_ID - " . $user_id . "] - Details:" . $log);
        $output['msg_response'] = 'Unlocking Account Failed';
        echo json_encode($output);
        exit();
    }
}

## fetch user role
if (isset($_POST['fetch_user_role'])) {
    $systemAccess = isset($_POST['fetch_user_role']) ? trim($_POST['fetch_user_role']) : '';
    $output = array('msg_status' => "error", "msg_response" => "Request error, please try again.");

    if (empty($systemAccess)) {
        $output['msg_status'] = "error";
        $output['msg_response'] = "Invalid data, please try again.";
        echo json_encode($output);
        exit();
    }

    if ($system_access_flag[$systemAccess]) {
        $output['msg_status'] = "success";
        $output['msg_response'] = $system_access_flag[$systemAccess]['role'];
    } else {
        $output['msg_status'] = "error";
        $output['msg_response'] = "Invalid data, please try again.";
    }

    echo json_encode($output);
    exit();
}
