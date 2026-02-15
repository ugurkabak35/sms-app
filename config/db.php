<?php

return [
    'class' => 'yii\db\Connection',
    'dsn' => 'mysql:host=mysql;dbname=sms',
    'username' => 'root',
    'password' => 'root',
    'charset' => 'utf8mb4',

    'attributes' => [
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET time_zone = '+10:00'"
    ],
];
