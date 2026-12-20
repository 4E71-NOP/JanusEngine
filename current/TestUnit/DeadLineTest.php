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

require_once '../engine/entity/dao/DeadLine.php';

/**
 * DeadLine test case.
 */
// class DeadLineTest extends PHPUnit_Framework_TestCase {
class DeadLineTest {

	/**
	 *
	 * @var DeadLine 
	 */
	private $deadLine;

	/**
	 * Prepares the environment before running a test.
	 */
	protected function setUp() {
		parent::setUp ();
		$this->deadLine = new DeadLine(/* parameters */);
	}

	/**
	 * Cleans up the environment after running a test.
	 */
	protected function tearDown() {
		$this->deadLine = null;
		parent::tearDown ();
	}

	/**
	 * Constructs the test case.
	 */
	public function __construct() {
	}

	/**
	 * Tests DeadLine->__construct()
	 */
	public function test__construct() {
		$this->markTestIncomplete ( "__construct test not implemented" );

		$this->deadLine->__construct(/* parameters */);
	}

	/**
	 * Tests DeadLine->getDataFromDB()
	 */
	public function testGetDataFromDB() {
		$this->markTestIncomplete ( "getDataFromDB test not implemented" );

		$this->deadLine->getDataFromDB(/* parameters */);
	}

	/**
	 * Tests DeadLine->sendToDB()
	 */
	public function testSendToDB() {
		$this->markTestIncomplete ( "sendToDB test not implemented" );

		$this->deadLine->sendToDB(/* parameters */);
	}

	/**
	 * Tests DeadLine->existsInDB()
	 */
	public function testExistsInDB() {
		$this->markTestIncomplete ( "existsInDB test not implemented" );

		$this->deadLine->existsInDB(/* parameters */);
	}

	/**
	 * Tests DeadLine->checkDataConsistency()
	 */
	public function testCheckDataConsistency() {
		$this->markTestIncomplete ( "checkDataConsistency test not implemented" );

		$this->deadLine->checkDataConsistency(/* parameters */);
	}

	/**
	 * Tests DeadLine->getDefaultValues()
	 */
	public function testGetDefaultValues() {
		$this->markTestIncomplete ( "getDefaultValues test not implemented" );

		$this->deadLine->getDefaultValues(/* parameters */);
	}

	/**
	 * Tests DeadLine->getStatesArray()
	 */
	public function testGetStatesArray() {
		$this->markTestIncomplete ( "getStatesArray test not implemented" );

		$this->deadLine->getStatesArray(/* parameters */);
	}

	/**
	 * Tests DeadLine->getDeadLineEntry()
	 */
	public function testGetDeadLineEntry() {
		$this->markTestIncomplete ( "getDeadLineEntry test not implemented" );

		$this->deadLine->getDeadLineEntry(/* parameters */);
	}

	/**
	 * Tests DeadLine->getDeadLine()
	 */
	public function testGetDeadLine() {
		$this->markTestIncomplete ( "getDeadLine test not implemented" );

		$this->deadLine->getDeadLine(/* parameters */);
	}

	/**
	 * Tests DeadLine->setDeadLineEntry()
	 */
	public function testSetDeadLineEntry() {
		$this->markTestIncomplete ( "setDeadLineEntry test not implemented" );

		$this->deadLine->setDeadLineEntry(/* parameters */);
	}

	/**
	 * Tests DeadLine->setDeadLine()
	 */
	public function testSetDeadLine() {
		$this->markTestIncomplete ( "setDeadLine test not implemented" );

		$this->deadLine->setDeadLine(/* parameters */);
	}
}

