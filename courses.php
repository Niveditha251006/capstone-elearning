<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Courses</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Available Courses</h2>

<input type="text"
       id="search"
       placeholder="Search Courses"
       onkeyup="loadData()">

<div id="result"></div>

<script>

function loadData(){

    var search =
        document.getElementById("search").value;

    var xhr = new XMLHttpRequest();

    xhr.open(
        "GET",
        "search.php?search=" + search,
        true
    );

    xhr.onload = function(){

        document.getElementById("result")
        .innerHTML = this.responseText;

    }

    xhr.send();
}

loadData();

</script>

</body>
</html>