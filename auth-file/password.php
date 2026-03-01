<?php
include '../config/config.php';
include GLOBAL_FUNC;
include CONNECT_PATH;
include API_PATH;
include JWT_PATH;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;


if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $file_data = file_get_contents("php://input", true);
    $curl_data = json_decode($file_data);
    $system_access = $curl_data->system_access;
    $system_key = system_key($system_access);

    if (empty($system_key)) {
        echo json_encode([
            'response_status' => 0,
            'error' => 'Invalid System Access',
        ]);
        exit();
    }

    $secret_key = $system_key['secret_key'];
    $data = decode_bearer($secret_key);

    if (empty($data)) {
        echo json_encode([
            'response_status' => 0
        ]);
        exit();
    }



    if (isset($data->action) && $data->action == 'get_password') {

        $username = isset($data->username) ? trim($data->username) : '';
        $password = isset($data->password) ? trim($data->password) : '';

        if (empty($username)) {
            echo json_encode([
                'response_status' => 0,
                'error' => 'Username Empty',
            ]);
            exit();
        }

        if ($default_query = call_mysql_query("SELECT l.username,l.password,u.online,l.status FROM login AS l LEFT JOIN (SELECT id,online FROM users) AS u ON l.user_id = u.id  WHERE l.username = '" . escape($db_connect, $username) . "' AND l.system_type = '" . escape($db_connect, $system_access) . "'")) {
            if ($num_row = call_mysql_num_rows($default_query)) {
                if ($row = call_mysql_fetch_array($default_query)) {
                    $db_password = $row['password'];
                    if ($row['status'] != '0') {
                        echo json_encode([
                            'response_status' => 0,
                            'error' => 'Account Deactivated',
                        ]);
                        exit();
                    }

                    $password = set_password($password);
                    if ($password == $db_password) {
                    } else {
                        echo json_encode([
                            'response_status' => 0,
                            'error' => 'Incorrect Password',
                        ]);
                        exit();
                    }

                    $payload = [
                        'status' => 1,
                        'response' => 1,
                        'data' => [
                            'db_password' => $db_password,
                            'password' => $password,
                        ],
                    ];

                    $en = encrypted_data($secret_key, json_encode($payload));
                    // $jwt_encode = JWT::encode($payload, $secret_key, JWT_ALG);
                    echo json_encode([
                        'response_status' => 1,
                        'error' => '',
                        'curl_response' => $en
                    ]);

                    exit();
                }
            }
        }

        echo json_encode([
            'response_status' => 0,
            'error' => 'API DB Error',
        ]);

        exit();
    }
}


echo json_encode([
    'response_status' => 0
]);
