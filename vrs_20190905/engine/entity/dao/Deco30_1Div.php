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


class Deco30_1Div implements Deco {
	private $Deco30_1Div = array ();
	public function __construct() {
	}
	public function getDeco30_1DivDataFromDB($id) {
		$bts = BaseToolSet::getInstance();
		$CurrentSetObj = CurrentSet::getInstance();
		$bts->LMObj->msgLog( array( 'level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : Start"));
		$res = true;
		
		$dbquery = $bts->SDDMObj->query ( "
			SELECT *
			FROM " . $CurrentSetObj->SqlTableListObj->getSQLTableName ('deco_30_1_div') . "
			WHERE fk_deco_id = '" . $id . "'
			;" );
		if ( $bts->SDDMObj->num_row_sql($dbquery) != 0 ) {
			$bts->LMObj->msgLog( array( 'level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : Loading data for deco_30_1_div id=".$id));
			while ( $dbp = $bts->SDDMObj->fetch_array_sql ( $dbquery ) ) {
				$this->Deco30_1Div[$dbp['deco_variable_name']] = $dbp['deco_value'];
			}
		}
		else {
			$bts->LMObj->msgLog( array( 'level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : No rows returned for deco_30_1_div id=".$id));
			$res = false;
		}
		
		$bts->LMObj->msgLog( array( 'level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : End"));
		return $res;
	}

	//@formatter:off
	public function getDeco30_1DivEntry ($data) { return $this->Deco30_1Div[$data]; }
	public function getDeco30_1Div() { return $this->Deco30_1Div; }
	public function setDeco30_1DivEntry ($entry, $data) { 
		if ( isset($this->Deco30_1Div[$entry])) { $this->Deco30_1Div[$entry] = $data; }	//DB Entity objects do NOT accept new columns!  
	}
	public function setDeco30_1Div($Deco30_1Div) { $this->Deco30_1Div = $Deco30_1Div; }

	// --------------------------------------------------------------------------------------------
	// Interface contract
	public function getDecoDataFromDB($id){
		return $this->getDeco30_1DivDataFromDB($id);
	}
	
	public function getDecoEntry ($data) { return $this->Deco30_1Div[$data]; }
	public function getDeco() { return $this->Deco30_1Div; }
	public function setDecoEntry ($entry, $data) { 
		if ( isset($this->Deco30_1Div[$entry])) { $this->Deco30_1Div[$entry] = $data; }	//DB Entity objects do NOT accept new columns!  
	}
	public function setDeco($Deco30_1Div) { $this->Deco30_1Div = $Deco30_1Div; }

	//@formatter:off
}
?>