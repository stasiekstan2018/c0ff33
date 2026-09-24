<?php
require_once('./config.php');
require_once('./functions.php');

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>c0ff33</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    <h1 class="Margin-4 FontSize-5">C0FF33</h1>
    <main class="Margin-4 Padding-2">

        <?php
        $type='null';

        // types:
        // 'restaurant','cafe','shop','fun_stuff','other'

        if(isset($_GET['Restauracje'])){
            $type='restaurant';
        }
        else if(isset($_GET['Kawiarnie'])){
            $type='cafe';
        }
        else if(isset($_GET['Sklepy'])){
            $type='shop';
        }
        else if(isset($_GET['Fikusne'])){
            $type='fun_stuff';
        }
        else if(isset($_GET['Inne'])){
            $type='other';
        }
        get_stuff($type);
        ?>

        <!-- <form action="" method="POST" class="Flex JustSpaceBetween AlignCenter Padding-2">
            <input type="submit" class="Flex JustSpaceBetween AlignCenter Padding-2 Margin-1 Width-10vw FontSize-1" value="Restauracje" name="Restauracje">
            <input type="submit" class="Flex JustSpaceBetween AlignCenter Padding-2 Margin-1 Width-10vw FontSize-1" value="Kawiarnie" name="Kawiarnie">
            <input type="submit" class="Flex JustSpaceBetween AlignCenter Padding-2 Margin-1 Width-10vw FontSize-1" value="Sklepy" name="Sklepy">
            <input type="submit" class="Flex JustSpaceBetween AlignCenter Padding-2 Margin-1 Width-10vw FontSize-1" value="Fikuśne" name="Fikusne">
            <input type="submit" class="Flex JustSpaceBetween AlignCenter Padding-2 Margin-1 Width-10vw FontSize-1" value="Inne" name="Inne">
            <input type="submit" class="Flex JustSpaceBetween AlignCenter Padding-2 Margin-1 Width-10vw FontSize-1" value="nope" name="nope">
        </form> -->
        
    </main>
</body>
</html>