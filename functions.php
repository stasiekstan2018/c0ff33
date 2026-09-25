<?php
require_once('./config.php');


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
    echo '
            <section class="Flex JustSpaceBetween AlignCenter PaddingSide-6 Margin-1 DarkBg">
                <form action="" method="GET" class="Flex JustSpaceBetween AlignCenter Padding-2">
                    <input type="submit" class="Flex JustSpaceBetween AlignCenter Padding-2 Margin-2 Width-10vw FontSize-1" value="Restauracje" name="Restauracje">
                    <input type="submit" class="Flex JustSpaceBetween AlignCenter Padding-2 Margin-2 Width-10vw FontSize-1" value="Kawiarnie" name="Kawiarnie">
                    <input type="submit" class="Flex JustSpaceBetween AlignCenter Padding-2 Margin-2 Width-10vw FontSize-1" value="Sklepy" name="Sklepy">
                    <input type="submit" class="Flex JustSpaceBetween AlignCenter Padding-2 Margin-2 Width-10vw FontSize-1" value="Fikuśne" name="Fikusne">
                    <input type="submit" class="Flex JustSpaceBetween AlignCenter Padding-2 Margin-2 Width-10vw FontSize-1" value="Inne" name="Inne">
                </form>
            </section>
        ';
}

function get_stuff($type_changer='null'){
    $conn = db_connect(); // from ./config.php

    if (!$conn) {
        // error handling shit
        die("Connection failed: " . mysqli_connect_error());
    }

        // query for the SQL request from H3RB4T4 project
        // $query="SELECT SUM(score.score) as suma FROM score;";
        //     $result = mysqli_query($conn, $query);
        //     while ($row = mysqli_fetch_assoc($result)){
        //         kafelek(0,'suma.png','Suma miniaczy',$row['suma']);
        //     }
    type_select();
    
    // query for the SQL request
    $query="SELECT * FROM places JOIN users ON places.user_id=users.user_id WHERE places.type='".$type_changer."';";
    $result = mysqli_query($conn, $query);
    while ($row = mysqli_fetch_assoc($result)){
            kafelek($row['place_id'],$row['name'],$row['type']);
        }

    // przykładowy insert z danymi do tabeli:

    // INSERT INTO places(place_id,name,type,city,street,street_number,note,user_id) VALUES
	// (null,'Herbaciarnia Kocie Oczy','cafe','Łódź','Piotrkowska',25,'dobra herbata -- kotki',1);


    // if($type_changer){
    //     $query="SELECT * FROM score ORDER BY score DESC;";
    //     $result = mysqli_query($conn, $query);

    //     while ($row = mysqli_fetch_assoc($result)){
    //         kafelek($row['id'],$row['image'],$row['name'],$row['score']);
    //     }
    // }
    // else{
    //     $query="SELECT * FROM score ORDER BY id ASC;";
    //     $result = mysqli_query($conn, $query);

    //     while ($row = mysqli_fetch_assoc($result)){
    //         admin_kafelek($row['id'],$row['image'],$row['name'],$row['score']);
    //     }
    // }

    mysqli_close($conn);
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

function get_data($id){

    $conn = db_connect(); // from ./config.php

    if (!$conn) {
        // error handling shit
        die("Connection failed: " . mysqli_connect_error());
    }
    
    // query for the SQL request
    $query="SELECT * FROM places JOIN users ON places.user_id=users.user_id WHERE places.place_id=".$id.";";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);

        $_SESSION['id']                 = $row['place_id'];
        $_SESSION['name']               = $row['name'];
        $_SESSION['type']               = $row['type'];
        $_SESSION['city']               = $row['city'];
        $_SESSION['street']             = $row['street'];
        $_SESSION['street_number']      = $row['street_number'];
        $_SESSION['note']               = $row['note'];
        $_SESSION['user_id']            = $row['user_id'];
    
    mysqli_close($conn);
}

function get_place_header(){
    echo '
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>'.$_SESSION['name'].'</title>
            <link rel="stylesheet" href="./style.css">
        </head>
        <body>
            <h1 class="Margin-4 FontSize-5 Uppercase">'.$_SESSION['name'].'</h1>
            <main class="Margin-4 Padding-2">
        ';
}

?>