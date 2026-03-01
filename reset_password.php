<?php
require 'config/config.php';
require CONNECT_PATH;
require GLOBAL_FUNC;
require CL_SESSION_PATH;
require VALIDATOR_PATH;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require DOMAIN_PATH . '/call_func/Exception.php';
require DOMAIN_PATH . '/call_func/PHPMailer.php';
require DOMAIN_PATH . '/call_func/SMTP.php';
require DOMAIN_PATH . '/config/smtp_data.php';

$page_title = "PASSWORD RESET";

$code = isset($_GET['code']) ? trim($_GET['code']) : '';
$title = "";
$message = "";
$reset_id = "";
$user_id = "";
$username = "";
$first_name = "";
$email = "";
$process = false;
$error_encounter = false;

if (empty($code)) {
	header("location: " . BASE_URL);
	exit();
}

$default_query_code = "SELECT reset_id,user_id,email_address,expire_date,user_type FROM reset_code WHERE reset_code='" . escape($db_connect, $code) . "' AND expire_date > '" . DATE_NOW . " " . TIME_NOW . "' AND status ='0' LIMIT 1";
if ($query_code = call_mysql_query($default_query_code)) {
	if ($num_code = call_mysql_num_rows($query_code)) {
		while ($data_code = call_mysql_fetch_array($query_code)) {
			$process = true;
			$reset_id = $data_code['reset_id'];
			$user_id = $data_code['user_id'];
		}
	} else {
		$title = "PASSWORD RESET ERROR";
		$message = "Link have been expired or not found!";
	}
} else {
	$title = "PASSWORD RESET ERROR";
	$message = "Link have been expired or not found!";
}

if ($process) {
	$default_query_user = "SELECT id,first_name,email FROM users WHERE id='" . escape($db_connect, $user_id) . "' LIMIT 1";
	if ($query_user = call_mysql_query($default_query_user)) {
		if ($num_user = call_mysql_num_rows($query_user)) {
			while ($data_user = call_mysql_fetch_array($query_user)) {
				$process = true;
				$first_name = $data_user['first_name'];
				$email = $data_user['email'];
			}
		} else {
			$process = false;
			$title = "PASSWORD RESET ERROR";
			$message = "User not exists!";
		}
	}

	if ($process) {
		$default_query_login = "SELECT username FROM login WHERE user_id='" . escape($db_connect, $user_id) . "' LIMIT 1";
		if ($query_login = call_mysql_query($default_query_login)) {
			if ($num_login = call_mysql_num_rows($query_login)) {
				while ($data_login = call_mysql_fetch_array($query_login)) {
					$process = true;
					$username = $data_login['username'];
				}
			} else {
				$process = false;
				$title = "PASSWORD RESET ERROR";
				$message = "User not exists!";
			}
		}
	}
}

if ($process) {
	if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
		$title = "PASSWORD RESET ERROR";
		$message = "Invalid Error Provided!";
	} else {
		$text_password = password_generate();
		$new_password = set_password($text_password);

		try {
			## begin a transaction
			$db_connect->begin_transaction();

			## update info
			$sql1 = "UPDATE reset_code SET status = '1' WHERE reset_id = '" . escape($db_connect, $reset_id) . "'";
			call_mysql_query($sql1);

			$sql2 = "UPDATE login SET password = '" . escape($db_connect, $new_password) . "', locked = '0' WHERE user_id = '" . escape($db_connect, $user_id) . "'";
			call_mysql_query($sql2);

			$password_history = "INSERT INTO password_history (`user_id`,`password`) VALUES ('" . escape($db_connect, $user_id) . "','" . escape($db_connect, $new_password) . "')";
			if (call_mysql_query($password_history)) {
			}

			$fingerprint = $session_class->getValue('fingerprint');
			$session_class->setValue('user_id', $user_id);
			$session_class->setValue('browser_fingerprint', $fingerprint);
			$session_class->setValue('agent_browser', 'NONE');

			$log = json_encode(array('RESET_ID' => $reset_id, 'USER_ID' => $user_id, 'EMAIL' => $email, 'DATE_TIME' => DATE_NOW . ' ' . TIME_NOW));
			activity_log_new("SUCCESS - RESET PASSWORD [EMAIL - " . $email . "] - Details::" . $log);

			$session_class->dropValue('user_id');
			$session_class->dropValue('browser_fingerprint');
			$session_class->dropValue('agent_browser');

			$website_url = BASE_URL;
			$emailTo = $email;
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
			$mail->addAddress($email);
			$mail->Subject = 'Password Reset';

			$msg_raw = "";
			$msg_raw = "<!DOCTYPE html><html lang='en'><head><title>" . SYSTEM_NAME . "</title></head><body>";
			include_once DOMAIN_PATH . '/reset_body.php';
			$msg_raw .= "</body></html>";

			$mail->msgHTML($msg_raw);

			if ($mail->send()) {
				## commit the transaction if email sent successfully
				$db_connect->commit();

				$title = "PASSWORD RESET SUCCESSFULLY";
				$message = "Your new password has been sent to your email address " . $email;
			} else {
				## rollback the transaction if email sending failed
				$db_connect->rollback();

				$title = "PASSWORD RESET ERROR";
				$message = "Internal Error - Unable to send Email!";
			}
		} catch (Exception $e) {
			$title = "PASSWORD RESET ERROR";
			$message = "Unable to reset Password - Internal Error!";
		} finally {
			## close the database connection
			$db_connect->close();
		}
	}
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
	<?php
	include DOMAIN_PATH . "/global/meta_data.php";
	include DOMAIN_PATH . "/global/include_top.php";
	?>
	<style>
		#password {
			-webkit-text-security: disc;
			text-security: disc;
			-moz-text-security: disc;
		}

		.password_show {
			-webkit-text-security: none !important;
			text-security: none !important;
			-moz-text-security: none !important;
		}
	</style>
</head>

<body data-layout="detached">
	<div class="container-fluid active">
		<div class="wrapper in">

			<div class="content-page">
				<div class="content">
					<div class="row pt-5 justify-content-center">
						<div class="col-xs-12 col-sm-6 col-lg-6">
							<div class="card c-shadow">
								<div class="card-body p-reset-card text-center" style="padding: 24px;">
									<h3 id="log_title" class="fw-bold mb-3"><?php echo $title; ?></h3>
									<div class="col-lg-12 fs-5"><?php echo $message; ?></div>
								</div>
							</div>
						</div>
					</div>

				</div>
			</div>

		</div>
	</div>


</body>
<?php include DOMAIN_PATH . "/global/include_bottom.php"; ?>

</html>