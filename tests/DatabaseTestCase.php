<?php

namespace tests;

use Yii;
use PHPUnit\Framework\TestCase;

abstract class DatabaseTestCase extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->clearDatabase();
        $this->loadDataSet($this->getDataSet());
    }

    protected function clearDatabase()
    {
        $db = Yii::$app->getDb();
        $this->setForeignKeyChecks(false);
        $tables = ['post', 'post_lang', 'status', 'status_lang', 'lang'];
        foreach ($tables as $table) {
            $db->createCommand()->delete($table)->execute();
        }
        $this->setForeignKeyChecks(true);
    }

    /**
     * Disables/enables foreign key checks on the database engines the tests support.
     */
    protected function setForeignKeyChecks(bool $enabled): void
    {
        $db = Yii::$app->getDb();

        if ($db->driverName === 'mysql') {
            $db->createCommand('SET FOREIGN_KEY_CHECKS = ' . ($enabled ? '1' : '0'))->execute();
        } elseif ($db->driverName === 'sqlite') {
            $db->createCommand('PRAGMA foreign_keys = ' . ($enabled ? 'ON' : 'OFF'))->execute();
        }
    }

    public function getDataSet()
    {
        return __DIR__ . '/data/test.xml';
    }

    public static function setUpBeforeClass(): void
    {
        try {
            $db = Yii::$app->getDb();
            $db->open();
            $schema = __DIR__ . '/migrations/' . ($db->driverName === 'mysql' ? 'mysql.sql' : 'sqlite.sql');
            $lines = explode(';', file_get_contents($schema));

            foreach ($lines as $line) {
                if (trim($line) !== '') {
                    $db->pdo->exec($line);
                }
            }
        } catch (\Exception $e) {
            Yii::$app->clear('db');
            throw $e;
        }
    }

    protected function loadDataSet($file)
    {
        $db = Yii::$app->getDb();
        $xml = simplexml_load_file($file);

        $this->setForeignKeyChecks(false);

        foreach ($xml as $tableName => $row) {
            $attributes = [];
            foreach ($row->attributes() as $name => $value) {
                $attributes[$name] = (string)$value;
            }
            $db->createCommand()->insert($tableName, $attributes)->execute();
        }

        $this->setForeignKeyChecks(true);
    }

    protected function assertDataSetsEqual($expectedFile, $actualData)
    {
        $expectedXml = simplexml_load_file($expectedFile);
        $expected = [];
        foreach ($expectedXml as $tableName => $row) {
            $attributes = [];
            foreach ($row->attributes() as $name => $value) {
                $attributes[$name] = (string)$value;
            }
            $expected[$tableName][] = $attributes;
        }

        foreach ($expected as $tableName => $rows) {
            if (!isset($actualData[$tableName])) {
                continue;
            }
            
            if (!empty($rows)) {
                $keys = array_keys($rows[0]);
                foreach ($actualData[$tableName] as &$actualRow) {
                    $actualRow = array_intersect_key($actualRow, array_flip($keys));
                }
            }
            
            $this->assertEquals($rows, $actualData[$tableName], "Table $tableName does not match expected data.");
        }
    }

    protected function getTableData($tables)
    {
        $db = Yii::$app->getDb();
        $data = [];
        foreach ((array)$tables as $table) {
            $data[$table] = $db->createCommand("SELECT * FROM [[$table]]")->queryAll();
        }
        return $data;
    }
}
