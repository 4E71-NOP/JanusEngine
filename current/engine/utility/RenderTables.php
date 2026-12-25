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


class  RenderTables
{
	private static $Instance = null;
	private $javascriptAlreadyIncluded = false;

	private $Dimension = array();
	private function __construct() {}

	/**
	 * Singleton : Will return the instance of this class.
	 * @return RenderTables
	 */
	public static function getInstance()
	{
		if (self::$Instance == null) {
			self::$Instance = new RenderTables();
		}
		return self::$Instance;
	}

	/**
	 * Takes the array and render it as a chart (option : with tabs).<br>
	 * The renderer is reactive to specific definitions in the array. Ex: $myArray[1][2][3][cc] is defining the caption class<br>
	 * <br>
	 * <b>TD level:</b><br>
	 * cc : Defines caption class.<br>
	 * b  : Enables bold font.<br>
	 * class : if not empty tells the renderer to use the specified classname for a cell.<br>
	 * DEPRECATED tc : Defines font size.<br>
	 * DEPRECATED sc : Defines the "selection class" when hover.<br>
	 * <br>
	 * <b>TR level:</b><br>
	 * link : Enable the TR to be clickable as a link
	 * 
	 * @param array $infos
	 * @param array $T
	 * @return string
	 * 
	 */
	public function render($infos, $T)
	{
		// 		$T as Table containing all needed information for rendering the table and tabs.
		$bts = BaseToolSet::getInstance();
		$CurrentSetObj = CurrentSet::getInstance();
		error_reporting(0);
		
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " Start"));
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => "infos = " . $bts->StringFormatObj->arrayToString($infos) ));

		$Content = "<!-- Render Table Begin -->\r"
			. "<div "
			. "style='"
				. "display:grid; "
				. "grid-template-rows: minmax(32px, auto) 1fr; "
// 				. "height: 100vh; "
// 				. "overflow: hidden; "
			."'>\r";
		if ($T['ContentInfos']['NbrOfTabs'] == 0) {
			$T['ContentInfos']['NbrOfTabs'] = 1;
		}
		if ($T['ContentInfos']['EnableTabs'] != 0) {
			$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " Tabs are enabled"));
			if ($this->javascriptAlreadyIncluded == false) {
				$CurrentSetObj->GeneratedScriptObj->insertString('JavaScript-File', "current/engine/javascript/lib_TabsManagement.js");
				$this->javascriptAlreadyIncluded = true;
			}
			$Content .= $bts->RenderTabsObj->render($infos, $T);
		}

		// --------------------------------------------------------------------------------------------
		//
		//	Preparation of styles
		//
		// --------------------------------------------------------------------------------------------
		// $CurT = Current Tab
		// $CurL = Current Line
		// $CurC = Current Cell
		$ADC = &$T['ContentCfg'];
		$AD = &$T['Content'];
		$CI = &$T['ContentInfos'];
		$CI['HighLightTypeBackup'] = $CI['HighLightType'];

		$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " A dataset is on the bench. Let's get to work!"));
		$Block = $CurrentSetObj->ThemeDataObj->getThemeName() . $infos['block'];

		$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => " CI = " . $bts->StringFormatObj->arrayToString($CI) ));

		$this->Dimension = array(
			"Height"	=>	($CI['Height']		> 0) ? array("css" => "height",		"val" => $CI['Height'])		: array("css" => "","val" => 0),
			"Width"		=>	($CI['Width']		> 0) ? array("css" => "width",		"val" => $CI['width'])		: array("css" => "","val" => 0),
			"MinWidth"	=>	($CI['MinWidth']	> 0) ? array("css" => "max-width",	"val" => $CI['MinWidth'])	: array("css" => "","val" => 0),
			"MaxWidth"	=>	($CI['MaxWidth']	> 0) ? array("css" => "max-width",	"val" => $CI['MaxWidth'])	: array("css" => "","val" => 0),
			"MinHeight"	=>	($CI['MinHeight']	> 0) ? array("css" => "min-height",	"val" => $CI['MinHeight'])	: array("css" => "","val" => 0),
			"MaxHeight"	=>	($CI['MaxHeight']	> 0) ? array("css" => "max-height",	"val" => $CI['MaxHeight'])	: array("css" => "","val" => 0),
			"Unit"		=>	$CI['Unit'],
		);
		
		if ( $this->Dimension['MinHeight']['val'] > 0 )	{if ($this->Dimension['Height']['val'] < $this->Dimension['MinHeight']['val'] )	{ $this->Dimension['Height']['val'] = $this->Dimension['MinHeight']['val']; }	}
		if ( $this->Dimension['MaxHeight']['val'] > 0 )	{if ($this->Dimension['Height']['val'] > $this->Dimension['MaxHeight']['val'] )	{ $this->Dimension['Height']['val'] = $this->Dimension['MaxHeight']['val']; }	}
		if ( $this->Dimension['MinWidth']['val'] > 0 )	{if ($this->Dimension['Width']['val']  < $this->Dimension['MinWidth']['val'] )	{ $this->Dimension['Width']['val']  = $this->Dimension['MinWidth']['val'];  }	}
		if ( $this->Dimension['MaxWidth']['val'] > 0 )	{if ($this->Dimension['Width']['val']  > $this->Dimension['MaxWidth']['val'] )	{ $this->Dimension['Width']['val']  = $this->Dimension['MaxWidth']['val'];  }	}
		
		$TableWidth	= $this->Dimension['Width'];
		$visibility	= ($infos['initial_visibility']) ? $infos['initial_visibility'] : "visible";

		$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => "CI = " . $bts->StringFormatObj->arrayToString($this->Dimension) ));
		
		if ($CI['EnableTabs'] != 0) {
			$Content .= "<div id='AD_" . $CI['GroupName'] . "_" . $CI['DocumentName'] 
			. "' class='" . $Block . "_tabFrame' "
			. "style='"
			. "padding:0px; "
			. "margin:0px; "
// 			. "min-height:0px; "
// 			. "overflow-y:auto; "
			. "'>\r"
			;
		}

		// --------------------------------------------------------------------------------------------
		//
		//	Display
		//
		for ($CurT = 1; $CurT <= $CI['NbrOfTabs']; $CurT++) {
			$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " : Start of tab :" . $CurT));
			
			// If a tab contains only 1 line and only 1 column, it's not necessary to create a table.
			$mode = "table";
			if ( $ADC['tabs'][$CurT]['NbrOfLines'] == 1 && $ADC['tabs'][$CurT]['NbrOfCells'] == 1) {
				$mode = "bareContent";
			}

			$visibility = ($CurT > 1) ? "visibility:hidden; display:none;" : "visibility:visible; display:contents;";
			$tabName = $CI['GroupName'] . "_" . $CI['DocumentName'] . $CurT;

			// EnableTabs means several tabs.
			if ($CI['EnableTabs'] != 0) {
				$Content .= "<div id='" . $tabName . "' class='" . $Block . "_Table01' style='display:block; overflow:auto; " . $visibility . " " . $this->getDim('MaxHeight') . " " . $this->getDim('Height') . "'>\r"; // "overflow:auto;'>\r";
			}
			
			switch ($mode){
				case "table":
					$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " : multiple cell content ont tab " . $CurT . " " . $tabName));
					$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " Legend for Tab " . $tabName . " is " . $ADC['tabs'][$CurT]['TableCaptionPos']));
					switch ($ADC['tabs'][$CurT]['TableCaptionPos']) {
							case 1:		$ADC['tabs'][$CurT]['legendClasses'] .= $Block . _CLASS_TBL_LGND_TOP_;												break; // top
							case 2:		$ADC['tabs'][$CurT]['legendClasses'] .= $Block . _CLASS_TBL_LGND_LEFT_;												break; // left
							case 3:		$ADC['tabs'][$CurT]['legendClasses'] .= $Block . _CLASS_TBL_LGND_RIGHT_;											break; // right
							case 4:		$ADC['tabs'][$CurT]['legendClasses'] .= $Block . _CLASS_TBL_LGND_BOTTOM_;											break; // bottom
							case 5:		$ADC['tabs'][$CurT]['legendClasses'] .= $Block . _CLASS_TBL_LGND_LEFT_ . " " . $Block . _CLASS_TBL_LGND_RIGHT_;		break; // left&right
							case 6:		$ADC['tabs'][$CurT]['legendClasses'] .= $Block . _CLASS_TBL_LGND_TOP_ . " " . $Block . _CLASS_TBL_LGND_BOTTOM_;		break; // top&bottom
					}
					
// 					unset($A);
					$i = 0;
					if (isset($ADC['tabs'][$CurT]['colswidth'])) {
						$ListeColWidth = "<colgroup>\r";
						foreach ($ADC['tabs'][$CurT]['colswidth'] as $A) {
							$ListeColWidth .= "<col span='" . $i . "' style='width:" . floor($TableWidth * $A) . "px;'>\r";
							$i++;
						}
						$ListeColWidth .= "</colgroup>\r";
						if ($i == 0) {
							$ListeColWidth = "";
						}
					}
		
					if ($ADC['tabs'][$CurT]['NbrOfLines'] != 0) {
						$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . "ADC['tabs'][" . $CurT . "]['NbrOfLines']=" . $ADC['tabs'][$CurT]['NbrOfLines'] . "; HighLightType=" . $ADC['tabs'][$CurT]['HighLightType']));
						// 				$bts->LMObj->msgLog( array( 'level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . "ADC['tabs'][".$CurT."]['NbrOfLines']=".$ADC['tabs'][$CurT]['NbrOfLines']."; HighLightType=".$ADC['tabs'][$CurT]['HighLightType'])." ");
						// 				$bts->LMObj->msgLog( array( 'level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . "ADC"));
						if (isset($ADC['tabs'][$CurT]['HighLightType'])) {
							$CI['HighLightType'] = $ADC['tabs'][$CurT]['HighLightType'];
						}
		
						$Content .= "<table class='" . $Block . _CLASS_TABLE01_ . " " . $ADC['tabs'][$CurT]['legendClasses'] . "' style='width:100%; empty-cells: show; overflow-wrap: anywhere;'>\r" . $ListeColWidth; //table-layout: fixed; overflow:hidden;
		
						if (isset($AD[$CurT]['caption']['cont'])) {
							if (isset($AD[$CurT]['caption']['class'])) {
								$captionClass = "class='" . $AD[$CurT]['caption']['class'] . "' ";
							}
							if (isset($AD[$CurT]['caption']['syle'])) {
								$CaptionStyle = "style='" . $AD[$CurT]['caption']['style'] . "' ";
							}
							$Content .= "<caption " . $captionClass . $CaptionStyle . ">" . $AD[$CurT]['caption']['cont'] . "</caption>\r";
						}
		
						$TRidx = 0;
						for ($CurL = 1; $CurL <= $ADC['tabs'][$CurT]['NbrOfLines']; $CurL++) {
							if ($CurL == $ADC['tabs'][$CurT]['theadD']) {
								$Content .= "<thead>\r";
							}
							if ($CurL == $ADC['tabs'][$CurT]['tbodyD']) {
								$Content .= "<tbody style='display:block; width:100%; " . $this->getDim('Height') . "; overflow-y:scroll;'>\r";
							}		//display:block;
							if ($CurL == $ADC['tabs'][$CurT]['tfootD']) {
								$Content .= "<tfoot>\r";
							}
		
							$table_tr_height_value = $CurrentSetObj->ThemeDataObj->getThemeBlockEntry($infos['blockT'], "table_tr_height");
							if (empty($table_tr_height_value)) { $table_tr_height_value = _TABLE_TR_HEIGHT_; } // Fail safe
							$table_tr_height = "min-height:" . $table_tr_height_value . $CurrentSetObj->ThemeDataObj->getThemeBlockEntry($infos['blockT'], "main-unit") .";";
		
							$trLink = "";
							if (isset($AD[$CurT][$CurL]['link'])) {
								$trLink = "onclick=\"document.location = '" . $AD[$CurT][$CurL]['link'] . "';\"";
							}
							if ($CI['HighLightType'] == 1) {
								$strTR = "<tr style='vertical-align:middle; " . $table_tr_height . "' " . $trLink . " >\r";
							} else {
								$strTR = "<tr style='vertical-align:middle; " . $table_tr_height . "' " . $trLink . " >\r";
							}
							$Content .= $strTR;
		
							$TRidx = $TRidx;
							for ($CurC = 1; $CurC <= $ADC['tabs'][$CurT]['NbrOfCells']; $CurC++) {
								if ($AD[$CurT][$CurL][$CurC]['disabled'] == 0) {
									$strDeco = " class='";
									$boldB = $boldE = "";
									if ($AD[$CurT][$CurL][$CurC]['b'] == 1) {
										$boldB = "<b>";
										$boldE = "</b>";
									}
									if (isset($AD[$CurT][$CurL][$CurC]['cc'])) {
										$strDeco .= $AD[$CurT][$CurL][$CurC]['cc'];
									}
									if (isset($AD[$CurT][$CurL][$CurC]['class'])) {
										$strDeco .= $AD[$CurT][$CurL][$CurC]['class'] . " ";
									}
									if ($strDeco == " class='") {
										$strDeco = "";
									} else {
										$strDeco = substr($strDeco, 0, -1) . "'";
									}
		
									if (isset($AD[$CurT][$CurL][$CurC]['style'])) {
										$strDeco .= " style='" . $AD[$CurT][$CurL][$CurC]['style'] . "'";
									}
		
									$tdTmp = "<td" . $strDeco;
									$spanScore = 0;
									if ($AD[$CurT][$CurL][$CurC]['colspan'] != 0) {
										$spanScore += 1;
									}
									if ($AD[$CurT][$CurL][$CurC]['rowspan'] != 0) {
										$spanScore += 2;
									}
									switch ($spanScore) {
										case 1:
											$tdTmp .= " colspan='" . $AD[$CurT][$CurL][$CurC]['colspan'] . "'";
											$CurC += $AD[$CurT][$CurL][$CurC]['colspan'] - 1;
											break;
										case 2:
											$tdTmp .= " rowspan='" . $AD[$CurT][$CurL][$CurC]['rowspan'] . "'";
											break;
										case 3:
											$tdTmp .= " colspan='" . $AD[$CurT][$CurL][$CurC]['colspan'] . " rowspan='" . $AD[$CurT][$CurL][$CurC]['rowspan'] . "'";
											break;
									}
									$Content .= $tdTmp . ">" . $boldB . $AD[$CurT][$CurL][$CurC]['cont'] . $boldE . "</td>\r";
								} else {
									$Content .= "<td></td>\r";
								}
								$TRidx ^= 1;
							}
							$Content .= "</tr>\r";
							if ($CurL == $ADC['tabs'][$CurT]['theadF']) {
								$Content .= "</thead>\r";
							}
							if ($CurL == $ADC['tabs'][$CurT]['tbodyF']) {
								$Content .= "</tbody>\r";
							}
							if ($CurL == $ADC['tabs'][$CurT]['tfootF']) {
								$Content .= "</tfoot>\r";
							}
							$TRidx ^= 1;
						}
						$Content .= "</table>\r";
					}
					$CI['HighLightType'] = $CI['HighLightTypeBackup'];
					break;
					
				case "bareContent":
					$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " : One cell content on tab " . $tabName));
					$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " : Content length = " . strlen($AD[$CurT][1][1]['cont'] ?? '')));
// 					$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " : Content length = " . substr($AD[$CurT][1][1]['cont'], 0, 1024)));
					$Content .= $AD[$CurT]['1']['1']['cont'];
					break;
				}
				
				if ($CI['EnableTabs'] != 0) {
					$Content .= "</div>\r";
				}
				$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " : End of tab :" . $CurT));
		}

		if ($CI['EnableTabs'] != 0) {
			$Content .= "</div>\r";
		}

		unset(
			$CurC,
			$CurL,
			$CurT
		);
		$Content .= "</div>\r<!-- Render Table End -->\r";

		$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " : \$tab_infos['RenderMode']:" . $CI['RenderMode']));
		switch ($CI['RenderMode']) {
			case 0:
				echo ($Content);
				unset($Content);
				break;
			case 1:
				return $Content;
				break;
		}

		$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " : End"));
		error_reporting(DEFAULT_ERROR_REPORTING);
	}

	/**
	 * Returns an array with default values for renderTable->render()<br>
	 * <br>
	 * the argument <b>$infos</b> must contain at least : <br>
	 * 	- blockT as the block number for text in the theme.<br>
	 * <br>
	 * Optionnal<br> 
	 * 	- MinHeight as the minimum height of the visible table content.<br>
	 * 	- MaxHeight as the maximum height of the visible table content.<br>
	 * 	- MinWidth as the maximum width of the visible table content.<br>
	 * 	- MaxWidth as the maximum width of the visible table content.<br>
	 * 	- GroupName as the name used for id. Default 'g'.<br>
	 * 	- CellName as the name used for id. Default 'c'.<br>
	 * 	- DocumentName as the name used for id. Default 'd'.<br>
	 *  - Unit as the unit that should be used instead of the theme one. All width and height in the table will use it. Default '1fr'<br>  
	 * 
	 * @param array $infos
	 * @param number $lines
	 * @param number $NbrOfTabs
	 * @param number $TabBehavior
	 * @param number $HighLightType
	 * @param string $TabTxt
	 * @return array
	 */
	public function getDefaultDocumentConfig(&$infos, $lines = 0, $NbrOfTabs = 1, $TabBehavior = 1, $HighLightType = 1, $TabTxt = "tabTxt")
	{
		$bts = BaseToolSet::getInstance();
		$CurrentSetObj = CurrentSet::getInstance();

		$table_tr_height = $CurrentSetObj->ThemeDataObj->getThemeBlockEntry($infos['blockT'], "table_tr_height");
		if (empty($table_tr_height)) { $table_tr_height = _TABLE_TR_HEIGHT_; } // Fail safe

		$tab = array(
			"EnableTabs"		=> 1,
			"NbrOfTabs"			=> $NbrOfTabs,
			"TabBehavior"		=> $TabBehavior,
			"RenderMode"		=> 1,
			"HighLightType"		=> $HighLightType,

			"Height"			=> (isset($infos['Height']) && $infos['Height'] > 0) ? $infos['Height'] : ($lines * $table_tr_height), 
			"MinHeight"			=> (isset($infos['MinHeight']) && $infos['MinHeight'] > 0) ? $infos['MinHeight'] : 0,
			"MaxHeight"			=> (isset($infos['MaxHeight']) && $infos['MaxHeight'] > 0) ? $infos['MaxHeight'] : 0,
			"MinWidth"			=> (isset($infos['MinWidth']) && $infos['MinWidth'] > 0) ? $infos['MinWidth'] : 0,
			"MaxWidth"			=> (isset($infos['MaxWidth']) && $infos['MaxWidth'] > 0) ? $infos['MaxWidth'] : 0,
			"Unit"				=> (isset($infos['Unit']) && strlen($infos['Unit'] && '') > 0) ? $infos['Unit'] : $CurrentSetObj->ThemeDataObj->getThemeBlockEntry($infos['blockT'], "main_unit"),

			"GroupName"			=> (isset($infos['GroupName']) && strlen($infos['GroupName'] && '') > 0) ? $infos['GroupName'] : "l",
			"CellName"			=> (isset($infos['CellName']) && strlen($infos['CellName'] && '') > 0) ? $infos['CellName'] : "c",
			"DocumentName"		=> (isset($infos['DocumentName']) && strlen($infos['DocumentName'] && '') > 0) ? $infos['DocumentName'] : "d",
			
		);
		for ($i = 1; $i <= $NbrOfTabs; $i++) {
			$tab["tabTxt" . $i] = $bts->I18nTransObj->getI18nTransEntry($TabTxt . $i);
		}
		return $tab;
	}
	
	/**
	 * Return the desire'd element of the array concatenated with the unit.
	 *  
	 * @param string $elm
	 * @return string
	 */	
	private function getDim($elm) {
		$bts = BaseToolSet::getInstance();
		if (isset($this->Dimension[$elm]['val']) && $this->Dimension[$elm]['val'] > 0) {
			$str = $this->Dimension[$elm]['css'] . ":" . $this->Dimension[$elm]['val'] . $this->Dimension['Unit'] . ";";
			$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " Element " . $elm . " is rendered as '" . $str . "'"));				
			return $str;
		} else {
			$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " Nothing found for element " . $elm));
			return "";
		}
	}
	
	/**
	 * Update the tabs titles with the I18n fresh data
	 * @param array $ContentInfos
	 * @param number $NbrOfTabs
	 * @param string $TabTxt
	 */
	public function updateTabsTitle(&$ContentInfos, $NbrOfTabs, $TabTxt = "tabTxt")
	{
		$bts = BaseToolSet::getInstance();
		for ($i = 1; $i <= $NbrOfTabs; $i++) {
			$ContentInfos["tabTxt" . $i] = $bts->I18nTransObj->getI18nTransEntry($TabTxt . $i);
		}
	}

	/**
	 * Returns an array with default values for renderTable->render()
	 * @param number $lines
	 * @param number $cells
	 * @param number $legend
	 * @return array
	 */
	public function getDefaultTableConfig($lines = 10, $cells = 2, $legend = 1)
	{
		return (
			array(
				"NbrOfLines"		=>	$lines,
				"NbrOfCells"		=>	$cells,
				"TableCaptionPos"	=>	$legend,
			)
		);
	}

	/**
	 * Render a grid of divs using provided information
	 * 
	 *  - colSizeDistribution as a CSS defining the column size. Like "3fr 1fr"<br>
	 *  - contents/style as a CSS defning the style of the div.<br>
	 *  - contents/payload as the content itself.<br>
	 *  
	 *   
	 * @param array $infos
	 * @return string
	 */
	public function renderDivGrid($infos) {
		// infos nCols, nRows, Contents
		
		$Content = "<div style='display:grid; grid-template-columns:". $infos['colSizeDistribution'] . ";";

		foreach ($infos['contents'] as $A) {
			$Content .= "<div ";
			if (strlen($A['style'] ?? '') > 0 ) { $Content .= $A['style']; }
			$Content .= ">\r" . $A['payload'] . "</div>\r";
		}

		$Content .= "</div>\r";
		
		return $Content;
	}
	
}
