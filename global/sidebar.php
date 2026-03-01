<?php $activePage = ACTIVE_PAGE; ?>

<!-- Sidebar -->
<aside id="sidebar" class="sidebar">
    <ul class="sidebar-nav" id="sidebar-nav">
        <li class="nav-heading">Navigation</li>

        <!-- User Management Nav -->
        <li class="nav-item">
            <a class="nav-link <?php echo $activePage == 'index' ? '' : 'collapsed'; ?>" href="index.php">
                <i class="bi bi-people-fill"></i>
                <span>User Management</span>
            </a>
        </li>
    
        <?php if ($g_user_role == "ADMIN") { ?>
            <!-- Log Nav -->
            <li class="nav-item">
                <a class="nav-link <?php echo $activePage == 'activity_log' || $activePage == 'api_log' ? '' : 'collapsed'; ?>" data-bs-target="#dropdown1-nav" data-bs-toggle="collapse" href="#">
                    <i class="bi bi-journal-text"></i><span>Log</span><i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul id="dropdown1-nav" class="nav-content <?php echo $activePage == 'activity_log' || $activePage == 'api_log' ? '' : 'collapse'; ?> " data-bs-parent="#sidebar-nav">
                    <li>
                        <a class="nav-link <?php echo $activePage == 'activity_log' ? '' : 'collapsed'; ?>" href="<?php echo BASE_URL; ?>admin/activity_log.php">
                            <i class="bi bi-circle"></i><span>Activity Log</span>
                        </a>
                    </li>
                    <li>
                        <a class="nav-link <?php echo $activePage == 'api_log' ? '' : 'collapsed'; ?>" href="<?php echo BASE_URL; ?>admin/api_log.php">
                            <i class="bi bi-circle"></i><span>API Log</span>
                        </a>
                    </li>
                </ul>
            </li>
        <?php } ?>
    </ul>
</aside>