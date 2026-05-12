<?php
session_start();

include 'config/db.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}

$course_id = $_GET['id'];

$user_name = $_SESSION['user'];

$user_query = "SELECT * FROM users
               WHERE name='$user_name'";

$user_result = mysqli_query($conn, $user_query);

$user = mysqli_fetch_assoc($user_result);

$user_id = $user['id'];

$sql = "INSERT INTO enrollments(user_id, course_id)
        VALUES('$user_id', '$course_id')";

if(mysqli_query($conn, $sql)){
    echo "Enrollment Successful";
} else {
    echo "Error";
}
?>