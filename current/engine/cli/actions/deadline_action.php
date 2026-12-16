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
//	Deadline
//--------------------------------------------------------------------------------
//@formatter:off
self::$ActionTable['add']['deadline']		= function (&$a) { return array("INSERT INTO "	. $a['sqlTables']['deadline']	. " (" . $a['columns'] . ") VALUES (" . $a['values'] . ");"); };
self::$ActionTable['update']['deadline']	= function (&$a) { return array("UPDATE "		. $a['sqlTables']['deadline']	. " SET " . $a['equalities'] . " WHERE deadline_id = '" . $a['params']['deadline_id'] . "';"); };
self::$ActionTable['disable']['deadline']	= function (&$a) { return array("UPDATE "		. $a['sqlTables']['deadline']	. " SET deadline_state=0 	WHERE deadline_id = '"		. $a['params']['id'] . "';"); };
self::$ActionTable['delete']['deadline']	= function (&$a) { return array("UPDATE "		. $a['sqlTables']['deadline']	. " SET deadline_state=2 	WHERE deadline_id = '"		. $a['params']['id'] . "';"); };
//@formatter:on

self::$ActionTable['show']['deadlines']	= function (&$a) { 
	$a['resultType'] = "table";
	$a['colDataType'] = array(
		"State" => "online",
		"Creation date" => "timestamp",
		"End" => "timestamp",
	);
	return array(
		"SELECT "
			. "deadline_name AS 'Name', "
			. "deadline_title AS 'Title', "
			. "deadline_state AS 'State', "
			. "deadline_creation_date AS 'Creation date', "
			. "deadline_end_date AS 'End' "
			. "FROM "
			. $a['sqlTables']['deadline'] . " dl "
			. "WHERE dl.fk_ws_id = '" . $a['Context']['ws_id'] . "' "
			. "ORDER BY dl.deadline_name;"
	); 
};

self::$ActionTable['show']['deadline']	= function (&$a) { 
	$a['resultType'] = "record";
	$a['colDataType'] = array(
		"State" => "online",
		"Creation date" => "timestamp",
		"End" => "timestamp",
	);
	return array(
		"SELECT "
			. "deadline_name AS 'Name', "
			. "deadline_title AS 'Title', "
			. "deadline_state AS 'State', "
			. "deadline_creation_date AS 'Creation date', "
			. "deadline_end_date AS 'End' "
			. "FROM "
			. $a['sqlTables']['deadline'] . " dl, "
			. $a['sqlTables']['website'] . " ws "
			. "WHERE dl.fk_ws_id = '" . $a['Context']['ws_id'] . "' "
			. "AND dl.fk_ws_id = ws.ws_id "
			. (strlen($a['params']['name'] > 0) ? "AND dl.deadline_name = '" . $a['params']['name'] . "' " : "")
			. (strlen($a['params']['title'] > 0) ? "AND dl.deadline_title = '" . $a['params']['title'] . "' " : "")
			. "ORDER BY dl.deadline_name;"
	); 
};

?>