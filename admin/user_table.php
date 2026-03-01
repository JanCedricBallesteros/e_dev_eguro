<?php
defined('DOMAIN_PATH') || define('DOMAIN_PATH', dirname(__DIR__, 1));
require DOMAIN_PATH . '/config/config.php';
require GLOBAL_FUNC;
require CL_SESSION_PATH;
require CONNECT_PATH;
require ISLOGIN;
require API_PATH; // API data

$session_class->session_close();
if (!(isset($_SERVER['HTTP_X_REQUESTED_WITH']) and strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')) {
    include HTTP_401;
    exit();
}

$system_auth_login = $session_class->getValue(SYSTEM_ACCESS['E-GURO++']['auth']);
if (!($system_auth_login == PUBLIC_KEY)) {
    $output =  json_encode(["last_page" => 1, "data" => "", "total_record" => 0]);
    echo $output;
    exit();
}

$system_access = array();
if ($g_user_role == "REGISTRAR") {
    $system_access = REGISTRAR_SYSTEM_ACCESS;
} else if ($g_user_role == "VPAA") {
    $system_access = VPAA_SYSTEM_ACCESS;
} else {
    $system_access = SYSTEM_ACCESS;
}

$access_where = "";
$role_where = "";
$access_where_array = array();
$role_where_array = array();
foreach ($system_access as $_key => $_system_access) {
    $access_where_array[] = "system_type = '" . $_key . "'";

    foreach ($_system_access['role'] as $_key_role => $_role) {
        $role_where_array[] = "system_role = '" . $_key_role . "'";
    }
}

if (!empty($access_where_array)) {
    $temp_arr = implode(' OR ', $access_where_array);
    $access_where = (empty($temp_arr)) ? '' : $temp_arr;
}

if (!empty($role_where_array)) {
    $temp_arr = implode(' OR ', $role_where_array);
    $role_where = (empty($temp_arr)) ? '' : $temp_arr;
}

$query_limit = QUERY_LIMIT;

$table_name = "users";
$field_query = '*';
$pages = 0;
$start = 0;
$size = 0;

$sorters = array();
$orderby = "id DESC";
$sql_where = "";
$sql_conds = "";
$sql_where_array = array();
$to_encode = array();
$output = "";
$total_query = 0;

$dbfield = array('tbl_users.id', 'user_id', 'username', 'tbl_login.status', 'locked', 'system_type', 'system_role', 'tbl_users.id', 'tbl_users.general_id', 'tbl_users.card_id', 'tbl_users.first_name', 'tbl_users.middle_name', 'tbl_users.last_name', 'tbl_users.suffix', 'tbl_users.birth_date', 'tbl_users.sex', 'tbl_users.email', 'tbl_users.recovery_email', 'tbl_users.position', 'tbl_users.online');
$dborig = array('id', 'user_id', 'username', 'status', 'locked', 'system_type', 'system_role', 'general_id', 'card_id', 'name', 'birth_date', 'sex', 'email', 'recovery_email', 'position', 'online');
$left_join = " AS tbl_users LEFT JOIN  (SELECT * FROM login) as tbl_login ON tbl_users.id = tbl_login.user_id";

$sql_where_array[] = "(" . $access_where . ")";
$sql_where_array[] = "(" . $role_where . ")";

if (isset($_GET['filters'])) {
    $filters = array();
    $sort_filters = array();
    $filters = $_GET['filters'];
    foreach ($filters as $filter) {
        if (isset($filter['field'])) {
            if ($filter['field'] == 'user_role') {
                if (is_array($filter['value'])) {
                    $filter['value'] = $filter['value'];
                }
                if ($filter['value'] == 0) {
                    continue;
                }
            }
            $id = $filter['field'];
            $sort_filters[$id] = $filter['value'];
        }
    }

    foreach ($dborig as $id) {
        if (isset($sort_filters[$id])) {
            $value = escape($db_connect, $sort_filters[$id]);
            if ($id == "name") {
                array_push($sql_where_array, 'CONCAT(tbl_users.first_name," ",tbl_users.last_name) LIKE \'%' . $value . '%\'');
                continue;
            }
            array_push($sql_where_array, $id . ' LIKE \'%' . $value . '%\'');
        }
    }
}

// array_push($sql_where_array, 'status != 2');
if (!empty($sql_where_array)) {
    $temp_arr = implode(' AND ', $sql_where_array);
    $sql_where = (empty($temp_arr)) ? '' : $temp_arr;
}

if (isset($_GET['sorters'])) {
    $sorters = $_GET['sorters'];
    $tag = array('asc', 'desc');
    if (in_array($sorters[0]['field'], $dborig) and in_array($sorters[0]['dir'], $tag)) {
        $orderby = $sorters[0]['field'] . ' ' . $sorters[0]['dir'];
    }
}

if (isset($_GET['size']) and is_digit($_GET['size'])) {
    $query_limit = ($_GET['size'] > $query_limit) ? $_GET['size'] : $query_limit;
}

//total query counter 
$field_query = 'COUNT(DISTINCT tbl_users.id) as count'; // baguhin based sa need
$sql_conds = (empty($sql_where)) ? '' : 'WHERE ' . $sql_where;
$default_query = "SELECT " . $field_query . " FROM " . $table_name . " " . $left_join . " " . $sql_conds;
if ($query = call_mysql_query($default_query)) {
    if ($num = call_mysql_num_rows($query)) {
        while ($data = call_mysql_fetch_array($query)) {
            $total_query = $data['count'];
        }
    }
}

$pages = ($total_query === 0) ? 1 : ceil($total_query / $query_limit);
if (isset($_GET['page']) and is_digit($_GET['page'])) {
    $page_no = $_GET['page'] - 1;
    $start = $page_no * $query_limit;
}

$start_no = ($start >= $total_query) ? $total_query : $start;

## for deactivate status

$field_query = implode(',', $dbfield);
$sql_conds = (empty($sql_where)) ? '' : 'WHERE ' . $sql_where; // ichange based sa need

$default_query = "SELECT " . $field_query . " FROM " . $table_name . " " . $left_join . " " . $sql_conds . " ORDER BY " . $orderby;
$limit = " LIMIT " . $start_no . "," . $query_limit;
$sql_limit = $default_query . ' ' . $limit;
if ($query = call_mysql_query($sql_limit)) {
    if ($num = call_mysql_num_rows($query)) {
        while ($data = call_mysql_fetch_array($query)) {
            if (isset($system_access[$data['system_type']]['role'][$data['system_role']])) {
                $data = array_html($data);
                $data['deact_status'] = $data['status'];
                $data['id'] = encrypted_string($data['id']);
                $data['user_id'] = encrypted_string($data['user_id']);
                $data['name'] = $data['first_name'] . " " . ($data['middle_name'] != '' ? $data['middle_name'] . ' ' : '') . $data['last_name'] . " " . $data['suffix'];
                $data['system_role'] = $system_access[$data['system_type']]['role'][$data['system_role']];
                $data['online'] = $data['online'] == 0 ? 'Disabled' : 'Enabled';
                $data['account_status'] = '';
                if (is_null($data['status'])) {
                    $data['account_status'] = 'Deleted';
                } else if ($data['status'] == '1') {
                    $data['account_status'] = 'Deactivated';
                } else if ($data['locked'] == '1') {
                    $data['account_status'] = 'Locked';
                } else if ($data['status'] == '0' && $data['locked'] == '0') {
                    $data['account_status'] = 'Active';
                }
                $to_encode[] = $data;
            }
        }
        $output = json_encode(["last_page" => $pages, "data" => $to_encode, "total_record" => $total_query]);
    } else {
        $output =  json_encode(["last_page" => 0, "data" => $to_encode, "total_record" => 0]);
    }
} else {
    $output =  json_encode(["last_page" => 0, "data" => $to_encode, "total_record" => 0]);
}

mysqli_free_result($query);
echo $output; ## output
