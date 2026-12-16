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
//	Group
//--------------------------------------------------------------------------------
//@formatter:off
self::$ActionTable['add']['group'] = function (&$a) { return array(
		"INSERT INTO " . $a['sqlTables']['group'] . " (" . $a['columns'] . ") VALUES (" . $a['values'] . ");",
		"INSERT INTO " . $a['sqlTables']['group_website'] . " VALUES ('" . $a['params']['group_webws_id'] . "', '" . $a['Context']['ws_id'] . "', '" . $a['params']['id'] . "', '1' );"
	); 
};

self::$ActionTable['update']['group']	= function (&$a) { return array("UPDATE " . $a['sqlTables']['group']	. " SET " . $a['equalities'] . " WHERE group_id = '"	. $a['params']['group_id'] . "';"); };
self::$ActionTable['disable']['group']	= function (&$a) { return array("UPDATE " . $a['sqlTables']['group']	. " SET group_state=0		WHERE group_id = '"			. $a['params']['id'] . "';"); };
self::$ActionTable['delete']['group']	= function (&$a) { return array("UPDATE " . $a['sqlTables']['group']	. " SET group_state=2		WHERE group_id = '"			. $a['params']['id'] . "';"); };

self::$ActionTable['show']['groups']	= function (&$a) { 
	$a['resultType'] = "table";
	$a['colDataType'] = array(
			"Name" => "text",
			"Tag" => "groupTag",
	);
	return array(
		"SELECT "
			. "grp.group_name AS 'Name', "
			. "grp.group_title 'Title', "
			. "grp.group_desc 'Description' "
			. "FROM "
			. $a['sqlTables']['group'] . " grp, "
			. $a['sqlTables']['group_website'] . " wg "
			. "WHERE wg.fk_ws_id = '" . $a['Context']['ws_id'] . "' "
			. "AND grp.group_id = wg.fk_group_id "
			. "AND grp.group_name != 'Server_owner' "
			. "ORDER BY grp.group_name;"
	); 
};

self::$ActionTable['show']['group']	= function (&$a) { 
	$a['resultType'] = "record";
	$a['colDataType'] = array(
			"Name" => "text",
			"Tag" => "groupTag",
	);
	return array(
		"SELECT "
			. "grp.group_name AS 'Name', "
			. "(SELECT g1.group_name FROM " . $a['sqlTables']['group'] . " g1 WHERE g1.group_id = grp.group_parent) AS 'Parent', "
			. "grp.group_title 'Title', "
			. "grp.group_tag 'Tag', "
			. "grp.group_file 'File', "
			. "grp.group_desc 'Description' "
			. "FROM "
			. $a['sqlTables']['group'] . " grp, "
			. $a['sqlTables']['group_website'] . " wg "
			. "WHERE wg.fk_ws_id = '" . $a['Context']['ws_id'] . "' "
			. "AND grp.group_id = wg.fk_group_id "
			. "AND grp.group_name != 'Server_owner' "
			. "AND grp.group_name = '" . $a['params']['name'] . "' "
			. "ORDER BY grp.group_name;"
	); 
};

?>