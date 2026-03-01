<?php
require 'config/config.php';
require GLOBAL_FUNC;
require CONNECT_PATH;
require CL_SESSION_PATH;
require ISLOGIN;
require API_PATH; // API data
require JWT_PATH; // jwt autoload file

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

$csrf = new CSRF($session_class);

$token_1 = $csrf->validate('token_logout_form', $_POST['token_logout_form']);
if ($token_1) {
} else {
    $error = true;
    $session_class->setValue('msg_error', "Invalid Auth-Token");
    header("location: " . BASE_URL . "app/index.php");
    exit();
}

$response = array(
    'success' => false,
    'message' => 'Unknown error',
);

$fingerprint = $session_class->getValue('fingerprint');

if (isset($_POST['logoutSubmit']) && ($_POST['logoutSubmit']) == 'submitLogout') {
    $agents = isset($_POST['agents']) ? json_decode($_POST['agents'], true) : array();
    $public_key = "";
    $secret_key = "";
    $db_system_type = "";
    $db_system_role = "";
    $system_link = "";
    $process = array();
    $device = array();
    $device = json_encode($agents);

    ## check if the user_id is not a number [if true, return error]
    if (!is_digit($s_user_id)) {
        $session_class->setValue('msg_error', 'Invalid default data, please try again');
        header("location: " . BASE_URL . "app/index.php");
        exit();
    }

    $num = 0;
    $default_query = "SELECT user_id,ref_id,system_type,system_role FROM login WHERE user_id = '" . escape($db_connect, $s_user_id) . "' GROUP BY system_type";
    if ($query = call_mysql_query($default_query)) {
        if ($num = call_mysql_num_rows($query)) {
            while ($data = call_mysql_fetch_array($query)) {
                $db_system_type = $data['system_type'];
                $db_system_role = $data['system_role'];
                $ref_id = $data['ref_id'];

                if ($db_system_type != 'E-GURO++') {
                    ## get [token_ids] csrf string [array]
                    $token_ids = $csrf->getHashes($db_system_type, TIME_STRING);

                    $public_key = '';
                    $secret_key = '';
                    ## check if the system_type is exists on the system_type db [if true, get data]
                    $default_query_system = "SELECT system_type,public_key,secret_key FROM system_key WHERE system_type = '" . escape($db_connect, $db_system_type) . "' LIMIT 1";
                    if ($query_system = call_mysql_query($default_query_system)) {
                        if ($num_system = call_mysql_num_rows($query_system)) {
                            if ($data_system = call_mysql_fetch_array($query_system)) {
                                $public_key = $data_system['public_key'];
                                $secret_key = $data_system['secret_key'];
                            }
                        }
                    }

                    $api_url =  SYSTEM_ACCESS[$db_system_type]['link']['logout'];
                    $system_access = array(
                        'system_access' => $db_system_type
                    );
                    $get_ip = get_ip();

                    $encoded_data = array(
                        'user_id' => $ref_id,
                        'token_ids' => json_encode($token_ids),
                        'action' => 'logout',
                        'ip' => $get_ip
                    );

                    $jwt_data = JWT::encode($encoded_data, $secret_key, JWT_ALG);
                    $response_api = curl_request($api_url, $system_access, $jwt_data);

                    ## no response continue;
                    if (empty($response_api)) {
                        error_log('Error API: No data received');
                        $process[] = 0;
                        continue;
                    }

                    ## decode the JSON response
                    $result_json = json_decode($response_api, true);
                    ## check if there's an error in decoding json [if true, return continue]
                    if (json_last_error() != JSON_ERROR_NONE) {
                        error_log('Error API:' . json_last_error() . "DATA: " . $response_api);
                        $process[] = 0;
                        continue;
                    }

                    ## encounter error
                    if (isset($response_api['error_msg'])) {
                        error_log($response_api['error_msg']);
                        $result_json['response_status'] = 0;
                        $process[] = 0;
                        continue;
                    }

                    ## check if the response_status is equal to 0 [if true, return error]
                    if ($result_json['response_status'] == 0) {
                        $process[] = 0;
                    } elseif ($result_json['response_status'] == 1) {
                        $process[] = 1;
                    }
                }
            }

        }
    }


    if($num){
        $event = isset($_GET['event']) ? "@" . $_GET['event'] : '';
        user_log('LOGOUT');
        $session_class->end();
        header('Location: ' . BASE_URL . 'index.php');
        exit();
    }

    $session_class->setValue('msg_error', 'Request error, please try again');
    header("location: " . BASE_URL . "app/index.php");
    exit();
}
