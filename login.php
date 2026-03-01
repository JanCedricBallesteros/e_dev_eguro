<?php
require 'config/config.php';
require GLOBAL_FUNC;
require CL_SESSION_PATH;
require CONNECT_PATH;
require API_PATH;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


$csrf = new CSRF($session_class);
$token_1 = $csrf->validate('token_login_form', $_POST['token_login_form']);
if ($token_1) {
} else {
    $error = true;
    $session_class->setValue('msg_error', "Invalid Auth-Token");
    header('Location: ' . BASE_URL . 'index.php');
    exit();
}

if (isset($_POST['user_login'])) {
    if (isset($_POST['username']) and isset($_POST['password']) and $_POST['user_login'] == 'login') {

        $username = isset($_POST['username']) ? trim($_POST['username']) : '';
        $password = isset($_POST['password']) ? trim($_POST['password']) : '';
        $agent = isset($_POST['agents']) ? json_decode($_POST['agents'], true) : array();

        $username = escape($db_connect, $username);
        $password = escape($db_connect, $password);

        if (!empty($username) && !empty($password)) {

            $password = set_password($password);
            $row = array();
            $status = array();
            // $role_status = array();
            // $roles = array();

            $default_query = "SELECT user_id,username,password,status,locked,system_type,system_role,tbl_user.general_id,tbl_user.first_name,tbl_user.middle_name,tbl_user.last_name,tbl_user.suffix,tbl_user.birth_date,tbl_user.sex,tbl_user.email,tbl_user.recovery_email,tbl_user.img,tbl_user.position,tbl_user.online FROM login as tbl_login LEFT JOIN (SELECT id,general_id,first_name,middle_name,last_name,suffix,birth_date,sex,email,recovery_email,img,position,online FROM users) as tbl_user ON tbl_login.user_id = tbl_user.id WHERE username = '" . escape($db_connect, $username) . "'";
            if ($query = call_mysql_query($default_query)) {
                if ($num = call_mysql_num_rows($query)) {
                    while ($data = call_mysql_fetch_array($query)) {
                        $row = $data;
                        $status[] = $data['status'];
                        // $role_status[] = ["system_type" => $data['system_type'], "system_role" => $data['system_role'], "status" => $data['status']];
                    }
                } else {
                    $session_class->setValue('msg_error', 'Please check your username.');
                    header("location: " . BASE_URL . "index.php");
                    exit();
                }
            }

            ## check if 0 is not in array status [all system account are deactivated] [if true, return error] 
            if (!in_array('0', $status)) {
                $session_class->setValue('msg_error', 'Account "' . var_html($username) . '" has been deactivated. Kindly contact the system administrator for more information.');
                header("location: " . BASE_URL . "index.php");
                exit();
            }

            $session_class->incValue('browser_attempt_login', 1);
            $error_login = false;

            ## check if the locked is equal to 1 [locked] [if true, return error]
            if ($row['locked'] == 1) {
                $session_class->setValue('msg_error', 'Account "' . var_html($username) . '" has been locked. Kindly reset password or contact the system administrator.');
                header("location: " . BASE_URL . "index.php");
                exit();
            }

            $row['img']  = empty(trim($row['img'])) ? "" :  trim($row['img']);

            $login_attempt = 0;

            ## check if the password[db] is not equal to password[input] [if true, increment login_attempt]
            if ($row['password'] != $password) {
                $session_class->setValue('last_user', sha1($username));
                $session_class->incValue("login_attempt_" . sha1($username), 1);
                $error_login = true;
                $session_class->setValue('msg_error', 'Please check your username and password.');
                $login_attempt =  $session_class->getValue('login_attempt_' . sha1($username));
            }

            ## check if the login_attempt is not empty and greater than equal to 3 [if true, locked the account and return error]
            if (!empty($login_attempt) and $login_attempt >= 3) {
                $session_class->setValue('msg_error', 'Account "' . var_html($username) . '" has been locked.  Kindly reset password or contact the system administrator.');
                $locked_query = "UPDATE login SET locked = '1' WHERE user_id = '" . escape($db_connect, $row['user_id']) . "'";
                if (mysqli_query($db_connect, $locked_query)) {
                }
                header("location: " . BASE_URL . "index.php");
                exit();
            }

            ## check if the error_login is not false [if true, do the process]
            if (!$error_login) { ## admin

                ## set data value
                $first_name = $row['first_name'] != null || $row['first_name'] != ''  ? $row['first_name'] : '';
                $middle_name = $row['middle_name'] != null || $row['middle_name'] != '' ? $row['middle_name'] : '';
                $last_name = $row['last_name'] != null || $row['last_name'] != '' ? $row['last_name'] : '';
                $suffix = $row['suffix'] != null || $row['suffix'] != '' ? $row['suffix'] : '';
                $fullname = $first_name  . " " . ($middle_name != '' ? substr($middle_name, 0, 1) . '. ' : '') . $last_name . " " . $suffix;
                $shortname = substr($first_name, 0, 1) . '.' . ' ' . ($middle_name != '' || $middle_name != null ? substr($middle_name, 0, 1) . '.' : '') . ' ' . $last_name . ' ' . $suffix;
                $position = $row['position'] != null ? $row['position'] : '';

                $session_class->setValue('login', 'success');
                $session_class->setValue('general_id', $row['general_id']);
                $session_class->setValue('user_id', $row['user_id']);
                $session_class->setValue('role_id', $row['user_id']);
                $session_class->setValue('photo', $row['img']);
                $session_class->setValue('fullname', $fullname);
                $session_class->setValue('shortname', $shortname);
                $session_class->setValue('position', $position);
                $fingerprint = $session_class->getValue('fingerprint');
                $session_class->setValue('browser_fingerprint', $fingerprint);
                $session_class->dropValue('browser_attempt_login');
                user_log("LOGIN", $agent);

                header("location: " . BASE_URL . "app/index.php"); ## location to page
                exit();
            }
        } else {
            $session_class->setValue('msg_error', 'Username and Password cannot be empty.');
            header("location: " . BASE_URL . "index.php");
            exit();
        }

        header("location: " . BASE_URL . "index.php");
        exit();
    } elseif (isset($_POST['username']) and $_POST['user_login'] == 'reset_login') {
        $agent = isset($_POST['agents']) ? json_decode($_POST['agents']) : array();
        $emailto = isset($_POST['username']) ? trim($_POST['username']) : '';
        $first_name = "";
        $user_id = "";
        $role_id = "";
        $error = false;
        $reset_password = "?reset=true";

        if (empty($emailto)) {
            $session_class->setValue('msg_error', 'Email Address cannot be empty');
            header("location: " . BASE_URL . "index.php" . $reset_password);
            exit();
        }

        if (!filter_var($emailto, FILTER_VALIDATE_EMAIL)) {
            $session_class->setValue('msg_error', 'Please provide valid email address');
            header("location: " . BASE_URL . "index.php" . $reset_password);
            exit();
        }

        $default_query = "SELECT id,first_name,email,recovery_email FROM users WHERE (recovery_email ='" . escape($db_connect, $emailto) . "' OR (recovery_email IS NULL OR recovery_email = '') AND email = '" . escape($db_connect, $emailto) . "')";
        if ($query = call_mysql_query($default_query)) {
            if ($num = call_mysql_num_rows($query)) {
                while ($data = call_mysql_fetch_array($query)) {
                    $first_name = $data['first_name'];
                    $user_id = $data['id'];
                    $user_type = 1;
                }
            } else {
                $session_class->setValue('msg_error', 'Invalid email address');
                header("location: " . BASE_URL . "index.php" . $reset_password);
                exit();
            }
        }

        require_once DOMAIN_PATH . '/call_func/Exception.php';
        require_once DOMAIN_PATH . '/call_func/PHPMailer.php';
        require_once DOMAIN_PATH . '/call_func/SMTP.php';
        require_once DOMAIN_PATH . '/config/smtp_data.php';

        try {
            ## begin a transaction
            $db_connect->begin_transaction();

            $code = bin2hex(openssl_random_pseudo_bytes(12 / 2));
            $exp_date = date("Y-m-d H:i:s", strtotime('+4 hours', strtotime(DATE_NOW . " " . TIME_NOW)));

            ## insert info
            $sql1 = "INSERT INTO reset_code (reset_code,user_id,email_address,created,expire_date,status,user_type) VALUES ('" . escape($db_connect, $code) . "','" . escape($db_connect, $user_id) . "','" . escape($db_connect, $emailto) . "','" . escape($db_connect, DATE_NOW) . " " . escape($db_connect, TIME_NOW) . "','" . escape($db_connect, $exp_date) . "','0','" . escape($db_connect, $user_type) . "')";
            call_mysql_query($sql1);
            $reset_id = mysqli_insert_id($db_connect);

            $fingerprint = $session_class->getValue('fingerprint');
            $session_class->setValue('agent_browser', $agent);
            $session_class->setValue('browser_fingerprint', $fingerprint);
            $session_class->setValue('user_id', $user_id);

            $log = json_encode(array('RESET_ID' => $reset_id, 'RESET_CODE' => $code, 'USER_ID' => $user_id, 'EMAIL' => $emailto, 'DATE_TIME' => DATE_NOW . ' ' . TIME_NOW, 'EXP_TIME' => $exp_date));
            activity_log_new("REQUEST - RESET CODE [EMAIL - " . $emailto . "] - Details::" . $log);

            $session_class->dropValue('user_id');
            $session_class->dropValue('browser_fingerprint');
            $session_class->dropValue('agent_browser');

            $website_url = BASE_URL;
            $link_reset = BASE_URL . "reset_password.php?code=" . $code;
            $emailTo = $emailto;

            $mail = new PHPMailer;
            $mail->isSMTP();
            $mail->isHTML(true);
            $mail->SMTPDebug = SMTP_DEBUG;
            $mail->Host = SMTP_HOST;
            $mail->Port = SMTP_PORT;
            $mail->SMTPSecure = SMTP_SECURE;
            $mail->SMTPAuth   = true;                                   // Enable SMTP authentication
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;         // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
            $mail->SMTPAutoTLS = false;
            $mail->SMTPOptions = array(
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                )
            );


            $mail->Username = SMTP_USER;
            $mail->Password = SMTP_PASS;
            $mail->setFrom(SMTP_FROMEMAIL, SMTP_FROMNAME);
            $mail->addReplyTo(SMTP_REPLYTO, SMTP_REPLYNAME);
            $mail->addAddress($emailTo);
            $mail->Subject = 'Password Reset Request';

            $msg_raw = "<!DOCTYPE html><html lang='en'><head><title>" . SYSTEM_NAME . "</title></head><body>";
            include_once DOMAIN_PATH . '/password_reset_body.php';
            $msg_raw .= "</body></html>";

            $mail->msgHTML($msg_raw);

            if ($mail->send()) {
                ## commit the transaction if email sent successfully
                $db_connect->commit();

                $session_class->setValue('msg_success', 'An Email has been sent to your Recovery Email Account. Please follow the instructions to proceed with the reset process.');
                header("location: " . BASE_URL . "index.php" . $reset_password);
                exit();
            } else {
                ## rollback the transaction if email sending failed
                $db_connect->rollback();

                $session_class->setValue('msg_error', 'Sending Email Failed, please try again');
                header("location: " . BASE_URL . "index.php" . $reset_password);
                exit();
            }
        } catch (Exception $e) {
            $session_class->setValue('msg_error', 'Request Error, please try again');
            header("location: " . BASE_URL . "index.php" . $reset_password);
            exit();
        } finally {
            ## close the database connection
            $db_connect->close();
        }

        $session_class->setValue('msg_error', 'Request Error');
        header("location: " . BASE_URL . "index.php" . $reset_password);
        exit();
    }

    $session_class->setValue('msg_error', 'Request Error');
    header("location: " . BASE_URL . "index.php");
    exit();
}
