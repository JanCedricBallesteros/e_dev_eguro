<?php
defined('DOMAIN_PATH') || define('DOMAIN_PATH', dirname(__DIR__, 1));
require DOMAIN_PATH . '/config/config.php';
require GLOBAL_FUNC;
require CONNECT_PATH;
require CL_SESSION_PATH;
require ISLOGIN;
require API_PATH; // API data
require JWT_PATH; // jwt autoload file

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

if (!in_array(trim($_SERVER['REQUEST_METHOD']), array('POST', 'GET'))) {
    include HTTP_401;
    exit();
}

$csrf = new CSRF($session_class);

$response = array(
    'success' => false,
    'message' => 'Unknown error',
    'url' => '',
    'token' => ''
);

$token_1 = $csrf->validate('token_login_system_form', $_POST['token_login_system_form']);
$general_token = $csrf->string('token_login_system_form', 3600, 1);
if ($token_1) {
} else {
    $error = true;
    // $session_class->setValue('msg_error', "Invalid Auth-Token");
    $response = array(
        'success' => false,
        'message' => 'Invalid Auth-Token',
        'url' => '',
        'token' => $general_token
    );
    echo json_encode($response);
    exit();
}

$fingerprint = $session_class->getValue('fingerprint');

if (isset($_POST['actionSubmit']) && ($_POST['actionSubmit']) == 'submitLogin') {
    $system_type = isset($_POST['system_type']) ? trim($_POST['system_type']) : '';
    $system_role = isset($_POST['system_role']) ? trim($_POST['system_role']) : '';
    $password = isset($_POST['profilePassword']) ? trim($_POST['profilePassword']) : '';
    $agents = isset($_POST['agents']) ? json_decode($_POST['agents']) : array();
    $ip = get_ip();
    $public_key = "";
    $secret_key = "";

    $system_link = "";
    $status = false;

    $device = array();
    $device = json_encode($agents);

    ## check if the system_type or system_role is empty [if true, return error]
    if (empty($system_type) || empty($system_role)) {
        //$session_class->setValue('msg_error', 'Invalid Default Data');
        $response = array(
            'success' => false,
            'message' => 'Invalid Default Data',
            'url' => '',
            'token' => $general_token
        );
        echo json_encode($response);
        exit();
    }

    ## check if the profilePassword is empty [if true, return error]
    if (empty($password)) {
        //$session_class->setValue('msg_error', 'Password should not empty');
        $response = array(
            'success' => false,
            'message' => 'Password should not empty',
            'url' => '',
            'token' => $general_token
        );
        echo json_encode($response);
        exit();
    }

    ## check if the system_role is not a number [if true, return error]
    if (!is_digit($system_role)) {
        //$session_class->setValue('msg_error', 'Invalid Default Role');
        $response = array(
            'success' => false,
            'message' => 'Invalid Default Role',
            'url' => '',
            'token' => $general_token
        );
        echo json_encode($response);
        exit();
    }

    ## check if the system_type is exists on the SYSTEM_ACCESS [if true, return error]
    if (!SYSTEM_ACCESS[$system_type]) {
        //$session_class->setValue('msg_error', 'Invalid System Access');
        $response = array(
            'success' => false,
            'message' => 'Invalid System Access',
            'url' => '',
            'token' => $general_token
        );
        echo json_encode($response);
        exit();
    }

    ## check if the system_type is exists on the system_type db [true - get data, false - return error]
    $default_query_system = "SELECT system_type,public_key,secret_key FROM system_key WHERE system_type = '" . escape($db_connect, $system_type) . "'";
    if ($query_system = call_mysql_query($default_query_system)) {
        if ($num_system = call_mysql_num_rows($query_system)) {
            while ($data_system = call_mysql_fetch_array($query_system)) {
                $public_key = $data_system['public_key'];
                $secret_key = $data_system['secret_key'];
            }
        }
    }


    if (empty($public_key)) {
        $response = array(
            'success' => false,
            'message' => 'Invalid System Token Access',
            'url' => '',
            'token' => $general_token
        );
        echo json_encode($response);
        exit();
    }

    ## encrypt password
    $password = set_password($password);
    $data_login = [];
    ## select data
    $default_query = "SELECT user_id,ref_id,username,password,system_type,system_role,status,locked FROM login WHERE user_id = '" . escape($db_connect, $s_user_id) . "' AND system_type = '" . escape($db_connect, $system_type) . "' AND system_role = '" . escape($db_connect, $system_role) . "' LIMIT 1";
    if ($query = call_mysql_query($default_query)) {
        if ($num = call_mysql_num_rows($query)) {
            if ($data = call_mysql_fetch_array($query)) {
                $data_login = $data;
            }
        }
        mysqli_free_result($query);
    }

    if (empty($data_login)) {
        $response = array(
            'success' => false,
            'message' => 'System Access Denied, not registered',
            'url' => '',
            'token' => $general_token
        );
        echo json_encode($response);
        exit();
    }

    if ($data_login['status'] != 0) {
        $response = array(
            'success' => false,
            'message' => 'Account has been deactivated!',
            'url' => '',
            'token' => $general_token
        );
        echo json_encode($response);
        exit();
    }

    if ($data_login['locked'] == 1) {
        $response = array(
            'success' => false,
            'message' => 'Account has been locked!',
            'url' => '',
            'token' => $general_token
        );
        echo json_encode($response);
        exit();
    }

    ## check if the password is not equal the password db
    if ($password != $data_login['password']) {
        $response = array(
            'success' => false,
            'message' => 'Invalid Password',
            'url' => '',
            'token' => $general_token
        );
        echo json_encode($response);
        exit();
    }
    $data_user = [];
    $default_query_user = "SELECT general_id,first_name,middle_name,last_name,suffix,birth_date,sex,email,recovery_email,position FROM users WHERE general_id ='" . escape($db_connect, $g_general_id) . "' LIMIT 1";
    if ($query_user = call_mysql_query($default_query_user)) {
        if ($num_user = call_mysql_num_rows($query_user)) {
            if ($data = call_mysql_fetch_array($query_user)) {
                $data_user =  $data;
            }
        }
        mysqli_free_result($query_user);
    }

    if (empty($data_user)) {
        $response = array(
            'success' => false,
            'message' => 'Request error, user not found',
            'url' => '',
            'token' => $general_token
        );
        echo json_encode($response);
        exit();
    }

    ## set system_link access
    $db_system_type = $data_login['system_type'];
    $system_link = (($db_system_type == "LMS" && ($data_login['system_role'] == "2" || $data_login['system_role'] == "3")) || $db_system_type == "E-GURO++") ? SYSTEM_ACCESS[$db_system_type]['link']['second'] : SYSTEM_ACCESS[$db_system_type]['link']['main'];

    ## redirect to admin page if the db_system_type is E-GURO++
    if ($db_system_type == "E-GURO++") {
        $role_id = SYSTEM_ACCESS[$db_system_type]['role'][$data_login['system_role']];
        $session_class->setValue('role_id', $role_id);
        ## set auth session
        $session_class->setValue(SYSTEM_ACCESS[$db_system_type]['auth'], $public_key);

        ## redirect to the access link 
        $response = array(
            'success' => true,
            'message' => '',
            'url' => BASE_URL . "admin/index.php",
            'token' => $general_token
        );
        echo json_encode($response);
        exit();
    }

    ## set [token_id] csrf string [input on array]
    $token_id = $csrf->string($system_type, TIME_STRING, MAX_HASHES_STRING);

    ## if ref_id is 0 send data to create account for other system
    if ($data_login['ref_id'] == 0) {
        $api_url =  SYSTEM_ACCESS[$db_system_type]['link']['create_user'];

        $system_access = array(
            'system_access' => $db_system_type
        );

        $encoded_data = array(
            'general_id' => $data_user['general_id'],
            'f_name' => $data_user['first_name'],
            'm_name' => $data_user['middle_name'],
            'l_name' => $data_user['last_name'],
            'suffix' => $data_user['suffix'],
            'birth_date' => $data_user['birth_date'],
            'sex' => $data_user['sex'],
            'email' => $data_user['email'],
            'recovery_email' => $data_user['recovery_email'],
            'position' => $data_user['position'],
            'user_role' => $data_login['system_role'],
            'username' => $data_login['username'],
            'password' => $data_login['password'],
            'action' => 'create_user'
        );

        try {
            $en = encrypted_data($secret_key, json_encode($encoded_data));
            $response_api = curl_request($api_url, $system_access, $en);
        } catch (Exception $e) {
            $response = array(
                'success' => false,
                'message' => 'Server Error',
                'url' => '',
                'token' => $general_token
            );
            echo json_encode($response);
            exit();
        }

        if (empty($response_api)) {
            $response = array(
                'success' => false,
                'message' => 'Server Error',
                'url' => '',
                'token' => $general_token
            );
            echo json_encode($response);
            exit();
        }

        ## decode the JSON response
        $result_json = json_decode($response_api, true);

        ## check if there's an error in decoding json [if true, return error]
        if (json_last_error() != JSON_ERROR_NONE) {
            //$session_class->setValue('msg_error', 'Server JSON Error!');
            $response = array(
                'success' => false,
                'message' => 'Server JSON Error',
                'url' => $response_api,
                'token' => $general_token
            );
            echo json_encode($response);
            exit();
        }

        if (isset($result_json['error_msg'])) {
            error_log("system_login: " . json_encode($result_json['error_msg']));
            $response = array(
                'success' => false,
                'message' => 'Server Error',
                'url' => '',
                'token' => $general_token
            );
            echo json_encode($response);
            exit();
        }

        ## check if the response_status is equal to 0 [if true, return error]
        if ($result_json['response_status'] === 0) {
            //$session_class->setValue('msg_error', $result_json['msg_response']);
            $response = array(
                'success' => false,
                'message' => $result_json['msg_response'],
                'url' => '',
                'token' => $general_token
            );
            echo json_encode($response);
            exit();
        }

        $data = array();
        if (isset($result_json['curl_response'])) {
            ## use try-catch in decoding the jwt
            try {
                $decoded = decrypted_data($secret_key, $result_json['curl_response']);

                // var_dump($decoded);
                // exit();
                // $decoded = JWT::decode($result_json['curl_response'], new Key($secret_key, JWT_ALG));
            } catch (Exception $e) {
                //$session_class->setValue('msg_error', 'Invalid Request');
                $response = array(
                    'success' => false,
                    'message' => 'Invalid Request',
                    'url' => '',
                    'token' => $general_token
                );
                echo json_encode($response);
                exit();
            }

            // $data = (array) $decoded;
            $data = json_decode($decoded);
        }

        $system_id = isset($data->data->system_id) ? trim($data->data->system_id) : 0;
        $system_role = isset($data->data->user_role) ? trim($data->data->user_role) : '';
        if (empty($system_id)) {
            //$session_class->setValue('msg_error', 'Invalid Request Data');
            $response = array(
                'success' => false,
                'message' => 'Invalid Request Data',
                'url' => '',
                'token' => $general_token
            );

            echo json_encode($response);
            exit();
        }

        ## update the ref_id in login db
        $update_query = call_mysql_query("UPDATE login SET ref_id = '" . escape($db_connect, $system_id) . "' WHERE user_id = '" . escape($db_connect, $s_user_id) . "' AND system_type = '" . escape($db_connect, $db_system_type) . "' AND system_role = '" . escape($db_connect, $system_role) . "'");
        if ($update_query) {
            // $db_ref_id = $system_id;
            $data_login['ref_id'] = $system_id;
            $status = true;
        } else {
            //$session_class->setValue('msg_error', 'Encountered an error, please try again');
            $response = array(
                'success' => false,
                'message' => 'Encountered an error, please try again',
                'url' => '',
                'token' => $general_token
            );
            echo json_encode($response);
            exit();
        }
    }

    ## check if the ref_id is not equal to 0 or status is equal to true [if true, do the process]
    if ($data_login['ref_id'] != 0 || $status == true) {
        ## set data to be encrypt
        $data = $data_login['ref_id'] . "," . $data_login['system_role'] . "," . date("Y-m-d H:i:s", strtotime(DATE_TIME . "+5 minutes")) . "," . SYSTEM_ACCESS[$db_system_type]['auth'] . "," . $token_id . "," . base64_encode($device) . "," . base64_encode($ip);

        ## set link
        $targetUrl = $system_link;
        $targetUrl  .= "?token=" . custom_encrypted_string($public_key, $data) . "";

        $response = array(
            'success' => true,
            'message' => '',
            'url' => $targetUrl,
            'token' => $general_token
        );
        echo json_encode($response);
        exit();
    }
}

header("location: index.php");
exit();

//$session_class->setValue('msg_error', 'Request error, please try again');
$response = array(
    'success' => false,
    'message' => 'Request error, please try again',
    'url' => '',
    'token' => $general_token
);
echo json_encode($response);
exit();
