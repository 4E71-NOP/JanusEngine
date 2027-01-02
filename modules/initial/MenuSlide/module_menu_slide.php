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


//	Module : ModuleMenu
// --------------------------------------------------------------------------------------------

class ModuleMenuSlide {
	public function __construct(){}

	/**
	 * Renders the menu and sets the necessary assets (javascript, etc.)
	 * 
	 * @param array
	 * @return string
	 */
	public function render ($infos) {
		$bts = BaseToolSet::getInstance();
		$CurrentSetObj = CurrentSet::getInstance();

		$Content = "";
		if ( $CurrentSetObj->UserObj->hasPermission('group_default_read_permission') === true ) {
			$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " : path = `".$CurrentSetObj->ServerInfosObj->getServerInfosEntry('DOCUMENT_ROOT') ."/". $infos['module']['module_directory'] . "menuSlide/i18n/"."`"));

			$bts->I18nTransObj->getI18nTransFromFile($CurrentSetObj->ServerInfosObj->getServerInfosEntry('DOCUMENT_ROOT') . "/" . $infos['module']['module_directory'] . "/i18n/");

			$ClassLoaderObj = ClassLoader::getInstance();
			$ClassLoaderObj->provisionClass('MenuData');

			$MenuDataObj = new MenuData();
			$MenuDataObj->RenderMenuData();
			
			$JavaScriptData = "var MenuData = {\r
				'EntryPoint':'m".$MenuDataObj->getEntryPoint()."',\r
				'theme_name':'".$CurrentSetObj->ThemeDataObj->getThemeName()."',\r
				'menu_id':'m".$CurrentSetObj->getDataSubEntry ( 'article', 'menu_id')."',\r
				'block':'".$infos['block']."',\r
				'Payload':{\r";
			$RawData = $MenuDataObj->getMenuDataRaw();
			foreach ( $RawData as $A ) { 
				$A['menu_id'] = "m".$A['menu_id'];				// Javascript does store numbers compliant to IEEE 754 
				$A['menu_parent'] = "m".$A['menu_parent'];		// Big number can be outside the max...
				$JavaScriptData .= "'".$A['menu_id']."':".json_encode($A,JSON_FORCE_OBJECT).",\r"; 
			}
			$JavaScriptData .= "}\r}\r";
			$CurrentSetObj->GeneratedScriptObj->insertString('JavaScript-Data', $JavaScriptData);
			
			$Content .= " "
			. "<div id='menuTitle' class='menuSlideTitle' >\r</div>\r"
			. "<div id='menuSlide' class='menuSlideHost'>\r"
			. "<div id='menuGrid' class='menuGrid' style='--menuLevel: 1;'>\r"
					;

			$maxMenuLevel=10;
			$first=" moveIn";
			for ( $i=1; $i<=$maxMenuLevel; $i++) {
				$Content .= "<div id='menuBlock".$i."'	class='menuSlide".$first."' data-level='" . $i . "'></div>\r";
				$first="";
			}
			$Content .= "</div>\r"
				. "</div>\r"
				;

			$JavaScriptContent = "var menuSlideI18n = {\r
			\t'back' : '" . $bts->I18nTransObj->getI18nTransEntry('back') . "',\r
			\t'jobless' : '" . $bts->I18nTransObj->getI18nTransEntry('jobless') . "'\r
			}\r
			ms = new MenuSlide();\r
			";

			$CurrentSetObj->GeneratedScriptObj->insertString('JavaScript-File', $infos['module']['module_directory'].'javascript/MenuSlide.js');
			$CurrentSetObj->GeneratedScriptObj->insertString('JavaScript-Init', $JavaScriptContent);
			$CurrentSetObj->GeneratedScriptObj->insertString('JavaScript-OnLoad', "\tms.initialization(MenuData,'menuBlock');");
			$CurrentSetObj->GeneratedScriptObj->insertString('JavaScript-OnLoad', "\tms.makeMenu();");
			$CurrentSetObj->GeneratedScriptObj->insertString('Css-File', $infos['module']['module_directory'].'css/MenuSlide.css');
		}
		
		if ( $CurrentSetObj->WebSiteObj->getWebSiteEntry('ws_info_debug') < 10 ) {
			unset (
				$i18n,
			);
		}
		return $Content;
	}
}
?>