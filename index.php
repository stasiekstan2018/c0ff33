<?php
require_once('./config.php');
require_once('./functions.php');
$_SESSION['name']=null;
get_header();

        $type='null';

        // types(deprecated):
        // 'restaurant','cafe','shop','fun_stuff','other'

        if(isset($_GET['type'])){
            get_stuff($_GET['type']);
        }
        else{
            get_stuff();
        }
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