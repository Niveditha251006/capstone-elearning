<?php
include 'config/db.php';

if(isset($_POST['add_course'])){

    $course_name = $_POST['course_name'];
    $description = $_POST['description'];

    $sql = "INSERT INTO courses(course_name, description)
            VALUES('$course_name', '$description')";

    if(mysqli_query($conn, $sql)){
        echo "Course Added Successfully";
    } else {
        echo "Error";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Course</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Add Course</h2>

<form method="POST">

    <input type="text" name="course_name"
           placeholder="Course Name" required><br><br>

    <textarea name="description"
              placeholder="Course Description"></textarea><br><br>

    <button type="submit" name="add_course">
        Add Course
    </button>

</form>

</body>
</html>