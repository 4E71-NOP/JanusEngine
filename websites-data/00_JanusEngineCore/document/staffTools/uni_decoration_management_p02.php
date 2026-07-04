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
// Some definitions in order to ease the IDE work and to provide details about what is available.
//
// @var $bts BaseToolSet
// @var $CurrentSetObj CurrentSet
// @var $ClassLoaderObj ClassLoader
//
// @var $RequestDataObj RequestData
// @var $SDDMObj DalFacade
// @var $SqlTableListObj SqlTableList
//
// @var $StringFormatObj StringFormat
// @var $MapperObj Mapper
// @var $DocumentDataObj DocumentData
// @var $ThemeDataObj ThemeData
// @var $UserObj User
// @var $WebSiteObj WebSite
//
// @var $CMObj ConfigurationManagement
// @var $LMObj LogManagement
//
// @var $InteractiveElementsObj InteractiveElements
// @var $RenderTablesObj RenderTables
//
// @var $Content String
// @var $Block String
// @var $infos array
// @var $l String
//
// @JanusEngine:IDE-end


/*

*/
$bts->RequestDataObj->setRequestData(
	'decorationForm',
	array(
		// 'selectionId'	=>	2725974117354095825,
		'selectionId'	=>	4434916657419827988,  // (exquisite)
	)
);
$bts->RequestDataObj->setRequestData(
	'formGenericData',
	array(
		'origin'		=> 'AdminDashboard',
		'section'		=> 'AdminDécorationManagementP02',
		// 'creation'		=> 'on',
		'modification'	=> 'on',
		// 'deletion'		=> 'on',
		'mode'			=> 'edit',
		// 'mode'			=> 'create',
		// 'mode'			=> 'delete',
	)
);

/*JanusEngine-Content-Begin*/
$bts->mapSegmentLocation(__METHOD__, "uni_decoration_management_p02");

$bts->I18nTransObj->getI18nTransFromDB("uni_decoration_management");
$bts->I18nTransObj->getI18nTransFromFile($CurrentSetObj->ServerInfosObj->getServerInfosEntry('DOCUMENT_ROOT') . "/websites-data/00_JanusEngineCore/document/staffTools/i18n/uni_decoration_management_p02_");

// --------------------------------------------------------------------------------------------
$ClassLoaderObj->provisionClass('AdminFormTool');
$AdminFormToolObj = AdminFormTool::getInstance();
$Content .= $AdminFormToolObj->checkAdminDashboardForm($infos);


// --------------------------------------------------------------------------------------------
$ClassLoaderObj->provisionClass('Decoration');
$currentDecorationObj = new Decoration();

// --------------------------------------------------------------------------------------------
$ClassLoaderObj->provisionClass('FormBuilder');
// $formBuilderObj = FormBuilder::getInstance();

// --------------------------------------------------------------------------------------------
$T = array();

switch ($bts->RequestDataObj->getRequestDataSubEntry('formGenericData', 'mode')) {
	case "delete":
	case "edit":
		$currentDecorationObj->getDataFromDB($bts->RequestDataObj->getRequestDataSubEntry('decorationForm', 'selectionId'));
		$T['Content']['1']['2']['2']['cont'] = $currentDecorationObj->getDecorationEntry('deco_name');
		$commandType = "update";
		$Content .= "<p>" . $bts->I18nTransObj->getI18nTransEntry('invite1') . "</p>\r";
		$processStep = "";
		$processTarget = "edit";
		break;
	case "create":
		$arrTmp = array_merge(
			$currentDecorationObj->getDecoration(),
			array(
				"deco_id"		=> "*",
				"deco_name"		=> $bts->I18nTransObj->getI18nTransEntry('t1l2c2') . "name " . time(),
			)
		);
		$T['Content']['1']['2']['2']['cont'] = $bts->RenderFormObj->renderInputText('decorationForm[name]',		$currentDecorationObj->getDecorationEntry('deco_name'));
		$currentDecorationObj->setDecoration($arrTmp);
		$commandType = "add";
		$processStep = "Create";
		$processTarget = "edit";
		$Content .= "<p>" . $bts->I18nTransObj->getI18nTransEntry('invite1') . "</p>\r";
		break;
}

// --------------------------------------------------------------------------------------------
$ClassLoaderObj->provisionClass('RenderDeco');
$ClassLoaderObj->provisionClass('Deco');

// --------------------------------------------------------------------------------------------
// Starting forging a theme that will be used to render the decoration.
$tmpDecoThemeData = new ThemeData();
$tmpThemeDescriptorObj = new ThemeDescriptor();

// We know that the core theme exists. No need for complex query.
$q = "SELECT * "
	. "FROM "
	. $CurrentSetObj->SqlTableListObj->getSQLTableName ('theme_descriptor') . " "
	. "WHERE theme_name = 'JnsEng_JnsEngCore_01';";
$dbquery = $bts->SDDMObj->query($q);
while ( $dbp = $bts->SDDMObj->fetch_array_sql ( $dbquery ) ) {
	$idTheme = $dbp['theme_id'];

}
$tmpThemeDescriptorObj->getDataFromDB($idTheme);

$decoPlumb = array (
	"def_id" => 1,
	"fk_theme_id" => $tmpThemeDescriptorObj->getThemeDescriptorEntry('theme_id'),
	"def_type" => 1, //text
	"def_name" => "block_01_name",
	"def_number" => 0,
	"def_string" => $currentDecorationObj->getDecorationEntry('deco_name'),
);

$tmpThemeDescriptorObj->setThemeDefinitionEntry('block_01_name', $decoPlumb);

// $bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . "Deco_type is : " . $currentDecorationObj->getDecorationEntry('deco_type')));
$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . "Theme definition : " . $bts->StringFormatObj->print_r_debug($tmpThemeDescriptorObj->getThemeDefinition())));

$tmpDecoThemeData->setThemeName('dm');
$tmpDecoThemeData->setThemeData($tmpThemeDescriptorObj->getThemeDescriptor());
$tmpDecoThemeData->setThemeDefinition($tmpThemeDescriptorObj->getThemeDefinition());
$tmpDecoThemeData->setDecorationListFromDB();
$tmpDecoThemeData->renderBlockData();


// --------------------------------------------------------------------------------------------
$Content .=
	$bts->RenderFormObj->renderformHeader('decorationForm')
	. $bts->RenderFormObj->renderHiddenInput("formSubmitted",	"1")
	. $bts->RenderFormObj->renderHiddenInput("formGenericData[origin]",	"AdminDashboard")
	. $bts->RenderFormObj->renderHiddenInput("formGenericData[section]",	"AdminGroupManagementP02")
	. $bts->RenderFormObj->renderHiddenInput("formCommand1",	$commandType)
	. $bts->RenderFormObj->renderHiddenInput("formEntity1",	"group")
	. $bts->RenderFormObj->renderHiddenInput("formGenericData[mode]",	$processTarget)
	. $bts->RenderFormObj->renderHiddenInput("formTarget1[name]", 	$currentDecorationObj->getDecorationEntry('deco_name'))
	. $bts->RenderFormObj->renderHiddenInput("decorationForm[selectionId]",	$currentDecorationObj->getDecorationEntry('deco_id'))
	. "<p>\r";

// --------------------------------------------------------------------------------------------

$T['Content']['1']['1']['1']['cont'] = $bts->I18nTransObj->getI18nTransEntry('t1l1c1');
$T['Content']['1']['2']['1']['cont'] = $bts->I18nTransObj->getI18nTransEntry('t1l2c1');
$T['Content']['1']['3']['1']['cont'] = $bts->I18nTransObj->getI18nTransEntry('t1l3c1');
$T['Content']['1']['4']['1']['cont'] = $bts->I18nTransObj->getI18nTransEntry('t1l4c1');

$T['Content']['1']['1']['2']['cont'] = $currentDecorationObj->getDecorationEntry('deco_id');

$Tab = $currentDecorationObj->getMenuOptionArray();

$T['Content']['1']['3']['2']['cont'] = $bts->RenderFormObj->renderMenuSelect(array(
	'name' => 'formParams1[type]',
	'defaultSelected' => $currentDecorationObj->getDecorationEntry('deco_type'),
	'options' => $Tab['type'],
));

$T['Content']['1']['4']['2']['cont'] = $bts->RenderFormObj->renderMenuSelect(array(
	'name' => 'formParams1[state]',
	'defaultSelected' => $currentDecorationObj->getDecorationEntry('deco_state'),
	'options' => $Tab['state'],
));


// --------------------------------------------------------------------------------------------
//
//	Display
//
//
// --------------------------------------------------------------------------------------------
$T['ContentInfos'] = $bts->RenderTablesObj->getDefaultDocumentConfig($infos); // 5
$T['ContentCfg']['tabs'] = array(
	1	=>	$bts->RenderTablesObj->getDefaultTableConfig(4, 2, 2),
);
$Content .= $bts->RenderTablesObj->render($infos, $T);

switch ($currentDecorationObj->getDecorationEntry('deco_type')) {
	case _DECO_MENU_:
		$ClassLoaderObj->provisionClass('Deco10_Menu');
		$TmpDeco = new Deco10_Menu();
		$TmpDeco->getDeco10_MenuDataFromDB($currentDecorationObj->getDecorationEntry('deco_id'));
		$ClassLoaderObj->provisionClass('RenderDeco10Menu');
		$DecoRenderer = RenderDeco10Menu::getInstance();
		break;
	case _DECO_CALIGRAPH_:
		$ClassLoaderObj->provisionClass('Deco20_Caligraph');
		$TmpDeco = new Deco20_Caligraph();
		$TmpDeco->getDeco20_CaligraphDataFromDB($currentDecorationObj->getDecorationEntry('deco_id'));
		$ClassLoaderObj->provisionClass('RenderDeco20Caligraph');
		$DecoRenderer = RenderDeco20Caligraph::getInstance();
		break;
	case _DECO_1DIV_:
		$ClassLoaderObj->provisionClass('Deco30_1Div');
		$TmpDeco = new Deco30_1Div();
		$TmpDeco->getDeco30_1DivDataFromDB($currentDecorationObj->getDecorationEntry('deco_id'));
		$ClassLoaderObj->provisionClass('RenderDeco301Div');
		$DecoRenderer = RenderDeco301Div::getInstance();
		break;
	case _DECO_ELEGANCE_:
		$ClassLoaderObj->provisionClass('Deco40_Elegance');
		$TmpDeco = new Deco40_Elegance();
		$TmpDeco->getDeco40_EleganceDataFromDB($currentDecorationObj->getDecorationEntry('deco_id'));
		$ClassLoaderObj->provisionClass('RenderDeco40Elegance');
		$DecoRenderer = RenderDeco40Elegance::getInstance();
		break;
	case _DECO_EXQUISITE_:
		$ClassLoaderObj->provisionClass('Deco50_Exquisite');
		$TmpDeco = new Deco50_Exquisite();
		$TmpDeco->getDeco50_ExquisiteDataFromDB($currentDecorationObj->getDecorationEntry('deco_id'));
		$ClassLoaderObj->provisionClass('RenderDeco50Exquisite');
		$DecoRenderer = RenderDeco50Exquisite::getInstance();
		break;
	case _DECO_ELYSION_:
		$ClassLoaderObj->provisionClass('Deco60_Elysion');
		$TmpDeco = new Deco60_Elysion();
		$TmpDeco->getDeco60_ElysionDataFromDB($currentDecorationObj->getDecorationEntry('deco_id'));
		$ClassLoaderObj->provisionClass('RenderDeco60Elysion');
		$DecoRenderer = RenderDeco60Elysion::getInstance();
		break;
}

// Preparing for RenderDeco
$ThemeDataObjSav = $CurrentSetObj->ThemeDataObj;
$CurrentSetObj->setThemeDataObj($tmpDecoThemeData);

$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . "infos = " . $bts->StringFormatObj->print_r_debug($infos)));

$infosTmp = array(
		'module_name' 			=> 'decoSample_' . $currentDecorationObj->getDecorationEntry('deco_type'),
		'block'					=> 'B01',
		'blockG'				=> 'B01G',
		'blockT'				=> 'B01T',
		'deco_type'				=> $currentDecorationObj->getDecorationEntry('deco_type'),
		'forcedWidth'			=> '512',
		'forcedHeight'			=> '512',
		'module_display_mode'	=> 'normal',
		// 'module_display_mode'	=> 'bypass',
		'mode'					=> 1,
		'module' => array(
			'module_id'				=> 1,
			'module_name'			=> 'decoSample_' . $currentDecorationObj->getDecorationEntry('deco_type'),
			'module_container_name'	=> 'decoSample_' . $currentDecorationObj->getDecorationEntry('deco_type') . '_container',
		)
	);

$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . "infosTmp = " . $bts->StringFormatObj->print_r_debug($infosTmp)));

$Content .= "<br>\r" .
	"<div style='background-color:#00000080; width:90%; height:512px; padding:64px'>\r"
	. $DecoRenderer->render($infosTmp)
	. "<h1>H1 Lorem Ipsum</h1>\r"
	. "<h2>H2 Lorem Ipsum</h2>\r"
	. "<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris sed ipsum sed nibh tincidunt eleifend sit amet quis arcu. Quisque molestie interdum nulla vitae maximus. Nullam efficitur et leo id iaculis. Aenean id elit nec magna egestas gravida feugiat ut velit. Morbi mattis, risus quis auctor sagittis, neque massa fermentum risus, at dictum ex leo eu urna. Donec ut nulla non turpis condimentum congue. Curabitur tristique lorem nec est pulvinar, vel commodo diam tincidunt. Nulla cursus orci ac enim posuere venenatis. Aliquam eu odio ultricies, pharetra enim a, luctus ex. Aliquam tortor mauris, pharetra vitae aliquam vel, viverra a urna. Vestibulum euismod augue at ligula aliquet, at vehicula nisl sollicitudin. Phasellus at arcu enim. Quisque eleifend nunc sed blandit vehicula. Sed condimentum velit a nibh maximus, quis viverra velit ultrices. Sed sodales pulvinar convallis. Cras lorem tellus, aliquam sed lorem id, consectetur fermentum risus.</p>\r"
	. "<h3>H3 Lorem Ipsum</h3>\r"
	. "<p>Vestibulum et auctor odio. Vestibulum eu vestibulum est, quis euismod sem. Integer et augue hendrerit velit viverra dictum ac id massa. Sed dui diam, malesuada a varius at, tincidunt vel nulla. Duis augue felis, scelerisque nec sem quis, ultricies condimentum ligula. Vestibulum rhoncus enim sit amet dui vestibulum finibus. Integer magna felis, molestie ac eros eu, consequat bibendum quam. Maecenas vehicula vel metus non accumsan. Sed sodales leo et tortor venenatis porttitor. </p>\r"
	// DIV container decospample
	. "</div>\r"
	// DIV of lorem ipsum
	. "</div>\r"
	// DIV of lorem ipsum
	. "</div>\r";


$CurrentSetObj->setThemeDataObj($ThemeDataObjSav); // Restoring


// --------------------------------------------------------------------------------------------
$ClassLoaderObj->provisionClass('Template');
$TemplateObj = Template::getInstance();
$infos['formName'] = "decorationForm";
$Content .= $TemplateObj->renderAdminFormButtons($infos);

$bts->segmentEnding(__METHOD__);
/*JanusEngine-Content-End*/
