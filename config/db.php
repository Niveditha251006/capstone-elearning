<?php

$conn = mysqli_connect("127.0.0.1", "root", "", "elearning_db", 3307);

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

?>