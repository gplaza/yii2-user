<?php
declare(strict_types=1);

$projectRoot = dirname(__DIR__, 6) . DIRECTORY_SEPARATOR; // monolith.loc/
defined('YII_APP_BASE_PATH') or define('YII_APP_BASE_PATH', $projectRoot);

defined('YII_DEBUG') or define('YII_DEBUG', true);
defined('YII_ENV') or define('YII_ENV', 'test');

require_once YII_APP_BASE_PATH . 'vendor/autoload.php';
require_once YII_APP_BASE_PATH . 'vendor/yiisoft/yii2/Yii.php';

return [
    'id' => 'yii2-user-app',
    'basePath' => __DIR__ . '/..', // _app directory
    'vendorPath' => YII_APP_BASE_PATH . 'vendor',
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
        '@AlexeiKaDev/Yii2User' => YII_APP_BASE_PATH . 'packages/alexeikadev/yii2-user',
    ],
    'components' => [
        'db' => require __DIR__ . '/db.php',
        'mailer' => [
            'class' => \yii\swiftmailer\Mailer::class,
            'viewPath' => '@AlexeiKaDev/Yii2User/mail',
            'useFileTransport' => true, // Do not send real emails in tests
        ],
        'i18n' => [
            'translations' => [
                'user*' => [
                    'class' => 'yii\i18n\PhpMessageSource',
                    'basePath' => '@AlexeiKaDev/Yii2User/messages',
                ],
            ],
        ],
    ],
]; 
