<?php
declare(strict_types=1);

$useSqlite = getenv('YII2_USER_TEST_DB') !== 'mysql';

$db = [
    'class' => 'yii\db\Connection',
    'dsn' => $useSqlite
        ? 'sqlite::memory:'
        : 'mysql:host=localhost;dbname=dektrium_test',
    'username' => $useSqlite ? null : 'root',
    'password' => $useSqlite ? null : '',
    'charset' => 'utf8',
    'on afterOpen' => static function ($event) use ($useSqlite): void {
        if (!$useSqlite) {
            return;
        }

        $db = $event->sender;
        $db->createCommand('
            CREATE TABLE IF NOT EXISTS token (
                user_id INTEGER NOT NULL,
                code VARCHAR(255) NOT NULL,
                created_at INTEGER NOT NULL,
                type INTEGER NOT NULL,
                PRIMARY KEY (user_id, code, type)
            )
        ')->execute();
    },
];

if (file_exists(__DIR__ . '/db.local.php')) {
    $db = array_merge($db, require(__DIR__ . '/db.local.php'));
}

return $db;
