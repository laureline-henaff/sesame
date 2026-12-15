<?php

$cnx = new PDO(
    'mysql:host='.$PARAM_HOTE.';port='.$PARAM_port.';dbname='.$PARAM_BDD.';charset=utf8mb4',
    $PARAM_USER,
    $PARAM_PWD,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);
