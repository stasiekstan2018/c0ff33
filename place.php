<?php
require_once('./config.php');
require_once('./functions.php');

        if(isset($_GET['id'])){
            get_data($_GET['id']);
            get_place_header();
        }
        else{
            header("Location: ./index.php");
            die();

        }

        // place_shower($_GET['id']);
        ?>
        
    </main>
</body>
</html>