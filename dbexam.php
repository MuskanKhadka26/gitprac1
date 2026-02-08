<?php
$servername = "localhost";
$username = "root";
$password = ""; 
$dbname = "db_exam";
  


$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Could not connect! Error: " . mysqli_connect_error());
}


