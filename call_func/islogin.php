<?php
define('LOGIN_AUTH', true);
/**
 * Create, or retrieve, the session variable.
 */

## ---- SESSION ---- ##
// $general_id = $session_class->getValue('general_id');
$g_general_id = $session_class->getValue('general_id');
// $user_id = $session_class->getValue('user_id');
$g_role_id = $session_class->getValue('role_id');
$g_fullname = $session_class->getValue('fullname');
$g_shortname = $session_class->getValue('shortname');
$g_position = $session_class->getValue('position');
$g_photo = $session_class->getValue('photo');
$g_user_role = $session_class->getValue('role_id');
$s_user_id = $session_class->getValue('user_id');
$browser_fingerprint = $session_class->getValue('browser_fingerprint');
## ---- END SESSION ---- ##

if (!isset($s_user_id)) { // hindi naka login
	header("Location: ".BASE_URL."index.php");
	exit();
}

// if (!isset($g_user_role) OR empty($g_user_role)) {
// 	$session_class->end();
// 	include HTTP_401;
// 	exit();
// }

// $url = page_url();
// if (empty($session_class->getValue('page_path'))) {
//     $session_class->setValue('page_path',$url);
// }

// $global_profile_pic = $session_class->getValue('photo');
// if (!isset($global_profile_pic) OR empty($global_profile_pic)) {
// 	$table_pic = "";
// 	$tb_id="";
// 	if($g_user_role[0] == "ADMIN"){ 
// 		$table_pic = "users";
// 		$tb_id="user_id";
// 	}
// 	$get_path = get_profile_pic($s_user_id,$tb_id,$table_pic);
// 	//echo $get_path."SS";
// 	if(empty(trim($get_path))){
// 		$get_path = BASE_URL."images/placeholder.png";
// 	}
// 	$session_class->setValue('photo',$get_path);
//     $global_profile_pic = $get_path;
// }

// $global_fy = array();
// $global_my_class = array();
