<?php
require_once('./config.php');
require_once('./functions.php');

        if(isset($_GET['id'])){
            get_data($_GET['id']);
        }
        else{
            $_SESSION['error']=404;
        }
        get_header();

        if($_SESSION['error']==200){
            place_shower($_GET['id']);
        }
        ?>

    </main>
</body>
</html>