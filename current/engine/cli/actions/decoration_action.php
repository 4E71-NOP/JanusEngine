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
//	Decoration
//--------------------------------------------------------------------------------
self::$ActionTable['add']['decoration']			= function (&$a) {
	switch ($a['params']['type']) {
		//@formatter:off
		case _DECO_MENU_ :		$targetTable = "deco_10_menu";			$idv = "10_id";			break;
		case _DECO_CALIGRAPH_:	$targetTable = "deco_20_caligraph";		$idv = "20_id";			break;
		case _DECO_1DIV_:		$targetTable = "deco_30_1_div";			$idv = "30_id";			break;
		case _DECO_ELEGANCE_:	$targetTable = "deco_40_elegance";		$idv = "40_id";			break;
		case _DECO_EXQUISITE_:	$targetTable = "deco_50_exquisite";		$idv = "50_id";			break;
		case _DECO_ELYSION_:	$targetTable = "deco_60_elysion";		$idv = "60_id";			break;
		//@formatter:on
	}

	$vl = &$a['listVars'][$a['params']['type']];
	$a['values2'] = "";
	$bts = BaseToolSet::getInstance();

	// $l = &$a['params'][$idv];

	foreach ($vl as $V) {
		if (strlen($a['params'][$V] ?? '') != 0) {
			$a['values2'] .= "('" . $bts->SDDMObj->createUniqueId() . "','" . $a['params']['id'] . "','" . $V . "','" . $a['params'][$V] . "'),";
			// $l++;
		}
	}
	$a['values2'] = substr($a['values2'], 0, -1);
	$a['columns2'] = "deco_line_number, fk_deco_id, deco_variable_name, deco_value";

	return array(
		"INSERT INTO " . $a['sqlTables']['decoration'] . " (" . $a['columns'] . ") VALUES (" . $a['values'] . ");",
		"INSERT INTO " . $a['sqlTables'][$targetTable] . " (" . $a['columns2'] . ") VALUES " . $a['values2'] . ";",
	); 
};

self::$ActionTable['show']['decorations']	= function (&$a) { 
	$a['resultType'] = "table";
	$a['colDataType'] = array(
		"State" => "online",
		"Type" => "decoration",
	);
	return array(
		"SELECT "
			. "d.deco_name AS 'Name', "
			. "d.deco_state AS 'State', "
			. "d.deco_type AS 'Type' "
			. "FROM "
			. $a['sqlTables']['decoration'] . " d "
			. "ORDER BY d.deco_name;"
	); 
};

self::$ActionTable['show']['decoration']	= function (&$a) { 
	$a['resultType'] = "record";
	$a['colDataType'] = array(
		"State" => "online",
		"Type" => "decoration",
	);
	// TODO check if GROUP_CONCAT has the same syntaxe acrosse multiple DB systems (MariaDb, Postgres, DB2).
	return array(
		"SELECT "
			. "d.deco_name AS 'Name', "
			. "d.deco_state AS 'State', "
			. "d.deco_type AS 'Type', "
			. "CASE d.deco_type "
			. "WHEN 10 THEN (SELECT GROUP_CONCAT(d2.deco_variable_name, '=', d2.deco_value) FROM Jet_deco_10_menu d2 WHERE d2.fk_deco_id = d.deco_id) "
			. "WHEN 20 THEN (SELECT GROUP_CONCAT(d2.deco_variable_name, '=', d2.deco_value) FROM Jet_deco_20_caligraph d2 WHERE d2.fk_deco_id = d.deco_id) "
			. "WHEN 30 THEN (SELECT GROUP_CONCAT(d2.deco_variable_name, '=', d2.deco_value) FROM Jet_deco_30_1_div d2 WHERE d2.fk_deco_id = d.deco_id) "
			. "WHEN 40 THEN (SELECT GROUP_CONCAT(d2.deco_variable_name, '=', d2.deco_value) FROM Jet_deco_40_elegance d2 WHERE d2.fk_deco_id = d.deco_id) "
			. "WHEN 50 THEN (SELECT GROUP_CONCAT(d2.deco_variable_name, '=', d2.deco_value) FROM Jet_deco_50_exquisite d2 WHERE d2.fk_deco_id = d.deco_id) "
			. "WHEN 60 THEN (SELECT GROUP_CONCAT(d2.deco_variable_name, '=', d2.deco_value) FROM Jet_deco_60_elysion d2 WHERE d2.fk_deco_id = d.deco_id) "
			. "END AS 'Content' "
			. "FROM "
			. $a['sqlTables']['decoration'] . " d "
			. "WHERE 1=1 "
			. (strlen($a['params']['name'] > 0) ? "AND d.deco_name = '" . $a['params']['name'] . "' " : "")
			. (($a['params']['type'] > 0) ? "AND d.deco_type = '" . $a['params']['type'] . "' " : "")
			. "ORDER BY d.deco_name;"
	); 
};

?>