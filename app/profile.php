<?php
defined('DOMAIN_PATH') || define('DOMAIN_PATH', dirname(__DIR__, 1));
require DOMAIN_PATH . '/config/config.php';
require GLOBAL_FUNC;
require CL_SESSION_PATH;
require CONNECT_PATH;
require ISLOGIN;

$db_general_id = "";
$db_full_name = "";
$db_birth_date = "";
$db_sex = "";
$db_email = "";
$db_recovery_email = "";
$db_position = "";
$db_username = "";
$db_password = "";

$users_sql = "SELECT general_id,first_name,middle_name,last_name,suffix,birth_date,sex,email,recovery_email,position FROM users WHERE general_id = '" . $g_general_id . "' LIMIT 1";
if ($users_query = mysqli_query($db_connect, $users_sql)) {
    if ($users_num_row = mysqli_num_rows($users_query)) {
        while ($users_data = call_mysql_fetch_array($users_query)) {
            $users_data = array_html($users_data);
            $db_general_id = $users_data['general_id'];
            $db_full_name = $users_data['first_name'] . " " . ($users_data['middle_name'] != '' ? $users_data['middle_name'] . ' ' : '') . $users_data['last_name'] . " " . $users_data['suffix'];
            $db_birth_date = date('M j, Y', strtotime($users_data['birth_date']));
            $db_sex = $users_data['sex'];
            $db_email = $users_data['email'];
            $db_recovery_email = $users_data['recovery_email'];
            $db_position = $users_data['position'];
        }
    }
    mysqli_free_result($users_query);
}

$login_sql = "SELECT username,password FROM login WHERE user_id = '" . $s_user_id . "' LIMIT 1";
if ($login_query = mysqli_query($db_connect, $login_sql)) {
    if ($login_num_row = mysqli_num_rows($login_query)) {
        while ($login_data = call_mysql_fetch_array($login_query)) {
            $login_data = array_html($login_data);
            $db_username = $login_data['username'];
            $db_password = $login_data['password'];
        }
    }
    mysqli_free_result($login_query);
}

?>
<!DOCTYPE html>
<html lang="<?php echo LANG; ?>" class="h-100vh">

<head>
    <?php
    include DOMAIN_PATH . "/global/meta_data.php";
    include DOMAIN_PATH . "/global/include_top.php";
    ?>
</head>

<body class="bg-light d-flex flex-column h-100vh">
    <?php
    include DOMAIN_PATH . "/global/top_bar.php";
    ?>
    <main class="mt-4">
        <div class="container-xl pagetitle">
            <h1>MY PROFILE</h1>
        </div>
        <section class="container-xl section">

            <div class="row">
                <div class="col-xl-4">
                    <div class="card">
                        <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">
                            <img src="<?php echo IMG_PATH . $g_photo; ?>" style="width:100px; aspect-ratio: 1 / 1; object-fit: cover;" alt="Profile" class="rounded-circle">
                            <br>
                            <h4><?php echo $db_full_name; ?></h4>
                            <h6><?php echo $db_position; ?></h6>
                        </div>
                    </div>
                </div>
                <div class="col-xl-8">
                    <div class="card">
                        <div class="card-body pt-3">
                            <ul class="nav nav-tabs nav-tabs-bordered">
                                <li class="nav-item"> <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#profile-edit">Profile</button></li>
                                <li class="nav-item"> <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-change-password">Change Password</button></li>
                            </ul>
                            <div class="tab-content pt-2">
                                <div class="tab-pane fade show active profile-edit" id="profile-edit">
                                    <br>
                                    <form>
                                        <div class="row mb-3">
                                            <label for="general_id" class="col-md-4 col-lg-3 col-form-label">General ID</label>
                                            <div class="col-md-8 col-lg-9">
                                                <input name="general_id" type="text" class="form-control bg-light" value="<?php echo $db_general_id; ?>" disabled>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <label for="full_name" class="col-md-4 col-lg-3 col-form-label">Full Name</label>
                                            <div class="col-md-8 col-lg-9">
                                                <input name="full_name" type="text" class="form-control bg-light" id="full_name" value="<?php echo $db_full_name; ?>" disabled>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <label for="birth_date" class="col-md-4 col-lg-3 col-form-label">Birth Date</label>
                                            <div class="col-md-8 col-lg-9">
                                                <input name="birth_date" type="text" class="form-control bg-light" id="birth_date" value="<?php echo $db_birth_date; ?>" disabled>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <label for="sex" class="col-md-4 col-lg-3 col-form-label">Sex</label>
                                            <div class="col-md-8 col-lg-9">
                                                <input name="sex" type="text" class="form-control bg-light" id="sex" value="<?php echo $db_sex; ?>" disabled>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <label for="position" class="col-md-4 col-lg-3 col-form-label">Position</label>
                                            <div class="col-md-8 col-lg-9">
                                                <input name="position" type="text" class="form-control bg-light" id="position" value="<?php echo $db_position; ?>" disabled>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <label for="user" class="col-md-4 col-lg-3 col-form-label">Username</label>
                                            <div class="col-md-8 col-lg-9">
                                                <input name="user" type="text" class="form-control bg-light" id="user" value="<?php echo $db_username; ?>" disabled>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <label for="email" class="col-md-4 col-lg-3 col-form-label">Email Address</label>
                                            <div class="col-md-8 col-lg-9">
                                                <input name="email" type="text" class="form-control bg-light" id="email" value="<?php echo $db_email; ?>" disabled>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <label for="recoveryemail" class="col-md-4 col-lg-3 col-form-label">Recovery Email Address</label>
                                            <div class="col-md-8 col-lg-9">
                                                <input name="recoveryemail" type="text" class="form-control bg-light" id="recoveryemail" value="<?php echo $db_recovery_email; ?>" disabled>
                                            </div>
                                        </div>
                                        <div class="text-center">
                                            <button type="button" class="btn btn-blue float-end" style="text-align:right" id="user_profile">Update Profile</button>
                                        </div>
                                    </form>
                                </div>
                                <div class="tab-pane fade pt-3" id="profile-change-password">
                                    <form class="needs-validation" novalidate id="change_pass">
                                        <div class="bd-callout bd-callout-primary">
                                            <small id="passwordHelpBlock"><i class="bi bi-info-circle-fill"></i>&ensp;Your password must be at least 8 characters long and must include special characters (!@#$%&*_?), numbers, and both lowercase and uppercase letters only.
                                            </small>
                                        </div>
                                        <div class="row">
                                            <h5 class="mb-3">
                                                <span id="err_msg_password" class="badge bg-danger text-white rounded-1 p-2 mt-1 text-sm-start mx-2 text-wrap"></span>
                                            </h5>
                                            <input type="hidden" name="general_id" value="<?php echo $g_general_id; ?>">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="currentPassword" class="col-md-4 col-lg-3 col-form-label">Current Password <span class="required-field"></span></label>
                                                    <input type="password" id="old_password" name="old_password" class="form-control" required>
                                                    <span id="err_old_password" class="badge bg-danger text-white rounded-1 p-1 mt-1 text-sm-start text-wrap"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="new_password" class="col-form-label" style="margin-top: 10px;">New Password <span class="required-field"></span></label>
                                                    <input type="password" class="form-control" id="validationPassword" name="new_password" value="" required>
                                                    <div class="progress" style="height: 5px; margin-top: 10px">
                                                        <div id="progressbar" class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 10%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">
                                                        </div>
                                                    </div>
                                                    <div id="feedbackin" class="valid-feedback">
                                                        Strong Password!
                                                    </div>
                                                    <div id="feedbackirn" class="invalid-feedback">
                                                        Atleast 8 characters,
                                                        Number, special character
                                                        Capital Letter and Small letters
                                                    </div>
                                                    <div class="invalid-feedback" id="confirm_feedback">Password Not Match</div>
                                                    <span id="err_new_password" class="badge bg-danger text-white rounded-1 p-1 mt-1 text-sm-start text-wrap"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="confirm_password" class="form-label col-form-label" style="margin-bottom: 0;">Confirm New Password <span class="required-field"></span></label>
                                                    <input type="password" name="confirm_password" class="form-control" id="confirm_password" required>
                                                    <span id="err_confirm_password" class="badge bg-danger text-white rounded-1 p-1 mt-1 text-sm-start text-wrap"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-check" style="margin-top: 15px;">
                                                    <input class="form-check-input show_password" type="checkbox" value="" id="flexCheckDefault">
                                                    <label class="form-check-label" for="flexCheckDefault">
                                                        Show Password
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-12" style="margin-top: 20px;">
                                                <button type="submit" class="btn btn-blue w-100 update" name="change_password" value="changePassword">Change Password</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="profile_modal" aria-hidden="true" role="dialog" data-bs-backdrop="static" aria-labelledby="profileModalToggleLabel">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-header color-accent-blue-bg text-white">
                            <h5 class="modal-title" id="profileModalToggleLabel"><i class="bi bi-pencil-square"></i> Update Profile</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form type="post" id="userupdate">
                            <div class="modal-body">
                                <h5 class="mb-3">
                                    <span id="err_msg" class="badge bg-danger text-white rounded-1 p-2 mt-1 text-sm-start mx-2 text-wrap"></span>
                                </h5>
                                <input type="hidden" id="general_id" name="general_id" value="<?php echo $g_general_id; ?>">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="username" class="form-label"><b>Username</b></label>
                                        <input type="text" name="username" id="username" value="<?php echo $db_username; ?>" class="form-control" required>
                                        <span id="err_username" class="badge bg-danger text-white rounded-1 p-1 mt-1 text-sm-start text-wrap"></span>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="recovery_email" class="form-label"><b>Recovery Email Address</b></label>
                                        <input type="email" name="recovery_email" id="recovery_email" value="<?php echo $db_recovery_email; ?>" class="form-control" required>
                                        <span id="err_recovery_email" class="badge bg-danger text-white rounded-1 p-1 mt-1 text-sm-start text-wrap"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                <a type="button" class="btn btn-blue" id="update_user" name="update_user" value="update_user">Update Information</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
        </section>

    </main><!-- End #main -->

    <?php
    include DOMAIN_PATH . "/global/footer.php";
    include DOMAIN_PATH . "/global/include_bottom.php";
    ?>
</body>
<script>
    (function() {
        window.addEventListener('load', function() {
            // Fetch all the forms we want to apply custom Bootstrap validation styles to
            var forms = document.getElementsByClassName('needs-validation');

            // Loop over them and prevent submission
            var validation = Array.prototype.filter.call(forms, function(form) {
                // making sure password enters the right characters
                form.validationPassword.addEventListener('keypress', function(event) {
                    var checkx = true;
                    var chr = String.fromCharCode(event.which);
                    var matchedCase = new Array();
                    matchedCase.push("[!@#$%&*_?]"); // Special Character
                    matchedCase.push("[A-Z]"); // Uppercase Alpabates
                    matchedCase.push("[0-9]"); // Numbers
                    matchedCase.push("[a-z]");

                    for (var i = 0; i < matchedCase.length; i++) {
                        if (new RegExp(matchedCase[i]).test(chr)) {
                            checkx = false;
                        }
                    }

                    // if (form.validationPassword.value.length >= 12)
                    //     checkx = true;

                    if (checkx) {
                        event.preventDefault();
                        event.stopPropagation();
                    }

                });

                //Validate Password to have more than 8 Characters and A capital Letter, small letter, number and special character
                // Create an array and push all possible values that you want in password
                var matchedCase = new Array();
                matchedCase.push("[!@#$%&*_?]"); // Special Character
                matchedCase.push("[A-Z]"); // Uppercase Alpabates
                matchedCase.push("[0-9]"); // Numbers
                matchedCase.push("[a-z]"); // Lowercase Alphabates

                form.validationPassword.addEventListener('keyup', function() {
                    var messageCase = new Array();
                    messageCase.push(" Special Character"); // Special Character
                    messageCase.push(" Upper Case"); // Uppercase Alpabates
                    messageCase.push(" Numbers"); // Numbers
                    messageCase.push(" Lower Case"); // Lowercase Alphabates

                    var ctr = 0;
                    var rti = "";
                    for (var i = 0; i < matchedCase.length; i++) {
                        if (new RegExp(matchedCase[i]).test(form.validationPassword.value)) {
                            if (i == 0) messageCase.splice(messageCase.indexOf(" Special Character"), 1);
                            if (i == 1) messageCase.splice(messageCase.indexOf(" Upper Case"), 1);
                            if (i == 2) messageCase.splice(messageCase.indexOf(" Numbers"), 1);
                            if (i == 3) messageCase.splice(messageCase.indexOf(" Lower Case"), 1);
                            ctr++;
                        }
                    }

                    // Display it
                    var progressbar = 0;
                    var strength = "";
                    var bClass = "";
                    switch (ctr) {
                        case 0:
                        case 1:
                            strength = "Way too Weak";
                            progressbar = 15;
                            bClass = "bg-danger";
                            break;
                        case 2:
                            strength = "Very Weak";
                            progressbar = 25;
                            bClass = "bg-danger";
                            break;
                        case 3:
                            strength = "Weak";
                            progressbar = 34;
                            bClass = "bg-warning";
                            break;
                        case 4:
                            strength = "Medium";
                            progressbar = 65;
                            bClass = "bg-warning";
                            break;
                    }

                    if (strength == "Medium" && form.validationPassword.value.length >= 8) {
                        strength = "Strong";
                        bClass = "bg-success";
                        form.validationPassword.setCustomValidity("");
                    } else {
                        form.validationPassword.setCustomValidity(strength);
                    }

                    var sometext = "";

                    if (form.validationPassword.value.length < 8) {
                        var lengthI = 8 - form.validationPassword.value.length;
                        sometext += ` ${lengthI} more Characters, `;
                    }

                    sometext += messageCase;

                    if (sometext) {
                        sometext = " You Need" + sometext;
                    }

                    $("#feedbackin, #feedbackirn").text(strength + sometext);
                    $("#progressbar").removeClass("bg-danger bg-warning bg-success").addClass(bClass);
                    var plength = form.validationPassword.value.length;
                    if (plength > 0) progressbar += ((plength - 0) * 1.75);
                    var percentage = progressbar + "%";
                    form.validationPassword.parentNode.classList.add('was-validated');
                    $("#progressbar").width(percentage);

                    if (form.new_password.checkValidity() == true) {

                        $('#confirm_password').prop("disabled", false)
                        $('.btn-primary').prop("disabled", false)

                    } else {
                        $('#confirm_password').prop("disabled", true)
                        $('.btn-primary').prop("disabled", true)
                    }
                });
            });
        }, false);

        /*** hide span badges error ***/
        function hideError() {
            const error = document.querySelectorAll('.badge');
            error.forEach((err) => {
                err.style.display = 'none';
            });
        }
        hideError();

        $("#user_profile").click(function() {
            $("#profile_modal").modal("show");
            hideError();
        });

        $("#update_user").click(function(e) {
            e.preventDefault();
            hideError();
            var general_id = $('#general_id').val();
            var username = $('#username').val();
            var recovery_email = $('#recovery_email').val();
            $.ajax({
                url: '<?php echo BASE_URL; ?>app/profile_process.php',
                type: 'POST',
                data: {
                    'update_profile': 'ProfileUpdate',
                    'general_id': general_id,
                    'username': username,
                    'recovery_email': recovery_email
                },
                dataType: 'json',
                success: function(output) {
                    if (output.msg_status == "msg_error") {
                        document.getElementById("err" + output.msg_span).innerHTML = output.msg_response;
                        document.getElementById("err" + output.msg_span).style.display = "block";
                    } else if (output.msg_status == "msg_success") {
                        swal.fire({
                            title: output.msg_response,
                            icon: 'success',
                            showConfirmButton: false,
                            timerProgressBar: true,
                            width: 450,
                            footer: `    `,
                            padding: '1em 0 0',
                            customClass: {
                                popup: 'swal-popup-modal',
                                footer: 'swal-footer-success',
                            },
                            timer: 2000
                        }).then(function() {
                            window.location.href = '<?php echo BASE_URL; ?>app/profile.php';
                        });
                    } else {
                        document.getElementById("err_msg").innerHTML = "Request Error, please try again.";
                        document.getElementById("err_msg").style.display = "block";
                    }
                },
                async: false
            });
        });

        $('#change_pass').on('submit', function(e) {
            e.preventDefault();
            hideError();

            var formData = new FormData(this);
            var submitButton = this.querySelector('button[type="submit"]');
            formData.append(submitButton.name, submitButton.value);
            $.ajax({
                url: '<?php echo BASE_URL; ?>app/profile_process.php',
                
                type: 'POST',
                data: formData,
                dataType: 'json',
                cache: false,
                contentType: false,
                processData: false,
                success: function(output) {
                    if (output.msg_status == "msg_error") {
                        document.getElementById("err" + output.msg_span).innerHTML = output.msg_response;
                        document.getElementById("err" + output.msg_span).style.display = "block";
                    } else if (output.msg_status == "msg_success") {
                        swal.fire({
                            title: output.msg_response,
                            icon: 'success',
                            showConfirmButton: false,
                            timerProgressBar: true,
                            width: 450,
                            footer: `    `,
                            padding: '1em 0 0',
                            customClass: {
                                popup: 'swal-popup-modal',
                                footer: 'swal-footer-success',
                            },
                            timer: 2000
                        }).then(function() {
                            window.location.href = '<?php echo BASE_URL; ?>app/profile.php';
                        });
                    } else {
                        document.getElementById("err_msg_password").innerHTML = "Request Error, please try again.";
                        document.getElementById("err_msg_password").style.display = "block";
                    }
                },
                async: false
            });
        });

        $(".show_password").change(function() {
            if (this.checked) {
                $("#validationPassword").prop("type", "text");
                $("#confirm_password").prop("type", "text");
                $("#old_password").prop("type", "text");

            } else {
                $("#validationPassword").prop("type", "password");
                $("#confirm_password").prop("type", "password");
                $("#old_password").prop("type", "password");
            }
        });
    })();
</script>

</html>