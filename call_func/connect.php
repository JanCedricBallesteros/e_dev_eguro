<?php
defined('DOMAIN_PATH') || define('DOMAIN_PATH', dirname(__DIR__));
include DOMAIN_PATH . '/config/db_data.php';
$db_connect = mysqli_connect(HOST, DB_USER, DB_PASS, DB_NAME);

if (mysqli_connect_errno()) {
	$error = "Failed to connect to Database: " . mysqli_connect_error();
	error_log($error);
	echo $error;
	exit();
}

function escape($con = "", $str = "")
{
	global $db_connect;
	$string = mysqli_real_escape_string($db_connect, $str);
	return $string;
}

function db_close()
{
	global $db_connect;
	mysqli_close($db_connect);
}

function call_mysql_query($query, $connect = '')
{
	global $db_connect;
	$connect = empty($connect) ? $db_connect : $connect;
	if (empty($query)) {
		return false;
	}
	$r = mysqli_query($connect, $query);
	return $r;
}


function call_mysql_fetch_array($query, $resulttype = MYSQLI_ASSOC, $connect = '')
{
	global $db_connect;
	return mysqli_fetch_array($query, $resulttype);
}

function call_mysql_num_rows($query)
{
	$result = 0;
	if ($query) {
		$result = mysqli_num_rows($query);
	}
	return $result;
}

function call_mysql_affected_rows($connect = '')
{
	global $db_connect;
	$connect = empty($connect) ? $db_connect : $connect;
	return mysqli_affected_rows($connect);
}


function mysqli_query_return($sql_query, $connect = "")
{
	global $db_connect;
	$connect = empty($connect) ? $db_connect : $connect;
	$rdata = array();
	if (empty($sql_query)) {
		return $rdata;
	}

	if ($query = mysqli_query($connect, $sql_query)) {
		if ($num = mysqli_num_rows($query)) {
			while ($data = mysqli_fetch_array($query, MYSQLI_ASSOC)) {
				array_push($rdata, $data);
			}
		}
	}

	return $rdata;
}

function mysqliquery_return($sql_query, $connect = "", $type = MYSQLI_ASSOC)
{
	global $db_connect;

	$connect = (empty($connect)) ? $db_connect : $connect;
	$rdata = array();

	if ($query = mysqli_query($connect, $sql_query)) {
		$num = mysqli_num_rows($query);
		if ($num > 0) {
			while ($data = mysqli_fetch_array($query, $type)) {
				$rdata[] = $data;
			}
		}
	}
	return $rdata;
}

function activity_log_new($action)
{
	global $db_connect, $session_class;
	$date_now = date('Y-m-d H:i:s');
	$user_id = $session_class->getValue('user_id');
	$role_txt = $session_class->getValue('role_id');
	$fingerprint = $session_class->getValue('browser_fingerprint');

	$role_id = 0;
	if ($role_txt == "ADMIN") {
		$role_id = 1;
	} else if ($role_txt == "REGISTRAR") {
		$role_id = 2;
	} else if ($role_txt == "VPAA") {
		$role_id = 3;
	} else if ($role_txt == "OFFICIAL") {
		$role_id = 4;
	} else if ($role_txt == "FACULTY") {
		$role_id = 5;
	} else if ($role_txt == "STUDENT") {
		$role_id = 6;
	}

	if (!empty($user_id) and trim($action) != "") { // may user

		$insert = "INSERT INTO activity_log (user_id,action,date_log,session_id,user_level) VALUES ( '" . $user_id . "', '" . escape($db_connect, $action) . "','" . $date_now . "','" . $fingerprint . "','" . $role_id . "') ";

		if (mysqli_query($db_connect, $insert)) {
			return true;
		}
	}
	return false;
}

function data_log_new($action, $user_id, $system_access = "", $jwt_data = "", $process_flag = "")
{
	global $db_connect;
	$date_now = date('Y-m-d H:i:s');

	if (!empty($user_id) && trim($action) != '' ) { // may user
		if ($action == 'INSERT_DATA' && !empty($jwt_data) && $process_flag != '' && !empty($system_access) && !empty($jwt_data) && !empty($process_flag)) {
			$insert = "INSERT INTO log (user_id,system_access,data_log,process_flag,action_flag,date_log) VALUES ('" . escape($db_connect, $user_id) . "','" . escape($db_connect, $system_access) . "','" . escape($db_connect, $jwt_data) . "','" . escape($db_connect, $process_flag) . "','0','" . $date_now . "') ";
			if ($query = mysqli_query($db_connect, $insert)) {
				return true;
			}

		} elseif ($action == 'UPDATE_DATA') {
			$update = "UPDATE log set action_flag = '1' WHERE log_id = '" . escape($db_connect, $user_id) . "'";
			if ($query = mysqli_query($db_connect, $update)) {
				return true;
			}
		}
	}
	return false;
}

function user_log($action, $agents = array())
{
	global $db_connect, $session_class;
	$date_now = date('Y-m-d H:i:s');
	$s_user_id = $session_class->getValue('user_id');
	$fingerprint = $session_class->getValue('browser_fingerprint');
	$ip = get_ip();

	$device = array();
	$device = json_encode($agents);

	if (!empty($s_user_id) and trim($action) != "") { // may user
		if ($action == "LOGIN") {
			$insert = "INSERT INTO user_log (login_date,action,user_id,session_id,ip_address,device) VALUES ('" . $date_now . "','" . $action . "', '" . escape($db_connect, $s_user_id) . "','" . escape($db_connect, $fingerprint) . "','" . escape($db_connect, $ip) . "','" . escape($db_connect, $device) . "')";
			if (mysqli_query($db_connect, $insert)) {
				return true;
			}
		} else if ($action == 'LOGOUT') {
			$update = "UPDATE user_log set logout_date = NOW(),action = CONCAT(action,'::LOGOUT') WHERE session_id = '" . $fingerprint . "'";
			if (mysqli_query($db_connect, $update)) {
				return true;
			}
		}
	}
	return false;
}

function get_profile_pic($user_id, $field, $table)
{
	global $db_connect;
	$path = "";
	if (trim($user_id) == "" ||  trim($field) == "" || trim($table) == "") {
		return "";
	}
	$query = "SELECT location FROM " . $table . " WHERE " . $field . " = '" . $user_id . "' LIMIT 1";
	if ($query = mysqli_query($db_connect, $query)) {
		$num = mysqli_num_rows($query);
		if ($num != 0) {
			if ($data = mysqli_fetch_array($query, MYSQLI_ASSOC)) {
				$path = empty($data['location']) ? "" : BASE_URL . $data['location'];
			}
		}
	}

	return $path;
}

function isduplicate_where($table_name, $select_column, $sql_where)
{
	global $db_connect;

	$default_query = "SELECT " . $select_column . " FROM " . $table_name . " WHERE " . $sql_where . " ";
	if ($query = mysqli_query($db_connect, $default_query)) {
		if ($num = mysqli_num_rows($query)) {
			return true;
		} else {
			return false;
		}
	}

	return false;
}
