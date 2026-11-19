<?php
require_once('./config.php');

function get_header(){
    if(!isset($_SESSION)){
        session_start();
    }
    if(isset($_SESSION['name'])){
        $title=$_SESSION['name'];
    }
    else{
        $_SESSION['error']=200;
        $title="C0FF33";
    }
    echo '
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>'.$title.'</title>
            <link rel="stylesheet" href="./style.css">
        </head>
        <body>
        ';
        if(!logged_in_check()){
            $WhatToDo='Login';
        }
        else{
            $WhatToDo="Logout";
        }
        echo '
            <form action="" method="POST">
                <input type="submit" class="Right FontSize-2-5 Bold Padding-1 Margin-4 LightBg DarkCol" name="'.$WhatToDo.'" value="'.$WhatToDo.'">
            </form>
        ';
        if(isset($_POST['Login'])){
            przekieruj("login.php");
        }
        elseif(isset($_POST['Logout'])){
            logout();
        }
    echo '
            <h1 class="Margin-4 FontSize-4">
                <a href="./index.php">C0FF33</a>
            </h1>
            <main class="Margin-4 Padding-2">
        ';
        if($_SESSION['error']==404){
            echo '
            <section class="Flex JustSpaceBetween AlignCenter Padding-2 Margin-1 DarkBg">
                <p class="FontSize-2 Margin-1">Hello there, you\'ve got issues &#128517;</p>
            </section>
            ';
        }
}

function kafelek($id, $name, $type){
    echo '
        <section class="Flex JustSpaceBetween AlignCenter Padding-2 Margin-1 DarkBg">
            <a href="http://127.0.0.1/c0ff33/place.php?id='.$id.'">
                <div class="Flex AlignCenter">
                    <p class="FontSize-2 Margin-1">'.$name.'</p>
                </div>
            </a>
        </section>
        ';
}

function type_select(){
    $conn = db_connect(); // from ./config.php

    if (!$conn) {
        // error handling shit
        die("Connection failed: " . mysqli_connect_error());
    }
    echo '
            <section class="PaddingSide-6 Margin-1 VeryDarkBg">
                <form action="" method="GET" class="Flex JustSpaceBetween Padding-2">';
        $query="SELECT DISTINCT place_type.type_name FROM place_type;";
        $result = mysqli_query($conn, $query);
        while ($row = mysqli_fetch_assoc($result)){
            echo '<input type="submit" class=" Padding-2  Width-10vw FontSize-1" value="'.$row['type_name'].'" name="type">';
        }
    echo        '</form>
            </section>
        ';
}

function get_stuff($type_changer=null){
    $_SESSION['error']=200;
    $conn = db_connect(); // from ./config.php

    if (!$conn) {
        // error handling shit
        die("Connection failed: " . mysqli_connect_error());
    }

    type_select();
    if($type_changer!=null){
        // query for the SQL request
        $query="SELECT * FROM places JOIN users ON places.user_id=users.user_id JOIN place_type on places.type=place_type.type_id WHERE place_type.type_name LIKE '".$type_changer."';";
    }
    else{
        $query="SELECT * FROM places JOIN users ON places.user_id=users.user_id JOIN place_type on places.type=place_type.type_id;";
    }
    $result = mysqli_query($conn, $query);
    while ($row = mysqli_fetch_assoc($result)){
        kafelek($row['place_id'],$row['name'],$row['type']);
    }

    mysqli_close($conn);
}

function get_data($id){
    $_SESSION['error']=200;

    $conn = db_connect(); // from ./config.php

    if (!$conn) {
        // error handling shit
        die("Connection failed: " . mysqli_connect_error());
    }
    $query="SELECT places.place_id FROM places;";
    $result = mysqli_query($conn, $query);
    $id_test=0;
    while($id_list = mysqli_fetch_assoc($result)){
        if($id==$id_list['place_id']){
            $id_test=1;
        }
    }
    if($id_test){
        // query for the SQL request
        $query="SELECT * FROM places JOIN users ON places.user_id=users.user_id JOIN place_type ON places.type=place_type.type_id WHERE places.place_id=".$id.";";
        $result = mysqli_query($conn, $query);
        $row = mysqli_fetch_assoc($result);
    
            $_SESSION['id']                 = $row['place_id'];
            $_SESSION['name']               = $row['name'];
            $_SESSION['type']               = $row['type'];
            $_SESSION['type_name']          = $row['type_name'];
            $_SESSION['city']               = $row['city'];
            $_SESSION['street']             = $row['street'];
            $_SESSION['street_number']      = $row['street_number'];
            $_SESSION['note']               = $row['note'];
            $_SESSION['user_id']            = $row['user_id'];
            $_SESSION["username"]               = $row['username'];
    }
    else{
        $_SESSION['error']=404;
    }
    
    mysqli_close($conn);
}

function get_reviews(){
    $conn = db_connect(); // from ./config.php

    if (!$conn) {
        // error handling shit
        die("Connection failed: " . mysqli_connect_error());
    }
    $query="SELECT * FROM reviews JOIN users ON users.user_id=reviews.review_user_id WHERE reviews.review_place_id=".$_SESSION['id'].";";
    $result = mysqli_query($conn, $query);
    while ($row = mysqli_fetch_assoc($result)){
        echo '
        <tr>
            <th>
                '.$row["username"].'
            </th>
            <th>
                '.$row["review_value"].'
            </th>
        </tr>
        ';
    }
}

function place_shower(){
    $conn = db_connect(); // from ./config.php

    if (!$conn) {
        // error handling shit
        die("Connection failed: " . mysqli_connect_error());
    }
    echo '
        <h3>'.$_SESSION['city'].'<br>'.$_SESSION['street'].' '.$_SESSION['street_number'].'</h3>
        <h2>'.$_SESSION["name"].'</h2>
        <ul>
            <li>'.$_SESSION["type_name"].'</li>
        </ul>
        <section class="Flex JustSpaceBetween Padding-2 Margin-1 DarkBg FlexColumn">
            <p class="FontSize-2 Margin-1">'.$_SESSION["note"].'</p>
            <p class="FontSize-1 Margin-1">Autor: '.$_SESSION["username"].'</p>
        </section>
        ';
    $query="SELECT ROUND(AVG(reviews.review_value),0) AS average FROM reviews WHERE reviews.review_place_id=".$_SESSION['id'].";";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    // if(count($row)==0){
    //     echo 'pizda';
    // }
    if($row['average']!=''){
        echo '
            <section class="Flex JustSpaceBetween AlignCenter Padding-2 Margin-1 DarkBg FlexColumn">
                <h2 class="LightCol Margin-0">Reviews</h2>
                <p>Average review: '.$row["average"].'</p>
                <br>
                <p>Detailed reviews:</p>
                <table>
                    <tr>
                        <th>Username</th>
                        <th>Review (1-100)</th>
                    </tr>
                    ';
        get_reviews();
        echo '
                </table>
            </section>
            ';
    }
    else{
        echo '
            <section class="Flex JustSpaceBetween AlignCenter Padding-2 Margin-1 DarkBg FlexColumn">
                <h2 class="LightCol Margin-0">Reviews</h2>
                <p>No Reviews available</p>
            </section>
            ';
    }
}

function user_login($login, $pass){
    
    $db=db_connect();

    $sql= mysqli_prepare($db, "SELECT * FROM users WHERE username = ?");
    mysqli_stmt_bind_param($sql, "s", $login);
    mysqli_stmt_execute($sql);
    $result = mysqli_stmt_get_result($sql);
    $user = mysqli_fetch_assoc($result);
    if ($user === null) {
        mysqli_close($db);
        return "User $login not found";
    }
    if (!password_verify($pass, $user['hashes'])) {
        mysqli_close($db);
        return "Incorrect password";
    }
    $_SESSION['user_id']         = $user['user_id'];
    $_SESSION['login']           = $user['login'];
    $_SESSION['is_allowed']      = $user['is_allowed'];
    $_SESSION['is_admin']        = $user['is_admin'];
    $_SESSION['logged']          = true;
    
    mysqli_close($db);
    return true;
    
}

function logged_in_check() {
    if (!isset($_SESSION['logged']) || $_SESSION['logged'] !== true) {
        // header("Location: login.php");
        // exit;
        return false;
    }
    else{
        return true;
    }
}
function user_data_check(){
    echo    $_SESSION['user_id']."<br>".
            $_SESSION['login']."<br>".
            $_SESSION['rola']."<br>".
            $_SESSION['imie']."<br>".
            $_SESSION['nazwisko']."<br>".
            $_SESSION['logged'] ;
}

function admin_check(){
    if ($_SESSION['rola'] == 'admin') {
        return true;
    }
    else {
        return false;
    }
}

function bezpieczny_tekst($tekst) {
    return htmlspecialchars($tekst, ENT_QUOTES, 'UTF-8');
}

function logout(){
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit;
}


function register($login, $haslo) {
    
    $db=db_connect();
    
    $sql_sprawdz = "SELECT user_id FROM users WHERE username = ?";
    $stmt = mysqli_prepare($db, $sql_sprawdz);
    mysqli_stmt_bind_param($stmt, "s", $login);
    mysqli_stmt_execute($stmt);
    $wynik = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($wynik) > 0) {
        mysqli_close($db);
        return "Login '$login' is occupied, choose another.";
    }
    
    $hash_hasla = password_hash($haslo, PASSWORD_DEFAULT);
    
    $sql = "INSERT INTO users (username, hashes, is_allowed, is_admin) 
            VALUES (?, ?, 0, 0)";
    $stmt = mysqli_prepare($db, $sql);
    
    mysqli_stmt_bind_param($stmt, "ss", $login, $hash_hasla);
    
    if (mysqli_stmt_execute($stmt)) {
        user_login($login, $haslo);
        mysqli_close($db);
        return true;
    } else {
        mysqli_close($db);
        return "registration error: " . mysqli_error($db);
    }
}

function check_if_logged_in() {
    if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
        header("Location: index.php");
        exit;  
    }
}

function check_if_admin() {
    
    check_if_logged_in(); 
    
    if ($_SESSION['rola'] !== 'admin') {
        header("Location: index.php");
        exit;
    }
}

function przekieruj($url) {
    header("Location: $url");
    exit;
}

?>