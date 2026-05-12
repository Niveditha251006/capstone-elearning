<?php

include 'config/db.php';

$search = $_GET['search'];

$sql = "SELECT * FROM courses
        WHERE course_name LIKE '%$search%'";

$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)){
?>

<div class="course-box">

    <h3><?php echo $row['course_name']; ?></h3>

    <p><?php echo $row['description']; ?></p>

</div>

<?php } ?>