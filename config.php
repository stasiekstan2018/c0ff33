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

function db_create_step($query, $comment){
    $conn=db_connect();
    $result = mysqli_query($conn, $query);
    if(!$result){
        echo "error in the query: ".$query;
        echo "error: ".mysqli_error($conn);
        mysqli_close($conn);
        return false;
    }
    echo "<br>".$comment." ok";
    mysqli_close($conn);
}

function db_create($query, $comment){
    $i=1;
    while(isset($query[$i])){
        db_create_step($query[$i], $comment[$i]);
        $i+=1;
    }
}

?>