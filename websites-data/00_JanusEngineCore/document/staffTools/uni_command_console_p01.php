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


$bts->RequestDataObj->setRequestData(
	'formConsole',
	array(
		"CLiContent" => "show users;",
		"CLiContentResult" => array( 
			"show users;" => array(
				"1" => array( 
					"content" => array (
						"1" => array("Name" => "redacteur_en_chef_debutant", "Login" => "redacteur_en_chef_debutant", "Subscription" => "2025-03-19 12:41:23", "Status" => "1", "Last visit" => "1970-01-01 00:00:00", "Last IP" => "0.0.0.0"),
						"2" => array("Name" => "anonymous", "Login" => "anonymous", "Subscription" => "2025-03-19 12:41:23", "Status" => "1", "Last visit" => "1970-01-01 00:00:00", "Last IP" => "0.0.0.0"),
						"3" => array("Name" => "admin_confirme", "Login" => "admin_confirme", "Subscription" => "2025-03-19 12:41:23", "Status" => "1", "Last visit" => "1970-01-01 00:00:00", "Last IP" => "0.0.0.0"),
						"4" => array("Name" => "validateur_confirme", "Login" => "validateur_confirme", "Subscription" => "2025-03-19 12:41:23", "Status" => "1", "Last visit" => "1970-01-01 00:00:00", "Last IP" => "0.0.0.0"),
						"5" => array("Name" => "auteur_confirme", "Login" => "auteur_confirme", "Subscription" => "2025-03-19 12:41:23", "Status" => "1", "Last visit" => "1970-01-01 00:00:00", "Last IP" => "0.0.0.0"),
						"6" => array("Name" => "correcteur_debutant", "Login" => "correcteur_debutant", "Subscription" => "2025-03-19 12:41:23", "Status" => "1", "Last visit" => "1970-01-01 00:00:00", "Last IP" => "0.0.0.0"),
						"7" => array("Name" => "chef_de_rubrique_senior", "Login" => "chef_de_rubrique_senior", "Subscription" => "2025-03-19 12:41:23", "Status" => "1", "Last visit" => "1970-01-01 00:00:00", "Last IP" => "0.0.0.0"),
						"8" => array("Name" => "Lecteur", "Login" => "Lecteur", "Subscription" => "2025-03-19 12:41:23", "Status" => "1", "Last visit" => "1970-01-01 00:00:00", "Last IP" => "0.0.0.0"),
						"9" => array("Name" => "redacteur_en_chef_confirme", "Login" => "redacteur_en_chef_confirme", "Subscription" => "2025-03-19 12:41:23", "Status" => "1", "Last visit" => "1970-01-01 00:00:00", "Last IP" => "0.0.0.0"),
						"10" => array("Name" => "admin_debutant", "Login" => "admin_debutant", "Subscription" => "2025-03-19 12:41:23", "Status" => "1", "Last visit" => "1970-01-01 00:00:00", "Last IP" => "0.0.0.0"),
						"11" => array("Name" => "auteur_senior", "Login" => "auteur_senior", "Subscription" => "2025-03-19 12:41:23", "Status" => "1", "Last visit" => "1970-01-01 00:00:00", "Last IP" => "0.0.0.0"),
						"12" => array("Name" => "correcteur_senior", "Login" => "correcteur_senior", "Subscription" => "2025-03-19 12:41:23", "Status" => "1", "Last visit" => "1970-01-01 00:00:00", "Last IP" => "0.0.0.0"),
						"13" => array("Name" => "redacteur_en_chef_senior", "Login" => "redacteur_en_chef_senior", "Subscription" => "2025-03-19 12:41:23", "Status" => "1", "Last visit" => "1970-01-01 00:00:00", "Last IP" => "0.0.0.0"),
						"14" => array("Name" => "admin_forum_confirme", "Login" => "admin_forum_confirme", "Subscription" => "2025-03-19 12:41:23", "Status" => "1", "Last visit" => "1970-01-01 00:00:00", "Last IP" => "0.0.0.0"),
						"15" => array("Name" => "correcteur_confirme", "Login" => "correcteur_confirme", "Subscription" => "2025-03-19 12:41:23", "Status" => "1", "Last visit" => "1970-01-01 00:00:00", "Last IP" => "0.0.0.0"),
						"16" => array("Name" => "chef_de_rubrique_confirme", "Login" => "chef_de_rubrique_confirme", "Subscription" => "2025-03-19 12:41:23", "Status" => "1", "Last visit" => "1970-01-01 00:00:00", "Last IP" => "0.0.0.0"),
						"17" => array("Name" => "admin_senior", "Login" => "admin_senior", "Subscription" => "2025-03-19 12:41:23", "Status" => "1", "Last visit" => "1970-01-01 00:00:00", "Last IP" => "0.0.0.0"),
						"18" => array("Name" => "dev_confirme", "Login" => "dev_confirme", "Subscription" => "2025-03-19 12:41:23", "Status" => "1", "Last visit" => "1970-01-01 00:00:00", "Last IP" => "0.0.0.0"),
						"19" => array("Name" => "chef_de_rubrique_debutant", "Login" => "chef_de_rubrique_debutant", "Subscription" => "2025-03-19 12:41:23", "Status" => "1", "Last visit" => "1970-01-01 00:00:00", "Last IP" => "0.0.0.0"),
						"20" => array("Name" => "dev_debutant", "Login" => "dev_debutant", "Subscription" => "2025-03-19 12:41:23", "Status" => "1", "Last visit" => "1970-01-01 00:00:00", "Last IP" => "0.0.0.0"),
						"21" => array("Name" => "dbadmin", "Login" => "dbadmin", "Subscription" => "2025-03-19 12:41:14", "Status" => "1", "Last visit" => "1970-01-01 00:00:00", "Last IP" => "0.0.0.0"),
						"22" => array("Name" => "auteur_debutant", "Login" => "auteur_debutant", "Subscription" => "2025-03-19 12:41:23", "Status" => "1", "Last visit" => "1970-01-01 00:00:00", "Last IP" => "0.0.0.0"),
						"23" => array("Name" => "dev_senior", "Login" => "dev_senior", "Subscription" => "2025-03-19 12:41:23", "Status" => "1", "Last visit" => "1970-01-01 00:00:00", "Last IP" => "0.0.0.0"),
						"24" => array("Name" => "validateur_senior", "Login" => "validateur_senior", "Subscription" => "2025-03-19 12:41:23", "Status" => "1", "Last visit" => "1970-01-01 00:00:00", "Last IP" => "0.0.0.0"),
						"25" => array("Name" => "O'Brian", "Login" => "O'Brian", "Subscription" => "2025-03-19 12:41:23", "Status" => "1", "Last visit" => "1970-01-01 00:00:00", "Last IP" => "0.0.0.0"),
						"26" => array("Name" => "admin_forum_debutant", "Login" => "admin_forum_debutant", "Subscription" => "2025-03-19 12:41:23", "Status" => "1", "Last visit" => "1970-01-01 00:00:00", "Last IP" => "0.0.0.0"),
						"27" => array("Name" => "admin_forum_senior", "Login" => "admin_forum_senior", "Subscription" => "2025-03-19 12:41:23", "Status" => "1", "Last visit" => "1970-01-01 00:00:00", "Last IP" => "0.0.0.0"),
						"28" => array("Name" => "validateur_debutant", "Login" => "validateur_debutant", "Subscription" => "2025-03-19 12:41:23", "Status" => "1", "Last visit" => "1970-01-01 00:00:00", "Last IP" => "0.0.0.0"),
						"29" => array("Name" => "dieu", "Login" => "dieu", "Subscription" => "2025-03-19 12:41:23", "Status" => "1", "Last visit" => "2025-03-19 12:48:35", "Last IP" => "192.168.1.52")
					),
					"params" => array(
						"resultType" => 'table',
						"colDataType" => array(
							"Subscription" => 'date',
							"Status" => 'state',
						)
					),
				)
			),
			"show user name redacteur_en_chef_debutant;" => array(
				"1" => array( 
					"content" => array (
						"1" => array("Name" => "redacteur_en_chef_debutant", "Login" => "redacteur_en_chef_debutant", "Subscription" => "2025-03-19 12:41:23", "Status" => "1", "Last visit" => "1970-01-01 00:00:00", "Last IP" => "0.0.0.0"),
					),
					"params" => array(
						"resultType" => 'record',
						"colDataType" => array(
							"Subscription" => 'date',
							"Status" => 'state',
						)
					),
				)
			)

		),
	)
);

/*JanusEngine-Content-Begin*/
$bts->mapSegmentLocation(__METHOD__, "uni_command_console_p01");

$bts->I18nTransObj->getI18nTransFromDB("uni_command_console");
$bts->I18nTransObj->getI18nTransFromFile($CurrentSetObj->ServerInfosObj->getServerInfosEntry('DOCUMENT_ROOT') . "/websites-data/00_JanusEngineCore/document/staffTools/i18n/uni_command_console_p01_");

// --------------------------------------------------------------------------------------------
//	Affichage
// --------------------------------------------------------------------------------------------
if ($bts->CMObj->getConfigurationSubEntry('functions', 'commandLineEngine') == 'enabled') {
	$Content .= "<form ACTION='index.php?' method='post' name='formConsole'>\r";
	// --------------------------------------------------------------------------------------------
	//	Tab CLI mode
	$Tab = 1;
	$T = array();
	$BlockT = $infos['blockT'];

	// --------------------------------------------------------------------------------------------
	// Formatting results (if any)

	// $bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . "**************************************************************"));
	$bts->LMObj->msgLog(array(
		'level' => LOGLEVEL_BREAKPOINT,
		'msg' => 
			"CLiContentResult " .
			$bts->StringFormatObj->arrayToString(
				$bts->RequestDataObj->getRequestDataSubEntry('formConsole', 'CLiContentResult')
			)
			. "`"
	));
	// $bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . "**************************************************************"));

	$resultData = $bts->RequestDataObj->getRequestDataSubEntry('formConsole', 'CLiContentResult');
	$strResult = "Empty";
	if (is_array($resultData)) {
		$strResult = "";

		$tabOnline = array(
			0 => $bts->I18nTransObj->getI18nTransEntry('offline'), 
			1 => $bts->I18nTransObj->getI18nTransEntry('online'), 
			);
		$tabYesNo = array(
			0 => $bts->I18nTransObj->getI18nTransEntry('no'), 
			1 => $bts->I18nTransObj->getI18nTransEntry('yes'), 
			);
		$tabState = array(
			0 => $bts->I18nTransObj->getI18nTransEntry('disabled'), 
			1 => $bts->I18nTransObj->getI18nTransEntry('enabled'), 
			2 => $bts->I18nTransObj->getI18nTransEntry('deleted'), 
			);
		$tabDays = array(
			1 => $bts->I18nTransObj->getI18nTransEntry('monday'), 
			2 => $bts->I18nTransObj->getI18nTransEntry('tuesday'), 
			3 => $bts->I18nTransObj->getI18nTransEntry('wednesday'), 
			4 => $bts->I18nTransObj->getI18nTransEntry('thirsday'), 
			5 => $bts->I18nTransObj->getI18nTransEntry('friday'), 
			6 => $bts->I18nTransObj->getI18nTransEntry('saturday'), 
			7 => $bts->I18nTransObj->getI18nTransEntry('sunday'), 
			);
		$tabMonths = array(
			1  => $bts->I18nTransObj->getI18nTransEntry('january'), 
			2  => $bts->I18nTransObj->getI18nTransEntry('february'), 
			3  => $bts->I18nTransObj->getI18nTransEntry('march'), 
			4  => $bts->I18nTransObj->getI18nTransEntry('april'), 
			5  => $bts->I18nTransObj->getI18nTransEntry('may'), 
			6  => $bts->I18nTransObj->getI18nTransEntry('june'), 
			7  => $bts->I18nTransObj->getI18nTransEntry('july'), 
			8  => $bts->I18nTransObj->getI18nTransEntry('august'), 
			9  => $bts->I18nTransObj->getI18nTransEntry('september'), 
			10 => $bts->I18nTransObj->getI18nTransEntry('october'), 
			11 => $bts->I18nTransObj->getI18nTransEntry('november'), 
			12 => $bts->I18nTransObj->getI18nTransEntry('december'), 
		);
		$tabDecoration = array(
			10  => "Menu", 
			20  => "Caligraph", 
			30  => "Div", 
			40  => "Elegance", 
			50  => "Equisite", 
			60  => "Elysion", 
		);
		$tabDocType = array(
			0 => "HTML",
			1 => "PHP (exec)",
			2 => "MIXED (PHP/HTML)",
		);
		$tabGroupTag = array(
			0 => $bts->I18nTransObj->getI18nTransEntry('anonymous'),
			1 => $bts->I18nTransObj->getI18nTransEntry('reader'),
			2 => $bts->I18nTransObj->getI18nTransEntry('staff'),
			3 => $bts->I18nTransObj->getI18nTransEntry('seniorStaff'),
		);
		$tabKeywordType = array(
			0 => "??",
			1 => "To menu",
			2 => "To URL",
			3 => "Tooltip",
		);
		$tabModuleType = array(
			1  => $bts->I18nTransObj->getI18nTransEntry('standart'),
			2  => $bts->I18nTransObj->getI18nTransEntry('admin'),
			99 => $bts->I18nTransObj->getI18nTransEntry('install'),
		);
		$tabUserRole = array(
			1 => $bts->I18nTransObj->getI18nTransEntry('public'),
			2 => $bts->I18nTransObj->getI18nTransEntry('private'),
		);

		foreach ($resultData as $keyCmd => $RDCmd) {
			$resNbr = 1;
			$strResult .= "<h4>" .$keyCmd . "</h4><br>\r";
			$classTableN = _CLASS_TABLE_N . "02"; // +1 because table01 css is already taken by RenderTables
			foreach ($RDCmd as $queryData) {
				$colDataType = $queryData['params']['colDataType'];

				switch ($queryData['params']['resultType']) {
					case "record":
						$strResult .= "<table class='" . $Block . $classTableN . " " . $Block . $classTableN . _CLASS_TBL_LGND_LEFT_ . "' style='width:90%;'>\r";
						foreach ($queryData['content'] as $resultLines) {
							foreach ($resultLines as $A => $B) {
								switch ($colDataType[$A]){
									case "timestamp":		$B = $bts->TimeObj->timestampToDate($B);		break;
									case "yesNo":			$B = $tabYesNo[$B];								break;
									case "online":			$B = $tabOnline[$B];							break;
									case "state":			$B = $tabState[$B];								break;
									case "decoration":		$B = $tabDecoration[$B];						break;
									case "docType":			$B = $tabDocType[$B];							break;
									case "groupTag":		$B = $tabGroupTag[$B];							break;
									case "keywordType":		$B = $tabKeywordType[$B];						break;
									case "moduleType":		$B = $tabModuleType[$B];						break;
									case "userRole":		$B = $tabUserRole[$B];							break;
									case "days":			$B = $tabDays[$B];								break;
									case "months":			$B = $tabMonths[$B];							break;
									default:	
									case "text":															break;
								}
								$strResult .= "<tr>\r"
									. "<td>" . $A . "</td>\r"
									. "<td>" . $B . "</td>\r"
									. "</tr>\r"
									;
							}
						}
						$strResult .= "</table>\r<br>\r<hr>\r<br>\r";
						break;
	
					default:
					$strResult .= "Default!!!<br>\r";
					case "table":
						$strResult .= "<table class='" . $Block . $classTableN . " " . $Block . $classTableN . _CLASS_TBL_LGND_TOP_ . "' style='width:90%;'>\r";
						$i = 1;
						foreach ($queryData['content'] as $resultLines) {
							$strResult .= "<tr>\r";
							if ($i == 1) {
								$tmpRl = $resultLines;
								foreach ($tmpRl as $A => $B) {
									$strResult .= "<td>" . $A . "</td>\r";
								}
								$strResult .= "</tr>\r";
								$i++;
							} 
							foreach ($resultLines as $A => $B) {
								switch ($colDataType[$A]){
									case "timestamp":		$B = $bts->TimeObj->timestampToDate($B);		break;
									case "yesNo":			$B = $tabYesNo[$B];								break;
									case "online":			$B = $tabOnline[$B];							break;
									case "state":			$B = $tabState[$B];								break;
									case "decoration":		$B = $tabDecoration[$B];						break;
									case "docType":			$B = $tabDocType[$B];							break;
									case "groupTag":		$B = $tabGroupTag[$B];							break;
									case "keywordType":		$B = $tabKeywordType[$B];						break;
									case "moduleType":		$B = $tabModuleType[$B];						break;
									case "userRole":		$B = $tabUserRole[$B];							break;
									case "days":			$B = $tabDays[$B];								break;
									case "months":			$B = $tabMonths[$B];							break;
									default:	
									case "text":															break;
								}
								$strResult .= "<td>" . $B . "</td>\r";
							}
							$strResult .= "</tr>\r";
							unset($A, $B);
						}
						$strResult .= "</table>\r<br>\r<hr>\r<br>\r";
						break;
				}
				$resNbr++;
			}
		}
	} else {
			$bts->LMObj->msgLog(array(
				'level' => LOGLEVEL_BREAKPOINT, 
				'msg' => "It seems resultData is empty."
			));
	}

	// --------------------------------------------------------------------------------------------
	$SB = $bts->InteractiveElementsObj->getDefaultSubmitButtonConfig(
		$infos,
		"button",
		$bts->I18nTransObj->getI18nTransEntry('btnCopy'),
		192,
		"T01submitButton",
		1,
		1,
		"document.forms['formConsole'].elements['formConsole[CLiContent]'].value = '" . $bts->StringFormatObj->escapeQuotes( $bts->RequestDataObj->getRequestDataSubEntry('formConsole', 'CLiContent')) . "';",
		1
	);

	$baretable = $CurrentSetObj->ThemeDataObj->getThemeName() . "bareTable";

	$l = 1;
	$T['Content'][$Tab][$l]['1']['cont'] = $bts->I18nTransObj->getI18nTransEntry('cmd_l1');
	$l++;
	$T['Content'][$Tab][$l]['1']['cont'] = "<table class='" . $baretable . "' style='width:100%' style='margin-left:auto; margin-right:auto;'>"
		. "<tr class='" . $baretable . "'>"
		. "<td class='" . $baretable . "' style='width:70%'>" . $bts->RequestDataObj->getRequestDataSubEntry('formConsole', 'CLiContent'). "</td>"
		. "<td class='" . $baretable . "'>" . $bts->InteractiveElementsObj->renderSubmitButton($SB) . "</td>"
		. "</tr>"
		. "</table>";
	$l++;


	$SB = $bts->InteractiveElementsObj->getDefaultSubmitButtonConfig(
		$infos,
		"submit",
		$bts->I18nTransObj->getI18nTransEntry('btnCmd'),
		192,
		"T02submitButton",
		1,
		2,
		"",
		1
	);
	$T['Content'][$Tab][$l]['1']['cont'] = "<table class='" . $baretable . "' style='width:100%' style='margin-left:auto; margin-right:auto;'>"
		. "<tr class='" . $baretable . "'>"
		. "<td class='" . $baretable . "' style='width:70%'>" . $bts->I18nTransObj->getI18nTransEntry('cmd_CmdToExec') . "<br>\r"
		. "<textarea name='formConsole[CLiContent]' style='width:100%; height:100%;' rows='3'>" . $bts->RequestDataObj->getRequestDataSubEntry('formConsole', 'CLiContent') . "</textarea>" . "</td>"
		. "<td class='" . $baretable . "'>" . $bts->InteractiveElementsObj->renderSubmitButton($SB) . "</td>"
		. "</tr>"
		. "</table>";
	$l++;

	// --------------------------------------------------------------------------------------------
	// File mode
	$ClassLoaderObj->provisionClass('SecurityToken');
	$SecurityTokenObj = new SecurityToken();
	
	$FileSelectorConfig = $bts->InteractiveElementsObj->getDefaultIconSelectFileConfig(
		"formConsole",
		"formConsole[inputFile]",
		60,
		$formInputFile,
		$WebSiteObj->getWebSiteEntry('ws_directory') . "/document",
		"websites-data",
		"buttonCommandConsole",
		$SecurityTokenObj->createFormToken()
		);
	$FileSelectorConfig['strRemove'] = "";
	$FileSelectorConfig['strAdd'] = "../";
	$FileSelectorConfig['case'] = 3;

	$infos['IconSelectFile'] = $FileSelectorConfig;
	$CurrentSetObj->setDataSubEntry('fs', $CurrentSetObj->getDataEntry('fsIdx'), $FileSelectorConfig);
	$CurrentSetObj->setDataEntry('fsIdx', $CurrentSetObj->getDataEntry('fsIdx') + 1);

	$SB = $bts->InteractiveElementsObj->getDefaultSubmitButtonConfig(
		$infos,
		"submit",
		$bts->I18nTransObj->getI18nTransEntry('btnFile'),
		192,
		"T03submitButton",
		1,
		2,
		"",
		1
	);
	$T['Content'][$Tab][$l]['1']['cont'] = "<table class='" . $baretable . "' style='width:100%' style='margin-left:auto; margin-right:auto;'>"
		. "<tr class='" . $baretable . "'>"
		. "<td class='" . $baretable . "' style='width:70%'>" . $bts->I18nTransObj->getI18nTransEntry('file_select')
		. $bts->InteractiveElementsObj->renderIconSelectFile($infos) . "<br>\r"
		. $bts->I18nTransObj->getI18nTransEntry('file_info')
		. "</td>"
		. "<td class='" . $baretable . "'>"
		. $bts->InteractiveElementsObj->renderSubmitButton($SB) . "</td>"
		. "</tr>"
		. "</table>";
	$l++;

	// --------------------------------------------------------------------------------------------
	// Results
	$T['Content'][$Tab][$l]['1']['cont'] = $bts->I18nTransObj->getI18nTransEntry('cmd_result') . "<br>\r" . $strResult;

	// --------------------------------------------------------------------------------------------
	//	Tab Logs
	$Tab = 2;

	$T['Content'][$Tab]['1']['1']['cont'] = $bts->I18nTransObj->getI18nTransEntry('Logs_c1');
	$T['Content'][$Tab]['1']['2']['cont'] = $bts->I18nTransObj->getI18nTransEntry('Logs_c2');
	$T['Content'][$Tab]['1']['3']['cont'] = $bts->I18nTransObj->getI18nTransEntry('Logs_c3');
	$T['Content'][$Tab]['1']['4']['cont'] = $bts->I18nTransObj->getI18nTransEntry('Logs_c4');
	$T['Content'][$Tab]['1']['5']['cont'] = $bts->I18nTransObj->getI18nTransEntry('Logs_c5');
	$T['Content'][$Tab]['1']['6']['cont'] = $bts->I18nTransObj->getI18nTransEntry('Logs_c6');
	$T['Content'][$Tab]['1']['7']['cont'] = $bts->I18nTransObj->getI18nTransEntry('Logs_c7');

	$tab = array(
		0 => "<span class='" . $Block . "_error'>Erreur</span>",
		1 => "<span class='" . $Block . "_ok " . $Block . "_t1'>OK</span>",
		2 => "<span class='" . $Block . "_warning'>Avertissement</span>",
		3 => "Information",
		4 => "Autre",
	);

	$dbquery = $bts->SDDMObj->query("
	SELECT *
	FROM " . $SqlTableListObj->getSQLTableName('log') . "
	WHERE fk_ws_id = '" . $WebSiteObj->getWebSiteEntry('ws_id') . "'
	ORDER BY log_date DESC
	LIMIT 10
	;");


	$l = 2;
	while ($dbp = $bts->SDDMObj->fetch_array_sql($dbquery)) {
		$log_action_longeur = strlen($dbp['log_action'] ?? '');
		switch (TRUE) {
			case ($log_action_longeur < 128 && $log_action_longeur > 64):
				$dbp['log_action'] = substr($dbp['log_action'], 0, 59) . " [...] ";
				break;
			case ($log_action_longeur > 128):
				$dbp['log_action'] = substr($dbp['log_action'], 0, 59) . " [...] " . substr($dbp['log_action'], ($log_action_longeur - 64), $log_action_longeur);
				break;
		}
		$T['Content'][$Tab][$l]['1']['cont'] = date("Y m d H:i:s", $dbp['log_date']);
		$T['Content'][$Tab][$l]['2']['cont'] = $dbp['log_initiator'];
		$T['Content'][$Tab][$l]['3']['cont'] = $dbp['log_action'];
		$T['Content'][$Tab][$l]['4']['cont'] = $tab[$dbp['log_signal']];
		// $T['Content'][$Tab][$l]['5']['cont'] = $dbp['log_id'];
		// $T['Content'][$Tab][$l]['6']['cont'] = $dbp['log_msgid'];
		// $T['Content'][$Tab][$l]['7']['cont'] = $dbp['log_content'];

		$l++;
	}
	$T['ContentCfg']['tabs'][$Tab]['NbrOfLines'] = 10;
	$T['ContentCfg']['tabs'][$Tab]['NbrOfCells'] = 7;
	$T['ContentCfg']['tabs'][$Tab]['TableCaptionPos'] = 1;

	// --------------------------------------------------------------------------------------------
	//	Tab Help
	$Tab = 3;

	$T['Content'][$Tab]['1']['1']['cont'] = $bts->I18nTransObj->getI18nTransEntry('help01');
	$T['ContentCfg']['tabs'][$Tab]['NbrOfLines'] = 1;
	$T['ContentCfg']['tabs'][$Tab]['NbrOfCells'] = 1;
	$T['ContentCfg']['tabs'][$Tab]['TableCaptionPos'] = 0;


	// --------------------------------------------------------------------------------------------
	$T['ContentInfos'] = $bts->RenderTablesObj->getDefaultDocumentConfig($infos, 0, 3);

	$T['ContentCfg']['tabs'] = array(
		1 => $bts->RenderTablesObj->getDefaultTableConfig(6, 1, 1),
		2 => $bts->RenderTablesObj->getDefaultTableConfig(10, 4, 1),
		3 => $bts->RenderTablesObj->getDefaultTableConfig(1, 1, 0),
	);
	$Content .= $bts->RenderTablesObj->render($infos, $T);

	$ClassLoaderObj->provisionClass('SecurityToken');
	$SecurityTokenObj = new SecurityToken();
	$SecurityTokenObj->createTokenContent();
	$SecurityTokenObj->setSecurityTokenEntry('st_id', $bts->SDDMObj->createUniqueId());
	$SecurityTokenObj->setSecurityTokenEntry('st_action', 'commandConsoleForm');
	$SecurityTokenObj->setSecurityTokenEntry('st_login', $CurrentSetObj->UserObj->getUserEntry('user_login'));
	$SecurityTokenObj->sendToDB();

	$Content .=
		$bts->RenderFormObj->renderformHeader('ConsoleCommandForm')
		. $bts->RenderFormObj->renderHiddenInput("formSubmitted", "1")
		. $bts->RenderFormObj->renderHiddenInput("formGenericData[origin]", "AdminDashboard")
		. $bts->RenderFormObj->renderHiddenInput("formGenericData[section]", "CommandConsole")
		. $bts->RenderFormObj->renderHiddenInput("formGenericData[token]", $SecurityTokenObj->getSecurityTokenEntry('st_content'))
	;

	$Content .= "</form>\r";

} else {
	$bts->LMObj->msgLog(array('level' => LOGLEVEL_WARNING, 'msg' => __METHOD__ . " Somebody is trying to use console while it is disabled."));
	$Content .= "<table style='margin-right: auto; margin-left: auto'>\r"
		. "<tr>\r<td style='padding:15px;'>"
		. "<img width='64' heigth='64' src='" . $CurrentSetObj->ServerInfosObj->getServerInfosEntry('baseUrl') . "media/theme/" . $ThemeDataObj->getThemeBlockEntry($infos['blockT'], 'directory') . "/" . $ThemeDataObj->getThemeBlockEntry($infos['blockT'], 'icon_nok') . "'>"
		. "</td>\r"
		. "<td style='padding:15px;'>"
		. $bts->I18nTransObj->getI18nTransEntry('inviteErr')
		. "</td>\r</tr>\r"
		. "</table>\r";
}

$bts->segmentEnding(__METHOD__);

// --------------------------------------------------------------------------------------------

/*JanusEngine-Content-End*/
