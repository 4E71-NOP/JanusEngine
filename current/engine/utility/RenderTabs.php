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

// @JanusEngine:IDE-begin
/**
 // Some definitions in order to ease the IDE work and to provide details about what is available.
 //
 @var $bts BaseToolSet
 @var $CurrentSetObj CurrentSet
 @var $ClassLoaderObj ClassLoader
 
 @var $RequestDataObj RequestData
 @var $SDDMObj DalFacade
 @var $SqlTableListObj SqlTableList
 
 @var $StringFormatObj StringFormat
 @var $MapperObj Mapper
 @var $DocumentDataObj DocumentData
 @var $ThemeDataObj ThemeData
 @var $UserObj User
 @var $WebSiteObj WebSite
 
 @var $CMObj ConfigurationManagement
 @var $LMObj LogManagement
 
 @var $InteractiveElementsObj InteractiveElements
 @var $RenderTablesObj RenderTables
 
 @var $Content String
 @var $Block String
 @var $infos array
 @var $l String
 
 */
//
// @JanusEngine:IDE-end


class RenderTabs {
	private static $Instance = null;

	public function __construct() {}
	
	/**
	 * Singleton : Will return the instance of this class.
	 * @return RenderTabs
	 */
	public static function getInstance() {
		if (self::$Instance == null) {
			self::$Instance = new RenderTabs ();
		}
		return self::$Instance;
	}

	public function render($infos, $T) {
		$CurrentSetObj = CurrentSet::getInstance();
		$ThemeDataObj = $CurrentSetObj->ThemeDataObj;
		
		$tab_infos = &$T['ContentInfos'];
		$contentCfg = &$T['ContentCfg']['tabs'];
// 		$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => "ContentCfg = " . $bts->StringFormatObj->arrayToString($contentCfg) ));
		
		
		$widthA = $ThemeDataObj->getThemeBlockEntry($infos['blockT'], 'tab_a_width');
		$widthC = $ThemeDataObj->getThemeBlockEntry($infos['blockT'], 'tab_c_width');
		$widthB = floor(($tab_infos['Width']-(($widthA+$widthC)*$tab_infos['NbrOfTabs'])) / $tab_infos['NbrOfTabs']);
		$widthD = $widthA + $widthB + $widthC;
		
		$HeightABCD = $ThemeDataObj->getThemeBlockEntry($infos['blockT'], 'tab_height');
		
		$c_id_a = $tab_infos['GroupName']."_".$tab_infos['CellName']."_a"; // decoration
		$c_id_b = $tab_infos['GroupName']."_".$tab_infos['CellName']."_b";
		$c_id_c = $tab_infos['GroupName']."_".$tab_infos['CellName']."_c";
		$c_id_d = $tab_infos['GroupName']."_".$tab_infos['CellName']."_d"; // réactif
		
		$tab = array();
		$tab['1'] = "visible";	$tab['2'] = "hidden";
		$tab['3'] = $tab['4'] = $tab['5'] = $tab['6'] = $tab['7'] = $tab['8'] = $tab['9'] = $tab['10'] = &$tab['2'];
		
		$Content = "<div id='table_" . $tab_infos['GroupName'] . "' "
			. "style='display:grid; "
				. "grid-auto-flow:column; "
				. "grid-auto-columns:auto; "
				. "position:sticky; "
				. "top:0; "
			. "'>\r";
		
		$TabPosDim = array();
		for ( $i = 1 ; $i <= $tab_infos['NbrOfTabs'] ; $i++ ) {
			$TabPosDim[$i]['pa'] = ($widthD*($i-1));
			$TabPosDim[$i]['pb'] = ($widthA+($widthD*($i-1)));
			$TabPosDim[$i]['pc'] = (($widthA + $widthB)+($widthD*($i-1)));
			$TabPosDim[$i]['da'] = $widthA;
			$TabPosDim[$i]['db'] = $widthB;
			$TabPosDim[$i]['dc'] = $widthC;
			$TabPosDim[$i]['dd'] = $widthD;
			
			if ( $i == $tab_infos['NbrOfTabs'] ) {
				$compensation =  $tab_infos['Width'] - ($widthD * $tab_infos['NbrOfTabs']);
				$TabPosDim[$i]['pc'] += $compensation;
				$TabPosDim[$i]['db'] += $compensation;
				$TabPosDim[$i]['dd'] += $compensation;
			}		//Compensate sub pixel calculations that does NOT end well. Like 2+2 = 3.99999e1 (Thank you Chrome!!! You cunt!!!) 
		}
		
		for ( $i = 1 ; $i <= $tab_infos['NbrOfTabs'] ; $i++ ) {
			$type = ( $i == 1 ) ? "up" : "down";
			$TabFullName = "TabsData_".$tab_infos['GroupName'].$tab_infos['CellName'].$tab_infos['DocumentName'];
			
			if ( $tab_infos['TabBehavior'] == 1 ) {
				$onMouseOverOut = "" 
				. "onmouseover=\"javascript:tm.TabStyleManagement ( 0 , 0 , ".$TabFullName." , '".$tab_infos['GroupName']."' , '".$tab_infos['DocumentName']."', ".$i." );\" "
				. "onmouseout=\"javascript:tm.TabStyleManagement ( 0 , 1 , ".$TabFullName." , '".$tab_infos['GroupName']."' , '".$tab_infos['DocumentName']."', ".$i." );\"	";
			}
			
			$Block = $ThemeDataObj->getThemeName().$infos['block'];

			$Content .= 
			"<div id='tabgroup_" . $tab_infos['GroupName'] . "_" . $i . "' "
				. "style='"
					. "display:grid; "
					. "grid-template-columns:" . $TabPosDim[$i]['da'] . "px minmax(0, auto) " . $TabPosDim[$i]['dc'] . "px; "
					. "grid-template-rows:" . $HeightABCD . "px; "
					. "grid-row:1; grid-column:" . $i . "; "
					. "'>\r"  
				. "<div id='" . $c_id_a . $i . "' class='" . $Block . "_tab_" . $type . "_a' style='table_AdmGr:" . $TabPosDim[$i]['da'] . "px; height:" . $HeightABCD . "px;'>\r</div>\r" 
				. "<div id='" . $c_id_b . $i . "' class='" . $Block . "_tab_" . $type . "_b' style='height:" . $HeightABCD . "px;'>\r"
					. "<span style='text-align:center; line-height:" . $HeightABCD . "px;'>" . $tab_infos["tabTxt" . $i] . "</span>\r"
				. "</div>\r"
				. "<div id='" . $c_id_c . $i . "' class='" . $Block . "_tab_" . $type . "_c' style='width:" . $TabPosDim[$i]['dc'] . "px; height:" . $HeightABCD . "px;'>\r</div>\r"
			. "</div>\r"	// Closing group
			. "<div id='" . $c_id_d . $i . "' style='height: " . $HeightABCD . "px; grid-row:1; grid-column:" . $i . ";' "
				. "onClick=\"javascript:tm.TabStyleManagement ( 1 , 0 , " . $TabFullName . ", '" . $tab_infos['GroupName'] . "','" . $tab_infos['DocumentName'] . "', " . $i . " );" . ((strlen($contentCfg[$i]['onClickExec'] ?? '') > 0) ? $contentCfg[$i]['onClickExec'] : '') . "\" "
				. $onMouseOverOut
			. ">\r</div>\r"	// Closing overlay
			;
		}
		
		$Content .= "</div>\r";	// Closing tabbar
		
		$JavaScriptTable = "\rvar TabsData_".$tab_infos['GroupName'].$tab_infos['CellName'].$tab_infos['DocumentName']." = {\r
		'hostDiv' : 'table_".$tab_infos['GroupName']."',
		'tabsNbr' :'".$tab_infos['NbrOfTabs']."',
		'size' : { 'a':'".$TabPosDim['1']['da']."', c:'".$TabPosDim['1']['dc']."',},\r
		'styles' : {\r
			'up':	{	'Styla':'".$Block."_tab_up_a',		'Stylb':'".$Block."_tab_up_b',		'Stylc':'".$Block."_tab_up_c',	},\r
			'down':	{	'Styla':'".$Block."_tab_down_a',	'Stylb':'".$Block."_tab_down_b',	'Stylc':'".$Block."_tab_down_c',},\r
			'hover':{	'Styla':'".$Block."_tab_hover_a',	'Stylb':'".$Block."_tab_hover_b',	'Stylc':'".$Block."_tab_hover_c',},\r
		},\r
		'elements': {\r";
		
		for ( $i = 1 ; $i <= $tab_infos['NbrOfTabs'] ; $i++ ) {
			if ( $i == 1 ) { $selection = 1; }
			else { $selection = 0; }
			$JavaScriptTable .= "\"".$tab_infos['GroupName']."_".$tab_infos['CellName'].$i."\": {
			'cibleDoc':'".$tab_infos['GroupName']."_".$tab_infos['DocumentName'].$i."',
			'isSelected':'".$selection."',
			'HoverState':'0',
			'up': {		'ida':'".$c_id_a.$i."',	'idb':'".$c_id_b.$i."',	'idc':'".$c_id_c.$i."', },\r
			'down': {	'ida':'".$c_id_a.$i."',	'idb':'".$c_id_b.$i."',	'idc':'".$c_id_c.$i."', },\r
			'hover': {	'ida':'".$c_id_a.$i."',	'idb':'".$c_id_b.$i."',	'idc':'".$c_id_c.$i."', },\r
			'sup': {	'idd':'".$c_id_d.$i."', },\r
		},\r
		";
		}
		$JavaScriptTable .= "	\r},\r}\r";

		$JavaScriptTableLength = strlen($JavaScriptTable) - 2;
		$JavaScriptTable = substr( $JavaScriptTable, 0 , $JavaScriptTableLength) . "\r};\r";
		
		$GeneratedScriptObj = $CurrentSetObj->GeneratedScriptObj;
		$GeneratedScriptObj->insertString('JavaScript-Init', "var tm = new TabsManagement();");
		$GeneratedScriptObj->insertString('JavaScript-OnLoad', "\ttm.InitTabs (TabsData_".$tab_infos['GroupName'].$tab_infos['CellName'].$tab_infos['DocumentName'].");");
		$GeneratedScriptObj->insertString('JavaScript-Data', $JavaScriptTable);

		switch ( $tab_infos['RenderMode'] ) {
			case 0:
				echo $Content;
				unset ($Content);
				break;
			case 1:
				return $Content;
				break;
		}
	}
}
?>