<?php
  $servername = "localhost";
  $dbUsername = "root";
  $dbPassword = "";
  $dbName = "movie_db";

  $conn = new mysqli($servername, $dbUsername, $dbPassword, $dbName);

  if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }

  $movieid = $_GET["movieid"];
  // Check if the username exists in the database
  $sql = "DELETE FROM movies WHERE Movie_id = $movieid";
  mysqli_query($conn,$sql);
  header("location:movie_details.php");
?>