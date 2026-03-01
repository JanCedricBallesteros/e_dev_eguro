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
    $output =  json_encode(["last_page" => 1, "data" => "", "total_record" => 0]);
    echo $output;
    exit();
}

if (!in_array(trim($_SERVER['REQUEST_METHOD']), array('POST', 'GET'))) {
    include HTTP_401;
    exit();
}

## activity log table
if (isset($_GET['table']) && $_GET['table'] == 'activity_log') { // USERS
    $sorters = array();
    $orderby = "activity_log_id DESC";
    $sql_where = "";
    $sql_conds = "";
    $sql_where_array = array();
    $to_encode = array();
    $output = "";
    $total_query = 0;

    $table = "activity_log";

    $dbfield = array('activity_log_id', 'user_id', 'date_log', 'action', 'tbl_users.first_name', 'tbl_users.middle_name', 'tbl_users.last_name', 'tbl_users.suffix');
    $dborig = array('activity_log_id', 'user_id', 'date_log', 'action');
    $field_query = implode(", ", $dbfield);
    if (count($sql_where_array) > 0) {
        $sql_where = implode(" AND ", $sql_where_array);
    }
    $sql_conds = (empty($sql_where)) ? '' : 'WHERE ' . $sql_where;

    $join = "LEFT JOIN (SELECT id,first_name,middle_name,last_name,suffix FROM users) as tbl_users ON tbl_act.user_id = tbl_users.id";

    $default_query = "SELECT " . $field_query . " FROM " . $table . " as tbl_act " . $join . " " . $sql_conds . " ORDER BY " . $orderby . " ";
    if ($query = call_mysql_query($default_query)) {
        if ($num = call_mysql_num_rows($query)) {
            while ($data = call_mysql_fetch_array($query)) {
                $data = array_html($data);
                $data['name'] = $data['first_name'] . " " . ($data['middle_name'] != '' ? $data['middle_name'] . ' ' : '') . $data['last_name'] . " " . $data['suffix'];
                $data['action'] = html_entity_decode($data['action']);
                $to_encode[] = $data;
            }
        }
    }

    $output = json_encode(["data" => $to_encode, "last_page" => 0]);
    echo $output;
    exit();
}

#data log table
if (isset($_GET['table']) && $_GET['table'] == 'data_log') {
    $sorters = array();
    $orderby = "log_id DESC";
    $sql_where = "action_flag = '0'";
    $sql_conds = "";
    $sql_where_array = array();
    $to_encode = array();
    $output = "";
    $total_query = 0;

    $table = "log";

    $system_type = array();
    $secret_key = "";

    $dbfield = array('log_id', 'date_log', 'data_log', 'system_access');
    $dborig = array('log_id', 'date_log', 'data_log', 'system_access');
    $field_query = implode(", ", $dbfield);
    if (count($sql_where_array) > 0) {
        $sql_where = implode(" AND ", $sql_where_array);
    }
    $sql_conds = (empty($sql_where)) ? '' : 'WHERE ' . $sql_where;
    $default_query = "SELECT " . $field_query . " FROM " . $table . " " . $sql_conds . " ORDER BY " . $orderby . " LIMIT 10 ";
    if ($query = call_mysql_query($default_query)) {
        if ($num = call_mysql_num_rows($query)) {
            while ($data = call_mysql_fetch_array($query)) {
                $data = array_html($data);
                $system_access =  json_decode(html_entity_decode($data['system_access']), true);
                $data['system_access'] = $system_access['system_access'];
                $to_encode[] = $data;
            }
        }
    }

    $output = json_encode(["data" => $to_encode, "last_page" => 0]);
    echo $output;
    exit();
}

## update account information
if (isset($_POST['actionUpdate']) && $_POST['actionUpdate'] == 'submitUpdate') {
    $output = array("msg_status" => false, "msg_response" => "Request Error, please try again.");
    $log_id = isset($_POST['log_id']) ? trim($_POST['log_id']) : '';
    $system_access = "";
    $jwt_data = "";
    $process_flag = "";
    $system_type = "";
    $public_key = "";
    $secret_key = "";

    if (empty($log_id)) {
        $output['msg_response'] = 'Invalid Data';
        echo json_encode($output);
        exit();
    }

    if (!is_digit($log_id)) {
        $output['msg_response'] = 'Invalid Data';
        echo json_encode($output);
        exit();
    }

    ## select data [log]
    $default_query = "SELECT log_id,user_id,system_access,data_log,process_flag FROM log WHERE log_id = '" . escape($db_connect, $log_id) . "'";
    if ($query = call_mysql_query($default_query)) {
        if ($num = call_mysql_num_rows($query)) {
            while ($data = call_mysql_fetch_array($query)) {
                $system_access = json_decode(html_entity_decode($data['system_access']), true);
                $process_flag = $data['process_flag'];
                $jwt_data = $data['data_log'];
                $system_type = $system_access['system_access'];
            }
        } else {
            $output['msg_response'] = "Invalid Account";
            echo json_encode($output);
            exit();
        }
    } else {
        $output['msg_response'] = "Invalid Data";
        echo json_encode($output);
        exit();
    }

    if (empty($process_flag)) {
        $output['msg_response'] = "Invalid Data";
        echo json_encode($output);
        exit();
    }

    ## check if the system_type is exists on the system_type db [if true, get data]
    $default_query_system = "SELECT system_type,public_key,secret_key FROM system_key WHERE system_type = '" . escape($db_connect, $system_type) . "'";
    if ($query_system = call_mysql_query($default_query_system)) {
        if ($num_system = call_mysql_num_rows($query_system)) {
            while ($data_system = call_mysql_fetch_array($query_system)) {
                $public_key = $data_system['public_key'];
                $secret_key = $data_system['secret_key'];
            }
        }
    }

    $api_url = $process_flag == 2 ? SYSTEM_ACCESS[$system_type]['link']['bulk_user'] : SYSTEM_ACCESS[$system_type]['link']['update_user'];


    ## changes
    $e_data = JWT::decode($jwt_data, new Key("WFZETEcwaDBKSERWc0g0M3Q4N2ZQRm9DTGlWWTRSb1ZXOThKTm9rWDN6Z0Q3S2dabk82TkhKb3hiYkdVakV6b3c0Z0xVSHV2Vk9ZTWdxdGdvQXJKY2ZqTkJ4eDFpcjNMdlRnVk9tbFdKcTQ9Ojo_SLASH_T8BLv0aXkIiR14T00dKK", JWT_ALG));


    $datas = array();
    foreach ($e_data as $key => $value) {
        $datas[$key] = (array) $value;
    }

    // Slice the array into chunks of 3
    $chunks = array_chunk($datas, 3);
    foreach ($chunks as $index => $chunk) {
        echo "Chunk $index:\n";
        foreach ($chunk as $key => $da) {
            var_dump($da);
        }
        echo "\n\n\n\n\n";
    }
    exit();

    ## changes
    $response_api = curl_request($api_url, $system_access, $jwt_data);

    ## no response exit;
    if (empty($response_api)) {
        error_log('Error API: No data received');
        $output['msg_response'] = "Updating Failed";
        echo json_encode($output);
        exit();
    }

    ## decode the JSON response
    $result_json = json_decode($response_api, true);

    ## check if there's an error in decoding json [if true, return error]
    if (json_last_error() != JSON_ERROR_NONE) {
        error_log('Error API:' . json_last_error() . "DATA: " . $response_api);
        $output['msg_response'] = "Updating Failed";
        echo json_encode($output);
        exit();
    }

    ## encounter error
    if (isset($response_api['error_msg']) || $response_api['error_msg'] != '') {
        error_log($response_api['error_msg']);
        $output['msg_response'] = "Updating Failed";
        echo json_encode($output);
        exit();
    }

    ## check if the response_status is equal to 0 [if true, return error]
    if ($result_json['response_status'] === 0) {
        error_log('Response: Error data received');
        $output['msg_response'] = "Updating Failed";
    } elseif ($result_json['response_status'] === 1) {
        ## update in activity_log db
        data_log_new('UPDATE_DATA', $log_id);
        $output['msg_status'] = true;
        $output['msg_response'] = "Updated Successfully";
    } else {
        error_log('Error Response: No response received');
        $output['msg_response'] = "Response Error";
    }


    echo json_encode($output);
    exit();
}
