<?php
require_once('./config.php');
require_once('./functions.php');

        if(isset($_GET['id'])){
            get_data($_GET['id']);
        }
        else{
            header("Location: ./index.php");
            die();
        }
        get_header();

        // place_shower($_GET['id']);
        ?>
        
    </main>
</body>
</html>