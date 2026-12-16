<?php
// @JanusEngine:license-start
// --------------------------------------------------------------------------------------------
// Janus Engine 
//
// This file file is part of the Janus-Engine project.
// @see       : https://github.com/4E71-NOP/JanusEngine
//
// @license   : Creative Commons licence CC-by-nc-sa (https://creativecommons.org/licenses/by-nc-sa/4.0/)
// @author    : Faust MARIA DE AREVALO (original founder) <faust@rootwave.com>
// @copyright : 2005 - ∞ Faust MARIA DE AREVALO
//
// @note      : This program is distributed in the hope that it will be useful - WITHOUT ANY WARRANTY; 
//              without even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
//
// Check README.md for more details
// --------------------------------------------------------------------------------------------
// @JanusEngine:license-end

//--------------------------------------------------------------------------------
//	user
//--------------------------------------------------------------------------------
self::$ActionTable['add']['user'] = function (&$a) {
	$queries = array();
	$b = 1;
	$c = 1;
	$queries[] = "INSERT INTO " . $a['sqlTables']['user'] . " (" . $a['columns'] . ") VALUES (" . $a['values'] . ");";
	if ($a['params']['name'] != "anonymous") {
		$queries[] = "INSERT INTO " . $a['sqlTables']['group_user'] . " VALUES ('" . ($a['params']['group_user_id'] + $b) . "','" . $a['params']['reader_id'] . "','" . $a['params']['id'] . "','1');";
		$b++;
		$c = 0;
	}
	$queries[] = "INSERT INTO " . $a['sqlTables']['group_user'] . " VALUES ('" . ($a['params']['group_user_id'] + $b) . "','" . $a['params']['anonymous_id'] . "','" . $a['params']['id'] . "','" . $c . "');";

	return $queries;
};

self::$ActionTable['update']['user'] = function (&$a) {
	$queries[] = "UPDATE " . $a['sqlTables']['user'] . " SET " . $a['equalities'] . " WHERE user_id = '" . $a['params']['user_id'] . "';";
	return $queries;
};

self::$ActionTable['disable']['user'] = function (&$a) {
	return array("UPDATE " . $a['sqlTables']['user'] . " SET user_state=0		WHERE user_id = '" . $a['params']['id'] . "';"); };

self::$ActionTable['delete']['user'] = function (&$a) {
	return array("UPDATE " . $a['sqlTables']['user'] . " SET user_state=2		WHERE user_id = '" . $a['params']['id'] . "';"); };

self::$ActionTable['assign']['user'] = function (&$a) {
	$queries = array();
	if ($a['params']['primary_group'] == 1) {
		$queries[] = "UPDATE " . $a['sqlTables']['group_user'] . " SET group_user_initial_group = '0' WHERE fk_user_id = '" . $a['params']['user_id'] . "';";
	}
	$queries[] = "INSERT INTO " . $a['sqlTables']['group_user'] . " VALUES ('" . $a['params']['group_user_id'] . "','" . $a['params']['group_id'] . "','" . $a['params']['user_id'] . "','" . $a['params']['primary_group'] . "');";
	return $queries;
};

self::$ActionTable['show']['users'] = function (&$a) {
	$a['resultType'] = "table";
	$a['colDataType'] = array(
			"Status" => "state",
			"Last visit" => "timestamp",
	);
	return array(
		"SELECT "
		. "usr.user_name AS 'Name', "
		. "usr.user_login AS 'Login', "
		// . "FROM_UNIXTIME(usr.user_subscription_date) AS 'Subscription', "
		// . "IF (usr.user_last_visit = 0, '-', FROM_UNIXTIME(usr.user_last_visit)) AS 'Last visit', "
		. "usr.user_status AS 'Status', "
		. "usr.user_last_visit AS 'Last visit', "
		. "usr.user_last_ip AS 'Last IP' "
		. "FROM "
		. $a['sqlTables']['user'] . " usr,"
		. $a['sqlTables']['group_user'] . " gu,"
		. $a['sqlTables']['group_website'] . " gw "
		. "WHERE usr.user_id = gu.fk_user_id "
		. "AND gu.fk_group_id = gw.fk_group_id "
		. "AND gw.fk_ws_id = '" . $a['Context']['ws_id'] . "' "
		. "GROUP BY usr.user_id"
	);
};

self::$ActionTable['show']['user'] = function (&$a) {
	$a['resultType'] = "record";
	$a['colDataType'] = array(
		"Subscription" => "timestamp",
		"Status" => "state",
		"Role" => "userRole",
		"Last visit" => "timestamp",
	);
	return array(
		"SELECT "
		. "usr.user_id AS 'Id', "
		. "usr.user_name AS 'Name', "
		. "usr.user_login AS 'Login', "
		. "usr.user_mail AS 'Email', "
		. "usr.user_subscription_date AS 'Subscription', "
		. "usr.user_status AS 'Status', "
		. "usr.user_role_function AS 'Role', "
		. "(SELECT t1.theme_name FROM " . $a['sqlTables']['theme_descriptor'] . " t1 WHERE t1.theme_id = usr.user_pref_theme) AS 'Theme', "
		// . "usr.user_lang AS 'Language', "
		. "(SELECT l1.lang_original_name FROM " . $a['sqlTables']['language'] . " l1 WHERE l1.lang_id = usr.user_lang) AS 'Language', "
		. "usr.user_avatar_image AS 'Avatar',"
		. "usr.user_admin_comment AS 'Comment', "
		. "usr.user_last_visit AS 'Last visit', "
		. "usr.user_last_ip AS 'Last IP',  "
		. "usr.user_timezone AS 'Timezone' " 
		. "FROM "
		. $a['sqlTables']['user'] . " usr,"
		. $a['sqlTables']['group_user'] . " gu,"
		. $a['sqlTables']['group_website'] . " gw "
		. "WHERE usr.user_id = gu.fk_user_id "
		. "AND gu.fk_group_id = gw.fk_group_id "
		. "AND gw.fk_ws_id = '" . $a['Context']['ws_id'] . "' "
		. (strlen($a['params']['name'] > 0) ? "AND usr.user_name = '" . $a['params']['name'] . "' " : "")
		. (strlen($a['params']['login'] > 0) ? "AND usr.user_login = '" . $a['params']['login'] . "' " : "")
		. (strlen($a['params']['mail'] > 0) ? "AND usr.user_mail = '" . $a['params']['mail'] . "' " : "")
		. "GROUP BY usr.user_id"
	);
};

?>