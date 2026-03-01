<?php
$csrf = new CSRF($session_class);
$activePage = ACTIVE_PAGE; ## active page (e.g. "index")  
?>
<!-- ======= Header ======= -->
<header>
    <div class="bg-white border-bottom">
        <div class="container-xl py-3 px-3 d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center nav-left">
                <img src="<?php echo EGURO_DISPLAY_LOGO; ?>" alt="Image" class="d-inline-block d-md-none header-logo" style="width: 45px">
                <img src="<?php echo EGURO_LOGO; ?>" alt="Image" class="d-none d-md-inline-block header-logo">
                <ul class="nav">
                    <li class="nav-item">
                        <a class="nav-link <?php echo $activePage == 'index' ? 'current-page' : ''; ?>" href="<?php echo BASE_URL; ?>app/index.php">Home</a>
                    </li>
                </ul>
            </div>

            <div class="d-flex gap-4 ms-2">
                <!-- datetime -->
                <div class="d-flex align-items-center" style="font-size: 14px;">
                    <span id="now" class="d-none d-sm-inline-block"></span>
                </div>

                <nav class="header-nav ms-auto">
                    <ul class="d-flex align-items-center">
                        <li class="nav-item dropdown">
                            <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" id="dropdownMenuClickableInside" data-bs-toggle="dropdown" data-bs-auto-close="outside">
                                <img src="<?php echo IMG_PATH  . $g_photo; ?>" alt="Profile picture" class="rounded-circle" style="aspect-ratio: 1 / 1; object-fit: cover;">
                                <span class="d-none d-md-block dropdown-toggle ps-2"><?php echo $g_shortname; ?></span>
                            </a>

                            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile" aria-labelledby="dropdownMenuClickableInside">
                                <li class="dropdown-header">
                                    <h6><?php echo $g_fullname; ?></h6>
                                    <span><?php echo $g_position; ?></span>
                                </li>
                                <li class="mt-2">
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <a class="dropdown-item d-flex align-items-center" href="<?php echo BASE_URL; ?>app/profile.php">
                                        <i class="bi bi-person"></i>
                                        <span>My Profile</span>
                                    </a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <form id="logout_form" action="<?php echo BASE_URL; ?>logout.php" method="post">
                                        <button type="submit" class="dropdown-item d-flex align-items-center" id="logoutSubmit" name="logoutSubmit" value="submitLogout">
                                            <i class="bi bi-box-arrow-right"></i>
                                            <span>Sign Out</span>
                                        </button>
                                        <?php echo $csrf->input('token_logout_form', 'token_logout_form', 3600, 1); ?>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</header>
<!-- ======= End Header ======= -->