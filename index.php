<?php
require 'config/config.php';
require GLOBAL_FUNC;
require CL_SESSION_PATH;
require CONNECT_PATH;
require VALIDATOR_PATH; // library for form validato

$page_title = "ADMIN LOGIN";
$page_id = "";
$error_encounter = false;


$csrf = new CSRF($session_class);

$g_user_role = $session_class->getValue('role_id');
if (isset($g_user_role) or !empty($g_user_role)) {
	header("Location: " . BASE_URL . "app/index.php");
	exit();
}

$g_user_role = $session_class->getValue('role_id');
if ($g_user_role == NULL) {
	$g_user_role = [""];
}

$last_user = $session_class->getValue('last_user');
$login_attempt = 0;
if (!empty($last_user)) {
	$login_attempt = $session_class->getValue('login_attempt_' . $last_user);
}
?>
<!DOCTYPE html>
<html lang="en" class="h-100">

<head>
	<?php
	include DOMAIN_PATH . "/global/meta_data.php";
	include DOMAIN_PATH . "/global/include_top.php";
	?>

	<style>
		#password {
			-webkit-text-security: disc;
			/* text-security: disc; */
			-moz-text-security: disc;
		}

		.password_show {
			-webkit-text-security: none !important;
			/* text-security: none !important; */
			-moz-text-security: none !important;
		}

		/* body {
			background-image: linear-gradient(to top, rgba(0, 16, 77, 1), rgba(0, 16, 77, 0.6), rgba(0, 16, 77, 0.3), rgba(255, 255, 255, 1)) !important;
		} */
	</style>
</head>

<body data-layout="detached" class="body-custom">

	<header>
		<div class="container text-center px-3 pt-4 pt-md-5 pb-4">
			<img src="<?php echo EGURO_DISPLAY_LOGO; ?>" alt="Image" class="d-inline-block d-md-none logo-img">
			<img src="<?php echo EGURO_LOGO; ?>" alt="Image" class="d-none d-md-inline-block logo-img">
		</div>
	</header>

	<main>
		<div class="px-3 mx-auto login-form">
			<div class="content-card">
				<h2 class="content-card__heading text-center text-black mb-4" id="log_title">Sign In</h2>
				<?php
				$msg_success = $session_class->getValue('msg_success');
				if (isset($msg_success) and $msg_success != "") {
					echo msg_alert('msg_success', $msg_success);
					$session_class->dropValue('msg_success');
				}

				$msg_error = $session_class->getValue('msg_error');
				if (isset($msg_error) and $msg_error != "") {
					echo msg_alert('msg_error', $msg_error);
					$session_class->dropValue('msg_error');
				}
				?>

				<form name="login_form" id="login_form" action="<?php echo BASE_URL; ?>login.php" method="POST">
					<!-- Username -->
					<div class="input-group mb-3 shadow" style="border-radius: 25px; overflow: hidden;">
						<span class="input-group-text border-0 py-3" style="background:rgba(255, 255, 255, 0.7);">
							<i class="bi bi-person-circle fs-8"></i>
						</span>
						<input type="text" class="form-control border-0 py-3" style="background:rgba(255, 255, 255, 0.7);" name="username" id="username" placeholder="Username" required>
					</div>

					<!-- Password -->
					<div class="form-input-group mb-3" id="password_div">
						<div class="input-group shadow" style="border-radius: 25px; overflow: hidden;">
							<span class="input-group-text border-0 py-3" style="background:rgba(255, 255, 255, 0.7);">
								<i class="bi bi-lock-fill fs-8"></i>
							</span>
							<input type="password" class="form-control border-0 py-3" style="background:rgba(255, 255, 255, 0.7);" name="password" id="password" placeholder="Password" required>
						</div>
						<span class="text-small attempt-indicator text-black">Login attempts: <?php echo $login_attempt; ?></span>
					</div>


					<div class="form-input-group">
						<button type="submit" id="btn_submit" style="border-radius: 20px;" name="user_login" value="login" class="btn btn-primary w-100 c-button shadow py-2">Login</button>
					</div>
					<div class="text-link">
						<div id="forgotlogin" class="text-center" style="display: block;">
							<a href="#" id="forgot_action" class="text-black">Forgot Password?</a>
						</div>
						<div id="backlogin" style="display: none;">
							<a href="#" id="back_login" class="d-inline-flex align-items-center gap-1">
								<span class="leading-icon text-black"><i class="bi bi-arrow-left-short"></i></span>
								<span class="text-black">Back to login</span>
							</a>
						</div>
					</div>
					<?php echo $csrf->input('token_login_form', 'token_login_form', 3600, 1); ?>
				</form>
			</div>
		</div>
	</main>
	<!-- background-color:rgba(0, 16, 77,0.95)!important; -->
	<footer id="footer" class="sticky-footer mt-auto footer base-footer w-100" style="position: absolute; bottom: 0;background-color:rgba(0, 16, 77,0.95)!important">
		<div class="copyright">
			<p class="mb-0 text-white font-size-s">Copyright &copy; <?php echo YEAR_CREATED; ?>. City College of Calamba. All Rights Reserved.</p>
		</div>
	</footer>
</body>

<?php include DOMAIN_PATH . "/global/include_bottom.php"; ?>

<script>
	(function() {
		var global_action = "";
		const back_login = document.getElementById('back_login');
		const div_backlogin = document.getElementById('backlogin');
		const btn_forgot = document.getElementById('forgot_action');
		const div_forgot = document.getElementById('password_div');
		const div_forgotlogin = document.getElementById('forgotlogin');
		const btn_submit = document.getElementById('btn_submit');
		const log_title = document.getElementById('log_title');
		const username = document.getElementById('username');
		const password = document.getElementById('password');
		inputObserver = new MutationObserver(function(mutations) {
			mutations.forEach(function(mutation) {
				if (mutation.attributeName === "type") {
					if (password.value != "X" && password.value != "") {
						var message = '<span class="notice">Password Asterisk are protected! Refresh the page to get the field back</span>';
						password.parentNode.innerHTML = message;
					}
				}
			});
		});
		inputObserver.observe(password, {
			attributes: true
		});

		if (btn_forgot && div_backlogin && back_login && div_forgot && btn_submit && username) {
			addListener(btn_forgot, 'click', function() {
				global_action = 'reset_login';
				div_forgotlogin.style.display = "none";
				div_forgot.style.display = "none";
				btn_submit.value = global_action;
				btn_submit.innerHTML = "Reset";
				set_attribute('placeholder', username, 'Email Address');
				set_attribute('type', username, 'email');
				div_backlogin.style.display = "block";
				password.value = "X";
				set_attribute('type', password, 'text');
				log_title.innerHTML = "Forgot Password?";

				if (document.getElementById("alert-message")) document.getElementById("alert-message").remove();
			});

			addListener(back_login, 'click', function() {
				global_action = 'login';
				div_forgotlogin.style.display = "block";
				div_forgot.style.display = "block";
				btn_submit.value = global_action;
				btn_submit.innerHTML = "Login";
				set_attribute('placeholder', username, 'Username');
				set_attribute('type', password, 'password');
				password.value = "";
				div_backlogin.style.display = "none";
				set_attribute('type', username, 'text');
				log_title.innerHTML = "Sign In";

				if (document.getElementById("alert-message")) document.getElementById("alert-message").remove();

				/**  remove the GET link **/
				var url = window.location.href;
				var cleanUrl = url.split("?")[0];
				window.location.replace(cleanUrl);
			});
		}

		$("#login_form").submit(function(eventObj) {
			var json = {};

			json['device'] = platform.name;
			json['version'] = platform.version;
			json['layout'] = platform.layout;
			json['os'] = platform.os;
			json['description'] = platform.description;

			$("<input />").attr("type", "hidden")
				.attr("name", "agents")
				.attr("value", JSON.stringify(json))
				.appendTo("#login_form");
			return true;
		});

		<?php
		if (isset($_GET['reset'])) {
			echo 'if(document.getElementById("forgot_action")){
					global_action = "reset_login";
					div_forgotlogin.style.display = "none";
					div_forgot.style.display = "none";
					btn_submit.value = global_action;
					btn_submit.innerHTML = "Reset";
					set_attribute("placeholder", username, "Email Address");
					set_attribute("type", username, "email");
					div_backlogin.style.display = "block";
					password.value = "X";
					set_attribute("type", password, "text");
					log_title.innerHTML = "Forgot password?";
				};';
		}
		?>
	})();
</script>

</html>