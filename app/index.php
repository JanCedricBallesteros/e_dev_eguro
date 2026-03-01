<?php
defined('DOMAIN_PATH') || define('DOMAIN_PATH', dirname(__DIR__, 1));
require DOMAIN_PATH . '/config/config.php';
require GLOBAL_FUNC;
require CL_SESSION_PATH;
require CONNECT_PATH;
require ISLOGIN;

$csrf = new CSRF($session_class);

if (!($g_user_role)) {
    header("location: " . BASE_URL);
    exit();
}

$html = '';
$systemTypes = [
    'E-GURO++' => ['card-class' => 'services-1', 'logo' => EGURO_DISPLAY_LOGO],
    'LMS' => ['card-class' => 'services-2', 'logo' => LMS_DISPLAY_LOGO],
    'EAMS' => ['card-class' => 'services-3', 'logo' => EAMS_DISPLAY_LOGO],
    'E-SKED' => ['card-class' => 'services-4', 'logo' => ESKED_DISPLAY_LOGO],
    'E-CLEARANCE' => ['card-class' => 'services-5', 'logo' => ECLEARANCE_DISPLAY_LOGO],
    'MONITORING' => ['card-class' => 'services-6', 'logo' => ''],
    'EVAL-SUPERVISOR' => ['card-class' => 'services-7', 'logo' => ''],
    'CCC-WEBSITE' => ['card-class' => 'services-8', 'logo' => WEBSITE_DISPLAY_LOGO],
    'E-ENROLL' => ['card-class' => 'services-9', 'logo' => ENROLL_DISPLAY_LOGO],
    'E-INVENTORY' => ['card-class' => 'services-10', 'logo' => INVENTORY_DISPLAY_LOGO],
];

$groupedData = [];

$role_status = array();
$system_access_role = array();
$online = "";

$default_query = "SELECT user_id,status,system_type,system_role,tbl_user.online FROM login as tbl_login LEFT JOIN (SELECT id,online FROM users) as tbl_user ON tbl_login.user_id = tbl_user.id WHERE user_id = '" . escape($db_connect, $s_user_id) . "'";
if ($query = call_mysql_query($default_query)) {
    if ($num = call_mysql_num_rows($query)) {
        while ($data = call_mysql_fetch_array($query)) {
            if ($data['status'] == 0) {
                $id = $data['system_type'];
                if (!isset($system_access_role[$id])) {
                    $system_access_role[$id] = [];
                }
                $system_access_role[$id][] = $data['system_role'];
            }
            $online = $data['online'];
        }
    }
    mysqli_free_result($query);
}

if ($online == 1 &&  isset($system_access_role['EAMS'])) {
    $system_access_role['EAMS'][] = 'ONLINE';
}

foreach ($system_access_role as $systemType => $systemRoles) {
    if (!isset($systemTypes[$systemType])) {
        continue;
    }

    $cardClass = $systemTypes[$systemType]['card-class'];
    $logo = $systemTypes[$systemType]['logo'];

    $button = '';

    foreach ($systemRoles as $role) {
        $roleName = "";

        if ($role != 'ONLINE') {
            $roleName = str_replace("_", " ", SYSTEM_ACCESS[$systemType]['role'][$role]);
        }
        $roleName = ucwords(strtolower($roleName));
        
        if ($systemType == 'LMS') { ## [LMS] button
            if ($role == '1' || $role == '4' || $role == '5') {
                $button .= '<a href="' . SYSTEM_ACCESS[$systemType]['admin_link'] . '" target="_blank" id="" class="action-link">
                               <i class="bi bi-person-rolodex me-2"></i>' . $roleName . '
                            </a>';
            } elseif ($role == '2' || $role == '3') {
                $button .= '<a href="' . SYSTEM_ACCESS[$systemType]['user_link'] . '" target="_blank" id="" class="action-link">
                                <i class="bi bi-person-rolodex me-2"></i>' . $roleName . '
                            </a>';
            }
        } elseif ($systemType == 'EAMS') { ## [EAMS] button
            if ($role != 'ONLINE') {
                $button .= '<a href="#!" id="" class="action-link" data-bs-toggle="modal" data-bs-target="#systemModal" data-system-type="' . $systemType . '" data-system-role="' . $role . '">
                                <i class="bi bi-person-rolodex me-2"></i>' . $roleName . '
                            </a>';
            } elseif ($role == 'ONLINE') {
                $button .= '<a href="' . SYSTEM_ACCESS[$systemType]['link']['second'] . '" target="_blank" id="" class="action-link">
                                <i class="bi bi-person-bounding-box me-2"></i>Online Attendance
                            </a>';
            }
        } else { ## [E-GURO++, EAMS, E-SKED, ] button
            $button .= '<a href="#!" id="access_system" class="action-link" data-bs-toggle="modal" data-bs-target="#systemModal" data-system-type="' . $systemType . '" data-system-role="' . $role . '">
                            <i class="bi bi-person-rolodex me-2"></i>' . $roleName . '
                        </a>';
        }
    }

    ## card data
    $html .= '<div class="card-content ' . $cardClass . '">
                    <div class="card-content__body">
                        <div class="card-content__description">
                            <h2 class="card-content__heading">' . SYSTEM_ACCESS[$systemType]['short_name'] . '</h2>
                            <p class="card-content__subheading">Access your ' . SYSTEM_ACCESS[$systemType]['name'] . ' account.</p>
                        </div>
                        <div class="card-content__logo">
                            <img src="' . $logo . '" alt="" loading="lazy" class="services-logo">
                        </div>
                    </div>
                    <div class="d-flex justify-content-start align-items-center gap-2 flex-wrap card-content__action">
                        ' . $button . '
                    </div>
                </div>';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php
    include DOMAIN_PATH . "/global/meta_data.php";
    include DOMAIN_PATH . "/global/include_top.php"; ## css
    ?>
</head>

<body class="bg-light d-flex flex-column h-100vh">
    <div class="content-wrapper">
        <div class="content-wrapper-inner">
            <?php
            include DOMAIN_PATH . "/global/top_bar.php";
            ?>

            <!-- main content -->
            <main class="mb-5 base-main">
                <div class="pb-5">
                    <div class="intro-section">
                        <div class="container-xl py-4 px-3">
                            <span class="font-size-s text-muted"><?php echo SYSTEM_NAME; ?> Services</span>
                            <p class="fs-1 fw-bold">Welcome to <?php echo SYSTEM_NAME; ?></p>
                            <p class="intro-section__description">To access the appropriate system, click the button on the card below that corresponds to the page you need.</p>
                        </div>
                    </div>

                    <div class="container-xl px-3">
                        <div class="card-wrapper">
                            <?php echo $html; ?>
                        </div>
                    </div>
                </div>
            </main>

            <!-- modal -->
            <div class="modal fade" id="systemModal" data-backdrop="static" role="dialog" aria-hidden="true" aria-labelledby="accessModalToggleLabel">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <form id="form_submit" action="<?php BASE_URL; ?>system_login.php" method="post">
                            <div class="modal-header color-accent-blue-bg text-white">
                                <h5 class="modal-title" id="profileModalToggleLabel"><i class="bi bi-gear-fill"></i>&ensp;Access Account</h5>
                                <button type="button" class="btn-close text-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="bd-callout bd-callout-primary"><i class="bi bi-info-circle-fill"></i> To access your account, please enter your <strong>password</strong>.</div>
                                <h5 class="mb-1">
                                    <span id="err_system_login" class="badge bg-danger text-white rounded-1 p-2 mt-1 text-sm-start text-wrap"></span>
                                </h5>
                                <div class="row">
                                    <input type="hidden" name="system_type" id="system_type">
                                    <input type="hidden" name="system_role" id="system_role">
                                    <div class="col-6 mb-3">
                                        <label for="profileEmpID" class="form-label"><strong>General ID</strong></label>
                                        <input type="text" name="profileEmpID" value="<?php echo $g_general_id; ?>" id="profileEmpID" class="form-control bg-light" disabled>
                                    </div>
                                    <div class="col-6 mb-3">
                                        <label for="profileName" class="form-label"><strong>Name</strong></label>
                                        <input type="text" name="profileName" value="<?php echo $g_fullname; ?>" id="profileName" class="form-control bg-light" disabled>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <div class="col-12 mb-3">
                                        <label for="profilePassword" class="form-label"><strong>Password</strong> <span class="required-field"></span></label>
                                        <input type="password" name="profilePassword" id="profilePassword" value="" class="form-control" required>
                                        <span id="err_profilePassword" class="badge bg-danger text-white rounded-1 p-1 mt-1 text-sm-start text-wrap"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-blue" id="btn_submit" name="actionSubmit" value="submitProfile">Submit</button>
                            </div>
                            <?php echo $csrf->input('token_login_system_form', 'token_login_system_form', 3600, 1); ?>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <?php
    include DOMAIN_PATH . "/global/footer.php"; ## footer
    include DOMAIN_PATH . "/global/include_bottom.php"; ## script
    ?>

    <script>
        /*** hide span badges error ***/
        function hideError() {
            const error = document.querySelectorAll('.badge');
            error.forEach((err) => {
                err.style.display = 'none';
            });
        }
        hideError();
        (function() {
            var global_token_resp = "<?php echo isset($_GET['token-response']) ? base64_decode($_GET['token-response']) : ''; ?>";
            var modalToggle = document.getElementById('systemModal');
            modalToggle.addEventListener('show.bs.modal', function(event) {
                hideError();
                var link = event.relatedTarget;
                var systemType = link.getAttribute('data-system-type');
                var systemRole = link.getAttribute('data-system-role');

                // Set the values of the hidden input fields
                document.getElementById('system_type').value = systemType;
                document.getElementById('system_role').value = systemRole;
            });

            const password = document.getElementById('profilePassword');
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

            $("#form_submit").submit(function(e) {
                e.preventDefault();
                hideError();
                var json = {};

                json['device'] = platform.name;
                json['version'] = platform.version;
                json['layout'] = platform.layout;
                json['os'] = platform.os;
                json['description'] = platform.description;

                if ($("input[name='actionSubmit']").length > 0) {

                } else {
                    $("<input />").attr("type", "hidden")
                        .attr("name", "actionSubmit")
                        .attr("value", "submitLogin")
                        .appendTo("#form_submit");
                }

                if ($("input[name='agents']").length > 0) {

                } else {
                    $("<input />").attr("type", "hidden")
                        .attr("name", "agents")
                        .attr("value", JSON.stringify(json))
                        .appendTo("#form_submit");
                }

                var form = $(this);
                var actionUrl = form.attr('action');
                $.ajax({
                    type: "POST",
                    url: actionUrl,
                    data: form.serialize(),
                    dataType: "json",
                    beforeSend: function() {
                        $('#form_submit :submit').html('<span class="spinner-border spinner-border-sm"></span>Loading..');
                        $("#form_submit :input").prop("disabled", true);
                        $("#form_submit :button").prop("disabled", true);
                    },
                    complete: function() {
                        $('#form_submit :submit').html('Submit');
                        $("#form_submit :input").prop("disabled", false);
                        $("#form_submit :button").prop("disabled", false);
                    },
                    success: function(data, status, xhr) {
                        if (!data.token) return;
                        $("#token_login_system_form").val(data.token);

                        if (data.success == true) {
                            const win = window.open(data.url, "_blank");
                            if (!win || win.closed || typeof win.closed === "undefined") {
                                // Popup blocked or failed, fallback to same-window redirect
                                window.location.href = data.url;
                            }
                            $('#systemModal').modal('hide');
                            return;
                        }

                        document.getElementById("err_system_login").style.display = "block";
                        document.getElementById("err_system_login").innerHTML = data.message;
                        // error_notif(data.message);
                        return;
                    },
                    error: function(jqXhr, textStatus, errorMessage) { // error callback 
                        document.getElementById("err_system_login").style.display = "block";
                        document.getElementById("err_system_login").innerHTML = 'Unable to connect';
                        // error_notif('Unable to connect');
                    }
                });

                return true;
            });

            /** animation of logo **/
            let delay = 0;
            const maxDelay = 500;

            const observer = new IntersectionObserver(entries => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        if (entry.isIntersecting) {
                            setTimeout(() => {
                                entry.target.classList.add('animate');
                                observer.unobserve(entry.target);
                                entry.target.addEventListener('animationend', () => {
                                    delay = 0;
                                }, {
                                    once: true
                                });
                            }, Math.min(delay, maxDelay));
                            delay += 150;
                        }
                    }
                });
            });

            const images = document.querySelectorAll('.services-logo');
            images.forEach(image => {
                // Observe each image with the intersection observer
                observer.observe(image);
            });

            /** end animation of logo **/
            if (global_token_resp != '') {
                swal.fire({
                    title: '<span class=\"fs-4\">' + global_token_resp + '</span>',
                    icon: 'error',
                    showConfirmButton: false,
                    timerProgressBar: true,
                    width: 450,
                    footer: `    `,
                    padding: '1em 0 0',
                    customClass: {
                        popup: 'swal-popup-modal',
                        footer: 'swal-footer-error',
                    },
                    timer: 4000
                }).then(function() {
                    global_token_resp = '';
                });
            }
        })();

        function getBrowserName() {
            const ua = navigator.userAgent;

            if (/chrome|crios/i.test(ua) && !/edge|edgios|opr|opera/i.test(ua)) {
                return 'Chrome';
            } else if (/safari/i.test(ua) && !/chrome|crios|chromium/i.test(ua)) {
                return 'Safari';
            } else if (/firefox|fxios/i.test(ua)) {
                return 'Firefox';
            } else if (/edg|edgios/i.test(ua)) {
                return 'Edge';
            } else if (/opr|opera/i.test(ua)) {
                return 'Opera';
            } else {
                return 'Other';
            }
        }
        <?php ## sweetalert msg session
        $msg_success = $session_class->getValue('msg_success');
        if (isset($msg_success) && $msg_success != "") {
            echo "success_notif('" . $msg_success . "');";
            $session_class->dropValue('msg_success');
        }
        $msg_error = $session_class->getValue('msg_error');
        if (isset($msg_error) && $msg_error != "") {
            echo "error_notif('" . $msg_error . "');";
            $session_class->dropValue('msg_error');
        }
        ?>
    </script>
</body>

</html>