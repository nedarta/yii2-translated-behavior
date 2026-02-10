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
        $db->createCommand('PRAGMA foreign_keys = OFF')->execute();
        $tables = ['post', 'post_lang', 'status', 'status_lang', 'lang'];
        foreach ($tables as $table) {
            $db->createCommand()->delete($table)->execute();
        }
        $db->createCommand('PRAGMA foreign_keys = ON')->execute();
    }

    public function getDataSet()
    {
        return __DIR__ . '/data/test.xml';
    }

    public static function setUpBeforeClass(): void
    {
        try {
            Yii::$app->getDb()->open();
            $lines = explode(';', file_get_contents(__DIR__ . '/migrations/sqlite.sql'));

            foreach ($lines as $line) {
                if (trim($line) !== '') {
                    Yii::$app->getDb()->pdo->exec($line);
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
        
        $db->createCommand('PRAGMA foreign_keys = OFF')->execute();

        foreach ($xml as $tableName => $row) {
            $attributes = [];
            foreach ($row->attributes() as $name => $value) {
                $attributes[$name] = (string)$value;
            }
            $db->createCommand()->insert($tableName, $attributes)->execute();
        }

        $db->createCommand('PRAGMA foreign_keys = ON')->execute();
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
