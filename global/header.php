<!-- ======= Header ======= -->
<header class="bg-white border-bottom fixed-top header base-header">
    <div class="h-100 px-3 d-flex align-items-center gap-4">
        <div class="d-flex align-items-center justify-content-between ps-3 top-nav">
			<img src="<?php echo EGURO_DISPLAY_LOGO; ?>" alt="Image" class="d-inline-block d-md-none header-logo" style="width: 45px">
			<img src="<?php echo EGURO_LOGO; ?>" alt="Image" class="d-none d-md-inline-block header-logo">
            <i class="bi bi-list toggle-sidebar-btn"></i>
        </div>
        
        <!-- datetime -->
        <div class="align-items-center justify-content-center text-center float-right d-none d-sm-flex" style="font-size:small;">
            <span id="now"></span>
        </div>

        <nav class="header-nav ms-auto">
            <ul class="d-flex align-items-center">
                <li class="nav-item dropdown pe-3">
                    <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" id="dropdownMenuClickableInside" data-bs-toggle="dropdown" data-bs-auto-close="outside">
                        <img src="<?php echo IMG_PATH . $g_photo; ?>" alt=" " class="rounded-circle" style="aspect-ratio: 1 / 1; object-fit: cover;">
                        <span class="d-none d-md-block dropdown-toggle ps-2"><?php echo $g_shortname;  ?></span>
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
                            <a class="dropdown-item d-flex align-items-center" href="<?php echo BASE_URL; ?>auth-file/sign_out_account.php">
                                <i class="bi bi-box-arrow-right"></i>
                                <span>Sign Out Account</span>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
    </div>
</header>
<!-- ======= End Header ======= -->