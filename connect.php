<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}



/*Spajanje na Azure serverbazu*/

$hostName = getenv('DB_HOST');
$dbUser = getenv('DB_USER');
$dbPassword = getenv('DB_PASSWORD');
$dbName = getenv('DB_NAME');

$connected = mysqli_init();
mysqli_ssl_set($connected,NULL,NULL, "bazaExport/DigiCertGlobalRootCA.pem", NULL, NULL);
mysqli_real_connect($connected, $hostName, $dbUser, $dbPassword, $dbName, 3306, MYSQLI_CLIENT_SSL);


/*podatci potrebni za spajanje na bazu*/
/*
$hostName = "localhost";
$dbUser = "root";
$dbPassword = "xxxxx";
$dbName = "urbanedenbaza";

$connected = mysqli_connect($hostName, $dbUser, $dbPassword, $dbName, 3306);
*/
/*spajanje na bazu*/


/*spajanje nije uspjelo*/
if(!$connected){
    die("Nije uspjelo spajanje");
}
