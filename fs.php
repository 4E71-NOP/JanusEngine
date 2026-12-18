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


class FileSelectorRender
{
	private static $Instance = null;
	private function __construct() {}

	/**
	 * Singleton : Will return the instance of this class.
	 *
	 * @return FileSelectorRender
	 */
	public static function getInstance()
	{
		if (self::$Instance == null) {
			self::$Instance = new FileSelectorRender();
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
		session_name("JanusEngineWebsiteSessionId");
		session_start();

		// --------------------------------------------------------------------------------------------
		error_reporting(E_ALL ^ E_NOTICE);
		ini_set('log_errors', "On");
		ini_set('error_log', "/var/log/apache2/error.log");
		ini_set('display_errors', 0);
		error_log("********** JanusEngine FileSelector Begin **********");


 		$application = 'FileSelector'; // Must be declared. Don't listen to IDE
		include("current/define.php");

		include("current/engine/utility/ClassLoader.php");
		$ClassLoaderObj = ClassLoader::getInstance();

		$ClassLoaderObj->provisionClass('BaseToolSet'); // First of them all as it is used by others.
		$bts = BaseToolSet::getInstance();

		$bts->LMObj->setDebugLogEcho(1);
		$bts->LMObj->setVectorInternal(false);
		$bts->LMObj->setVectorSystemLog(true);
		$bts->CMObj->InitBasicSettings();

		// --------------------------------------------------------------------------------------------
		$RequestDataObj = RequestData::getInstance();
		$Content = "";

		// --------------------------------------------------------------------------------------------
		//
		// CurrentSet
		//
		//
		$ClassLoaderObj->provisionClass('ServerInfos');
		$ClassLoaderObj->provisionClass('CurrentSet');
		$CurrentSetObj = CurrentSet::getInstance();
		$CurrentSetObj->setServerInfosObj(new ServerInfos());
		$CurrentSetObj->ServerInfosObj->getInfosFromServer();
		$CurrentSetObj->setDataEntry('fsIdx', 0); // Useful for FileSelector

		// --------------------------------------------------------------------------------------------
		//
		// Init
		//
		$this->initializeSession();
		$this->initializeConfig();
		$this->checkSession();
		$this->initializeSDDM();
		$bts->LMObj->setDebugLogEcho(0);
		
		// should be ok to proceed
		
		// --------------------------------------------------------------------------------------------
		//
		// Content
		//
		//

		// http://www.local-janus-engine.com/current/fs.php
		// ?idx=0
		// &mode=file
		// &formName=UserProfileForm
		// &formTargetId=UserProfileForm[user_avatar_image]
		// &displayType=fileList
		// &strAdd=../
		// &strRemove=
		// &path=websites-data/www.janus-engine.net/data/images/avatars/
		// &restrictTo=websites-data/www.janus-engine.net/data/images/avatars/
		// &token=1a2q3w1x2s3z1c2d3e

		$ClassLoaderObj->provisionClass('StringFormat');

		$entryPoint = $_SERVER['DOCUMENT_ROOT'];
		$pathToExplore = realpath($entryPoint . "/" . $RequestDataObj->getRequestDataEntry('path'));
		$restrictTo = realpath($entryPoint . "/" . $RequestDataObj->getRequestDataEntry('restrictTo'));

		$bts->LMObj->msgLog(array(
			'level' => LOGLEVEL_STATEMENT,
			'msg' => "fs.php brefore : entryPoint=`" . $entryPoint . "`, pathToExplore=`" . $pathToExplore . "`, restrictTo=`" . $restrictTo . "`."
		));
		if (strpos($pathToExplore, $restrictTo) === FALSE) {
			$pathToExplore = $restrictTo;
		}
		if (strpos($pathToExplore, $entryPoint) === FALSE) {
			$pathToExplore = $entryPoint;
		}
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => "fs.php   after : entryPoint=`" . $entryPoint . "`, pathToExplore=`" . $pathToExplore . "`, restrictTo=`" . $restrictTo . "`."));

		$TfsIdx = $RequestDataObj->getRequestDataEntry('idx');
		$selectionMode = $RequestDataObj->getRequestDataEntry('mode');
		$formName = $RequestDataObj->getRequestDataEntry('formName');
		$formTargetId = $RequestDataObj->getRequestDataEntry('formTargetId');
		$strRemove = $RequestDataObj->getRequestDataEntry('strRemove');
		$strAdd = $RequestDataObj->getRequestDataEntry('strAdd');
		$displayType = $RequestDataObj->getRequestDataEntry('displayType');
		$securityToken= $RequestDataObj->getRequestDataEntry('securityToken');
		
		$ClassLoaderObj->provisionClass('SecurityToken');
		$SecurityTokenObj = new SecurityToken();
		
		$Block = "mt_B01";
		
		if ($SecurityTokenObj->getDataFromDBbyToken($securityToken) == true) {
			if ($SecurityTokenObj->isTokenExpired() == false) {
				// Security check holds. We continue
				$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => "fs.php strAdd=`" . $strAdd . "`;strRemove=`" . $strRemove . "`; preg_replace=`" . $strAdd . preg_replace($strRemove, '', '../../dir/dir-rid/dir/file.php')));
		
				$pos = strrpos($pathToExplore, "/");
				$pathToExploreUp = substr($pathToExplore, 0, $pos);
				$fileList				= array();
				$fileList['0']			= array();
				$fileList['1']['.']		= array("name" => ".",	"target" => str_replace($entryPoint, "", $pathToExplore));
				$fileList['1']['..']	= array("name" => "..",	"target" => str_replace($entryPoint, "", $pathToExploreUp));
				// exit();
				$handle = opendir($pathToExplore);
				$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " exploring : " . $pathToExplore));
				while (false !== ($f = readdir($handle))) {
					if ($f != "." && $f != "..") {
						$currentFile = $pathToExplore . "/" . $f;
						if (is_dir($currentFile)) {
							$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " exploring : " . $currentFile . " is a directory."));
							$fileList['1'][$f]['name'] = $f;
							$fileList['1'][$f]['target'] = str_replace($entryPoint, "", $currentFile);
						} else {
							if (is_link($currentFile)) {
								$fileList['0'][$f]['name'] = $f;
								$linkTargetPath = $pathToExplore . "/" . readlink($currentFile);
								if (file_exists($linkTargetPath)) {
									$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " exploring : " . $currentFile . " is a valid link (" . $linkTargetPath . ")."));
									$fileList['0'][$f]['type'] = 1;
								} else {
									$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " exploring : " . $currentFile . " is a bad link.(" . $linkTargetPath . ")."));
									$fileList['0'][$f]['type'] = 2;
								}
								$fileList['0'][$f]['target'] = str_replace($entryPoint, "", readlink($currentFile));
							} else {
								$bts->LMObj->msgLog(array('level' => LOGLEVEL_BREAKPOINT, 'msg' => __METHOD__ . " exploring : " . $currentFile . " is a regular file."));
								$fileList['0'][$f]['name'] = $f;
								$fileList['0'][$f]['type'] = 0;
								$fileList['0'][$f]['target'] = str_replace($entryPoint, "", $currentFile);
							}
		
							$fStat = stat($currentFile);
							$fileList['0'][$f]['size'] = $fStat['size'];
							$fileList['0'][$f]['time'] = date("Y-m-d H:i:s", $fStat['mtime']);
						}
					}
				}
		
				sort($fileList['0']);
				sort($fileList['1']);
				reset($fileList);
		
		
				$i = 0;
		
				// --------------------------------------------------------------------------------------------
		
				// --------------------------------------------------------------------------------------------
				// 		unset ( $A );
		
				$cellWidth = 128;
				$cellHeight = 128;
				$cellContent = "";
				$ImagePerLine = 8;
		
				switch ($displayType) {
					case "imageMosaic":
						$baseURI = "http://" . $_SERVER['HTTP_HOST'] . "/";
						$Content .= "<table class='" . $Block . _CLASS_TABLE01_ . "' style='height:inherit; table-layout: auto; border-spacing: 1px; empty-cells: show; vertical-align: top;'>\r";
						$x = 1;
						foreach ($fileList['1'] as $A) {
							if ($x == 1) {
								$Content .= "<tr>\r";
							}
							$Content .= "<td  
								style='
								width:" . $cellWidth . "px; height:" . $cellHeight . "px; 
								max-width:" . $cellWidth . "px; max-height:" . $cellHeight . "px; 
								vertical-align:middle; text-align:center; 
								border-style:solid; border-width:1px; border-color:#00000080; 
								background-image: url(" . $baseURI . "media/img/universal/uni_directory.png); background-size: cover; background-repeat: no-repeat;
								' 
								onClick=\"fs.getDirectoryContent ( tableFileSelector[" . $TfsIdx . "], '" . $A['target'] . "', 1)\">
								[" . $A['name'] . "]
								</td>\r";
							$x++;
							if ($x > $ImagePerLine) {
								$Content .= "</tr>\r";
								$x = 1;
							}
						}
		
						unset($A);
						foreach ($fileList['0'] as $A) {
							if ($x == 1) {
								$Content .= "<tr>\r";
							}
							$target = (strlen($strRemove) > 0) ? $strAdd . preg_replace($strRemove, '', $A['target']) : $strAdd . $A['target'];
							$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " strAdd : '" . $strAdd . "', strRemove :'" . $strRemove . "'."));
							$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " target : '" . $target . "'."));
		
							if (preg_match('/(\.jpg|\.jpeg|\.png|\.gif)/', $A['target'])) {
								$Content .= "<td 
									style='
									border-style:solid; border-width:1px; border-color:#00000080;
									background-color:#00000040;
									width:" . $cellWidth . "px; height:" . $cellHeight . "px;
									vertical-align:middle; text-align:center; 
									' 
									onClick=\"elm.SetFormInputValue ( '" . $formName . "' , '" . $formTargetId . "', '" . $target . "' ); elm.SwitchDisplay('FileSelectorDarkFade'); elm.SwitchDisplay('FileSelectorFrame');\">
									<img style='max-width: " . $cellWidth . "px; max-height:" . $cellHeight . "px' src='" . $baseURI . $A['target'] . "'>
									</td>\r";
							} else {
								$Content .= "<td 
									style='
									border-style:solid; border-width:1px; border-color:#00000080;
									background-color:#00000040;
									width:" . $cellWidth . "px; height:" . $cellHeight . "px;
									vertical-align:middle; text-align:center;' 
									onClick=\"elm.SetFormInputValue ( '" . $formName . "' , '" . $formTargetId . "', '" . $target . "' );elm.SwitchDisplay('FileSelectorDarkFade'); elm.SwitchDisplay('FileSelectorFrame');\">
									" . $A['name'] . "
									</td>\r";
							}
							$x++;
							if ($x > $ImagePerLine) {
								$Content .= "</tr>\r";
								$x = 1;
							}
						}
						if ($x > 1 && $x < $ImagePerLine) {
							for ($i = $x; $i <= $ImagePerLine; $i++) {
								$Content .= "<td>&nbsp;</td>\r";
							}
							$Content .= "</tr>\r";
						}
		
						break;
		
						// --------------------------------------------------------------------------------------------
					case "fileList":
						$Content .= "<table class='" . $Block . _CLASS_TABLE01_ . "' style='height:inherit; table-layout: auto; border-spacing: 1px; empty-cells: show; vertical-align: top;' width='100%'>\r";
						$scoreMode = ($selectionMode == 'file') ? 0 : 4;
						$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => "fs.php selectionMode=`" . $selectionMode . "`;scoreMode=`" . $scoreMode . "`."));
		
						foreach ($fileList['1'] as $A) {
							$target = (strlen($strRemove) > 0) ? $strAdd . preg_replace($strRemove, '', $A['target']) : $strAdd . $A['target'];
							$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " RegEx : '" . $strRemove . "' transformed expression '" . $A['target'] . "'to : '" . $target . "'."));
							
							switch ($scoreMode) {
								case 0:
									$Content .= "<tr><td style='font-weight:bold;'onClick=\"fs.getDirectoryContent ( tableFileSelector[" . $TfsIdx . "], '" . $A['target'] . "', 1)\">[" . $A['name'] . "]</td><td>&nbsp;</td><td>&nbsp;</td></tr>\r";
									break;
								case 4:
									$Content .= "<tr><td width='65%' onClick=\"l.Log[1]('Target=" .$target . "'); elm.SetFormInputValue ( '" . $formName . "' , '" . $formTargetId . "', '" . $target . "' ); elm.SwitchDisplay('FileSelectorDarkFade'); elm.SwitchDisplay('FileSelectorFrame');\">[" . $A['name'] . "]</td><td width='10%'>" . $A['size'] . "</td><td>" . $A['time'] . "</td></tr>\r";
									break;
							}
							$i ^= 1;
						}
		
						foreach ($fileList['0'] as $A) {
							$target = (strlen($strRemove) > 0) ? $strAdd . preg_replace($strRemove, '', $A['target']) : $strAdd . $A['target'];
							$score = $scoreMode + $A['type'];
							switch ($score) {
									// File section
								case 0:
									$Content .= "<tr><td style='width:65%;' onClick=\"l.Log[1]('Target=" .$target . "'); elm.SetFormInputValue ( '" . $formName . "' , '" . $formTargetId . "', '" . $target . "' ); elm.SwitchDisplay('FileSelectorDarkFade'); elm.SwitchDisplay('FileSelectorFrame');\">" . $A['name'] . "</td><td style='width:10%;'>" . $A['size'] . "</td><td>" . $A['time'] . "</td></tr>\r";
									break;
								case 1:
									$Content .= "<tr><td class='" . $Block . _CLASS_TXT_OK_ . "' style='width:65%;'>" . $A['name'] . " -> (<i>" . $A['target'] . "</i>)</td><td style='width:10%;'>" . $A['size'] . "</td><td style='width:25%;'>" . $A['time'] . "</td></tr>\r";
									"<i>" . $A['name'] . "</i>(" . $A['target'] . ")<br>";
									break;
								case 2:
									$Content .= "<tr><td class='" . $Block . _CLASS_TXT_ERROR_ . "' style='width:65%;'>" . $A['name'] . " -> (<i>" . $A['target'] . "</i>)</td><td style='width:10%;'>" . $A['size'] . "</td><td style='width:25%;'>" . $A['time'] . "</td></tr>\r";
									break;
		
									// Directory section
								case 4:
									$Content .= "<tr><td style='width:65%;'>" . $cellContent . "</td><td style='width:10%;'>" . $A['size'] . "</td><td>" . $A['time'] . "</td></tr>\r";
									break;
								case 5:
									$Content .= "<tr><td class='" . $Block . _CLASS_TXT_OK_ . "' style='width:65%;'>" . $A['name'] . " -> (<i>" . $A['target'] . "</i>)</td><td style='width:10%;'>" . $A['size'] . "</td><td style='width:25%;'>" . $A['time'] . "</td></tr>\r";
									"<i>" . $A['name'] . "</i>(" . $A['target'] . ")<br>";
									break;
								case 6:
									$Content .= "<tr><td class='" . $Block . _CLASS_TXT_ERROR_ . "' style='width:65%;'>" . $A['name'] . " -> (<i>" . $A['target'] . "</i>)</td><td style='width:10%;'>" . $A['size'] . "</td><td style='width:25%;'>" . $A['time'] . "</td></tr>\r";
									break;
							}
							$i ^= 1;
						}
						break;
				}
					
				$Content .= "<tr><td style='height:100%; width:65%;'></td><td style='width:10%;'></td><td style='width:25%;'></td></tr>\r"
				. "</table>\r";
			} else {
				$bts->LMObj->msgLog(array('level' => LOGLEVEL_ERROR, 'msg' => "fs.php : Security token has expired."));
				$Content .= "<table class='" . $Block . _CLASS_TABLE01_ . "' style='table-layout: auto; border-spacing: 1px; empty-cells: show; vertical-align: top;'>\r"
				."<tr><td class='" . $Block . _CLASS_TXT_ERROR_ . " " . $Block . "_h5' style='font-weight:bold; width:'65%;'><div style='width:32px; height:32px; display:inline-block;' class='" . $Block . "_icon_nok'></div>Security token expired !</td><td style='width:10%;'></td><td style='width:25%;'></td></tr>\r"
					. "</table>\r";
					
			}
		} else {
			$bts->LMObj->msgLog(array('level' => LOGLEVEL_ERROR, 'msg' => "fs.php : Security token not found."));
			$Content .= "<table class='" . $Block . _CLASS_TABLE01_ . "' style='table-layout: auto; border-spacing: 1px; empty-cells: show; vertical-align: top;'>\r"
				."<tr><td class='" . $Block . _CLASS_TXT_ERROR_ . " " . $Block . "_h5' style='font-weight:bold; width:'65%;'><div style='width:32px; height:32px; display:inline-block;' class='" . $Block . "_icon_nok'></div>Token not found !</td><td style='width:10%;'></td><td style='width:25%;'></td></tr>\r"
				. "</table>\r";
		}

		return ($Content);
	}
	
	/**
	 * Check session / Authentification
	 */	
	private function checkSession (){
		$bts = BaseToolSet::getInstance();
		// Is user_login is defined and different from 'anonymous' we consider the user is authenticated
		if (strlen($bts->SMObj->getSessionEntry('user_login') ?? '') == 0 && $bts->SMObj->getSessionEntry('user_login') != "anonymous") {
			$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => "fs.php : \$_SESSION strlen(user_login)=0"));
			$bts->SMObj->ResetSession();
		}
	}
	
	/**
	 * Initialize configuration.<br>
	 * <br>
	 * Load the configuration file using $_SERVER['HTTP_HOST'].<br>
	 * 
	 */
	private function initializeConfig() {
		$bts = BaseToolSet::getInstance();
		$CurrentSetObj = CurrentSet::getInstance();
		
		$CurrentSetObj->setDataEntry('ws', $_SERVER['HTTP_HOST']);
		$bts->CMObj->LoadConfigFile();
		$bts->CMObj->setExecutionContext("render");

		if (strlen($bts->CMObj->getConfigurationEntry('ws_short') ?? '') > 0) {
			$CurrentSetObj->setDataEntry('ws', $bts->CMObj->getConfigurationEntry('ws_short'));
		}
		
	}
	
	/**
	 * Initialize session
	 */
	private function initializeSession() {
		$bts = BaseToolSet::getInstance();
		$CurrentSetObj = CurrentSet::getInstance();
		$ClassLoaderObj = ClassLoader::getInstance();
		
		$ClassLoaderObj->provisionClass('SessionManagement');
		$CurrentSetObj->setDataEntry('sessionName', 'JanusEngineWebsiteSessionId');
		$ClassLoaderObj->provisionClass('ConfigurationManagement');
		$bts->CMObj->InitBasicSettings();
		
		$bts->initSmObj();
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . $bts->SMObj->getInfoSessionState()));
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_DEBUG_LVL0, 'msg' => __METHOD__ . " : \$_SESSION :" . $bts->StringFormatObj->arrayToString($_SESSION) . " *** \$bts->SMObj->getSession() = " . $bts->StringFormatObj->arrayToString($bts->SMObj->getSession()) . " *** EOL"));
		
		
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
	
	
}
// --------------------------------------------------------------------------------------------
$fs = FileSelectorRender::getInstance();
echo ($fs->render());

if (session_write_close() === false) {
	$bts = BaseToolSet::getInstance();
	$bts->LMObj->msgLog(array('level' => LOGLEVEL_WARNING, 'msg' => $bts->SMObj->getInfoSessionState()));
	$bts->LMObj->msgLog(array('level' => LOGLEVEL_WARNING, 'msg' => "session_write_close() returned false. Something went wrong."));
}
