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
            $username='';
        }
        else{
            $WhatToDo="Logout";
            $username='<h3 class="Right FontSize-1 Bold Padding-1 Margin-4 LightBg DarkCol">'.$_SESSION['username'].'</h3>';
        }

        echo '
            <form action="" method="POST">
                <input type="submit" class="Right FontSize-2-5 Bold Padding-1 Margin-4 LightBg DarkCol" name="'.$WhatToDo.'" value="'.$WhatToDo.'">
                '.$username.'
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
    
            $_SESSION['place']['id']                 = $row['place_id'];
            $_SESSION['place']['name']               = $row['name'];
            $_SESSION['place']['type']               = $row['type'];
            $_SESSION['place']['type_name']          = $row['type_name'];
            $_SESSION['place']['city']               = $row['city'];
            $_SESSION['place']['street']             = $row['street'];
            $_SESSION['place']['street_number']      = $row['street_number'];
            $_SESSION['place']['note']               = $row['note'];
            $_SESSION['place']['user_id']            = $row['user_id'];
            $_SESSION['place']["username"]= $row['username'];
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
    $query="SELECT * FROM reviews JOIN users ON users.user_id=reviews.review_user_id WHERE reviews.review_place_id=".$_SESSION['place']['id'].";";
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
        <h3>'.$_SESSION['place']['city'].'<br>'.$_SESSION['place']['street'].' '.$_SESSION['place']['street_number'].'</h3>
        <h2>'.$_SESSION['place']["name"].'</h2>
        <ul>
            <li>'.$_SESSION['place']["type_name"].'</li>
        </ul>
        <section class="Flex JustSpaceBetween Padding-2 Margin-1 DarkBg FlexColumn">
            <h2 class="LightCol Margin-0">Description/notes</h2>
            <p class="FontSize-2 Margin-1">'.$_SESSION['place']["note"].'</p>
            <p class="FontSize-1 Margin-1">Autor: '.$_SESSION['place']["username"].'</p>
        </section>
        ';
    $query="SELECT ROUND(AVG(reviews.review_value),0) AS average FROM reviews WHERE reviews.review_place_id=".$_SESSION['place']['id'].";";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    if(logged_in_check() && is_allowed()){
        if(check_if_has_reviews($_SESSION["user_id"])){
            $edit_add=0;
            $edit_add_text="Change a Review";
            $placeholder='value="'.get_single_review($_SESSION['place']["id"], $_SESSION['user_id'])['review_value'].'"';

        }
        else{
            $edit_add=1;
            $edit_add_text="Add a Review";
            $placeholder='placeholder="add a review"';
        }
        $ReviewHeader='
            <form method="POST" action="" class="Fill AlignCenter Margin-0">
                    <input type="submit" class="Margin-2 Padding-2 Right LightBg DarkCol Width-10vw FontSize-1 Bold Center" value="'.$edit_add_text.'" name="action">
                    <input type="number" class="Margin-2 Padding-2 Right LightBg DarkCol Width-10vw FontSize-1 Bold" min="0" max="100" '.$placeholder.' name="review_val">
            </form>
            <h2 class="LightCol Center Margin-0">Reviews</h2>
            ';
        if(isset($_POST['action'])){
            $review_val=$_POST['review_val'];
            change_add_review(intval($edit_add), intval($review_val), intval($_SESSION['user_id']), intval($_SESSION['place']["id"]));

        }
    }
    else{
        $ReviewHeader='
            <h2 class="LightCol Center Margin-0">Reviews</h2>
            ';
    }
    if($row['average']!=''){
        echo '
            <section class="Flex JustSpaceBetween AlignCenter Padding-2 Margin-1 DarkBg FlexColumn">
                '.$ReviewHeader.'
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
                '.$ReviewHeader.'
                <p>No Reviews available</p>
            </section>
            ';
    }
}

function check_if_has_reviews($id_data){
    $conn = db_connect(); // from ./config.php

    if (!$conn) {
        // error handling shit
        die("Connection failed: " . mysqli_connect_error());
    }
    $query="SELECT * FROM reviews WHERE reviews.review_user_id=".$id_data.";";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    if($row!=''){
        return true;
    }
    else{
        return false;
    }
}

function get_single_review($place_id, $user_id){
    $conn = db_connect(); // from ./config.php

    if (!$conn) {
        // error handling shit
        die("Connection failed: " . mysqli_connect_error());
    }
    $query="SELECT * FROM reviews WHERE reviews.review_user_id=".$user_id." AND reviews.review_place_id=".$place_id.";";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    if($row!=''){
        return $row;
    }
    else{
        return "0";
    }
}

function change_add_review($edit_add, $review_val, $user_id, $place_id){
    $db=db_connect();
    // $edit_add:
    //      0 — change
    //      1 — add
    // 
    // $review_val:
    //      - value of the review to be added

    if($edit_add){
        $sql = "INSERT INTO reviews (review_id, review_place_id, review_user_id, review_value) 
                VALUES (null, ? , ? , ? );";
        $stmt = mysqli_prepare($db, $sql);
        
        mysqli_stmt_bind_param($stmt, "iii", $place_id, $user_id, $review_val);
    }
    else{
        // echo get_single_review($place_id, $user_id);
        $review=get_single_review($place_id, $user_id)['review_value'];
        $review_id=get_single_review($place_id, $user_id)['review_id'];
        if($review==$review_val){
            return true;
        }
        else{
            $sql = "UPDATE reviews
                SET reviews.review_value = ?
                WHERE reviews.review_id=?;";
            $stmt = mysqli_prepare($db, $sql);
        
            mysqli_stmt_bind_param($stmt, "ii", $review_val, $review_id);
        }
    }
    
    if (mysqli_stmt_execute($stmt)) {
        przekieruj('#');
    } else {
        mysqli_close($db);
        return "error: " . mysqli_error($db);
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
    $_SESSION['username']        = $user['username'];
    $_SESSION['is_allowed']      = $user['is_allowed'];
    $_SESSION['is_admin']        = $user['is_admin'];
    $_SESSION['logged']          = true;
    
    mysqli_close($db);
    return true;
    
}

function is_allowed(){
    if (!isset($_SESSION['is_allowed']) || $_SESSION['is_allowed'] !== 1) {
        return false;
    }
    else{
        return true;
    }
}

function logged_in_check() {
    if (!isset($_SESSION['logged']) || $_SESSION['logged'] !== true) {
        return false;
    }
    else{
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
        if($user['id']!=$_SESSION['id']){
            logout();
        }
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