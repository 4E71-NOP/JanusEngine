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

class RenderDeco301Div implements RenderDeco {
	private static $Instance = null;
	
	private function __construct(){}
	
	/**
	 * Singleton : Will return the instance of this class.
	 * @return RenderDeco301Div
	 */
	public static function getInstance() {
		if (self::$Instance == null) {
			self::$Instance = new RenderDeco301Div();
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
				$mcn .= "_" . $infos['module']['module_name'];
				$Block .= "M";
				break;
		}
		
		$ThemeDataObj->setThemeDataEntry('module_internal_width', $L['dim_x_ex22'] - 16);
		$ThemeDataObj->setThemeDataEntry('module_internal_height', $L['dim_y_ex22'] - 16);
		
		$DivIdList['one_div'] = "id='" . $mn . "_one_div' ";
		
		$Content = "
		<!-- _______________________________________ Decoration of module ".$mn." (Begin) _______________________________________ -->\r
		";

		$containerWidth		= (isset($infos['forcedWidth'])) ? ("width:" . $infos['forcedWidth'] . "px;") : "";
		$containerHeight	= (isset($infos['forcedHeight'])) ? ("height:" . $infos['forcedHeight'] . "px;") : "height: 100%;";
		$containerStyle .= $containerWidth . $containerHeight
			. ((strlen($infos['module']['module_container_style'] ?? '') > 0 ) ? " " . $infos['module']['module_container_style'] . ";" : "");
			;
			$Content .= "<div id='" . $mcn . "' style='" . $containerStyle ."' class='" . $TN . $infos['block']."'>\r"
				. "<div " . $DivIdList['one_div'] . " class='" . $TN . $Block . "_1_div " . $TN . $infos['block'] . "_t" . $infos['module']['module_deco_default_text'] . " " . $TN . $infos['block'] . "_t_couleur_de_base' "
				. "style='line-height: normal; overflow: auto; background-repeat: repeat;'>\r"
				;

		$Content .= " 
		<!-- _______________________________________ Decoration of module ".$mn." (end)_______________________________________ -->\r
		";

		$bts->LMObj->msgLog( array( 'level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " End"), false );
		
		switch ( $infos['mode'] ) {
			case 0 :	echo $Content;		break;
			case 1 :	return $Content;	break;
		}		
	}
}