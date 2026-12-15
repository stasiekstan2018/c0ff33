<?php
require_once('./config.php');
require_once('./functions.php');
$_SESSION['name']=null;
get_header();
    $conn=db_not_connect();
    $query1="DROP DATABASE IF EXISTS c0ff33;";
    $query2="CREATE DATABASE IF NOT EXISTS `c0ff33` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;";
    $result = mysqli_query($conn, $query1);
    if(!$result){
        echo "error in the query: ".$query1;
        echo "error: ".mysqli_error($conn);
        mysqli_close($conn);
        return false;
    }
    $result = mysqli_query($conn, $query2);
    if(!$result){
        echo "error in the query: ".$query2;
        echo "error: ".mysqli_error($conn);
        mysqli_close($conn);
        return false;
    }
    echo "db creation ok";
    mysqli_close($conn);

    $query[1]="CREATE TABLE `places` (
            `place_id` int(8) NOT NULL,
            `name` varchar(255) NOT NULL,
            `type` int(255) NOT NULL,
            `city` varchar(100) DEFAULT NULL,
            `street` varchar(100) DEFAULT NULL,
            `street_number` int(3) DEFAULT NULL,
            `note` text DEFAULT NULL,
            `user_id` int(3) DEFAULT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
    ";
    $comment[1]="Table structure for table `places`";

    $query[2]="INSERT INTO `places` (`place_id`, `name`, `type`, `city`, `street`, `street_number`, `note`, `user_id`) VALUES
            (1, 'Herbaciarnia Kocie Oczy', 2, 'Łódź', 'Piotrkowska', 25, 'dobra herbata -- kotki', 1),
            (2, 'Herbaciarnia Kocie Oczy', 2, 'Łódź', 'Piotrkowska', 25, 'dobra herbata -- kotki', 1),
            (3, 'Herbaciarnia Kocie Oczy', 2, 'Łódź', 'Piotrkowska', 25, 'dobra herbata -- kotki', 1),
            (4, 'Herbaciarnia Kocie Oczy', 2, 'Łódź', 'Piotrkowska', 25, 'dobra herbata -- kotki', 1);";
    $comment[2]="Dumping data for table `places`";

    $query[3]="CREATE TABLE `place_type` (
            `type_id` int(8) NOT NULL,
            `type_name` varchar(255) DEFAULT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";
    $comment[3]="Table structure for table `place_type`";
    
    $query[4]="INSERT INTO `place_type` (`type_id`, `type_name`) VALUES
            (1, 'Restauracje'),
            (2, 'Kawiarnie'),
            (3, 'Sklepy'),
            (4, 'Fikusne'),
            (5, 'Inne');";
    $comment[4]="Dumping data for table `place_type`";
    
    $query[5]="CREATE TABLE `reviews` (
            `review_id` int(10) NOT NULL,
            `review_place_id` int(8) DEFAULT NULL,
            `review_user_id` int(8) DEFAULT NULL,
            `review_value` int(3) DEFAULT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";
    $comment[5]="Table structure for table `reviews`";
    
    $query[6]="INSERT INTO `reviews` (`review_id`, `review_place_id`, `review_user_id`, `review_value`) VALUES
            (1, 1, 1, 100);";
    $comment[6]="Dumping data for table `reviews`";
    
    $query[7]="CREATE TABLE `users` (
            `user_id` int(3) NOT NULL,
            `username` varchar(255) NOT NULL,
            `hashes` varchar(255) NOT NULL,
            `is_allowed` int(1) DEFAULT NULL,
            `is_admin` int(1) DEFAULT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";
    $comment[7]="Table structure for table `users`";
    
    $query[8]="INSERT INTO `users` (`user_id`, `username`, `hashes`, `is_allowed`, `is_admin`) VALUES
            (1, 'rudy', '$2y$10$6Zk//pOh9FiwUm8p6XndAuY0MtkODpEgeD8MJQuRU2KL8s5bio41m', 1, 1),
            (2, 'user', '$2y$10\$LxHTuhknrHkAgKk1.yEjbeFq0Jhl8zBBCVcH1VXUwRmiezxbTjLpe', 1, 0);";
    $comment[8]="Dumping data for table `users`";
    
    $query[9]="ALTER TABLE `places`
            ADD PRIMARY KEY (`place_id`),
            ADD KEY `user_id` (`user_id`),
            ADD KEY `type` (`type`);";
    $comment[9]="Indexes for table `places`";
    
    $query[10]="ALTER TABLE `place_type`
            ADD PRIMARY KEY (`type_id`);";
    $comment[10]="Indexes for table `place_type`";
    
    $query[11]="ALTER TABLE `reviews`
            ADD PRIMARY KEY (`review_id`),
            ADD KEY `review_place_id` (`review_place_id`),
            ADD KEY `review_user_id` (`review_user_id`);";
    $comment[11]="Indexes for table `reviews`";
    
    $query[12]="ALTER TABLE `users`
            ADD PRIMARY KEY (`user_id`);";
    $comment[12]="Indexes for table `users`";
    
    $query[13]="ALTER TABLE `places`
            MODIFY `place_id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;";
    $comment[13]="AUTO_INCREMENT for table `places`";
    
    $query[14]="ALTER TABLE `place_type`
            MODIFY `type_id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;";
    $comment[14]="AUTO_INCREMENT for table `place_type`";
    
    $query[15]="ALTER TABLE `reviews`
            MODIFY `review_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=103;";
    $comment[15]="AUTO_INCREMENT for table `reviews`";
    
    $query[16]="ALTER TABLE `users`
            MODIFY `user_id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;";
    $comment[16]="AUTO_INCREMENT for table `users`";
    
    $query[17]="ALTER TABLE `places`
            ADD CONSTRAINT `places_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
            ADD CONSTRAINT `places_ibfk_2` FOREIGN KEY (`type`) REFERENCES `place_type` (`type_id`);";
    $comment[17]="Constraints for table `places`";
    
    $query[18]="ALTER TABLE `reviews`
            ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`review_place_id`) REFERENCES `places` (`place_id`),
            ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`review_user_id`) REFERENCES `users` (`user_id`);";
    $comment[18]="Constraints for table `reviews`";
    
    db_create($query, $comment);
?>
    </main>
</body>
</html>