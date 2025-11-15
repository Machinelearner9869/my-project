<?php
  $servername = "localhost";
  $dbUsername = "root";
  $dbPassword = "";
  $dbName = "movie_db";

  $conn = new mysqli($servername, $dbUsername, $dbPassword, $dbName);

  if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }

  $userid = $_GET["uid"];
  $sql = "DELETE FROM users WHERE u_id = $userid";
  mysqli_query($conn,$sql);
  header("location:users.php");
?>