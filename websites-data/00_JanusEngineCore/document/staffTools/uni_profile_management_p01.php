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


// --------------------------------------------------------------------------------------------
$bts->RequestDataObj->setRequestData(
	'formGenericData',
	array(
		'origin' => 'profileManagement',
		'section' => 'browseTheme',
		'modification' => 'on',
		'mode' => 'edit',
	)
);

$bts->RequestDataObj->setRequestData(
	'browseTheme',
	array(
		"theme_id" => 5019118178467027216,
		"theme_name" => "JnsEng_tronic_01",
	)
);


$bts->RequestDataObj->setRequestData('scriptFile', 'uni_recherche_p01.php');

// --------------------------------------------------------------------------------------------
/*JanusEngine-Content-Begin*/
$bts->mapSegmentLocation(__METHOD__, "uni_profile_management_p01");

$bts->I18nTransObj->getI18nTransFromDB("uni_profile_management");
$bts->I18nTransObj->getI18nTransFromFile($CurrentSetObj->ServerInfosObj->getServerInfosEntry('DOCUMENT_ROOT') . "/websites-data/00_JanusEngineCore/document/staffTools/i18n/uni_profile_management_p01_");


$UserObj = $CurrentSetObj->UserObj;
if ($UserObj->getUserEntry('user_login') == "anonymous") {
	$Content .= $bts->I18nTransObj->getI18nTransEntry("anonDeny");
} else {

	// --------------------------------------------------------------------------------------------
	//	Form begining
	// --------------------------------------------------------------------------------------------
	$Content .= "<p>" . $bts->I18nTransObj->getI18nTransEntry('invite1') . "</p>\r<br>\r";

	if ($bts->RequestDataObj->getRequestDataSubEntry('UserProfileForm', 'uploadError') == 1) {
		$Content .= "<p class='" . $Block . _CLASS_TXT_WARNING_ . "'>" . $bts->I18nTransObj->getI18nTransEntry('AvatarUploadError')[$bts->RequestDataObj->getRequestDataSubEntry('UserProfileForm', 'AvatarUploadError')] . "</p>\r<br>\r";
	}

	if ($bts->RequestDataObj->getRequestDataSubEntry('UserProfileForm', 'confirmation_modification_oubli') == 'on') {
		$Content .= "<p class='" . $Block . _CLASS_TXT_ERROR_ . "'>" . $bts->I18nTransObj->getI18nTransEntry('confirmation_modification_oubli') . "</p>\r<br>\r";
	}

	$Content .= "<br>\r
	<form enctype='multipart/form-data' ACTION='index.php?' method='post' name='UserProfileForm'>\r"
		. $bts->RenderFormObj->renderHiddenInput("formGenericData[origin]", "profileManagement")
		. $bts->RenderFormObj->renderHiddenInput("formGenericData[section]", "UserProfileForm")
		. $bts->RenderFormObj->renderHiddenInput("formGenericData[modification]", "on")
		. $bts->RenderFormObj->renderHiddenInput("formEntity", "User")
		. $bts->RenderFormObj->renderHiddenInput("formTarget[name]", $UserObj->getUserEntry('user_login'));

	$userPrefthemeId = $WebSiteObj->getWebSiteEntry('fk_theme_id');
	if ($UserObj->getUserEntry('pref_theme') != 0) {
		$userPrefthemeId = $UserObj->getUserEntry('pref_theme');
	}
	$dbquery = $bts->SDDMObj->query("
	SELECT u.*,td.theme_name,td.theme_id
	FROM " . $CurrentSetObj->SqlTableListObj->getSQLTableName('user') . " u , "
		. $CurrentSetObj->SqlTableListObj->getSQLTableName('theme_descriptor') . " td 
	WHERE u.user_id = '" . $UserObj->getUserEntry('user_id') . "' 
	AND td.theme_id = '" . $userPrefthemeId . "' 
	;");
	$PmListTheme = array();
	while ($dbp = $bts->SDDMObj->fetch_array_sql($dbquery)) {
		foreach ($dbp as $A => $B) {
			$PmListTheme[$A] = $B;
		}
	}

	// --------------------------------------------------------------------------------------------
	//	User profile informations
	// --------------------------------------------------------------------------------------------
	$FileSelectorConfig = array(
		"width" => 80,	//in %
		"height" => 50,	//in %
		"formName" => "UserProfileForm",
		"formTargetId" => "UserProfileForm[user_avatar_image]",
		"formInputSize" => 40,
		"formInputVal" => $UserObj->getUserEntry('user_avatar_image'),
		"path" => "websites-data/" . $WebSiteObj->getWebSiteEntry('ws_directory') . "/data/images/avatars/",
		"restrictTo" => "websites-data/" . $WebSiteObj->getWebSiteEntry('ws_directory') . "/data/images/avatars/",
		"strRemove" => "",
		"strAdd" => "../",
		"selectionMode" => "file",
		"displayType" => "fileList",
		"buttonId" => "t1l2c2",
		"case" => 1,
		"update" => 1,
		"array" => "tableFileSelector[" . $CurrentSetObj->getDataEntry('fsIdx') . "]",
	);
	$infos['IconSelectFile'] = $FileSelectorConfig;
	$CurrentSetObj->setDataSubEntry('fs', $CurrentSetObj->getDataEntry('fsIdx'), $FileSelectorConfig);
	$CurrentSetObj->setDataEntry('fsIdx', $CurrentSetObj->getDataEntry('fsIdx') + 1);


	$T = array();
	$curTab = 0;
	$maxLines = 0;

	// --------------------------------------------------------------------------------------------
	$curTab++;
	$l = 1;
	$T['Content'][$curTab][$l]['1']['cont'] = $bts->I18nTransObj->getI18nTransEntry('t1_login');
	$T['Content'][$curTab][$l]['2']['cont'] = "<input type='text' name='formParams1[login]' value='" . $UserObj->getUserEntry('user_login') . "' size='15' maxlength='255' disabled>";
	$l++;

	$T['Content'][$curTab][$l]['1']['cont'] = $bts->I18nTransObj->getI18nTransEntry('t1_mail');
	$T['Content'][$curTab][$l]['2']['cont'] = $bts->RenderFormObj->renderInputText("formParams1[user_mail]", $UserObj->getUserEntry('user_mail'), "", 30);
	$l++;

	$T['Content'][$curTab][$l]['1']['cont'] = $bts->I18nTransObj->getI18nTransEntry('t1_avatar');
	if (strlen($PmListTheme['user_avatar_image'] ?? '') != 1024) {
		$T['Content'][$curTab][$l]['2']['cont'] = "<img src='" . $PmListTheme['user_avatar_image'] . "' width='48' height='48' alt='[Avatar]'>";
	} else {
		$T['Content'][$curTab][$l]['2']['cont'] = "N/A";
	}
	$T['Content'][$curTab][$l]['2']['cont'] .= $bts->InteractiveElementsObj->renderIconSelectFile($infos);
	$l++;

	$T['Content'][$curTab][$l]['1']['cont'] = $bts->I18nTransObj->getI18nTransEntry('t1_upload');
	$T['Content'][$curTab][$l]['2']['cont'] = "<input type='hidden' name='MAX_FILE_SIZE' value='32768'> 
	<input type='file' name='formParams1[AvatarSelectedFile]' size='40'>";
	$l++;

	$T['Content'][$curTab][$l]['1']['cont'] = $bts->I18nTransObj->getI18nTransEntry('t1_passwordTopic');
	$T['Content'][$curTab][$l]['2']['cont'] = "<a href='" . $CurrentSetObj->ServerInfosObj->getServerInfosEntry('baseUrl')
		. "reset-password'>" . $bts->I18nTransObj->getI18nTransEntry('t1_passwordLink') . "</a>";
	$l++;

	$T['ContentCfg']['tabs'][$curTab] = $bts->RenderTablesObj->getDefaultTableConfig($l - 1, 2, 2);
	if ($l > $maxLines) {
		$maxLines = $l;
	}

	// --------------------------------------------------------------------------------------------
	$curTab++;
	$l = 1;

	$TSO = array(
		0 => array(
			"A" => "<option value='0' ",
			"B" => ">" . $bts->I18nTransObj->getI18nTransEntry('uni')[0] . "</option>\r",
		),
		1 => array(
			"A" => "<option value='0' ",
			"B" => ">" . $bts->I18nTransObj->getI18nTransEntry('uni')[1] . "</option>\r",
		),
	);

	$UserObj->retrieveProfileBluePrint(1);// 1 preference 2 data
	$UserObj->retrieveUserInformation(); // Loading user extra data
	$userProfileElement = $UserObj->getUserProfileElement();
	$preferenceList = $UserObj->getUserInformation();

	unset($A);
	foreach ($userProfileElement as $A) {
		$T['Content'][$curTab][$l]['1']['cont'] = $bts->I18nTransObj->getI18nTransEntry($A['upe_translation']);
		// 1 string, 2 number, 3 switch
		switch ($A['upe_type']) {
			case 1:
				$T['Content'][$curTab][$l]['2']['cont'] = $bts->RenderFormObj->renderInputText("formParams1[" . $A['ui_id'] . "]", $preferenceList[$A['upe_name']]['ui_string'], "", $preferenceList[$A['upe_name']]['ui_length']);
				break;

			case 2:
				$T['Content'][$curTab][$l]['2']['cont'] = $bts->RenderFormObj->renderInputText("formParams1[" . $A['ui_id'] . "]", $preferenceList[$A['upe_name']]['ui_string'], "", 16);
				break;

			case 3:
				$TSO['S0'] = $TSO['S1'] = "";
				$TSO[($preferenceList[$A['upe_name']]['ui_number'] ?? 0)]['s'] = "selected"; // number is used for boolean 0/1
				$T['Content'][$curTab][$l]['2']['cont'] = "<select name='formParams1[" . $preferenceList[$A['upe_name']]['ui_id'] . "]'>\r"
					. $TSO['0']['A'] . $TSO['0']['s'] . $TSO['0']['B']
					. $TSO['1']['A'] . $TSO['1']['s'] . $TSO['1']['B']
					. "</select>\r";
				break;
		}
		$l++;

	}

	$T['Content'][$curTab][$l]['1']['cont'] = $bts->I18nTransObj->getI18nTransEntry('t4_l4');
	$T['Content'][$curTab][$l]['2']['cont'] = "<select name='formParams1[lang]'>\r";

	$langList = array();
	$q = "SELECT * FROM " . $CurrentSetObj->SqlTableListObj->getSQLTableName('language') . " l;";
	$dbqueryL1 = $bts->SDDMObj->query($q);
	while ($dbpL1 = $bts->SDDMObj->fetch_array_sql($dbqueryL1)) {
		$langList[$dbpL1['lang_id']] = array(
			"lang_id" => $dbpL1['lang_id'],
			"lang_639_3" => $dbpL1['lang_639_3'],
			"lang_original_name" => $dbpL1['lang_original_name'],
			"lang_639_2" => $dbpL1['lang_639_2'],
			"lang_639_1" => $dbpL1['lang_639_1'],
			"lang_image" => $dbpL1['lang_image'],
		);
	}

	$q = "SELECT lw.fk_lang_id FROM "
		. $CurrentSetObj->SqlTableListObj->getSQLTableName('language_website') . " lw , "
		. $CurrentSetObj->SqlTableListObj->getSQLTableName('website') . " w 
		WHERE w.ws_id ='" . $WebSiteObj->getWebSiteEntry('ws_id') . "' 
		AND lw.fk_ws_id = w.ws_id
		;";
	$dbqueryL2 = $bts->SDDMObj->query($q);
	while ($dbpL2 = $bts->SDDMObj->fetch_array_sql($dbqueryL2)) {
		$langList[$dbpL2['fk_lang_id']]['support'] = 1;
	}
	if ($PmListTheme['user_lang'] == 0) {
		$langList[$WebSiteObj->getWebSiteEntry('fk_lang_id')]['s'] = " selected ";
	} else {
		$langList[$PmListTheme['user_lang']]['s'] = " selected ";
	}

	reset($langList);
	unset($A);

	foreach ($langList as $A) {
		if ($A['support'] == 1) {
			$T['Content'][$curTab][$l]['2']['cont'] .= "<option value='" . $A['lang_639_3'] . "' " . $A['s'] . "> " . $A['lang_original_name'] . " </option>\r";
		}
	}

	$T['Content'][$curTab][$l]['2']['cont'] .= "</select>\r";
	$l++;

	$T['ContentCfg']['tabs'][$curTab] = $bts->RenderTablesObj->getDefaultTableConfig($l - 1, 2, 2);
	if ($l > $maxLines) {
		$maxLines = $l;
	}

	// --------------------------------------------------------------------------------------------
	$curTab++;
	$l = 1;

	$UserObj->retrieveProfileBluePrint(2);// 1 preference 2 data
	reset($userProfileElement);
	$userProfileElement = $UserObj->getUserProfileElement();

	unset($A);
	foreach ($userProfileElement as $A) {

		$T['Content'][$curTab][$l]['1']['cont'] = $bts->I18nTransObj->getI18nTransEntry($A['upe_translation']);
		// 1 string, 2 number, 3 switch
		switch ($A['upe_type']) {
			case 1:
				$T['Content'][$curTab][$l]['2']['cont'] = $bts->RenderFormObj->renderInputText("formParams1[" . $A['ui_id'] . "]", $preferenceList[$A['upe_name']]['ui_string'], "", $preferenceList[$A['upe_name']]['ui_length']);
				break;

			case 2:
				$T['Content'][$curTab][$l]['2']['cont'] = $bts->RenderFormObj->renderInputText("formParams1[" . $A['ui_id'] . "]", $preferenceList[$A['upe_name']]['ui_string'], "", 16);
				break;

			case 3:
				$TSO['S0'] = $TSO['S1'] = "";
				$TSO[($preferenceList[$A['upe_name']]['ui_number'] ?? 0)]['s'] = "selected"; // number is used for boolean 0/1
				$T['Content'][$curTab][$l]['2']['cont'] = "<select name='formParams1[" . $preferenceList[$A['upe_name']]['ui_id'] . "]'>\r"
					. $TSO['0']['A'] . $TSO['0']['s'] . $TSO['0']['B']
					. $TSO['1']['A'] . $TSO['1']['s'] . $TSO['1']['B']
					. "</select>\r";
				break;
		}
		$l++;
	}


	$T['ContentCfg']['tabs'][$curTab] = $bts->RenderTablesObj->getDefaultTableConfig($l - 1, 2, 2);
	if ($l > $maxLines) {
		$maxLines = $l;
	}

	// --------------------------------------------------------------------------------------------
	// Rendering of first part
	// --------------------------------------------------------------------------------------------
	$T['ContentInfos'] = $bts->RenderTablesObj->getDefaultDocumentConfig($infos, 0, $curTab); // 10

	$Content .= $bts->RenderTablesObj->render($infos, $T);

	$arr = $bts->RenderFormObj->getCheckboxArray('formParams1[confirmation_modification]', $bts->I18nTransObj->getI18nTransEntry('text_confirm1'), $infos['block']);
	$Content .= "
	<table cellpadding='0' cellspacing='0' style='margin-left: auto; margin-right: auto; padding:8px'>
	<tr>\r
	<td style='width:70%;'>\r"
	. $bts->RenderFormObj->renderCheckbox($arr)
	."</td>\r
	<td style='width: 200px;'>\r
	";

	$SB = $bts->InteractiveElementsObj->getDefaultSubmitButtonConfig(
		$infos,
		'submit',
		$bts->I18nTransObj->getI18nTransEntry('modif_profil'),
		0,
		'UpdateButton',
		2,
		2,
		"",
		0
	);
	$Content .= $bts->InteractiveElementsObj->renderSubmitButton($SB);

	$Content .= "
	</td>\r
	</tr>\r
	</table>\r
	<hr>\r
	
	</form>\r
	";

	// --------------------------------------------------------------------------------------------
	// 
	// 
	// 	2nd part
	//	Display of selected theme
	// 
	// 
	// 
	// --------------------------------------------------------------------------------------------
	$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " Starting second part of document."));
	$themeList = array();
	$q = "SELECT td.theme_id, td.theme_name, td.theme_title "
		. "FROM "
		. $SqlTableListObj->getSQLTableName('theme_descriptor') . " td, "
		. $SqlTableListObj->getSQLTableName('theme_website') . " tw "
		. "WHERE td.theme_id = tw.fk_theme_id  "
		. "AND tw.fk_ws_id = '" . $WebSiteObj->getWebSiteEntry('ws_id') . "' "
		. "ORDER BY td.theme_name "
		. ";";
	$dbqueryTL = $bts->SDDMObj->query($q);
	while ($dbp = $bts->SDDMObj->fetch_array_sql($dbqueryTL)) {
		$themeList[$dbp['theme_name']] = array(
			"theme_id" => $dbp['theme_id'],
			"theme_name" => $dbp['theme_name'],
			"theme_title" => $dbp['theme_title'],
		);
	}

	unset($T);
	$T = array();
	$curTab = 0;
	$maxLines = 0;


	// --------------------------------------------------------------------------------------------
	$curTab++;
	$l = 1;

	$tmpStr = $bts->RequestDataObj->getRequestDataSubEntry('browseTheme', 'theme_name');
	if (strlen($tmpStr ?? '') == 0) {
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " No requested theme in the form, using the main theme."));
		$bts->RequestDataObj->setRequestDataSubEntry('browseTheme', 'theme_name', $ThemeDataObj->getThemeDataEntry('theme_name'));
		$bts->RequestDataObj->setRequestData(
			'browseTheme',
			array(
				"theme_id" => $ThemeDataObj->getThemeDataEntry('theme_id'),
				"theme_name" => $ThemeDataObj->getThemeDataEntry('theme_name'),
			)
		);
	}
	$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " Requested theme N=`" . $bts->RequestDataObj->getRequestDataSubEntry('browseTheme', 'theme_name') . "`"));

	$Content .= "<p>" . $bts->I18nTransObj->getI18nTransEntry('text_choix_theme') . "</p>\r";

	$PmThemeDescriptorObj = new ThemeDescriptor();
	$PmThemeDescriptorObj->setCssPrefix('PM_');
	$PmThemeDataObj = new ThemeData();

	$PmThemeDataObj->setThemeName($PmThemeDescriptorObj->getCssPrefix());
 	$tmpSelectedTheme = $bts->RequestDataObj->getRequestDataSubEntry('UserProfileForm', 'SelectedTheme');
	$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . "User preference theme name : " . ((!empty($tmpSelectedTheme)) ? $themeList[$tmpSelectedTheme]['theme_name'] : 'not defined') . " and id : " . ((!empty($tmpSelectedTheme)) ? $themeList[$tmpSelectedTheme]['theme_id'] : 'not defined') . "."));
	$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . "Form browseTheme name : " . ($bts->RequestDataObj->getRequestDataSubEntry('browseTheme', 'theme_name') ?? ' not defined') . "."));
	$PmThemeDescriptorObj->getDataFromDB($themeList[$bts->RequestDataObj->getRequestDataSubEntry('browseTheme', 'theme_name')]['theme_id']);

	$PmThemeDataObj->setThemeData($PmThemeDescriptorObj->getThemeDescriptor()); //Better to give an array than the object itself.
	$PmThemeDataObj->setThemeDefinition($PmThemeDescriptorObj->getThemeDefinition());
	$PmThemeDataObj->setDecorationListFromDB();
	$PmThemeDataObj->renderBlockData();

	$CurrentSetObj->backupInstanceOfThemeDataObj();
	$CurrentSetObj->setThemeDataObj($PmThemeDataObj);

	$ClassLoaderObj->provisionClass('RenderStylesheet');
	$RenderStylesheetObj = RenderStylesheet::getInstance();
	$Content .= $RenderStylesheetObj->render($PmThemeDescriptorObj->getCssPrefix(), $PmThemeDataObj);

	$iconList = array('icon_directory', 'icon_erase', 'icon_left', 'icon_right', 'icon_top', 'icon_bottom', 'icon_ok', 'icon_ko', 'icon_question', 'icon_notification');

	$ListThemeBlock = array();
	for ($i = 1; $i < 30; $i++) {
		$TmpBlockName = $bts->StringFormatObj->getDecorationBlockName("block_", $i, "_name");
		$TmpBlockEntry = $PmThemeDescriptorObj->getThemeDefinitionEntry($TmpBlockName);

		$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " processing : " . $TmpBlockName));
		if (count($TmpBlockEntry) > 0) { // Also "!$TmpBlockEntry" works
			$err = 0;
			foreach ($ListThemeBlock as $A) {
				if ($A['def_string'] == $TmpBlockName) {
					$err = 1;
				}
			}
			if ($err == 0) {
				$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . "Inserting :" . $TmpBlockEntry['def_string']));
				$ListThemeBlock[$TmpBlockEntry['def_string']]['name'] = $TmpBlockName;
				$ListThemeBlock[$TmpBlockEntry['def_string']]['pos'] = $i;
			}
		}
	}

	for ($i = 1; $i < (count($ListThemeBlock) + 2); $i++) {
		$bts->I18nTransObj->setI18nTransEntry('tabTxtThm' . $i, "#" . $i);
		$T['ContentCfg']['tabs'][$i] = $bts->RenderTablesObj->getDefaultTableConfig(1, 1, 0);
	}
	$T['ContentInfos'] = $bts->RenderTablesObj->getDefaultDocumentConfig($infos, 0, count($ListThemeBlock) + 1, 1, 0, 'tabTxtThm'); // 20
	$T['ContentInfos']['GroupName'] = "pm";
	$T['ContentInfos']['Width'] = 768;
	$T['ContentInfos']['Height'] = 960;
	$T['ContentInfos']['padding-h'] = "128px";
	$T['ContentInfos']['padding-v'] = "16px";

	$PmThemeDataObj->setThemeDataEntry('pathThemeBg', $CurrentSetObj->ServerInfosObj->getServerInfosEntry('baseUrl') . "media/theme/" . $PmThemeDataObj->getDefinitionValue('directory') . "/" . $PmThemeDataObj->getDefinitionValue('bg'));
	$ModulePaddingX = $ModulePaddingY = 64;

	$infos['module_nameBackup'] = $infos['module_name'];
	$infos['blockBackup'] = $infos['block'];
	$infos['blockGBackup'] = $infos['blockG'];
	$infos['blockTBackup'] = $infos['blockT'];

	$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . "Display theme ______________________________"));

	unset($A);
	reset($ListThemeBlock);
	foreach ($ListThemeBlock as $A) {

		$currentBlock = $bts->StringFormatObj->getDecorationBlockName("B", $A['pos'], "");
		$PmBlock = $PmThemeDataObj->getThemeName() . $currentBlock;

		$mn = "MpBlock0" . $curTab;
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " Processing decoration : " . $mn));

		$infosTmp = array(
			'module_name' => $mn,
			'block' => $currentBlock,
			'blockG' => $currentBlock . "G",
			'blockT' => $currentBlock . "T",
			'mode' => 1,
			'module' => array(
				'module_name' => $mn,
				'module_container_name' => "container_" . $mn,
			),
		);
		$infosTmp['deco_type'] = $ThemeDataObj->getThemeBlockEntry($infosTmp['blockG'], 'deco_type');

		$T['Content'][$curTab]['1']['1']['cont'] .=
		"<!-- DIV Theme background " . $infosTmp['deco_type'] . " -->"
		. "<div id='" . $mn . $curTab . "_themebg' style='"
		."background-image: url(" . $PmThemeDataObj->getThemeDataEntry('pathThemeBg') . $PmThemeDataObj->getDefinitionValue('bodyBg') . "); "
		.((strlen($PmThemeDataObj->getDefinitionValue('bg_color') ?? '')) ? "background-color: " . $PmThemeDataObj->getDefinitionValue('bg_color') . "; " : "")
		."height: " . $T['ContentInfos']['Height'] . "px;
		max-height:" . $T['ContentInfos']['Height'] . "px;
		padding:" . $T['ContentInfos']['padding-v'] . " " . $T['ContentInfos']['padding-h'] . " " . $T['ContentInfos']['padding-v'] . " " . $T['ContentInfos']['padding-h'] . ";
		'>
		";

		// Brutal... But efficient!!!
		$ClassLoaderObj->provisionClass('RenderDeco');
		$ClassLoaderObj->provisionClass('RenderDeco301Div');
		$ClassLoaderObj->provisionClass('RenderDeco40Elegance');
		$ClassLoaderObj->provisionClass('RenderDeco50Exquisite');
		$ClassLoaderObj->provisionClass('RenderDeco60Elysion');

		$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " DécoType : " . $infosTmp['blockG']));

		switch ($PmThemeDataObj->getThemeBlockEntry($infosTmp['blockG'], 'deco_type')) {
			case 30:
			case "1_div":
				$PmRenderDeco = RenderDeco301Div::getInstance();
				$decoTmp = $PmRenderDeco->render($infosTmp);
				break;
			case 40:
			case "elegance":
				$PmRenderDeco = RenderDeco40Elegance::getInstance();
				$decoTmp = $PmRenderDeco->render($infosTmp);
				break;
			case 50:
			case "exquise":
				$PmRenderDeco = RenderDeco50Exquisite::getInstance();
				$decoTmp = $PmRenderDeco->render($infosTmp);
				break;
			case 60:
			case "elysion":
				$PmRenderDeco = RenderDeco60Elysion::getInstance();
				$decoTmp = $PmRenderDeco->render($infosTmp);
				break;
			default:
				$decoTmp = "<div id='" . $mn . "' style='position:absolute; left:0px; top:0px; width:100%; height:" . $T['ContentInfos']['Height'] .  "px; '>\r";
				break;
		}

		$T['Content'][$curTab][$l]['1']['cont'] .= $decoTmp;
		$T['Content'][$curTab][$l]['1']['style'] = "background-color:transparent;background-image:url();";
		$T['Content'][$curTab][$l]['1']['cont'] .= "
			<table class='" . $PmBlock . "_ft'>\r
			<tr style='background-color:transparent;'>\r
			<td class='" . $PmBlock . "_ft1' style='padding:0px; background-color:transparent;'></td>\r
			<td class='" . $PmBlock . "_ft2' style='padding:0px; background-color:transparent;'>" . $DocumentDataObj->getDocumentDataEntry('arti_title') . "</td>\r
			<td class='" . $PmBlock . "_ft3' style='padding:0px; background-color:transparent;'></td>\r
			</tr>\r
			</table>\r
			<h2>" . $DocumentDataObj->getDocumentDataEntry('arti_subtitle') . "</h2>
			";

		if ($curTab == 1) {
			$T['Content'][$curTab][$l]['1']['cont'] .=
				$bts->RenderFormObj->renderformHeader('ThemeSelectionForm')
				. $bts->RenderFormObj->renderHiddenInput("formGenericData[origin]", "rofileManagement")
				. $bts->RenderFormObj->renderHiddenInput("formGenericData[section]", "browseTheme")
				. $bts->RenderFormObj->renderHiddenInput("formGenericData[modification]", "on")
				. $bts->RenderFormObj->renderHiddenInput("formEntity", "User")
				. $bts->RenderFormObj->renderHiddenInput("formTarget[name]", $UserObj->getUserEntry('user_login'))
				. $bts->RenderFormObj->renderHiddenInput("formSubmitted", "1")
				. "\r
			<table class='" . $PmBlock . _CLASS_TABLE_STD_ . "'>
			<tr style='background-color:transparent;'>\r
			<td>\r
			" . $bts->I18nTransObj->getI18nTransEntry('formIwantTo') . ": 
			<select name='formCommand1'>\r
			<option value=''>" . $bts->I18nTransObj->getI18nTransEntry('formIwantToSee') . "</option>\r
			<option value='update'>" . $bts->I18nTransObj->getI18nTransEntry('formIwantToActivate') . "</option>\r
			</select>\r
			" . $bts->I18nTransObj->getI18nTransEntry('formTheTheme') . " 
			<select name='browseTheme[theme_name]'>\r
			";
			reset($themeList);
			foreach ($themeList as $A) {
				if ($A['theme_name'] == $bts->RequestDataObj->getRequestDataSubEntry('browseTheme', 'theme_name')) {
					$T['Content'][$curTab][$l]['1']['cont'] .= "<option value='" . $A['theme_name'] . "' selected>" . $A['theme_title'] . "</option>\r";
				} else {
					$T['Content'][$curTab][$l]['1']['cont'] .= "<option value='" . $A['theme_name'] . "'>" . $A['theme_title'] . "</option>\r";
				}
			}

			$T['Content'][$curTab][$l]['1']['cont'] .= "
			</select>\r
			</td>\r
			<td>\r
			";

			$SB = $bts->InteractiveElementsObj->getDefaultSubmitButtonConfig(
				$infos,
				'submit',
				$bts->I18nTransObj->getI18nTransEntry('formIwantToSee'),
				0,
				'refreshButton',
				2,
				2,
				"",
				0
			);
			$T['Content'][$curTab][$l]['1']['cont'] .= $bts->InteractiveElementsObj->renderSubmitButton($SB);

			$T['Content'][$curTab][$l]['1']['cont'] .= "
			</td>\r
			</tr>\r
			</table>\r
			</form>\r
			<hr>\r
			";
		}
		
		$T['Content'][$curTab][$l]['1']['cont'] .= "
		<p class='" . $PmBlock . "'>\r
		Lorem ipsum dolor sit amet, consectetur adipiscing elit #" . $curTab . ". 
		Lorem ipsum dolor sit amet, consectetur adipiscing elit #" . $curTab . ". 
		Lorem ipsum dolor sit amet, consectetur adipiscing elit #" . $curTab . ". 
		Lorem ipsum dolor sit amet, consectetur adipiscing elit #" . $curTab . ". 
		Lorem ipsum dolor sit amet, consectetur adipiscing elit #" . $curTab . ". <br>\r
		<br>\r
		<a>Exemple de lien simple</a><br>\r
		<br>\r"
			. $bts->RenderFormObj->renderInputText("PmExample01", "Lorem ipsum dolor sit amet, consectetur adipiscing elit", "", 25)
			. "<br>\r<br>\r"
			. $bts->RenderFormObj->renderInputText("PmExample02", "Lorem ipsum dolor sit amet, consectetur adipiscing elit", "", 25)
			. "<br>\r
		</p>

		<table class='" . $PmBlock . _CLASS_TABLE_STD_ . "'>\r
		<tr style='background-color:transparent;'>\r
		<td>\r
		<table class='" . $PmBlock . _CLASS_TABLE01_ . "'>\r
		<caption>Lorem ipsum dolor sit amet</caption>
		<tr>\r
		<td colspan='2'>\r Lorem ipsum dolor sit amet, consectetur adipiscing elit (A)</td>\r
		<td colspan='2'>\r Lorem ipsum dolor sit amet, consectetur adipiscing elit (B)</td>\r
		</tr>\r
		<tr>\r
		<td>\r Lorem ipsum.  a </td>\r
		<td>\r Lorem ipsum.  b </td>\r
		<td>\r Lorem ipsum.  c </td>\r
		<td>\r Lorem ipsum.  d </td>\r
		</tr>\r
		<tr>\r
		<td colspan='4'>\r
		<a>Lorem ipsum dolor sit amet, consectetur adipiscing elit</a><br>\r
		<br>\r"
			. $bts->RenderFormObj->renderInputText("PmExample03", "Lorem ipsum dolor sit amet", "", 25)
			. "<br>\r
		<br>\r"
			. $bts->RenderFormObj->renderInputText("PmExample04", "Lorem ipsum dolor sit amet", "", 25)
			. "<br>\r
		</td>\r
		</tr>\r

		<tr style='background-color:transparent;'>\r

		<td>\r
		<code>\r
		/* Lorem ipsum dolor sit amet, consectetur adipiscing elit */<br>\r
		#include &lt;stdio.h&gt;<br>\r
		#include &lt;mylib.h&gt;<br>\r
		#include &lt;hislib.h&gt;<br>\r
		#include &lt;theirlib.h&gt;<br>\r
		main ()<br>\r
		{<br>\r
		&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;printf ('Lorem ipsum dolor sit amet, consectetur adipiscing elit.');<br>\r
		}<br>\r
		</code>\r
		</td>\r
		</tr>\r

		</table>\r
		</td>\r
		</tr>\r
		</table>\r
		";

		$PmIcon = array();
		$j = 0;
		reset($iconList);
		foreach ($iconList as $A) {
			$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " icon " . $A . ": " . $PmThemeDataObj->getThemeBlockEntry($infos['blockT'], $A)));
			if (strlen($PmThemeDataObj->getThemeBlockEntry($infos['blockT'], $A) ?? '') != 0) {
				$PmIcon[$j] = "background-image: url(" . $PmThemeDataObj->getThemeDataEntry('pathThemeBg') . $PmThemeDataObj->getThemeBlockEntry($infos['blockT'], $A) . ");";
			}
			$j++;
		}

		$maxCells = 3;
		$maxLines = 4;
		$lineCount = 1;
		$j = 0;
		$T['Content'][$curTab][$l]['1']['cont'] .= "<table style='margin-left:auto; margin-right:auto;' border='0' >\r";
		for ($lineCount = 1; $lineCount <= $maxLines; $lineCount++) {
			$T['Content'][$curTab]['1']['1']['cont'] .= "<tr style='background-color:transparent;'>";
			for ($cellCount = 1; $cellCount <= $maxCells; $cellCount++) {
				$T['Content'][$curTab][$l]['1']['cont'] .= "<td style='
				width: 136px; height: 136px; 
				border-style: solid; border-width: 1px; border-color: #000000;'>\r
				<!-- DIV icon -->
				<div id='" . $n . $curTab . "_icon_" . $j . "' style='
				width:50%; height:50%;
				margin:auto; 
				background-repeat: no-repeat; background-position:center; background-size:contain;
				" . $PmIcon[$j] . "'></div>\r
				</td>\r
				";
				$j++;
			}
			$T['Content'][$curTab][$l]['1']['cont'] .= "</tr>";
		}
		$T['Content'][$curTab][$l]['1']['cont'] .= "
		</table>\r
		<!-- Fin de bloc -->\r
		</div>\r
		<!-- Closing DIV " . $curTab . " -->
		</div>\r
		</div>\r
		";

		$T['ContentCfg']['tabs'][$curTab]['NbrOfLines'] = $l;
		$T['ContentCfg']['tabs'][$curTab]['NbrOfCells'] = 1;
		$T['ContentCfg']['tabs'][$curTab]['TableCaptionPos'] = 0;
		$T['ContentCfg']['tabs'][$curTab]['onClickExec'] = "dm.UpdateAllDecoModule(TabInfoModule);";

		$curTab++;
	}

	// --------------------------------------------------------------------------------------------
	//
	//	Last tabs showing the specific items.
	//
	//
	$mn = "MpBlock0" . $curTab;
	$infosTmp = array(
		'px' => $ModulePaddingX / 2,
		'py' => $ModulePaddingY / 2,
		'dx' => ($T['ContentInfos']['Width'] - $ModulePaddingX),
		'dy' => ($T['ContentInfos']['Height'] - $ModulePaddingY)
	);

	$T['Content'][$curTab]['1']['1']['cont'] .=
	"<!-- Last Div for specific items -->"
	. "<div id='" . $n . $curTab . "_theme' style='"
	."background-image: url(" . $PmThemeDataObj->getThemeDataEntry('pathThemeBg') . "); "
	. ((strlen($PmThemeDataObj->getDefinitionValue('bg_color') ?? '') > 0) ? "background-color: " . $PmThemeDataObj->getDefinitionValue('bg_color') . "; " : "")
	."height: " . ($T['ContentInfos']['Height'] - 64) . "px;
	'>
	";

	$T['Content'][$curTab][$l]['1']['cont'] .= "<!-- Last tabs showing the specific items. -->\r";
	$j = 0;
	$themeDir = $PmThemeDataObj->getThemeBlockEntry('B01T', 'directory');
	$themeList = array('logo');
	$themeEntries = array();
	foreach ($themeList as $A) {
		$tmpArrayDefEntry = $PmThemeDataObj->getThemeDefinitionEntry($A);
		if (strlen($tmpArrayDefEntry['def_string'] ?? '') != 0) {
			$themeEntries[$j] = "background-image: url(" . $PmThemeDataObj->getThemeDataEntry('pathThemeBg') . $tmpArrayDefEntry['def_string'] . ");";
			$j++;
		}
	}

	$NbrElmFound = $j;
	$maxCells = 1;
	$maxLines = 5;
	$j = 0;
	$T['Content'][$curTab][$l]['1']['cont'] .= 
	"<div style='height:100%; background-image: url(" . $PmThemeDataObj->getThemeDataEntry('pathThemeBg') . $PmThemeDataObj->getDefinitionValue('bodyBg') ."'>" 
	. "<table style='margin-left:auto; margin-right:auto;' border='0' >\r";
	for ($lineCount = 1; $lineCount <= $maxLines; $lineCount++) {
		if ($j < $NbrElmFound) {
			$T['Content'][$curTab][$l]['1']['cont'] .= "<tr>";
			for ($cellCount = 1; $cellCount <= $maxCells; $cellCount++) {
				if ($j < $NbrElmFound) {
					$T['Content'][$curTab][$l]['1']['cont'] .= "
					<td>\r	
					<div style='background-repeat: no-repeat; background-position:center; " . $themeEntries[$j] . " background-size: contain; width:128px; height:128px;'></div>\r
					</td>\r";
					$T['Content'][$curTab][$l]['1']['class'] = "mt_bareTable";
					$j++;
				}
			}
			$T['Content'][$curTab][$l]['1']['cont'] .= "</tr>";
		}
	}
	$infos['module_name'] = $infos['module_nameBackup'];
	$infos['block'] = $infos['blockBackup'];
	$infos['blockG'] = $infos['blockGBackup'];
	$infos['blockT'] = $infos['blockTBackup'];

	$T['Content'][$curTab][$l]['1']['cont'] .= "
	</table>\r

	</div>\r
	<br>\r
	</p>
	";
	$T['ContentCfg']['tabs'][$curTab]['NbrOfLines'] = 1;
	$T['ContentCfg']['tabs'][$curTab]['NbrOfCells'] = 1;
	$T['ContentCfg']['tabs'][$curTab]['TableCaptionPos'] = 0;

	$CurrentSetObj->restoreInstanceOfThemeDataObj();
	$Content .= $bts->RenderTablesObj->render($infos, $T);

	// --------------------------------------------------------------------------------------------
}

$bts->segmentEnding(__METHOD__);
/*JanusEngine-Content-End*/
