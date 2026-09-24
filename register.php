<?php
require_once('functions.php');

$error = '';
$dane = array('login' => '');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $login     = trim($_POST['login']);
    $haslo     = $_POST['haslo'];
    $haslo2    = $_POST['haslo2'];
    
    $dane = array(
        'login'    => $login
    );
        
    if (strlen($login) < 3) {
        $error = 'login needs to have more than 3 characters';
    }
    elseif (strlen($haslo) < 5) {
        $error = 'passwords needs to have more than 5 characters';
    }
    elseif ($haslo !== $haslo2) {
        $error = 'passwords are not identical';
    }
    else {
        $wynik = register($login, $haslo);
        
        if ($wynik === true) {
            przekieruj('index.php?rejestracja=ok');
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
    <title>register</title>
    <link rel="stylesheet" href="panels.css">
</head>
<body class="gradient_body">

<div class="box">
    <h1>Registration</h1>
    <p class="podtytul">create new account</p>
    
    <div class="wymagania">
        <strong>Requirements: </strong>Login min. 3 characters, password min. 5 characters
    </div>
    
        <?php
    if (!empty($error)) {
        echo '<div class="error-box"> ' . bezpieczny_tekst($error) . '</div>';
    }
    ?>
    
    <form method="POST" action="">
        <div class="pole">
            <label for="login"> Login </label>
            <input type="text" id="login" name="login" 
                   value="<?php echo bezpieczny_tekst($dane['login']); ?>" required>
        </div>
        
        <div class="pole">
            <label for="haslo"> Password </label>
            <input type="password" id="haslo" name="haslo" required>
        </div>
        
        <div class="pole">
            <label for="haslo2"> Repeat password </label>
            <input type="password" id="haslo2" name="haslo2" required>
        </div>
        
        <button type="submit" class="btn"> Register </button>
    </form>
    
    <div class="link-dolny">
        Already have an account? <a href="login.php">Log in</a>
    </div>
    <div class="link-dolny">
        <a href="index.php">Continue without an account</a>
    </div>
</div>

</body>
</html>