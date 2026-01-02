<?php

declare(strict_types=1);

error_reporting(-1);

const YII_ENABLE_ERROR_HANDLER = false;
const YII_DEBUG = true;

$_SERVER['SCRIPT_NAME'] = '/' . basename(__FILE__);
$_SERVER['SCRIPT_FILENAME'] = __FILE__;

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../vendor/yiisoft/yii2/Yii.php';

Yii::setAlias('@vendor', dirname(__DIR__) . '/vendor');
Yii::setAlias('@Layxis/FancyZoom', dirname(__DIR__) . '/src');
