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


class SecurityToken extends Entity
{
	private $SecurityToken = array();
	
	//@formatter:off
	private $columns = array(
		"st_id"			=> 0,
		"st_creation"	=> 0,
		"st_lifespan"	=> 30*60, // in seconds
		"st_action"		=> "",
		"st_login"		=> "",
		"st_email"		=> "",
		"st_content"	=> "",
	);
	//@formatter:on

	public function __construct()
	{
		$this->SecurityToken = $this->getDefaultValues();
		$this->SecurityToken['st_creation'] = time();
	}

	/**
	 * Gets SecurityToken data from the database.<br>
	 * <br>
	 * It uses the current WebSiteObj to restrict the SecurityToken selection to the website ID only.
	 * 
	 * @param integer $id
	 * 
	 */
	public function getDataFromDB($id)
	{
		$bts = BaseToolSet::getInstance();
		$CurrentSetObj = CurrentSet::getInstance();
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : Start"));
		$res = true;

		$dbquery = $dbquery = $bts->SDDMObj->query("
			SELECT *
			FROM " . $CurrentSetObj->SqlTableListObj->getSQLTableName('security_token') . "
			WHERE st_id = '" . $id . "'
			;");
		if ($bts->SDDMObj->num_row_sql($dbquery) != 0) {
			$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : Loading data for security_token st_id=" . $id));
			while ($dbp = $bts->SDDMObj->fetch_array_sql($dbquery)) {
				foreach ($dbp as $A => $B) {
					if (isset($this->columns[$A])) {
						$this->SecurityToken[$A] = $B;
					}
				}
			}
		} else {
			$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : No rows returned for security_token st_id=" . $id));
			$res = false;
		}
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : End"));
		return $res;
	}


	/**
	 * Gets SecurityToken data from the database.<br>
	 * <br>
	 * It uses the current WebSiteObj to restrict the SecurityToken selection to the website ID only.
	 * 
	 * @param integer $content
	 * 
	 */
	public function getDataFromDBbyToken($content)
	{
		$bts = BaseToolSet::getInstance();
		$CurrentSetObj = CurrentSet::getInstance();
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : Start"));
		$res = true;

		$dbquery = $dbquery = $bts->SDDMObj->query("
			SELECT *
			FROM " . $CurrentSetObj->SqlTableListObj->getSQLTableName('security_token') . "
			WHERE st_content = '" . $content . "'
			;");
		if ($bts->SDDMObj->num_row_sql($dbquery) != 0) {
			$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : Loading data for security_token st_content=" . $content));
			while ($dbp = $bts->SDDMObj->fetch_array_sql($dbquery)) {
				foreach ($dbp as $A => $B) {
					if (isset($this->columns[$A])) {
						$this->SecurityToken[$A] = $B;
					}
				}
			}
		} else {
			$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : No rows returned for security_token st_content=" . $content));
			$res = false;
		}
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : End"));
		return $res;
	}

	/**
	 * Updates or inserts in DB the local data.
	 * mode are available: <br>
	 * <br>
	 * 0 = insert or update - Depending on the Id existing in DB or not, it'll be UPDATE or INSERT<br>
	 * 1 = insert only - Supposedly a new ID and not an existing one<br>
	 * 2 = update only - Supposedly an existing ID<br>
	 */
	public function sendToDB($mode = OBJECT_SENDTODB_MODE_DEFAULT)
	{
		$bts = BaseToolSet::getInstance();
		$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : Start"));
		$res = true;

		$genericActionArray = array(
			'columns'		=> $this->columns,
			'data'			=> $this->SecurityToken,
			'targetTable'	=> 'security_token',
			'targetColumn'	=> 'st_id',
			'entityId'		=> $this->SecurityToken['st_id'],
			'entityTitle'	=> 'security_token'
		);
		if ($this->existsInDB() === true && ($mode == OBJECT_SENDTODB_MODE_UPDATEONLY || $mode == OBJECT_SENDTODB_MODE_DEFAULT)) {
			$res = $this->genericUpdateDb($genericActionArray);
		} elseif ($this->existsInDB() === false && ($mode == OBJECT_SENDTODB_MODE_INSERTONLY || $mode == OBJECT_SENDTODB_MODE_DEFAULT)) {
			$res = $this->genericInsertInDb($genericActionArray);
		}

		$bts->LMObj->msgLog(array('level' => LOGLEVEL_STATEMENT, 'msg' => __METHOD__ . " : End"));
		return $res;
	}

	/**
	 * Verifies if the entity exists in DB.
	 */
	public function existsInDB()
	{
		return $this->entityExistsInDb('security_token', $this->SecurityToken['st_id']);
	}

	/**
	 * Checks weither the local data is consistant with the database.
	 * Meaning that every foreign key must be corresponding to an entry in the 'right table'.
	 */
	public function checkDataConsistency()
	{
		$res = true;
		if (strlen($this->SecurityToken['st_content'] ?? '') == 0) {
			$res = false;
		}
		return $res;
	}


	/**
	 * Returns the default values of this type (this is consistent witht de SQL model and it should stay that way)
	 * @return array()
	 */
	public function getDefaultValues()
	{
		$tab = $this->columns;
		return $tab;
	}


	/**
	 * Create the token
	 */
	public function createTokenContent()
	{
		$this->SecurityToken['st_content'] = bin2hex(random_bytes(512));
	}

	/**
	 * Create a security token at once.<br>
	 * <br>
	 * This means the context information CurrentSet (and the like) are used to create the token. Only a string is passed for personalizing the token.
	 * 
	 *  
	 * @param string $msg
	 * 
	 * @return Integer
	 */
	public function createFormToken($msg = 'n'){
		$bts = BaseToolSet::getInstance();
		$CurrentSetObj = CurrentSet::getInstance();
                                    		                                             
		$this->createTokenContent();
		$this->setSecurityTokenEntry('st_id', $bts->SDDMObj->createUniqueId());
		$this->setSecurityTokenEntry('st_action', 'postForm_' . $msg);
		$this->setSecurityTokenEntry('st_login', $CurrentSetObj->UserObj->getUserEntry('user_login'));
		$this->setSecurityTokenEntry('st_email', $CurrentSetObj->UserObj->getUserEntry('user_email'));
		$this->sendToDB();
		
		return $this->getSecurityTokenEntry('st_content');
	}

	/**
	 * Check expiration of the token 
	 */
	public function isTokenExpired() {
		return ($this->SecurityToken['st_creation'] < (time() - ($this->SecurityToken['st_lifespan'])));
	}

	/**
	 * Returns an array containing the list of states for this entity.
	 * Useful for menu select amongst other things.
	 * @return array()
	 */
	public function getMenuOptionArray() {}
	
	//@formatter:off
	public function getSecurityTokenEntry ($data) { return $this->SecurityToken[$data]; }
	public function getSecurityToken() { return $this->SecurityToken; }
	
	public function setSecurityTokenEntry ($entry, $data) { 
		if ( isset($this->SecurityToken[$entry])) { $this->SecurityToken[$entry] = $data; }	//DB Entity objects do NOT accept new columns!  
	}
	public function setSecurityToken($SecurityToken) { $this->SecurityToken = $SecurityToken; }
	//@formatter:off
}
?>