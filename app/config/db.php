<?php

return [
    //'class' => 'yii\db\Connection',
    //'dsn' => 'mysql:host=yii-mysql;dbname='.getenv('DB_NAME'),
    //'username' => getenv('DB_NAME'),
    //'password' =>  getenv('DB_PASS'),
    //'charset' => 'utf8',
    
    'class' => 'yii\db\Connection',
    'dsn' => 'mysql:host=yii-mysql;dbname='.getenv('DB_NAME'),
    'username' => getenv('DB_USER'),
    'password' =>  getenv('DB_PASS'),
    'charset' => 'utf8',

    // Schema cache options (for production environment)
    //'enableSchemaCache' => true,
    //'schemaCacheDuration' => 60,
    //'schemaCache' => 'cache',
];
