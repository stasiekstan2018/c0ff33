<?php

session_start();

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'c0ff33');

function db_connect(){
    $connection = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    if(!$connection){
        die(mysqli_connect_error());
    }
    return $connection;
}

function db_not_connect(){
    $connection = mysqli_connect(DB_HOST, DB_USER, DB_PASS);

    if(!$connection){
        die(mysqli_connect_error());
    }
    return $connection;
}



?>