<?php

$PARAM_HOTE = getenv('SESAME_DB_HOST') ?: '127.0.0.1';
$PARAM_port = getenv('SESAME_DB_PORT') ?: '3306';
$PARAM_BDD = getenv('SESAME_DB_NAME') ?: 'mrbs_19';
$PARAM_USER = (string) getenv('SESAME_DB_USER');
$PARAM_PWD = (string) getenv('SESAME_DB_PASSWORD');
$FUSEAU_RESERVATIONS = getenv('SESAME_FUSEAU_RESERVATIONS') ?: 'Europe/Paris';
