<?php

require_once('functions.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $login = trim($_POST['login']);
    $haslo = trim($_POST['haslo']);
    
    if (empty($login) || empty($haslo)) {
        $error = 'Wypełnij oba pola - login i hasło!';
    } else {
        $wynik = user_login($login, $haslo);
        
        if ($wynik === true) {
                przekieruj('index.php');
        } else {
            $error = $wynik;
        }
    }
}

?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <link rel="stylesheet" href="panels.css">
</head>
<body class="gradient_body">

<div class="box">
    <h1>c0ff33</h1>
    <p class="podtytul">Log in</p>
    
    <?php
    if (isset($_GET['rejestracja']) && $_GET['rejestracja'] == 'ok') {
        echo '<div>';
        echo 'Registration complete! Now log in';
        echo '</div>';
    }
    
    if (!empty($error)) {
        echo '<div class="error-box"> ' . bezpieczny_tekst($error) . '</div>';
    }
    ?>
    
    <form method="POST" action="">
        <div class="pole">
            <label for="login">Login:</label>
            <input type="text" id="login" name="login" 
                   value="<?php echo isset($login) ? bezpieczny_tekst($login) : ''; ?>"
                   required>
        </div>
        
        <div class="pole">
            <label for="haslo">Password:</label>
            <input type="password" id="haslo" name="haslo" required>
        </div>
        
        <button type="submit" class="btn">Zaloguj się</button>
    </form>
    
    <div class="link-dolny">
        Don't have an account? <a href="register.php">Register</a>
    </div>
    <div class="link-dolny">
        <a href="index.php">Continue without an account</a>
    </div>
</div>

</body>
</html>