<?php
defined('DOMAIN_PATH') || define('DOMAIN_PATH', dirname(__DIR__, 1));
require DOMAIN_PATH . '/config/config.php';
require GLOBAL_FUNC;
require CL_SESSION_PATH;
require CONNECT_PATH;
require ISLOGIN;
require API_PATH;

$system_auth_login = $session_class->getValue(SYSTEM_ACCESS['E-GURO++']['auth']);
if (!($system_auth_login == PUBLIC_KEY)) {
    include DOMAIN_PATH."/404.php";
    exit();
}

$session_class->session_close();

if(isset($_GET['path']) ){

    $fullPath = '';
    #validate path requesting
    if($_GET['path']  == USER_TEMPLATE_LIST){
        $fullPath =join(DIRECTORY_SEPARATOR,array(DOMAIN_PATH,'admin',USER_TEMPLATE_LIST)); 
    }
    if(empty($fullPath)){
        include DOMAIN_PATH."/404.php";
        exit();
    }

    //Clear the cache
    clearstatcache();

    if(file_exists($fullPath)) {
        if($fd = fopen ($fullPath, "r")) {
            $fsize = filesize($fullPath);
            $path_parts = pathinfo($fullPath);

            header("Content-type: application/octet-stream");
            header("Content-Disposition: filename=\"".$path_parts["basename"]."\"");
            header("Content-length: ".$fsize);
            header("Cache-control: private"); //use this to open files directly
            //session_write_close();
            while(!feof($fd)) {
                $buffer = fread($fd, 2048);
                echo $buffer;
            }
        }
        fclose ($fd);
        exit();
    }
}

include DOMAIN_PATH."/404.php";
exit();

?>