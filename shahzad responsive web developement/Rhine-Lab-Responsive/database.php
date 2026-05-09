<?php

    $servername = 'localhost';
    $username = 'root';
    $password = '';
    $dbname = 'subscriptions';

    $conn = mysqli_connect($servername, $username, $password, $dbname);
        if (!$conn){
            die('Could not Connect to MySQL Server: '.mysql_error());
        }

        else{
            echo "<h1> Connected to MySQL Server has been established</h1>";
        }
?>