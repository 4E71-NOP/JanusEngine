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



class CommandConsole
{
	private static $Instance = null;
	// 	private static $i18n = array();
	private static $SqlQueryTable = array();

	private static $InitTable = array();
	private static $CheckTable = array();
	private static $PreRequisiteTable = array();
	private static $ActionTable = array();

	private static $report = array();

	public static function getInstance()
	{
		if (self::$Instance == null) {
			self::$Instance = new CommandConsole();
			self::loadI18n();
			self::makeInitTable();
			self::makeCheckTable();
			self::makePreRequisiteTable();
			self::makeActionTable();
			self::$report['executionPerformed'] = 0;
		}
		return self::$Instance;
	}

	/**
	 * Load the I18n file and fill the array.
	 * 
	 */
	private static function loadI18n()
	{
		$bts = BaseToolSet::getInstance();
		$CurrentSetObj = CurrentSet::getInstance();

		$l = $bts->CMObj->getLanguageListSubEntry($CurrentSetObj->WebSiteObj->getWebSiteEntry('fk_lang_id'), 'lang_639_3');
		$langFile = "current/engine/cli/i18n/" . $l . ".php";
		$bts->I18nTransObj->apply(array("type" => "file", "file" => $langFile, "format" => "php"));
// 		unset($i18n);
	}

	/**
	 * Initialize the values of the entity.
	 * It helps fill the blanks the user will not provide when creating commands.
	 *
	 */
	private static function makeInitTable()
	{
		include("current/engine/cli/InitTable.php");
	}

	/**
	 * 
	 * Feed a table with all the necessary SQL queries and data to do every test we need for a command line
	 *  
	 */
	private static function makeCheckTable()
	{
		// include("current/engine/cli/CheckTable.php");
		include("current/engine/cli/checks/article_check.php");
		include("current/engine/cli/checks/article_config_check.php");
		include("current/engine/cli/checks/deadline_check.php");
		include("current/engine/cli/checks/decoration_check.php");
		include("current/engine/cli/checks/definition_check.php");
		include("current/engine/cli/checks/document_check.php");
		include("current/engine/cli/checks/extension_check.php");
		include("current/engine/cli/checks/extension_file_check.php");
		include("current/engine/cli/checks/group_check.php");
		include("current/engine/cli/checks/group_permission_check.php");
		include("current/engine/cli/checks/keyword_check.php");
		include("current/engine/cli/checks/language_check.php");
		include("current/engine/cli/checks/layout_check.php");
		include("current/engine/cli/checks/layout_file_check.php");
		include("current/engine/cli/checks/layout_theme_check.php");
		include("current/engine/cli/checks/log_check.php");
		include("current/engine/cli/checks/menu_check.php");
		include("current/engine/cli/checks/misc_check.php");
		include("current/engine/cli/checks/module_check.php");
		include("current/engine/cli/checks/permission_check.php");
		include("current/engine/cli/checks/profile_element_check.php");
		include("current/engine/cli/checks/tag_check.php");
		include("current/engine/cli/checks/theme_check.php");
		include("current/engine/cli/checks/theme_definition_check.php");
		include("current/engine/cli/checks/translation_check.php");
		include("current/engine/cli/checks/user_check.php");
		include("current/engine/cli/checks/user_permission_check.php");
		include("current/engine/cli/checks/user_profile_element_check.php");
		include("current/engine/cli/checks/website_check.php");
	}

	/**
	 * 
	 * Feed a table with the necessary data to do every test we need for a command line
	 * 
	 */
	private static function makePreRequisiteTable()
	{
		include("current/engine/cli/PreRequisiteTable.php");
	}

	/**
	 *
	 * Feed a table with the necessary data to do every action we need for a command line
	 *
	 */
	private static function makeActionTable()
	{
		// include("current/engine/cli/ActionTable.php");
		include("current/engine/cli/actions/article_action.php");
		include("current/engine/cli/actions/article_config_action.php");
		include("current/engine/cli/actions/deadline_action.php");
		include("current/engine/cli/actions/decoration_action.php");
		include("current/engine/cli/actions/definition_action.php");
		include("current/engine/cli/actions/document_action.php");
		include("current/engine/cli/actions/extension_action.php");
		include("current/engine/cli/actions/extension_file_action.php");
		include("current/engine/cli/actions/group_action.php");
		include("current/engine/cli/actions/group_permission_action.php");
		include("current/engine/cli/actions/keyword_action.php");
		include("current/engine/cli/actions/language_action.php");
		include("current/engine/cli/actions/layout_action.php");
		include("current/engine/cli/actions/layout_theme_action.php");
		include("current/engine/cli/actions/layout_file_action.php");
		include("current/engine/cli/actions/log_action.php");
		include("current/engine/cli/actions/menu_action.php");
		include("current/engine/cli/actions/misc_action.php");
		include("current/engine/cli/actions/module_action.php");
		include("current/engine/cli/actions/permission_action.php");
		include("current/engine/cli/actions/profile_element_action.php");
		include("current/engine/cli/actions/tag_action.php");
		include("current/engine/cli/actions/theme_action.php");
		include("current/engine/cli/actions/theme_definition_action.php");
		include("current/engine/cli/actions/translation_action.php");
		include("current/engine/cli/actions/user_action.php");
		include("current/engine/cli/actions/user_permission_action.php");
		include("current/engine/cli/actions/user_profile_element_action.php");
		include("current/engine/cli/actions/website_action.php");


	}

	/**
	 *
	 * Split the command line string into a linear array.
	 *
	 * @param $CommandLine
	 * @return string[]
	 *
	 */
	private function splitIntoArray($CommandLine)
	{
		$tab_rch = array("\n",	chr(13),	"		",	"			",	"		",	"	",	"      ",	"    ",	"    ",	"   ",	"  ");
		$tab_rpl = array(" ",	" ",		" ",	" ",			" ", 		" ",	" ",		" ",	" ",	" ",	" ");
		$CommandLine = trim($CommandLine);
		$CommandLine = str_replace($tab_rch, $tab_rpl, $CommandLine);

		$length = strlen($CommandLine ?? '');
		$retArray = array();
		$retArrayPtr = $ptrBegin = $ptrEnd = 0;

		while ($ptrBegin < $length) {
			$next = substr($CommandLine, $ptrBegin, 1);
			switch ($next) {
				case "'":
				case '"':
					$ptrBegin++;
					$quote = $next;
					$ptrEnd = strpos($CommandLine, $quote, $ptrBegin);
					$retArray[$retArrayPtr] = substr($CommandLine, $ptrBegin, $ptrEnd - $ptrBegin);
					break;
				case " ":
					$retArrayPtr--;
					break;
				default:
					$ptrEnd = strpos($CommandLine, " ", $ptrBegin);
					if ($ptrEnd !== FALSE && $ptrBegin < $length) {
						$retArray[$retArrayPtr] = substr($CommandLine, $ptrBegin, $ptrEnd - $ptrBegin);
					}
					if ($ptrEnd === FALSE) {
						$retArray[$retArrayPtr] = substr($CommandLine, $ptrBegin, $length - $ptrBegin);
						$ptrBegin = $ptrEnd = $length;
					}
					break;
			}
			$ptrEnd++;
			$ptrBegin = $ptrEnd;
			$retArrayPtr++;
		}
		return $retArray;
	}

	/**
	 *
	 * Returns an "associative array" based on the provided array.
	 * This will allow control of parameters in the future.
	 * We know that arguments come in pairs.
	 * The first 2 are 'command' followed by 'entity' (group, user, etc.).
	 * 
	 * @param $Commandline
	 * @return string[] 
	 *        
	 */
	private function linkTerms($CCL)
	{
		$bts = BaseToolSet::getInstance();
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " : Start"));

		$assocArray = array();
		$ptr = 0;
		$entry = "";
		foreach ($CCL as $A) {
			switch ($ptr) {
				case 0:
					$assocArray['init']['cmd'] = strtolower($A);
					break;
				case 1:
					$assocArray['init']['entity'] = strtolower($A);
					break;
				default:
					if ($ptr & 1) {
						$assocArray['incoming'][$entry] = $A;
					} else {
						$entry = $A;
					}
					break;
			}
			$ptr++;
		}
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " : assocArray=" . $bts->StringFormatObj->arrayToString($assocArray)));
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " : End"));
		return $assocArray;
	}


	/**
	 * Initalize the necessary default values for an entity.
	 */
	private function commandInitialization(&$CCL)
	{
		$bts = BaseToolSet::getInstance();
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " : Start"));

		// $SDDMObj = DalFacade::getInstance()->getDALInstance();
		$af = self::$InitTable[$CCL['init']['entity']];
		$af($CCL);

		switch (strtolower($CCL['init']['cmd'])) {
			case "update":
				foreach ($CCL["params"] as &$C) {
					$C = "";
				}	// We clear any default value as it's an update command. So we can only select what's necessary to update later. We keep the array so we can check if a given value (by the command) doesn't fit
				break;
			case "add":
			default:
				break;
		}
		// foreach ($CCL['incoming'] as $A => $B ) {$CCL['params'][$A] = $SDDMObj->escapeString($B);}
		foreach ($CCL['incoming'] as $A => $B) {
			$CCL['params'][$A] = $bts->SDDMObj->escapeString($B);
		}
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " : End"));
	}

	/**
	 * Do tests based on a specific list chosen with the type of command and entity (article, group, etc.).
	 * 
	 * Directive = 1 : _RETURN_DATA_ONLY_			/ Return the data in a variable. No error message.
	 * Directive = 2 : _RETURN_DATA_AND_ERROR_		/ Return the data in a variable. If an error uccurs, a message is stored and a flag is set.
	 * Directive = 3 : _FIND_DUPLICATE_				/ Test if a duplicate exists. If 1 line is returned it raises an error.
	 * Directive = 4 : _EXECUTE_FUNCTION_			/ Execute function and behave depending on "0" or "1" return value. 1=OK; 0=NOK
	 * 
	 * Info on directive 1,2,3 : $af returning -1 means the called function tells us there is nothing relevant to do.
	 * 
	 * @param array $CCL
	 */
	private function commandValidation(&$CCL)
	{
		$bts = BaseToolSet::getInstance();
		$CurrentSetObj = CurrentSet::getInstance();
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " : Start"));

		$CCL['sqlTables'] = $CurrentSetObj->SqlTableListObj->getSQLWholeTableName();

		//----------------------------------------
		// Execute specific functions
		$execute = &self::$PreRequisiteTable[$CCL['init']['cmd']][$CCL['init']['entity']]['execute'];
		if (is_callable($execute)) {
			$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " : Prerequisite execute is a callable function."));
			$execute($CCL);
		}

		$checkPtr = &self::$CheckTable[$CCL['init']['cmd']][$CCL['init']['entity']];
		if (is_array($checkPtr)) {								// Sometimes there is nothing to do
			$idx = 0;
			foreach ($checkPtr as $A) {
				if ($CCL['errFlag'] != 1) {						// Saves time if a previous error occured. We stop at first error.
					$af = $A['f'];
					switch ($A['d']) {
							// Directive = 1 : Return the data in a variable. No error message.
						case _RETURN_DATA_ONLY_:
							$CCL['entityCheck'][$idx] = $q = $af($CCL);
							if ($q != -1) {
								$dbquery = $bts->SDDMObj->query($q['0']);
								if ($bts->SDDMObj->num_row_sql($dbquery) > 0) {
									while ($dbp = $bts->SDDMObj->fetch_array_sql($dbquery)) {
										$CCL['params'][$A['v']] = $dbp[$A['c']];
									}
								}
							}
							break;
							// Directive = 2 : Return the data in a variable. If an error occurs, a message is stored and a flag is set.
						case _RETURN_DATA_AND_ERROR_:
							$CCL['entityCheck'][$idx] = $q = $af($CCL);
							if ($q != -1) {
								$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " : " . $q['0']));
								$dbquery = $bts->SDDMObj->query($q['0']);
								if ($bts->SDDMObj->num_row_sql($dbquery) == 0) {
									$msg = str_replace('<A1>', $A['p'], $bts->I18nTransObj->getI18nTransEntry('elementNotFound'));
									$bts->LMObj->msgLog(array('level' => LOGLEVEL_ERROR, 'msg' => __METHOD__ . " " . $A['m'] . ". Finding reference. About '" . $A['s'] . "'. " . $msg . " Error at: " . $CCL['CommandString']));

									$CCL['errFlag'] = 1;
									$CCL['entityCheck'][$idx]['err'] = "<span style='color:#FF0000'>DBG: 0 results</span>";
								} else {
									while ($dbp = $bts->SDDMObj->fetch_array_sql($dbquery)) {
										$CCL['params'][$A['v']] = $dbp[$A['c']];
										$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " ['params']['" . $A['v'] . "']='" . $CCL['params'][$A['v']] . "'."));
									}
								}
							}
							break;
							// Directive = 3 : Test if a duplicate exists. If 1 line is returned it raises an error.
						case _FIND_DUPLICATE_:
							$CCL['entityCheck'][$idx] = $q = $af($CCL);
							if ($q != -1) {
								$dbquery = $bts->SDDMObj->query($q['0']);
								if ($CCL['errFlag'] != 1 && $bts->SDDMObj->num_row_sql($dbquery) > 0) {
									$msg = str_replace('<A1>', $CCL['params']['name'], $bts->I18nTransObj->getI18nTransEntry('duplicateFound'));
									// $bts->LMObj->log(array ('i'=>'commandValidation' , 'a'=>$CCL['CommandString'] , 's'=>'ERR', 'm'=>$A['m'] ,'t'=>$msg) );
									$bts->LMObj->msgLog(array('level' => LOGLEVEL_ERROR, 'msg' => __METHOD__ . " " . $A['m'] . ". Finding reference. About '" . $CCL['params'][$A['s']] . "'. " . $msg . " Error at: " . $CCL['CommandString']));
									$CCL['errFlag'] = 1;
									$CCL['entityCheck'][$idx]['err'] = "<span style='color:#FF0000'>DBG: Duplicate found</span>";
								}
							}
							break;
							// Directive = 4 : Execute function and behave depending on "0" or "1" return value. 1=OK; 0=NOK
						case _EXECUTE_FUNCTION_:
							$result = $af($CCL);
							if ($result == 0) {
								$CCL['errFlag'] = 1;
							}
							break;
					}
				}
				$idx++;
				if ($CCL['errFlag'] == 1) {
					$CCL['params'][($A['v'] ?? '0')] = "0";
				}
			}
		}
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " : End"));
	}

	/**
	 * Prepare the necessary queries to execute next.
	 * @param array $CCL
	 */
	private function prepareSQLStatement(&$CCL)
	{
		$bts = BaseToolSet::getInstance();
// 		$CurrentSetObj = CurrentSet::getInstance();

		//----------------------------------------
		// Convert selected values to a compatible format with the DB model.
		$ptr = &self::$PreRequisiteTable[$CCL['init']['cmd']][$CCL['init']['entity']];
		// convert ----------------------------------------
		if (is_array($ptr['convert'])) {
			foreach ($ptr['convert'] as $A) {
				$CCL['params'][$A['v']] = $bts->StringFormatObj->conversionExpression($CCL['params'][$A['v']], $A['s']);
			}
		}
		//----------------------------------------
		// Convert selected values and store it into a target variable
		if (is_array($ptr['convertIntoTarget'])) {
			foreach ($ptr['convertIntoTarget'] as $A) {
				if ($A['n'] == $CCL['params']['name']) {
					$bts->StringFormatObj->conversionExpressionIntoTarget($CCL['params'][$A['v']], $A['s'], $CCL, $A['t']);
				}
			}
		}
		// Next Id ----------------------------------------
		if (is_array($ptr['nextId']) && $CCL['init']['cmd'] != 'update') {
			foreach ($ptr['nextId'] as $A) {
				$CCL['params'][$A['target']] = $bts->SDDMObj->createUniqueId();
			}
		}

		//timeCreate ----------------------------------------
		$time = time();
		if (is_array($ptr['timeCreate'])) {
			foreach ($ptr['timeCreate'] as $A) {
				$CCL['params'][$A] = $time;
			}
		}
		// timeConvert ----------------------------------------
		if (is_array($ptr['timeConvert']) && $CCL['init']['cmd'] != 'add') {
			foreach ($ptr['timeConvert'] as $A) {
				$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " : time convert : " . $CCL['params'][$A]));
				$CCL['params'][$A] = $bts->TimeObj->mktimeFromCanonical($CCL['params'][$A]);
				$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " : time convert : " . $CCL['params'][$A]));
			}
		}
		// langConvert ----------------------------------------
		if (is_array($ptr['langConvert'])) {
			foreach ($ptr['langConvert'] as $A) {
				$CCL['params'][$A['t']] = $bts->CMObj->getLanguageListSubEntry($A['v'], 'lang_id');
			}
		}
		//----------------------------------------
		// Associate columns in a compatible syntax to use with SQL statements.
		$equality = $columns = $values = "";
		$colCount = 0;
		if (is_array($ptr['columns'])) {
			foreach ($ptr['columns'] as $A) {
				if (strlen($CCL['params'][$A['v']] ?? '') != 0) {
					$equality .= $A['t'] . "='" . $CCL['params'][$A['v']] . "', ";
					$columns .= $A['t'] . ", ";
					$values .= "'" . $CCL['params'][$A['v']] . "', ";
					$CCL['params']['updateGO'] = 1;
					$colCount++;
				}
			}
			$CCL['equalities'] = substr($equality, 0, -2);
			$CCL['columns'] = substr($columns, 0, -2);
			$CCL['values'] = substr($values, 0, -2);
		} else {
			$bts->LMObj->msgLog(array('level' => LOGLEVEL_INFORMATION, 'msg' => __METHOD__ . " : ptr['columns'] is not an array."));
		}
		// $bts->LMObj->msgLog( array( 'level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ ." : equalities=". $bts->StringFormatObj->arrayToString($CCL['equalities'])));
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " : colCount=" . $colCount));


		// Selects and run the function that will return the SQL queries to execute.
		// In case of directive N°4 it will not return an array but execute what's needed.
		$af = self::$ActionTable[$CCL['init']['cmd']][$CCL['init']['entity']];
		$bts->RequestDataObj->setRequestDataSubEntry('formGenericData', 'selectionId', $CCL['params']['id']); // Saves the ID in case it's a form (AdminDashBoard).

		// Stuffing object to privide SDDM function if necessary.
		// The callable function has nothing in the scope and is alone in the universe.
		$CCL['SddmToolsObj'] = $bts->SddmToolsObj;

		$CCL['sql'] = $af($CCL, $bts);

		if (is_array($CCL['sql'])) {
			$showFound = false;
			$queryNbr = 1;
			$tabAccumultor = $bts->RequestDataObj->getRequestDataSubEntry('formConsole', "CLiContentResult");
			if ( empty($tabAccumultor)) { $tabAccumultor = array(); }
			
			$cmdIdx = $CCL['CommandString'];
			foreach ($CCL['sql'] as $Q) {
				$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " : Query `" . $Q . "`"));

				// If $CCL['command'] is a 'show' we execute the query and save results in RequestDataObj.
				switch (strtolower($CCL['init']['cmd'])) {
					case "show":
						$bts->LMObj->setVectorSqlLog(true);
						$bts->LMObj->msgLog(array(
							'level' => LOGLEVEL_STATEMENT, 
							'msg' => $CCL['CommandString'],
							'origin' => 'Command console',
							'signal' => 3,
							), true);
						$bts->LMObj->setVectorSqlLog(false);

						$showFound = true;

						$dbquery = $bts->SDDMObj->query($Q);
						if ($bts->SDDMObj->getErrno() == 0) {
							if ($bts->SDDMObj->num_row_sql($dbquery) > 0) {
								$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : Loading data on show command."));
								$resultLine = 1;
								while ($dbp = $bts->SDDMObj->fetch_array_sql($dbquery)) {
									$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : Loading line N° " . $resultLine));
									foreach ($dbp as $A => $B) {
										$tabAccumultor[$cmdIdx][$queryNbr]['content'][$resultLine][$A] = $B;
										}
									$resultLine++;
								}
								// The show command has different result types so it must display something adapted to it.
								$tabAccumultor[$cmdIdx][$queryNbr]['params']['resultType'] = $CCL['resultType'];
								$tabAccumultor[$cmdIdx][$queryNbr]['params']['colDataType'] = $CCL['colDataType'];
							}
						} else {
							$tabAccumultor[$cmdIdx][$queryNbr]['content'] = null;
							$tabAccumultor[$cmdIdx][$queryNbr]['params'] = null;
							$tabAccumultor[$cmdIdx][$queryNbr]['error'] = array(
								"error" => true,
								"ErrNo" => $bts->SDDMObj->getErrno(),
								"ErrMsg" => $bts->SDDMObj->getError(),
							);
						}
						break;

					default:
						$bts->SDDMObj->query($Q);
						$bts->SDDMObj->query("COMMIT;");
						// *** Post query processing - AdminDashBoard CLI
						// Mainly storing the results into an array for later processing

						break;
				}
				$queryNbr++;
				self::$report['executionPerformed']++;
			}
			if ($showFound) {
				$bts->RequestDataObj->setRequestDataSubEntry('formConsole', 'CLiContentResult', $tabAccumultor);
			}
		}
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " : End"));
	}

	/**
	 *
	 * @param $CommandLine
	 *
	 */
	public function executeCommand($CommandLine)
	{
		$bts = BaseToolSet::getInstance();
		self::$report['signal'] = "OK";
		$CurrentSetObj = CurrentSet::getInstance();

		$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . "--------------------------------------------------------------------------------"));
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " -> " . $CommandLine));

		$WebSiteContextObj = $CurrentSetObj->WebSiteContextObj; //We consider the website context is already set.
// 		$UserObj = $CurrentSetObj->UserObj;
		$TabConfig = $bts->CMObj->getConfiguration();

		// CCL  = Current Command line
		// The buffer must NOT contain the end separator ";"
		$CCL = $this->splitIntoArray($CommandLine);
		$CCL = $this->linkTerms($CCL);
		$CCL['CommandString'] = $CommandLine;	// We save the command string for error messages and debug.
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_INFORMATION, 'msg' => __METHOD__ . " Processing command  '" . $CCL['CommandString'] . "'."));
		
		if ($CCL['init']['cmd'] == "exit") {
			error_log("Exit has been called. I'm out!");
			exit(0);
		}

		if (is_array(self::$ActionTable[$CCL['init']['cmd']])) {
			if (is_callable(self::$ActionTable[$CCL['init']['cmd']][$CCL['init']['entity']])) {
				$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " : The action exists and the entry is a callable."));
				$CCL['Context'] = $WebSiteContextObj->getWebSite();
				$CCL['Initiator'] = array(
					// "user_id"	=> $UserObj->getUserEntry('id'),
					// "user_name"	=> $UserObj->getUserEntry('nom'),
					"db_login"	=> $TabConfig['db_user_login'],
					"db_pass"	=> $TabConfig['db_user_password'],
					"ws_name"	=> $CurrentSetObj->WebSiteObj->getWebSiteEntry('ws_name'),
				);
				
				// If a user is connected we take it's login to process the command
				// Useful in case of document validation, modification, etc.
				$tmpUser = $CurrentSetObj->UserObj->getUserEntry('user_login');
				if ( strlen($tmpUser ?? '') > 0 ) { 
				    $bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " User '" . $tmpUser . "' is on the workstation. Using its login for command."));
				    $CCL['Initiator']['db_login'] = $tmpUser; 
				}

				$this->commandInitialization($CCL);
				if (!isset($CCL['errFlag'])) {
					$this->commandValidation($CCL);
					if (!isset($CCL['errFlag'])) {
						$this->prepareSQLStatement($CCL);
					}
					if ($CurrentSetObj->getDataSubEntry('install', 'websitePostCreation') == 1) {
						// Special routine for website creation.
						// Adding basic set of users and groups in order to make the website viable.
						// At this point; some data have been converted. In this case user credential given by the "add website" command.
						$bts->LMObj->msgLog(array('level' => LOGLEVEL_WARNING, 'msg' => __METHOD__ . " : Website creation named `" . $CCL['params']['name'] . "`"));
						$CurrentSetObj->setDataSubEntry('cli', 'websiteCreation', 1);
						$SpecialCommandBuffer = array(
							"website context name '" . $CCL['params']['name'] . "' user '*user_install*' password '*user_install*'",
							"add group name 'Server_owner' parent origin title ROOT tag SENIOR_STAFF file 'media/img/universal/icon_dev_001.jpg' desc 'Owner'",
							"add group name Reader parent Server_owner title Reader tag READER file 'media/img/universal/icon_dev_001.jpg' desc 'Reader'",
							"add group name Anonymous parent Reader title Anonymous tag ANONYMOUS file 'media/img/universal/icon_dev_001.jpg' desc 'Nobody'",
							"add user name \"" .   $CCL['params']['user'] . "\" login \"" . $CCL['params']['user'] . "\" perso_name \"" . $CCL['params']['user'] . "\" password \"" . $CCL['params']['password'] . "\" status ACTIVE role_function PRIVATE",
							"assign user name \"" . $CCL['params']['user'] . "\" to_group 'Server_owner' primary_group YES"
						);
						$CurrentSetObj->setDataSubEntry('cli', 'websiteCreationCmd', $SpecialCommandBuffer);
						$CurrentSetObj->setDataSubEntry('install', 'websitePostCreation', 0);
					}
				}
			} else {
				// Entity not found
				$CCL['errFlag'] = 1;
				$CCL['errMsg'] = "unknown entity for this command";
				$bts->LMObj->msgLog(array('level' => LOGLEVEL_WARNING, 'msg' => __METHOD__ . " : unknown entity :`" . $CCL['init']['entity'] . "`"));
			}
		} else {
			// Command not found
			$CCL['errFlag'] = 1;
			$CCL['errMsg'] = "Command not found";
			$bts->LMObj->msgLog(array('level' => LOGLEVEL_ERROR, 'msg' => __METHOD__ . " : Command not found in \$ActionTable['" . $CCL['init']['cmd'] . "']['" . $CCL['init']['entity'] . "']"));
		}

		self::$report['signal'] = ($CCL['errFlag'] == 1) ? "ERR" : "OK";
		$bts->LMObj->msgLog(array('level' => (($CCL['errFlag'] == 1) ? LOGLEVEL_WARNING : LOGLEVEL_BREAKPOINT), 'msg' => __METHOD__ . " : End"));
	}

	//@formatter:off
	public static function getReport()
	{
		return self::$report;
	}
	public static function getReportEntry($a)
	{
		return self::$report[$a];
	}
	public static function setReport($report)
	{
		self::$report = $report;
	}
	//@formatter:on

}
