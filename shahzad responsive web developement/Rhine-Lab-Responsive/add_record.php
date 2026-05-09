<?php
include_once 'database.php';
if(isset($_POST['submit']))
    $email = $_POST('Email');
    $sql = 'INSERT INTO subscriptions (email) VALUES ('$email')';
    if (mysqli_query($conn, $sql)) {
        echo "New record has been added successfully";
    } else {
        echo "Error: ".$sql.":-".mysqli_error($conn);
    }
    mysqli_close($conn);
?>