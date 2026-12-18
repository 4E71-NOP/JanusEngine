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
/**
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

@var $processStep String
@var $tabUser array 
*/
// @JanusEngine:IDE-end


$bts->RequestDataObj->setRequestData('documentForm',
		array(
		    'selectionId'	=> 2330023046979819398,
		)
);
$bts->RequestDataObj->setRequestData('formGenericData',
	array(
		'origin'		=> 'AdminDashboard',
		'section'		=> 'AdminDocumentManagementP02',
		'creation'		=> 'on',
		'modification'	=> 'on',
		'deletion'		=> 'on',
		'mode'			=> 'edit',
		// 'mode'			=> 'create',
		// 'mode'			=> 'delete',
	)
);

/*JanusEngine-Content-Begin*/
$bts->mapSegmentLocation(__METHOD__, "uni_document_editor_p02");

$bts->I18nTransObj->getI18nTransFromDB("uni_document_editor");
$bts->I18nTransObj->getI18nTransFromFile($CurrentSetObj->ServerInfosObj->getServerInfosEntry('DOCUMENT_ROOT') . "/websites-data/00_JanusEngineCore/document/staffTools/i18n/uni_document_editor_p02_");

// --------------------------------------------------------------------------------------------
$ClassLoaderObj->provisionClass('MenuSelectTable');
$MenuSelectTableObj = MenuSelectTable::getInstance();

$tabUser = $MenuSelectTableObj->getUserList();

// --------------------------------------------------------------------------------------------
$ClassLoaderObj->provisionClass('AdminFormTool');
$AdminFormToolObj = AdminFormTool::getInstance();
$Content .= $AdminFormToolObj->checkAdminDashboardForm($infos);

// --------------------------------------------------------------------------------------------
$T = array();

$ClassLoaderObj->provisionClass('Document');
$ClassLoaderObj->provisionClass('DocumentShare');
$currentDocumentObj = new Document();
$currentDocumentShareObj = new DocumentShare;
// The mode selector logic is kept in case of future change
switch ($bts->RequestDataObj->getRequestDataSubEntry('formGenericData', 'mode')) {
	case "edit":
		$commandType = "insert";
		$currentDocumentObj->getDataFromDB($bts->RequestDataObj->getRequestDataSubEntry('documentForm', 'selectionId'));
		$currentDocumentShareObj->getDataFromDBUsingDocuId( $currentDocumentObj->getDocumentEntry('docu_id') );
		$Content .= "<p>".$bts->I18nTransObj->getI18nTransEntry('invite1')."</p>\r";
		$processStep = "";
		$processTarget = "edit";
		break;
	case "create":
		break;
}

// --------------------------------------------------------------------------------------------
$tab = 1;
$l = 1;
$Content .= 
 $bts->RenderFormObj->renderformHeader('documentForm')
.$bts->RenderFormObj->renderHiddenInput(	"formSubmitted"	,				"1")
.$bts->RenderFormObj->renderHiddenInput(	"formGenericData[origin]"	,	"AdminDashboard")
.$bts->RenderFormObj->renderHiddenInput(	"formGenericData[section]"	,	"AdminDocumentEditorP02" )
.$bts->RenderFormObj->renderHiddenInput(	"formGenericData[mode]"		,	$processTarget )

.$bts->RenderFormObj->renderHiddenInput(	"formCommand1"				,	$commandType )
.$bts->RenderFormObj->renderHiddenInput(	"formEntity1"				,	"content" )
.$bts->RenderFormObj->renderHiddenInput(	"formTarget1[into]"			, 	$currentDocumentObj->getDocumentEntry('docu_name') )
.$bts->RenderFormObj->renderHiddenInput(	"documentForm[selectionId]"	,	$currentDocumentObj->getDocumentEntry('docu_id') )

.$bts->RenderFormObj->renderHiddenInput(	"formCommand2"				,	"update" )
.$bts->RenderFormObj->renderHiddenInput(	"formEntity2"				,	"document" )
.$bts->RenderFormObj->renderHiddenInput(	"formTarget2[name]"			, 	$currentDocumentObj->getDocumentEntry('docu_name') )

."<p>\r"
;


$T['Content'][$tab]['1']['1']['cont'] = $bts->I18nTransObj->getI18nTransEntry('t1l1c1');
$T['Content'][$tab]['2']['1']['cont'] = $bts->I18nTransObj->getI18nTransEntry('t1l2c1');
switch ( $bts->RequestDataObj->getRequestDataSubEntry('formGenericData', 'mode') ) {
	case "edit":
		$T['Content'][$tab]['1']['2']['cont'] = $currentDocumentObj->getDocumentEntry('docu_id');
		$T['Content'][$tab]['2']['2']['cont'] = $currentDocumentObj->getDocumentEntry('docu_name');
		break;
	case "create":
		break;
}
$l += 2;

$T['Content'][$tab][$l]['1']['cont'] = $bts->I18nTransObj->getI18nTransEntry('t1l3c1');
$documentMenuOption = $currentDocumentObj->getMenuOptionArray();
$T['Content'][$tab][$l]['2']['cont'] = $bts->RenderFormObj->renderMenuSelect(array(
	'name' => 'formParams2[type]',
	'defaultSelected' => $currentDocumentObj->getDocumentEntry('docu_type'),
	'options' => $documentMenuOption['type'],
));
$l++;

$T['Content'][$tab][$l]['1']['cont'] = $bts->I18nTransObj->getI18nTransEntry('t1l4c1');
$T['Content'][$tab][$l]['2']['cont'] = $bts->RenderFormObj->renderMenuSelect(array(
	'name' => 'formParams2[modification]',
	'defaultSelected' => $currentDocumentShareObj->getDocumentShareEntry('share_modification'),
	'options' => $documentMenuOption['yesno'],
));
$l++;


$T['Content'][$tab][$l]['1']['cont'] = $bts->I18nTransObj->getI18nTransEntry('t1l5c1');
$T['Content'][$tab][$l]['2']['cont'] = "<span class='".$Block."_warning' style='font-weight:bold;'>". $bts->I18nTransObj->getI18nTransEntry('t1l5c2') . "</span>";
$l++;


$T['Content'][$tab][$l]['1']['cont'] = $bts->I18nTransObj->getI18nTransEntry('t1l6c1');

$ClassLoaderObj->provisionClass('SecurityToken');
$SecurityTokenObj = new SecurityToken();

$FileSelectorConfig = array_merge ( $bts->InteractiveElementsObj->getDefaultIconSelectFileConfig(
		"documentForm",
		"formParams1[file]",
		45,
		"",
		"/websites-data/",
		"/websites-data/",
		"",
		$SecurityTokenObj->createFormToken(),
	), 
	array(		
		"strRemove"			=> "/^\/{0,2}/",
		"strAdd"		    => "",
	)
);
$infos['IconSelectFile'] = $FileSelectorConfig;
$CurrentSetObj->setDataSubEntry('fs', $CurrentSetObj->getDataEntry('fsIdx'),$FileSelectorConfig);
$CurrentSetObj->setDataEntry('fsIdx', $CurrentSetObj->getDataEntry('fsIdx')+1 );
$T['Content'][$tab][$l]['2']['cont']		= $bts->InteractiveElementsObj->renderIconSelectFile($infos);
$l++;


$T['Content'][$tab][$l]['1']['cont'] = $bts->I18nTransObj->getI18nTransEntry('t1l7c1');
$T['Content'][$tab][$l]['2']['cont'] = "<textarea disabled cols='100' rows='20'>".$currentDocumentObj->getDocumentEntry('docu_cont')."</textarea>";

// --------------------------------------------------------------------------------------------
//
//	Display
//
//
// --------------------------------------------------------------------------------------------
$T['ContentInfos'] = $bts->RenderTablesObj->getDefaultDocumentConfig($infos, 0, 1); // 20
$T['ContentCfg']['tabs'] = array(
		1	=>	$bts->RenderTablesObj->getDefaultTableConfig($l,2,2),
);
$Content .= $bts->RenderTablesObj->render($infos, $T);

// --------------------------------------------------------------------------------------------
$ClassLoaderObj->provisionClass('Template');
$TemplateObj = Template::getInstance();
$infos['formName'] = "documentForm";
$Content .= $TemplateObj->renderAdminFormButtons($infos);

$bts->segmentEnding(__METHOD__);

/*JanusEngine-Content-End*/

?>
