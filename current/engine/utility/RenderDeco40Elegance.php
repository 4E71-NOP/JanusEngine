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

class RenderDeco40Elegance implements RenderDeco {
	private static $Instance = null;
	
	private function __construct(){}
	
	/**
	 * Singleton : Will return the instance of this class.
	 * @return RenderDeco40Elegance
	 */
	public static function getInstance() {
		if (self::$Instance == null) {
			self::$Instance = new RenderDeco40Elegance();
		}
		return self::$Instance;
	}
	
	public function render ( $infos ){
		$bts = BaseToolSet::getInstance();
		$CurrentSetObj = CurrentSet::getInstance();
		$ThemeDataObj = $CurrentSetObj->ThemeDataObj;
		
		$bts->LMObj->msgLog( array( 'level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " Start"), false );
		
		$mn = $infos['module']['module_name'];
		$TN = $ThemeDataObj->getThemeName();
		if (!isset($infos['module_z_index'])) { $infos['module_z_index'] = 1; }

		$Content = "";

		$bts->LMObj->msgLog( array( 'level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . "Theme name =`".$TN."`"));
		$B = $ThemeDataObj->getThemeDataEntry($infos['block'].'G');
		$mcn = $infos['module']['module_container_name'];
		$Block = $infos['block'];
		switch ($infos['module_display_mode']) {
			case "bypass":
				$bts->LMObj->msgLog( array( 'level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " display module mode is 'bypass'"));
				break;
			case "normal":
				$bts->LMObj->msgLog( array( 'level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " display module mode is 'normal'"));
				break;
			case "menu":
				$bts->LMObj->msgLog( array( 'level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " display module mode is 'menu' : ".$mn));
				$B = $ThemeDataObj->getThemeDataEntry($infos['block'].'M');
				$mcn .= "_" . $infos['module']['module_name'];
				$Block .= "M";
				break;
		}
		
		$DivIdList = array();
		$DivList = array ( "ex11", "ex12", "ex13", "ex21", "ex22", "ex23", "ex31", "ex32", "ex33" );
		foreach ( $DivList as $A ) { $DivIdList[$A] = "id='" . $mn . "_" . $A . "' "; }
		
		$Content .= "
		<!-- _______________________________________ Decoration of module ".$mn." (Begin) _______________________________________ -->\r
		";
		$containerWidth		= (isset($infos['forcedWidth'])) ? ("width:" . $infos['forcedWidth'] . "px;") : "";
		$containerHeight	= (isset($infos['forcedHeight'])) ? ("height:" . $infos['forcedHeight'] . "px;") : "height: 100%;";
		$containerStyle .= $containerWidth . $containerHeight
			. "display:grid; "
			. "grid-template-columns:" . $B['ex11_x'] . "px 1fr " . $B['ex13_x'] . "px; "
			. "grid-template-rows:" . $B['ex11_y'] . "px 1fr " . $B['ex31_y'] . "px; "
			. ((strlen($infos['module']['module_container_style'] ?? '') > 0 ) ? " " . $infos['module']['module_container_style'] . ";" : "");
			;

		$Content .= "<div id='" . $mcn . "' style='" . $containerStyle . "' class='" . $TN . $infos['block'] . "'>\r"
			. "<div " . $DivIdList['ex11'] . " class='" . $TN . $Block . "_ex11' style='width: " . $B['ex11_x'] . "px; 			height:" . $B['ex11_y'] . "px;		z-index: " . $infos['module_z_index'] . ";'></div>\r"
			. "<div " . $DivIdList['ex12'] . " class='" . $TN . $Block . "_ex12' style='										height:" . $B['ex12_y'] . "px;		z-index: " . $infos['module_z_index'] . ";'></div>\r"
			. "<div " . $DivIdList['ex13'] . " class='" . $TN . $Block . "_ex13' style='width: " . $B['ex13_x'] . "px;			height:" . $B['ex13_y'] . "px;		z-index: " . $infos['module_z_index'] . ";'></div>\r"
			. "<div " . $DivIdList['ex21'] . " class='" . $TN . $Block . "_ex21' style='width: " . $B['ex21_x'] . "px;												z-index: " . $infos['module_z_index'] . ";'></div>\r"
			. "<div " . $DivIdList['ex23'] . " class='" . $TN . $Block . "_ex23' style='width: " . $B['ex23_x'] . "px;												z-index: " . $infos['module_z_index'] . ";'></div>\r"
			. "<div " . $DivIdList['ex31'] . " class='" . $TN . $Block . "_ex31' style='width: " . $B['ex31_x'] . "px; 			height:" . $B['ex31_y'] . "px;		z-index: " . $infos['module_z_index'] . ";'></div>\r"
			. "<div " . $DivIdList['ex32'] . " class='" . $TN . $Block . "_ex32' style='										height:" . $B['ex32_y'] . "px;		z-index: " . $infos['module_z_index'] . ";'></div>\r"
			. "<div " . $DivIdList['ex33'] . " class='" . $TN . $Block . "_ex33' style='width: " . $B['ex33_x'] . "px; 			height:" . $B['ex33_y'] . "px;		z-index: " . $infos['module_z_index'] . ";'></div>\r"
			. "<div " . $DivIdList['ex22'] . " class='" . $TN . $Block . "_ex22' style='																			z-index: " . $infos['module_z_index'] . "; overflow: auto;'>\r"
			. "<!-- _______________________________________ Decoration of module ".$mn." (end)_______________________________________ -->\r"
			;

		$bts->LMObj->msgLog( array( 'level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " End"), false );
		
		switch ( $infos['mode'] ) {
			case 0 :	echo $Content;		break;
			case 1 :	return $Content;	break;
		}
	}
}