<?php
require_once("read_envi.php");

## default settings values
$before_memory = 0;
$config['filesize_limit'] = 20971520; //50000000;//20MB FILE UPLOAD LIMIT
$close_conn = true;

defined('DOMAIN_PATH') || define('DOMAIN_PATH', dirname(__DIR__));
define("LANG", 'en');
define("META_AUTHOR", '');
define("META_DESC", '');

## datetime zone
// date_default_timezone_set('UTC');
define("DEFAULT_TIMEZONE", 'Asia/Manila');
ini_set('date.timezone', DEFAULT_TIMEZONE);
date_default_timezone_set(DEFAULT_TIMEZONE);

## dates
define('YEAR', date('Y'));
define('MONTH', date('m'));
define('DAY', date('d'));
define('DATE_NOW', date('Y-m-d'));
define('TIME_NOW', date('H:i:s'));
define("DATE_TIME", DATE_NOW . " " . TIME_NOW);

## school info
define('SCHOOL_NAME', 'City College of Calamba');
define('SCHOOL_ACRONYM', 'CCC');
define('SCHOOL_ADDRESS', '');

## system info
define('SYSTEM_NAME', 'e-GURO++');
define('SYSTEM_SUB_NAME', '');
define('SYSTEM_TEAM', 'MISD Team');
define('YEAR_CREATED', '2023');
define('PAGE_TITLE', 'e-GURO++');
define('FILE_VERSION', '2.0.0');

## active link
$active_page = active_page();
define("ACTIVE_PAGE", $active_page);

## SYSTEM ACCESS LINKs [system_url("local_domain","web_domain")]
$url = system_url("e_dev_eguro", "e_dev_eguro.com");
$api_url = system_url("e_dev_eguro", "e_dev_eguro.com");
define("BASE_URL", $url);
define("API_URL", $api_url);
define("LMS_URL", system_url("lms.ccc.edu.php", "lms.ccc.edu.php"));
define("EAMS_URL", system_url("eams", "eams.com"));
define("ESKED_URL", system_url("esked", "esked.com"));
define("ECLEARANCE_URL", system_url("eclearance", "eclearance.com"));
define("CCC_WEBSITE_URL", system_url("e_dev_website", "e_dev_website.com"));
define("ENROLL_URL", system_url("e_dev_enrollment", "e_dev_enrollment.com"));
define("INVENTORY_URL", system_url("e_dev_inventory", "e_dev_inventory.com"));

## SYSTEM ACCESS
function system_links($base_url, $include_user_mgmt = true)
{
    $links = [
        'main'   => $base_url . 'auth-file/login.php',
        'second' => '',
        'logout' => $base_url . 'auth-file/logout.php',
    ];

    if ($include_user_mgmt) {
        $links += [
            'create_user' => $base_url . 'auth-file/create_user.php',
            'update_user' => $base_url . 'auth-file/update_user.php',
            'bulk_user'   => $base_url . 'auth-file/bulk_user.php',
            'add_account' => $base_url . 'auth-file/add_account.php',
        ];
    }

    return $links;
}

$system_access = [
    'E-GURO++' => [
        'name'       => 'e-GURO++',
        'short_name' => 'e-GURO++',
        'role'       => ['1' => 'ADMIN', '2' => 'REGISTRAR', '3' => 'VPAA'], ## change based on need
        'link'       => [
            'main'   => BASE_URL . 'app/index.php',
            'second' => BASE_URL . 'admin/index.php',
            'logout' => BASE_URL . 'auth-file/logout.php',
            'create_user' => '',
            'update_user' => '',
        ],
        'access'     => [],
        'max_user'   => 1,
        'auth'       => 'eguro_auth_login'
    ],

    'LMS' => [
        'name'       => 'e-Guro: Learning Management System',
        'short_name' => 'e-Guro: LMS',
        'role'       => ['1' => 'ADMIN', '2' => 'FACULTY', '3' => 'STUDENT', '4' => 'VPAA', '5' => 'REGISTRAR'], ## change based on need
        'admin_link' => LMS_URL . 'app/admin/index.php',
        'user_link'  => LMS_URL,
        'link'       => system_links(LMS_URL, false),
        'access'     => [],
        'max_user'   => 4,
        'auth'       => 'lms_auth_login'
    ],

    'EAMS' => [
        'name'       => 'Employee Attendance Monitoring System',
        'short_name' => 'EAMS',
        'role'       => ['1' => 'ADMIN', '2' => 'ADMIN_STAFF', '3' => 'SECURITY_GUARD', '4' => 'USER'], ## change based on need
        'admin_link' => EAMS_URL,
        'user_link'  => EAMS_URL,
        'link'       => system_links(EAMS_URL),
        'access'     => [],
        'max_user'   => 1,
        'auth'       => 'eams_auth_login'
    ],

    'E-SKED' => [
        'name'       => 'Scheduling System',
        'short_name' => 'e-SKED',
        'role'       => ['1' => 'ADMIN', '2' => 'FACULTY'], ## change based on need
        'admin_link' => ESKED_URL,
        'user_link'  => ESKED_URL,
        'link'       => system_links(ESKED_URL),
        'access'     => [],
        'max_user'   => 1,
        'auth'       => 'esked_auth_login'
    ],

    'E-CLEARANCE' => [
        'name'       => 'e-Clearance System',
        'short_name' => 'e-Clearance',
        'role'       => ['1' => 'ADMIN', '2' => 'REGISTRAR', '3' => 'VPAA', '4' => 'OFFICIAL', '5' => 'FACULTY', '6' => 'STUDENT'], ## change based on need
        'admin_link' => ECLEARANCE_URL,
        'user_link'  => ECLEARANCE_URL,
        'link'       => system_links(ECLEARANCE_URL),
        'access'     => [],
        'max_user'   => 1,
        'auth'       => 'eclearance_auth_login'
    ],

    'CCC-WEBSITE' => [
        'name'       => 'City College of Calamba Website',
        'short_name' => 'CCC Website',
        'role'       => ['1' => 'ADMIN', '2' => 'ADMIN_STAFF'], ## change based on need
        'admin_link' => CCC_WEBSITE_URL,
        'user_link'  => CCC_WEBSITE_URL,
        'link'       => system_links(CCC_WEBSITE_URL),
        'access'     => [],
        'max_user'   => 1,
        'auth'       => 'ccc_website_auth_login'
    ],

    'E-ENROLL' => [
        'name'       => 'e-Enrollment System',
        'short_name' => 'e-Enrollment',
        'role'       => ['1' => 'ADMIN', '2' => 'REGISTRAR', '3' => 'DEAN', '4' => 'INSTRUCTOR', '5' => 'STUDENT'], ## change based on need
        'admin_link' => ENROLL_URL,
        'user_link'  => ENROLL_URL,
        'link'       => system_links(ENROLL_URL),
        'access'     => [],
        'max_user'   => 1,
        'auth'       => 'e_enroll_auth_login'
    ],

    'E-INVENTORY' => [
        'name'       => 'e-Inventory Management System',
        'short_name' => 'e-Inventory',
        'role'       => ['1' => 'SUPER_ADMIN', '2' => 'ADMIN', '3' => 'ADMIN_STAFF', '4' => 'USER'], ## change based on need
        'admin_link' => INVENTORY_URL,
        'user_link'  => INVENTORY_URL,
        'link'       => system_links(INVENTORY_URL),
        'access'     => [],
        'max_user'   => 1,
        'auth'       => 'e_inventory_auth_login'
    ],
];

define('SYSTEM_ACCESS', $system_access);
define('REGISTRAR_SYSTEM_ACCESS', access_system(array("E-ENROLL", "E-CLEARANCE")));
define('VPAA_SYSTEM_ACCESS', access_system(array("E-ENROLL")));

function access_system($systems)
{
    global $system_access;
    $access_system = array();
    foreach ($systems as $value) {
        $value = trim($value);
        if (isset($system_access[$value])) $access_system[$value] = $system_access[$value];
    }

    return $access_system;
}

## logo path
## e-guro++
define("EGURO_LOGO", BASE_URL . 'upload/img/egpp-logo.png?v=' . FILE_VERSION);
define("EGURO_FAVICON", BASE_URL . 'upload/img/egpp-mobile.png?v=' . FILE_VERSION);
define("EGURO_DISPLAY_LOGO", BASE_URL . 'upload/img/e-guro-display.png?v=' . FILE_VERSION);
## e-guro lms
define("LMS_DISPLAY_LOGO", BASE_URL . 'upload/img/lms-display.png?v=' . FILE_VERSION);
## eams
define("EAMS_DISPLAY_LOGO", BASE_URL . 'upload/img/eams-display.png?v=' . FILE_VERSION);
## esked
define("ESKED_DISPLAY_LOGO", BASE_URL . 'upload/img/esked-display.png?v=' . FILE_VERSION);
## e-clearance
define("ECLEARANCE_DISPLAY_LOGO", BASE_URL . 'upload/img/eclearance-display.png?v=' . FILE_VERSION);
## ccc website
define("WEBSITE_DISPLAY_LOGO", BASE_URL . 'upload/img/ccc-display.png?v=' . FILE_VERSION);
## e-enroll
define("ENROLL_DISPLAY_LOGO", BASE_URL . 'upload/img/enrollment-display.png?v=' . FILE_VERSION);
##e-inventory
define("INVENTORY_DISPLAY_LOGO", BASE_URL . 'upload/img/inventory-display.png?v=' . FILE_VERSION);

## csv maximum file
define('CSV_SIZE', (50 * 1024 * 1024));

## limit fetch data
define('QUERY_LIMIT', 20);

## function path
define('CL_SESSION_PATH', DOMAIN_PATH . '/call_func/cl_session.php');
define('CONNECT_PATH', DOMAIN_PATH . '/call_func/connect.php');
define('VALIDATOR_PATH', DOMAIN_PATH . '/call_func/validator.php');
define('GLOBAL_FUNC', DOMAIN_PATH . '/call_func/global_func.php');
define('ALERT_SESSION', DOMAIN_PATH . '/call_func/alert_session.php');
define('FOOTER_PATH', DOMAIN_PATH . '/global/footer.php');

## global path
define('META_PATH', DOMAIN_PATH . '/global/meta_data.php');
define('SIDEBAR_PATH', DOMAIN_PATH . '/global/sidebar.php');
define('HEADER_PATH', DOMAIN_PATH . '/global/header.php');
define('PAGE_HEADER_PATH', DOMAIN_PATH . '/global/page_header.php');
define('LINK_PATH', DOMAIN_PATH . '/global/include_top.php');
define('SCRIPT_PATH', DOMAIN_PATH . '/global/include_bottom.php');

// define('MENU' , DOMAIN_PATH.'/admin/menu.php');
define('ISLOGIN', DOMAIN_PATH . '/call_func/islogin.php');
define('PASSWORD_HELPER', DOMAIN_PATH . '/call_func/password_helper.php');
define('API_PATH', DOMAIN_PATH . '/config/api_data.php');
define('JWT_PATH', DOMAIN_PATH . '/jwt/autoload.php');
define('UPLOAD_HANDLER', DOMAIN_PATH . '/call_func/UploaderHandler.php');

## upload path
define("UPLOAD_FILE_PATH", DOMAIN_PATH . '/upload/files/');
define("UPLOAD_IMG_PATH", DOMAIN_PATH . '/upload/img/');
define('LOGS_PATH', DOMAIN_PATH . '/upload/logs/');
define('CSV_PATH', DOMAIN_PATH . '/upload/csv/');

## img path
define("IMG_PATH", BASE_URL . 'upload/img/');

## default img
define('IMG_DEFAULT', 'profile-img.png');

## account status
$g_account_status = [
    "0" => "Active",
    "1" => "Suspended",
    "2" => "Archived",
];
define("ACCOUNT_STATUS", $g_account_status);

## default
$default_session = (SYSTEM_FLAG === 'DEV') ? 'e_dev_eguro_session' : 'e_guro_session';
define('DEFAULT_SESSION', $default_session);
define('SESSION_CONFIG', array('name' => DEFAULT_SESSION, 'path' => '/', 'domain' => '', 'secure' => false, 'bits' => 4, 'length' => 32, 'hash' => 'sha256', 'decoy' => true, 'min' => 300, 'max' => 800, 'debug' => false));
define('SALT', '895012342025TREWPOIUYT_'); // change me
## for $csrf->string
define('MAX_HASHES_STRING', 15);
define('TIME_STRING', -1);

## for encryption, decryption data
define('CRYPT_CIPHER', 'aes-256-cbc');
define('CRYPT_DIRTY', array("+", "/", "="));
define('CRYPT_CLEAN', array("_PLUS_", "_SLASH_", "_EQUALS_"));

## other
define('SUFFIX', ['Jr.', 'Sr.', 'III', 'IV', 'V', 'VI']);
define('SEX', ['male' => 'Male', 'female' => 'Female']);
define('POSITION', ['Teaching Personnel', 'Non-Teaching Personnel', 'Student']);
define('USER_TEMPLATE_LIST', 'eguro_add_user_format.csv');

## http errors
define("HTTP_401", DOMAIN_PATH . "/error_page/401.php");
define("HTTP_404", DOMAIN_PATH . "/error_page/401.php");

if (SYSTEM_FLAG === 'DEV') {
    ifexist_ini_set("display_errors", 1);
    //error_reporting(-1);
    error_reporting(E_ALL ^ E_NOTICE);
    ifexist_ini_set("error_log", join(DIRECTORY_SEPARATOR, array(LOGS_PATH, "php-error.log")));
    $before_memory = print_mem();
} else {
    ifexist_ini_set('display_errors', 0);
    //ifexist_ini_set("log_errors", 1);
    error_reporting(E_ALL & ~E_NOTICE);
    ifexist_ini_set("error_log", join(DIRECTORY_SEPARATOR, array(LOGS_PATH, "php-error.log")));
}

## function
function ifexist_ini_set($func, $key)
{
    if (!function_exists('ini_set')) {

        return;
    }
    ini_set($func, $key);
}

function mem_convert($size)
{
    $unit = array('b', 'kb', 'mb', 'gb', 'tb', 'pb');
    return @round($size / pow(1024, ($i = floor(log($size, 1024)))), 2) . ' ' . $unit[$i];
}

function print_mem()
{
    /* Currently used memory */
    $mem_usage = memory_get_usage();

    /* Peak memory usage */
    $mem_peak = memory_get_peak_usage();

    $return = 'The script is now using: <strong>' . mem_convert($mem_usage) . '</strong> of memory.<br>';
    $return .=  'Peak usage: <strong>' . mem_convert($mem_peak) . '</strong> of memory.<br><br>';

    return $return;
}

function page_url()
{
    $actual_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
    return $actual_link;
}

function active_page()
{
    $actual_link = basename($_SERVER['PHP_SELF'], ".php");
    return $actual_link;
}

## links
function get_protocol()
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
}

function system_url($local_domain, $web_domain)
{
    $protocol = get_protocol();
    $host = $_SERVER['HTTP_HOST'];

    if (defined('SYSTEM_FLAG') && SYSTEM_FLAG === 'DEV') {
        return $protocol . $host . '/' . $local_domain . '/';
    } else {
        return $protocol . $web_domain . '/';
    }
}

// function api_url()
// {
//     $protocol = get_protocol();
//     $host = $_SERVER['HTTP_HOST'];

//     if (defined('SYSTEM_FLAG') && SYSTEM_FLAG === 'DEV') {
//         return $protocol . $host . '/ccc_eguro/';
//     } else {
//         return $protocol . 'eguro.ccc.edu.ph/';
//     }
// }

// function base_url()
// {
//     $protocol = get_protocol();
//     $host = $_SERVER['HTTP_HOST'];

//     if (defined('SYSTEM_FLAG') && SYSTEM_FLAG === 'DEV') {
//         return $protocol . $host . '/ccc_eguro/';
//     } else {
//         return $protocol . 'eguro.ccc.edu.ph/';
//     }
// }
