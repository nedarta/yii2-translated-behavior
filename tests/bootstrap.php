<?php

defined('YII_DEBUG') or define('YII_DEBUG', true);
defined('YII_ENV') or define('YII_ENV', 'test');

require(__DIR__ . '/../vendor/autoload.php');
require(__DIR__ . '/../vendor/yiisoft/yii2/Yii.php');

Yii::setAlias('@tests', __DIR__);

$db = [
    'class' => \yii\db\Connection::class,
    'dsn' => getenv('TRANSLATED_BEHAVIOR_DSN') ?: 'sqlite::memory:',
];

$dbUser = getenv('TRANSLATED_BEHAVIOR_DB_USER');
if ($dbUser !== false) {
    $db['username'] = $dbUser;
}

$dbPassword = getenv('TRANSLATED_BEHAVIOR_DB_PASSWORD');
if ($dbPassword !== false) {
    $db['password'] = $dbPassword;
}

new \yii\console\Application([
    'id' => 'unit',
    'basePath' => __DIR__,
    'components' => [
        'db' => $db,
    ]
]);
