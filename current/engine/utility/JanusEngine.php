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

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class JanusEngine
{
	private static $Instance = null;
	private $authentificationMode;
	private $authentificationAction;
	private $GeneratedScript;
	private $ThemeDataObj;
	private $WebSiteObj;
	private $ContentFragments;
	private $stylesheet;

	private function __construct() {}

	/**
	 * Singleton : Will return the instance of this class.
	 * @return JanusEngine
	 */
	public static function getInstance()
	{
		if (self::$Instance == null) {
			self::$Instance = new JanusEngine();
		}
		return self::$Instance;
	}

	/**
	 * Renders the whole thing.
	 * The choice of making a main class is to help IDEs to process sources.
	 *
	 * @return string
	 */
	public function render()
	{
		/**
		 * @var string $application
		 */
		$application = 'website'; // Useful for file define.php
		include('current/define.php');

		// --------------------------------------------------------------------------------------------
		/*
		 * Good practice for the main script when it's ready to think about saving memory... more.
		 * $varsStart = array_keys(get_defined_vars());
		 * [...]
		 * $varsEnd = array_keys(get_defined_vars());
		 * $varsSum = array_diff ($varsEnd, $varsStart);
		 * foreach ( $varsSum as $B => $C ) { if ( $C != 'infos' && $C != 'Content' && !is_object($$C) ) { unset ($$C); } }
		 */
		include('current/engine/utility/ClassLoader.php');
		$ClassLoaderObj = ClassLoader::getInstance();

		$ClassLoaderObj->provisionClass('BaseToolSet'); // First of them all as it is used by others.
		$bts = BaseToolSet::getInstance();

		// --------------------------------------------------------------------------------------------
		$Content = "";
		// --------------------------------------------------------------------------------------------
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => _LOG_STRING_FRAME_TOP_));
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => _LOG_STRING_FRAME_MIDDLE_));
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => $bts->StringFormatObj->makeFixedLengthLine("|", "Begining JnsEng page", "|", _LOG_STRING_FRAME_LENGTH_)));
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => _LOG_STRING_FRAME_MIDDLE_));
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => _LOG_STRING_FRAME_BOTTOM_));

		$bts->LMObj->setStoreStatisticsStateOn();
		$bts->LMObj->logCheckpoint('Index');

		// --------------------------------------------------------------------------------------------
		// error_reporting ( E_ALL ^ E_WARNING ^ E_NOTICE );
		// error_reporting ( E_ALL ^ E_NOTICE );
		error_reporting(E_ALL);
		ini_set('display_errors', LOG_CONFIG_DISPLAY_ERROR);
		if (strlen(LOG_CONFIG_ERROR_LOG) > 0) {
			ini_set('log_errors', LOG_CONFIG_LOG_ERRORS);
			ini_set('error_log', LOG_CONFIG_ERROR_LOG); // Local
		}
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => "PHP/display_errors =" . ini_get('display_errors')));

		// --------------------------------------------------------------------------------------------
		// Don't push me cuz i'm close to the edge !!!
		// It’s like a jungle sometimes, it makes me wonder how I keep from going under...
		// MSIE / Edge must die!!! Once and for all!
		$Navigator = getenv('HTTP_USER_AGENT');
		if (strpos($Navigator, "MSIE") !== FALSE) {
			if (strpos($Navigator, "DOM") === FALSE) {
				include('current/engine/staticPages/UnsupportedBrowserBanner.php');
			}
		}
		unset($Navigator);

		// --------------------------------------------------------------------------------------------
		// CurrentSet
		//
		$ClassLoaderObj->provisionClass('ServerInfos');
		$ClassLoaderObj->provisionClass('CurrentSet');
		$CurrentSetObj = CurrentSet::getInstance();
		$CurrentSetObj->setServerInfosObj(new ServerInfos());
		$CurrentSetObj->ServerInfosObj->getInfosFromServer();
		$CurrentSetObj->setDataEntry('fsIdx', 0);		// Useful for FileSelector

		// --------------------------------------------------------------------------------------------
		// Session management
		//
		$CurrentSetObj->setDataEntry('sessionName', 'JanusEngineWebsiteSessionId');
		$CurrentSetObj->setDataEntry('ws', $_SERVER['HTTP_HOST']);
		$bts->initSmObj();
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_DEBUG_LVL0, 'msg' => __METHOD__ . " : \$_SESSION :\n" . $bts->StringFormatObj->arrayToString($_SESSION) . "\n *** \$bts->SMObj->getSession() = " . $bts->StringFormatObj->arrayToString($bts->SMObj->getSession()) . "\n---------------------------------------- *** EOL"));
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_WARNING, 'msg' => $bts->SMObj->getInfoSessionState()));

		// If $_SESSION sub array is empty we have to check what website is to be selected
		$wsSession = $_SERVER['HTTP_HOST'];
		if (empty($_SESSION[$wsSession])) {
			// if (empty($_SESSION[$wsSession])) {
			// The sub array in the session object is empty. 
			// 1 Checking if the config file exists
			// 2 If it doesn't, getting the default_website definition with the root website
			// 3 Setting the website and loading config (considering default_website is ok)
			$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : \$_SESSION is empty. Initializing the session for the chosen website : " . $_SERVER['HTTP_HOST'] . "."));
			$configFile = "current/config/current/site_" . $_SERVER['HTTP_HOST'] . "_config.php";
			$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : config file =`" . $configFile . "`."));

			if (!file_exists($configFile)) {
				// JnsEng config should have the necessary privileges to log to the DB and retrieve the default_website definition.
				$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : Definition is empty. Falling back to 'JnsEngCore'."));
				$CurrentSetObj->setDataEntry('ws', 'JnsEngCore');
				$this->loadConfigFile();
				if ($this->initializeSDDM() == true) {
					$ClassLoaderObj->provisionClass('Definition');
					$definitionObj = new Definition();
					$definitionObj->getDataFromDBUsingName('default_website');
					if (strlen($definitionObj->getDefinitionEntry('def_text')) > 0) {
						$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : Definition default_website is '" . $definitionObj->getDefinitionEntry('def_text') . "'."));
						$CurrentSetObj->setDataEntry('ws', $definitionObj->getDefinitionEntry('def_text'));
					} else {
						$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : Definition default_website is empty... catastrophic failure"));
					}
				} else {
					$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : Something went wrong with SDDM initialisation."));
				}
			}

			// Loading the config file
			$this->loadConfigFile();
			if ($this->initializeSDDM() == true) {
				$bts->CMObj->PopulateLanguageList(); // Not before we have access to the DB. Better isn't it?
				$bts->SMObj->setSessionEntry($_SERVER['HTTP_HOST'], $CurrentSetObj->getDataEntry('ws'));
				$CurrentSetObj->setDataEntry('ws', $CurrentSetObj->getDataEntry('ws'));
				$bts->SMObj->InitializeSession();
				$bts->SMObj->syncSuperGlobalSession();
			} else {
				$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : Something went wrong with SDDM initialisation."));
			}
		} else {
			$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : Selected session sub array is '" . $wsSession . "'."));
			$CurrentSetObj->setDataEntry('ws', $wsSession);
		}
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_DEBUG_LVL0, 'msg' => __METHOD__ . " : --------------------------------------------------------------------------------------------"));
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_DEBUG_LVL0, 'msg' => __METHOD__ . " : Selected session content is '" . $bts->StringFormatObj->print_r_debug($_SESSION[$wsSession]) . "'."));
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_DEBUG_LVL0, 'msg' => __METHOD__ . " : Selected session content is '" . $bts->StringFormatObj->print_r_debug($bts->SMObj->getSession()) . "'."));


		// --------------------------------------------------------------------------------------------

		// Scoring on what we recieved (or what's at disposal)
		$this->prepareAuthProcess();

		// Loading the configuration file associated with this website
		$this->loadConfigFile();
		// If the configuration has a ws_short we use it 
		if (strlen($bts->CMObj->getConfigurationEntry('ws_short') ?? '') > 0) {
			$CurrentSetObj->setDataEntry('ws', $bts->CMObj->getConfigurationEntry('ws_short'));
		}

		// Creating the necessary arrays for Sql Db Dialog Management
		if ($this->initializeSDDM() == true) {
			$bts->CMObj->PopulateLanguageList(); // Not before we have access to the DB. Better isn't it?

			$this->initializeWebsite();

			// Authentification
			$this->authentificationCheck();

			// Language selection
			$ClassLoaderObj->provisionClass('CommonWebsiteTools');
			$CommonWebsiteToolsObj = CommonWebsiteTools::getInstance();
			$CommonWebsiteToolsObj->languageSelection();

			// Form Management for commandLine interface
			// Do we have a user submitting from the auth form ?
			// if ($bts->RequestDataObj->getRequestDataSubEntry ( 'formGenericData', 'modification' ) == 'on' || $bts->RequestDataObj->getRequestDataSubEntry ( 'formGenericData', 'deletion' ) == 'on' && $UserObj->getUserEntry ( 'user_login' ) != 'anonymous') {
			if ($bts->RequestDataObj->getRequestDataEntry('formSubmitted') == 1) {
				$this->formManagement();
			} else {
				$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : No form posted apparently."));
			}

			// Router : What was called ? (slug/form etc..) and storing information in the session
			$bts->Router->manageNavigation();

			// Article
			$this->initializeArticle();

			// JavaScript Object
			$this->initializeJavascript();

			// theme and layout
			$this->initializeTheme();

			// Initialize Layout
			$this->initializeLayout();

			// --------------------------------------------------------------------------------------------
			//
			// Module 
			//
			//

			$bts->mapSegmentLocation(__METHOD__, "Modules");

			$ClassLoaderObj->provisionClass('InteractiveElements'); // Responsible for rendering buttons

			// StyleSheet
			$this->renderStylsheet();

			// Build document
			$Content = $this->buildDocument();
			// Checkpoint ('index_before_stat');
			$Content .= $this->buildAdminDashboard();
			// File selector if necessary
			$Content .= $this->buildFileSelector();

			// --------------------------------------------------------------------------------------------
			// Rendering of the CSS
			//
			// --------------------------------------------------------------------------------------------
			$CssContent = "<!-- Extra CSS -->\r";
			$CssContent .= $this->GeneratedScript->renderScriptFileWithBaseURL('Css-File', "<link rel='stylesheet' href='", "'>\r");

			// --------------------------------------------------------------------------------------------
			// Rendering of the JavaScript
			//
			// --------------------------------------------------------------------------------------------
			$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " : About to render javascript"));
			$this->GeneratedScript->insertString('JavaScript-OnLoad', "\telm.Gebi('JnsEngBody').style.visibility = 'visible';");

			$this->GeneratedScript->AddObjectEntry('TooltipConfig', "'default' : { 'State':1, 'X':320, 'Y':160 }");
			
			$JavaScriptContent = "<!-- JavaScript -->\r\r";
			$JavaScriptContent .= $this->GeneratedScript->renderScriptFileWithBaseURL('JavaScript-File', "<script type='text/javascript' src='", "'></script>\r");
			$JavaScriptContent .= $this->GeneratedScript->renderExternalRessourceScript('JavaScript-ExternalRessource', "<script type='text/javascript' src='", "'></script>\r");
			$JavaScriptContent .= "<script type='text/javascript'>\r";

			
			if ($this->GeneratedScript->getArrayCount('JavaScript-Data') > 0 ) {
				$JavaScriptContent .= "// ----------------------------------------\r//\r// Data segment\r//\r//\r"
					. $this->GeneratedScript->renderScriptCrudeMode('JavaScript-Data');
			}

			if ($this->GeneratedScript->getArrayCount('Flexible') > 0 ) {
				$JavaScriptContent .= "// ----------------------------------------\r//\r// Data (Flexible) \r//\r//\r"
					. $this->GeneratedScript->renderJavaScriptObjects();
			}
			
			if ($this->GeneratedScript->getArrayCount('JavaScript-Init') > 0 ) {
				$JavaScriptContent .= "// ----------------------------------------\r//\r// Init segment\r//\r//\r"
					. $this->GeneratedScript->renderScriptCrudeMode('JavaScript-Init');				
			}
			
			if ($this->GeneratedScript->getArrayCount('JavaScript-Command') > 0 ) {
				$JavaScriptContent .= "// ----------------------------------------\r//\r// Command segment\r//\r//\r"
					. $this->GeneratedScript->renderScriptCrudeMode('JavaScript-Command');				
			}
			
			if ($this->GeneratedScript->getArrayCount('JavaScript-OnResize') > 0 ) {
				$JavaScriptContent .= "// ----------------------------------------\r//\r// OnLoad segment\r//\r//\r"
					. "function WindowOnResize (){\r"
					. $this->GeneratedScript->renderScriptCrudeMode('JavaScript-OnResize')
					. "}\r";				
			}
			
			if ($this->GeneratedScript->getArrayCount('JavaScript-OnLoad') > 0 ) {
				$JavaScriptContent .= "function WindowOnLoad () {\r"
					. $this->GeneratedScript->renderScriptCrudeMode('JavaScript-OnLoad')
					. "}\r";
			}

			if ($this->GeneratedScript->getArrayCount('JavaScript-OnResize') > 0 ) {
				$JavaScriptContent .= "window.onresize = WindowOnResize;\r";
			}
			if ($this->GeneratedScript->getArrayCount('JavaScript-OnLoad') > 0 ) {
				$JavaScriptContent .= "window.onload = WindowOnLoad;\r";
			}
			$JavaScriptContent .= "</script>\r";

			$licence = "
				<!--
				Author : FMA - 2005 ~ " . date('Y', time()) . "
				Licence : Creative commons CC-by-nc-sa (http://www.creativecommons.org/)
				-->
				";

			$bts->LMObj->msgLog(array('level' => LOGLEVEL_DEBUG_LVL0, 'msg' => __METHOD__ . " : \$_SESSION :" . $bts->StringFormatObj->arrayToString($_SESSION)));

			// $bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT,		'msg' => __METHOD__ . " : Test logging with levels (Between parenthesis) `Citation` array( \$PhpVariable ) \$Php_Variable array([module_id]=`5387701299386917658`, [index]=`1`, [index]=`1`) ."));
			// $bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT,	'msg' => __METHOD__ . " : Test logging with levels (Between parenthesis) `Citation` array( \$PhpVariable ) \$Php_Variable array([module_id]=`5387701299386917658`, [index]=`1`, [index]=`1`) ."));
			// $bts->LMObj->msgLog(array('level' => LOGLEVEL_INFORMATION,	'msg' => __METHOD__ . " : Test logging with levels (Between parenthesis) `Citation` array( \$PhpVariable ) \$Php_Variable array([module_id]=`5387701299386917658`, [index]=`1`, [index]=`1`) ."));
			// $bts->LMObj->msgLog(array('level' => LOGLEVEL_WARNING,		'msg' => __METHOD__ . " : Test logging with levels (Between parenthesis) `Citation` array( \$PhpVariable ) \$Php_Variable array([module_id]=`5387701299386917658`, [index]=`1`, [index]=`1`) ."));
			// $bts->LMObj->msgLog(array('level' => LOGLEVEL_ERROR,			'msg' => __METHOD__ . " : Test logging with levels (Between parenthesis) `Citation` array( \$PhpVariable ) \$Php_Variable array([module_id]=`5387701299386917658`, [index]=`1`, [index]=`1`) ."));

			// --------------------------------------------------------------------------------------------
			$bts->SDDMObj->disconnect_sql();
			$bts->SMObj->syncSuperGlobalSession(); // One last time to make sure it's saved
			$bts->LMObj->msgLog(array('level' => LOGLEVEL_DEBUG_LVL0, 'msg' => __METHOD__ . " :\n \$_SESSION:" . $bts->StringFormatObj->print_r_debug($_SESSION) . "\n \$bts->SMObj->getSession():" . $bts->StringFormatObj->print_r_debug($bts->SMObj->getSession())));
			// return ($Content . $CssContent . $licence . "</body>\r</html>\r");
			return ($Content . $CssContent . $JavaScriptContent . $licence . "</body>\r</html>\r");
		} else {
			$this->WebSiteObj->setWebSiteEntry('banner_offline', 1);
			include('modules/initial/OfflineMessage/OfflineMessage.php');
		}
	}

	/**
	 * prepareAuthProcess
	 */
	private function prepareAuthProcess()
	{
		$bts = BaseToolSet::getInstance();
// 		$CurrentSetObj = CurrentSet::getInstance();

		$bts->mapSegmentLocation(__METHOD__, "prepareAuthProcess");

		// case matrix  
		//	0	Reset session (anonymous user)
		//	1	Check session, Authentification mode = session
		//	2	sw has been submitted (this is a first contact case)
		//	3	sw has been submitted, update session with new sw,  check session
		//	4x	If an auth form is submitted a session is active unless « big problem » – unused case.
		//	5	A user is trying to authenticate. Great !
		//	6x	We have a form and a URI and no session at the same time. Unused case
		//	7x	We have a form and a URI at the same time. Unused case
		//	8	We recieved a « disconnect » directive. → disconnect, reset session
		// ...
		//	15	We recieved a « disconnect » directive. → disconnect, reset session

		$firstContactScore = 0;
		if (session_status() === PHP_SESSION_ACTIVE) {
			$firstContactScore++;
		}
		if (strlen($bts->RequestDataObj->getRequestDataEntry('ws') ?? '') != 0) {
			$firstContactScore += 2;
		}
		if (
			strlen(
				$bts->RequestDataObj->getRequestDataEntry('formSubmitted') ?? ''
			) == 1 &&
			$bts->RequestDataObj->getRequestDataSubEntry('formGenericData', 'origin') == "ModuleAuthentification"
		) {
			$firstContactScore += 4;
		}
		if (strlen($bts->RequestDataObj->getRequestDataSubEntry('formGenericData', 'action') == 'disconnection') ?? '') {
			$firstContactScore += 8;
		}

		$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : \$firstContactScore='" . $firstContactScore . "'"));
		$this->authentificationMode = "session";
		$this->authentificationAction = USER_ACTION_SIGN_IN;

		switch ($firstContactScore) {
			case 0:
				$bts->SMObj->InitializeSession();
				$bts->SMObj->syncSuperGlobalSession();
				break;
			case 1:
				$bts->SMObj->CheckSession();
				break;
			case 2:
			case 3:
				$bts->SMObj->setSessionSubEntry($bts->RequestDataObj->getRequestDataEntry('ws'), 'ws', $bts->RequestDataObj->getRequestDataEntry('ws'));
				$bts->SMObj->CheckSession();
				break;
			case 4:
			case 5:
			case 6:
			case 7:
				$this->authentificationMode = "form";
				break;
			case 8:
			case 9:
			case 10:
			case 11:
			case 12:
			case 13:
			case 14:
			case 15:
				$this->authentificationMode = "form";
				$this->authentificationAction = USER_ACTION_DISCONNECT;
				break;
		}
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . $bts->SMObj->getInfoSessionState() . ", \$this->authentificationMode=" . $this->authentificationMode . "; \$this->authentificationAction=" . $this->authentificationAction));

		$bts->segmentEnding(__METHOD__);
		return (true);
	}

	/**
	 * Load the config file
	 */
	private function loadConfigFile()
	{
		$bts = BaseToolSet::getInstance();

		$bts->mapSegmentLocation(__METHOD__, "loadConfigFile");

		// A this point we have a ws in the CurrentSet so we don't use the URI parameter anymore.
		$bts->CMObj->LoadConfigFile();
		$bts->CMObj->setConfigurationEntry('execution_context', "render");
		$bts->LMObj->setDebugLogEcho(0);

		$bts->segmentEnding(__METHOD__);
		return (true);
	}

	/**
	 * Initializes the necessary sql connexion assets
	 */
	private function initializeSDDM()
	{
		$bts = BaseToolSet::getInstance();
		$CurrentSetObj = CurrentSet::getInstance();
		$ClassLoaderObj = ClassLoader::getInstance();

		$bts->mapSegmentLocation(__METHOD__, "initializeSDDM");

		$ClassLoaderObj->provisionClass('SqlTableList');
		$CurrentSetObj->setSqlTableListObj(SqlTableList::getInstance());
		$CurrentSetObj->SqlTableListObj->makeSqlTableList($bts->CMObj->getConfigurationEntry('dbprefix'), $bts->CMObj->getConfigurationEntry('tabprefix'));

		switch ($bts->CMObj->getConfigurationSubEntry('db', 'type')) {
			case "mysql":
				$CurrentSetObj->SqlTableListObj->makeSqlTableList($bts->CMObj->getConfigurationEntry('dbprefix'), $bts->CMObj->getConfigurationEntry('tabprefix'));
				break;
			case "pgsql":
				$CurrentSetObj->SqlTableListObj->makeSqlTableList('public', $bts->CMObj->getConfigurationEntry('tabprefix'));
				break;
		}

		// $this->SqlTableListObj = $CurrentSetObj->SqlTableListObj();

		// --------------------------------------------------------------------------------------------
		$ClassLoaderObj->provisionClass('SddmTools');
		$ClassLoaderObj->provisionClass('DalFacade');
		$bts->initSddmObj();

		if ($bts->SDDMObj->getReportEntry('cnxErr') == 1) {
			include('modules/initial/OfflineMessage/OfflineMessage.php');
			$ModuleOffLineMessageObj = new ModuleOffLineMessage();
			$ModuleOffLineMessageObj->render(array(
				"SQLFatalError" => 1,
				"bannerOffline" => 0
			));
			return (false);
		}

		$bts->segmentEnding(__METHOD__);
		return (true);
	}

	/**
	 * Initializes the wesite instance and load data
	 */
	private function initializeWebsite()
	{
		$bts = BaseToolSet::getInstance();
		$CurrentSetObj = CurrentSet::getInstance();
		$ClassLoaderObj = ClassLoader::getInstance();

		$bts->mapSegmentLocation(__METHOD__, "initializeWebsite");

		$ClassLoaderObj->provisionClass('WebSite');
		$CurrentSetObj->setWebSiteObj(new WebSite());
		$this->WebSiteObj = $CurrentSetObj->WebSiteObj;
		$this->WebSiteObj->getDataFromDBUsingShort();

		switch ($this->WebSiteObj->getWebSiteEntry('ws_state')) {
			case 0: // Offline
			case 3: // Maintenance
			case 99: // Verouillé
				$this->WebSiteObj->setWebSiteEntry('banner_offline', 1);
				include('modules/initial/OfflineMessage/OfflineMessage.php');
				$ModuleOffLineMessageObj = new ModuleOffLineMessage();
				$ModuleOffLineMessageObj->render(array(
					"SQLFatalError" => 1,
					"bannerOffline" => 0
				));
				return (false);
				break;
		}
		$bts->CMObj->setLangSupport(); // will set support=1 in the languagelist if website supports the language.

		$bts->segmentEnding(__METHOD__);
		return (true);
	}

	/**
	 * Authentification
	 */
	private function authentificationCheck()
	{
		$bts = BaseToolSet::getInstance();
		$CurrentSetObj = CurrentSet::getInstance();
		$ClassLoaderObj = ClassLoader::getInstance();

		$bts->mapSegmentLocation(__METHOD__, "authentificationCheck");

		$ClassLoaderObj->provisionClass('AuthenticateUser');
		$ClassLoaderObj->provisionClass('User');

		$CurrentSetObj->setUserObj(new User());
		$UserObj = $CurrentSetObj->UserObj;

		$currentWs = $CurrentSetObj->getDataEntry('ws'); // get the Webite
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " : \$WebSiteObj : " . $bts->StringFormatObj->arrayToString($CurrentSetObj->WebSiteObj->getWebSite())));

		// 		We have 2 variables used to drive the authentification process.
		switch ($this->authentificationMode) {
			case "form":
				$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : Authentification with form mode"));
				switch ($this->authentificationAction) {
					case USER_ACTION_DISCONNECT:
						$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : disconnect submitted"));
						$bts->SMObj->InitializeSession();
						$userName = ANONYMOUS_USER_NAME;
						break;
					case USER_ACTION_SIGN_IN:
						$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : Connection attempt"));
						$userName = $bts->RequestDataObj->getRequestDataSubEntry('authentificationForm', 'user_login');
						break;
				}
				$bts->SMObj->InitializeSession(); // If a login comes from a form. The session object must be reset!
				$UserObj->getDataFromDBUsingLogin($userName, $CurrentSetObj->WebSiteObj);
				$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : user_login=" . $UserObj->getUserEntry('user_login')));
				$bts->AUObj->checkUserCredential($UserObj, 'form');
				$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : Connection attempt end"));
				break;
			case "session":
				$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : Authentification with session mode. user_login='" . $bts->SMObj->getSessionEntry('user_login') . "'"));

				// Assuming a session is valid (whatever it's 'anonymous' or someone else).
				if (strlen($bts->SMObj->getSessionSubEntry($currentWs, 'user_login') ?? '') == 0) {
					$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : \$_SESSION strlen(user_login)=0 (let's go anonymous)"));
					$bts->SMObj->setSessionSubEntry($currentWs, 'user_login', 'anonymous');
				}
				$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . "***************************** currentWs : " . $bts->StringFormatObj->arrayToString($currentWs)));
				$UserObj->getDataFromDBUsingLogin($bts->SMObj->getSessionSubEntry($currentWs, 'user_login'), $CurrentSetObj->WebSiteObj);
				if ($UserObj->getUserEntry('error_login_not_found') != 1) {
					$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : session mode : " . $bts->StringFormatObj->arrayToString($bts->SMObj->getSession())));
					$bts->AUObj->checkUserCredential($UserObj, 'session');
				} else {
					// No form then no user found it's defintely an anonymous user
					$bts->SMObj->InitializeSession();
					$UserObj->resetUser();
					$UserObj->getDataFromDBUsingLogin('anonymous', $CurrentSetObj->WebSiteObj);
				}
				break;
		}
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_DEBUG_LVL0, 'msg' => __METHOD__ . " : \$SMObj->getSession() :" . $bts->StringFormatObj->arrayToString($bts->SMObj->getSession())));
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_DEBUG_LVL0, 'msg' => __METHOD__ . " : \$_SESSION :" . $bts->StringFormatObj->arrayToString($_SESSION)));
		if ($bts->AUObj->getDataEntry('error') === TRUE) {
			$UserObj->getDataFromDBUsingLogin('anonymous', $CurrentSetObj->WebSiteObj);
		}
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : checkUserCredential end"));

		$bts->segmentEnding(__METHOD__);
		return (true);
	}

	/**
	 * Manage what was received in the form
	 */
	private function formManagement()
	{
		$ClassLoaderObj = ClassLoader::getInstance();
		$ClassLoaderObj->provisionClass('FormManagement');
		$FormManagementObj = FormManagement::getInstance();
		$FormManagementObj->processForm();
	}

	/**
	 * Initialize Article
	 */
	private function initializeArticle()
	{
		$bts = BaseToolSet::getInstance();
		$CurrentSetObj = CurrentSet::getInstance();
		$ClassLoaderObj = ClassLoader::getInstance();
		$UserObj = $CurrentSetObj->UserObj;

		$bts->mapSegmentLocation(__METHOD__, "initializeArticle");

		$currentWs = $CurrentSetObj->getDataEntry('ws'); // get the Webite

		if (strlen($bts->SMObj->getSession3rdLvlEntry($currentWs, 'currentRoute', 'target') ?? '') == 0) {
			$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : There is no viable route in the session. Back to home."));
			$sqlQuery = "
				SELECT mnu.menu_id, mnu.menu_name, mnu.fk_arti_ref
				FROM " . $CurrentSetObj->SqlTableListObj->getSQLTableName('menu') . " mnu, " . $CurrentSetObj->SqlTableListObj->getSQLTableName('deadline') . " bcl
				WHERE mnu.fk_ws_id = '" . $CurrentSetObj->WebSiteObj->getWebSiteEntry('ws_id') . "'
				AND mnu.fk_lang_id = '" . $CurrentSetObj->getDataEntry('language_id') . "'
				AND mnu.fk_deadline_id = bcl.deadline_id
				AND bcl.deadline_state = '1'
				AND mnu.menu_type IN ('0','1')
				AND mnu.fk_perm_id " . $UserObj->getUserEntry('clause_in_perm') . "
				AND mnu.menu_state = '1'
				AND mnu.menu_initial_document = '1'
				ORDER BY mnu.menu_parent,mnu.menu_position
				;";
			$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " `" . $bts->StringFormatObj->formatToLog($sqlQuery) . "`."));
			$dbquery = $bts->SDDMObj->query($sqlQuery);
			while ($dbp = $bts->SDDMObj->fetch_array_sql($dbquery)) {
				$CurrentSetObj->setDataSubEntry('article', 'menu_id', $dbp['menu_id']);
				$CurrentSetObj->setDataSubEntry('article', 'arti_id', $dbp['arti_id']);
				$CurrentSetObj->setDataSubEntry('article', 'arti_ref', $dbp['arti_ref']);
			}
			$CurrentSetObj->setDataSubEntry('article', 'arti_page', 1);
		} else {
			// Is the user can read this article ?
			$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : A route exists in the session. The target is `" . $bts->SMObj->getSession3rdLvlEntry($currentWs, 'currentRoute', 'target') . "`."));

			// Special case for admin auth 
			if ($bts->SMObj->getSession3rdLvlEntry($currentWs, 'currentRoute', 'target') == "admin-authentification") {
				$sqlQuery = "
					SELECT * FROM " . $CurrentSetObj->SqlTableListObj->getSQLTableName('article') . " art
					WHERE art.arti_slug = '" . $bts->SMObj->getSession3rdLvlEntry($currentWs, 'currentRoute', 'target') . "'
					AND art.arti_page = '1';
					;";
				$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " `" . $bts->StringFormatObj->formatToLog($sqlQuery) . "`."));
				$dbquery = $bts->SDDMObj->query($sqlQuery);
			} else {
				// Normal case
				$sqlQuery = "
					SELECT * 
					FROM "
					. $CurrentSetObj->SqlTableListObj->getSQLTableName('menu') . " mnu, "
					. $CurrentSetObj->SqlTableListObj->getSQLTableName('article') . " art "
					. "WHERE mnu.fk_ws_id IN (" . $CurrentSetObj->WebSiteObj->getWebSiteEntry('ws_id') . ") "
					. "AND mnu.fk_lang_id = " . $CurrentSetObj->getDataEntry('language_id') . " "
					. "AND mnu.fk_perm_id " . $UserObj->getUserEntry('clause_in_perm') . "  "
					. "AND mnu.menu_state = 1 "
					. "AND mnu.fk_arti_ref = art.arti_ref "
					. "AND art.arti_slug = '" . $bts->SMObj->getSession3rdLvlEntry($currentWs, 'currentRoute', 'target') . "' "
					. "AND art.arti_page = " . $bts->SMObj->getSession3rdLvlEntry($currentWs, 'currentRoute', 'page') 
					. "; ";
				$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " `" . $bts->StringFormatObj->formatToLog($sqlQuery) . "`."));
				$dbquery = $bts->SDDMObj->query($sqlQuery);
			}
			if ($bts->SDDMObj->num_row_sql($dbquery) > 0) {
				$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : We got SQL rows for `" . $bts->SMObj->getSession3rdLvlEntry($currentWs, 'currentRoute', 'target') . "`."));
			} else {
				$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : No SQL rows for `" . $bts->SMObj->getSession3rdLvlEntry($currentWs, 'currentRoute', 'target'). "`. Setting up 'article not found' article."));
				// Aticle not found must exists ! We don't check if it exists.
				$sqlQuery = "SELECT * "
					. "FROM "
					. $CurrentSetObj->SqlTableListObj->getSQLTableName('menu') . " mnu, "
					. $CurrentSetObj->SqlTableListObj->getSQLTableName('article') . " art "
					. "WHERE mnu.fk_ws_id IN (" . $CurrentSetObj->WebSiteObj->getWebSiteEntry('ws_id') . ") "
					. "AND mnu.fk_lang_id = " . $CurrentSetObj->getDataEntry('language_id') . " "
					. "AND mnu.fk_perm_id " . $UserObj->getUserEntry('clause_in_perm') . " "
					. "AND mnu.menu_state = 1 "
					. "AND mnu.fk_arti_ref = art.arti_ref "
					. "AND art.arti_slug = '" . _ARTICLE_NOT_FOUND_SLUG_ . "' "
					. "AND art.arti_page = 1 "
					. ";";
				$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " `" . $bts->StringFormatObj->formatToLog($sqlQuery) . "`."));
				$dbquery = $bts->SDDMObj->query($sqlQuery);
				}
				
				while ($dbp = $bts->SDDMObj->fetch_array_sql($dbquery)) {
					$CurrentSetObj->setDataSubEntry('article', 'menu_id', $dbp['menu_id']);
					$CurrentSetObj->setDataSubEntry('article', 'arti_id', $dbp['arti_id']);
					$CurrentSetObj->setDataSubEntry('article', 'arti_ref', $dbp['arti_ref']);
					$CurrentSetObj->setDataSubEntry('article', 'arti_slug', $dbp['arti_slug']);
					$CurrentSetObj->setDataSubEntry('article', 'arti_page', $dbp['arti_page']);
				}


		}

		$ClassLoaderObj->provisionClass('Article');
		$CurrentSetObj->setArticleObj(new Article());
		$CurrentSetObj->ArticleObj->getDataFromDB($CurrentSetObj->getDataSubEntry('article', 'arti_id'));

		$bts->segmentEnding(__METHOD__);
		return (true);
	}

	/**
	 * Initializes Javascript
	 */
	private function initializeJavascript()
	{
		$bts = BaseToolSet::getInstance();
		$CurrentSetObj = CurrentSet::getInstance();
		$ClassLoaderObj = ClassLoader::getInstance();
		$WebSiteObj = $CurrentSetObj->WebSiteObj;

		$bts->mapSegmentLocation(__METHOD__, "initializeJavascript");

		$ClassLoaderObj->provisionClass('GeneratedScript');
		$CurrentSetObj->setGeneratedScriptObj(new GeneratedScript());
		$this->GeneratedScript = $CurrentSetObj->GeneratedScriptObj;
		$this->GeneratedScript->insertString('JavaScript-File', 'current/engine/javascript/lib_JnsEngCore.js');

		// $this->GeneratedScript->insertString('JavaScript-File', 'current/engine/javascript_lib_calculs_decoration.js');
		// We got the route definition in the $CurrentSet and the session.
		// Inserting the URL in the browser bar.
		$urlBar = $CurrentSetObj->ServerInfosObj->getServerInfosEntry('baseUrl') . $CurrentSetObj->getDataSubEntry('article', 'arti_slug') . "/" . $CurrentSetObj->getDataSubEntry('article', 'arti_page') . "/";
		$this->GeneratedScript->insertString('JavaScript-OnLoad', "	window.history.pushState( null , '" . $WebSiteObj->getWebSiteEntry('ws_title') . "', '" . $urlBar . "');");
		$this->GeneratedScript->insertString('JavaScript-OnLoad', "	document.title = '" . $WebSiteObj->getWebSiteEntry('ws_title') . " - " . $CurrentSetObj->getDataSubEntry('article', 'arti_slug') . "';");

		$this->GeneratedScript->insertString('JavaScript-OnResize', "\telm.UpdateWindowSize ('');");

		$bts->segmentEnding(__METHOD__);
		return (true);
	}

	/**
	 * initialize Theme
	 */
	private function initializeTheme()
	{
		$bts = BaseToolSet::getInstance();
		$CurrentSetObj = CurrentSet::getInstance();
		$ClassLoaderObj = ClassLoader::getInstance();

		$bts->mapSegmentLocation(__METHOD__, "initializeTheme");

		// Those are ENTITIES(DAO), they're not UTILITY classes.
		$ClassLoaderObj->provisionClass('Deco');
		$ClassLoaderObj->provisionClass('Deco10_Menu');
		$ClassLoaderObj->provisionClass('Deco20_Caligraph');
		$ClassLoaderObj->provisionClass('Deco30_1Div');
		$ClassLoaderObj->provisionClass('Deco40_Elegance');
		$ClassLoaderObj->provisionClass('Deco50_Exquisite');
		$ClassLoaderObj->provisionClass('ThemeDescriptor');

		$CurrentSetObj->setThemeDescriptorObj(new ThemeDescriptor());
		$ThemeDescriptorObj = $CurrentSetObj->ThemeDescriptorObj;

		$ThemeDescriptorObj->setCssPrefix('mt_');
		$ThemeDescriptorObj->getDataFromDBByPriority();

		$ClassLoaderObj->provisionClass('ThemeData');
		$CurrentSetObj->setThemeDataObj(new ThemeData());
		$this->ThemeDataObj = $CurrentSetObj->ThemeDataObj;
		$this->ThemeDataObj->setThemeData($ThemeDescriptorObj->getThemeDescriptor()); // Better to give an array than the object itself.
		$this->ThemeDataObj->setThemeDefinition($ThemeDescriptorObj->getThemeDefinition());

		$this->ThemeDataObj->setThemeName($ThemeDescriptorObj->getCssPrefix());
		$this->ThemeDataObj->setDecorationListFromDB();
		$this->ThemeDataObj->renderBlockData();

		$bts->segmentEnding(__METHOD__);
		return (true);
	}

	/**
	 * Initialize Layout
	 */
	private function initializeLayout()
	{
		$bts = BaseToolSet::getInstance();
		$CurrentSetObj = CurrentSet::getInstance();
		$ClassLoaderObj = ClassLoader::getInstance();

		$bts->mapSegmentLocation(__METHOD__, "initializeLayout");

		$ClassLoaderObj->provisionClass('ModuleList');
		$CurrentSetObj->setModuleListObj(new ModuleList());
		$ModuleLisObj = $CurrentSetObj->ModuleListObj;
		$ModuleLisObj->makeModuleList();

		$ClassLoaderObj->provisionClass('LayoutProcessor');
		$LayoutProcessorObj = LayoutProcessor::getInstance();
		$ClassLoaderObj->provisionClass('RenderModule');
		$RenderModuleObj = RenderModule::getInstance();

		$this->ContentFragments = $LayoutProcessorObj->render();

		$LayoutCommands = array(
			0 => array('regex' => "/{{\s*get_header\s*\(\s*\)\s*}}/", "command" => 'get_header'),
			1 => array('regex' => "/{{\s*render_module\s*\(\s*('|\"|`)\w*('|\"|`)\s*\)\s*}}/", "command" => 'render_module'),
		);

		// We know there's only one command per entry
		$match =array();
		$insertJavascriptDecorationMgmt = false;
		foreach ($this->ContentFragments as &$A) {
			foreach ($LayoutCommands as $B) {
				if ($A['type'] == "command" && preg_match($B['regex'], $A['data'], $match) === 1) {
					// We got the match so it's...
					switch ($B['command']) {
						case "get_header":
							break;
						case "render_module":
							// Module it is.
							if ($insertJavascriptDecorationMgmt == false) {
								$insertJavascriptDecorationMgmt = true;
							}
							$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : `" . $A['type'] . "`; for `" . $A['module_name'] . "` and data " . $A['data']));
							$A['content'] = $RenderModuleObj->render($A['module_name']);
							break;
					}
				}
			}
		}

		$bts->segmentEnding(__METHOD__);
		return (true);
	}

	/**
	 * 
	 */
	private function renderStylsheet()
	{
		$bts = BaseToolSet::getInstance();
		$ClassLoaderObj = ClassLoader::getInstance();
		$ClassLoaderObj->provisionClass('RenderStylesheet');

		$bts->mapSegmentLocation(__METHOD__, "renderStylsheet");

		$RenderStylesheetObj = RenderStylesheet::getInstance();
		$this->stylesheet = $RenderStylesheetObj->render('mt_', $this->ThemeDataObj);

		$bts->segmentEnding(__METHOD__);
		return (true);
	}

	/**
	 * Builds the main document
	 * @return string
	 */
	private function buildDocument()
	{
		$bts = BaseToolSet::getInstance();
		$CurrentSetObj = CurrentSet::getInstance();


		$bts->mapSegmentLocation(__METHOD__, 'buildDocument');

		$randomNumber = sprintf('%03d', random_int(1, 2));
		$Content = "<!DOCTYPE html>\r<html>";
		switch ($this->WebSiteObj->getWebSiteEntry('ws_stylesheet')) {
			case 1: // dynamic
				$Content .= "
				<head>\r
				<meta http-equiv='Content-Type' content='text/html; charset=utf-8'>\r
				<link rel='icon' type='image/png' href='" . $CurrentSetObj->ServerInfosObj->getServerInfosEntry('baseUrl') . "media/img/favicon/favicon_" . $randomNumber . ".png' sizes='32x32'>\r
				<title>" . $this->WebSiteObj->getWebSiteEntry('ws_title') . "</title>\r
			";
				$Content .= $this->stylesheet . "</head>\r";
				unset($this->stylesheet);
				break;
			case 0: // statique
				$Content .= "
					<head>\r
					<meta http-equiv='Content-Type' content='text/html; charset=utf-8'>\r
					<link rel='icon' type='image/png' href='" . $CurrentSetObj->ServerInfosObj->getServerInfosEntry('baseUrl') . "media/img/favicon/favicon_" . $randomNumber . ".png' sizes='32x32'>\r
					<link rel='stylesheet' href='" . $CurrentSetObj->ServerInfosObj->getServerInfosEntry('baseUrl') . "stylesheets/" . $this->ThemeDataObj->getDefinitionValue('stylesheet_1') . "'>
					</head>\r
					";
				break;
		}

		// Main body
		$Content .= "<body id='JnsEngBody' ";
		$Content .= "style='";

		if (strlen($this->ThemeDataObj->getDefinitionValue('bodyWidth') ?? '') > 0) {
			$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : Found bodyWidth = '" . $this->ThemeDataObj->getDefinitionValue('bodyWidth') . "'"));
			$Content .= "width:" . $this->ThemeDataObj->getDefinitionValue('bodyWidth') . "; ";
		}
		if (strlen($this->ThemeDataObj->getDefinitionValue('bodyHeight') ?? '') > 0) {
			$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : Found bodyHeight = '" . $this->ThemeDataObj->getDefinitionValue('bodyHeight') . "'"));
			$Content .= "height:" . $this->ThemeDataObj->getDefinitionValue('bodyHeight') . "; ";
		}
		if (strlen($this->ThemeDataObj->getDefinitionValue('min_width') ?? '') > 0) {
			$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : Found min_width = '" . $this->ThemeDataObj->getDefinitionValue('min_width') . "'"));
			$Content .= "min-width:" . $this->ThemeDataObj->getDefinitionValue('min_width') . "; ";
		}
		if (strlen($this->ThemeDataObj->getDefinitionValue('min_height') ?? '') > 0) {
			$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : Found min_height = '" . $this->ThemeDataObj->getDefinitionValue('min_height') . "'"));
			$Content .= "min-height:" . $this->ThemeDataObj->getDefinitionValue('min_height') . "; ";
		}
		if (strlen($this->ThemeDataObj->getDefinitionValue('max_width') ?? '') > 0) {
			$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : Found max_width = '" . $this->ThemeDataObj->getDefinitionValue('max_width') . "'"));
			$Content .= "max-width:" . $this->ThemeDataObj->getDefinitionValue('max_width') . "; ";
		}
		if (strlen($this->ThemeDataObj->getDefinitionValue('max_height') ?? '') > 0) {
			$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : Found max_height = '" . $this->ThemeDataObj->getDefinitionValue('max_height') . "'"));
			$Content .= "max-height:" . $this->ThemeDataObj->getDefinitionValue('max_height') . "; ";
		}

		if (strlen($this->ThemeDataObj->getDefinitionValue('bodyBg') ?? '') > 0) {
			$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : Found bodyBg = '" . $this->ThemeDataObj->getDefinitionValue('bodyBg') . "'"));
			$Content .= "background-image: url("
				. $CurrentSetObj->ServerInfosObj->getServerInfosEntry('baseUrl')
				. "media/theme/" . $this->ThemeDataObj->getDefinitionValue('directory') . '/' . $this->ThemeDataObj->getDefinitionValue('bodyBg') . "); ";
		}

		if (strlen($this->ThemeDataObj->getDefinitionValue('bodyBg_position') ?? '') > 0) {
			$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : Found bodyBg_position = '" . $this->ThemeDataObj->getDefinitionValue('bodyBg_position') . "'"));
			$Content .= "background-position:" . $this->ThemeDataObj->getDefinitionValue('bodyBg_position') . "; ";
		}
		if (strlen($this->ThemeDataObj->getDefinitionValue('bodyBg_repeat') ?? '') > 0) {
			$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : Found bodyBg_repeat = '" . $this->ThemeDataObj->getDefinitionValue('bodyBg_repeat') . "'"));
			$Content .= "background-repeat:" . $this->ThemeDataObj->getDefinitionValue('bodyBg_repeat') . "; ";
		}
		if (strlen($this->ThemeDataObj->getDefinitionValue('bodyBg_color') ?? '') > 0) {
			$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : Found bodyBg_color = '" . $this->ThemeDataObj->getDefinitionValue('bodyBg_color') . "'"));
			$Content .= "background-color:#" . $this->ThemeDataObj->getDefinitionValue('bodyBg_color') . "; ";
		}
		$Content .= "margin:0px;'\r";

		if (strlen($this->ThemeDataObj->getThemeBlockEntry('B01T', 'txt_col') ?? '') > 0) {
			$Content .= "text='" . $this->ThemeDataObj->getThemeBlockEntry('B01T', 'txt_col') .
				"' link='" . $this->ThemeDataObj->getThemeBlockEntry('B01T', 'txt_col') .
				"' vlink='" . $this->ThemeDataObj->getThemeBlockEntry('B01T', 'txt_col') .
				"' alink='" . $this->ThemeDataObj->getThemeBlockEntry('B01T', 'txt_col') . "' ";
		}
		$Content .= ">\r ";

		// Creating a DIV if required by the theme. This DIV is usually here to create a limited in size backgound image. The opposite of the HTML/body.
		// Processing 1 to 5
		// Div[x]Bg are DIVs that will live as background images atop body and atop each other from 1 to 5.
		$divBgFound = false;
		$divBgCount = 0;
		$bgData = array(
			"ImgUrl" => array(),
			"Repeat" => array(),
			"Position" => array(),
			"Attachement" => array(),
		);
		$bgActiveNumber = array();
		
		for ($divNbr = 1; $divNbr <= 5; $divNbr++) {
			if (strlen($this->ThemeDataObj->getDefinitionValue('div' . $divNbr . 'Bg_ImgUrl') ?? '') > 0) {
				$divBgFound = true;
				$bgActiveNumber[] = $divNbr;
				$divBgCount++;
				$bgData['ImgUrl'][$divNbr] = "url('"
					. $CurrentSetObj->ServerInfosObj->getServerInfosEntry('baseUrl')
					. 'media/theme/' . $this->ThemeDataObj->getDefinitionValue('directory') . "/" 
					. $this->ThemeDataObj->getDefinitionValue('div' . $divNbr . 'Bg_ImgUrl') . "'),";
			}
			
			if (strlen($this->ThemeDataObj->getDefinitionValue('div' . $divNbr . 'Bg_Repeat') ?? '') > 0) {
				$bgData['Repeat'][$divNbr] = $this->ThemeDataObj->getDefinitionValue('div' . $divNbr . 'Bg_Repeat') . ",";
			}
			
			if (strlen($this->ThemeDataObj->getDefinitionValue('div' . $divNbr . 'Bg_Position') ?? '') > 0) {
				$bgData['Position'][$divNbr] = $this->ThemeDataObj->getDefinitionValue('div' . $divNbr . 'Bg_Position') . ",";
			}
			
			if (strlen($this->ThemeDataObj->getDefinitionValue('div' . $divNbr . 'Bg_Attachement') ?? '') > 0) {
				$bgData['Attachement'][$divNbr] = $this->ThemeDataObj->getDefinitionValue('div' . $divNbr . 'Bg_Attachement') . ",";
			}
			
		}		
		
		if ($divBgFound == true) {
			$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " : " . $divBgCount . " set(s) of background data has been found."));
// 			$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " : " . $bts->StringFormatObj->arrayToString($bgData) ));
			
			$strImgUrl = "background-image: ";
			$strRepeat = "background-repeat: ";
			$strPosition = "background-position: ";
			$strAttachement = "background-attachement: ";
			
			for ($i = 0; $i < $divBgCount; $i++) {
				$idx = $bgActiveNumber[$i];
				$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " : Proceding with Dibbg N=" . $i . " at position " . $idx ));
				$strImgUrl .= $bgData['ImgUrl'][$idx]; 
				$strRepeat .= $bgData['Repeat'][$idx];
				$strPosition .= $bgData['Position'][$idx];
				$strAttachement .= $bgData['Attachement'][$idx];
			}
			
			$Content .= "<div id='divForBackGround' style=\"" 
				. substr($strImgUrl, 0, -1) . ";"
				. substr($strRepeat, 0, -1) . ";"
				. substr($strPosition, 0, -1) . ";"
				. substr($strAttachement, 0, -1) . ";"
				. "\">\r"
				;	
		}
		
		foreach ($this->ContentFragments as &$A) { $Content .= $A['content']; }
		if ($divBgFound == true) { $Content .= "</div>\r"; }
		
		$bts->segmentEnding(__METHOD__);
		return ($Content);
		
	}

	/**
	 * Builds the admin dashboard content
	 * @return string
	 */
	private function buildAdminDashboard()
	{
		$bts = BaseToolSet::getInstance();
		$CurrentSetObj = CurrentSet::getInstance();
		$ClassLoaderObj = ClassLoader::getInstance();

		$bts->mapSegmentLocation(__METHOD__, "buildAdminDashboard");

		$CurrentSetObj->setDataSubEntry('timeStat', 'end', $bts->TimeObj->getMicrotime()); // We get time for later use in the stats.

		$bts->LMObj->setStoreStatisticsStateOff();
		// --------------------------------------------------------------------------------------------
		$ClassLoaderObj->provisionClass('RenderAdmDashboard');
		$RenderAdmDashboardObj = RenderAdmDashboard::getInstance();

		$bts->segmentEnding(__METHOD__);
		return ($RenderAdmDashboardObj->render());
	}

	/**
	 * Builds the file selector content
	 * @return string
	 */
	private function buildFileSelector()
	{
		$bts = BaseToolSet::getInstance();
		$CurrentSetObj = CurrentSet::getInstance();
		$ClassLoaderObj = ClassLoader::getInstance();

		$bts->mapSegmentLocation(__METHOD__, "buildFileSelector");

		$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " : About to process file selector"));

		$Content = "";
		if ($CurrentSetObj->getDataEntry('fsIdx') > 0) {
			$ClassLoaderObj->provisionClass('FileSelector');
			$FileSelectorObj = FileSelector::getInstance();
			$infos['block'] = $this->ThemeDataObj->getThemeName() . "B01";
			$infos['blockG'] = $infos['block'] . "G";
			$infos['blockT'] = $infos['block'] . "T";
			$Content .= $FileSelectorObj->render($infos);

			$fs = $CurrentSetObj->getDataEntry('fs');
			$str = "var tableFileSelector = {\r";
			$i = 0;
			foreach ($fs as $A) {
				$str .= "\t'" . $i . "':{\r"
					. "\t\t'idx':'" . $i . "',\r"
					. "\t\t'width':'" . $A['width'] . "',\r"
					. "\t\t'height':'" . $A['height'] . "',\r"
					. "\t\t'formName':'" . $A['formName'] . "',\r"
					. "\t\t'formTargetId':'" . $A['formTargetId'] . "',\r"
					. "\t\t'selectionMode':'" . $A['selectionMode'] . "',\r"
					. "\t\t'lastPath':'" . $A['path'] . "',\r"
					. "\t\t'restrictTo':'" . $A['restrictTo'] . "',\r"
					. "\t\t'strRemove':'" . addslashes($A['strRemove'] ?? '') . "',\r"
					. "\t\t'strAdd':'" . $A['strAdd'] . "',\r"
					. "\t\t'displayType':'" . $A['displayType'] . "',\r"
					. "\t\t'securityToken':'" . $A['securityToken'] . "'\r"
					. "\t},\r";
				$i++;
			}
			$str = substr($str, 0, -2) . "\r};\r";
			$this->GeneratedScript->insertString('JavaScript-Data', $str);
		}

		$bts->segmentEnding(__METHOD__);
		return ($Content);
	}
}
