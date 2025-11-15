<?php
  $servername = "localhost";
  $dbUsername = "root";
  $dbPassword = "";
  $dbName = "movie_db";

  $conn = new mysqli($servername, $dbUsername, $dbPassword, $dbName);

  if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }
 
  $bookingid = $_GET["bid"];

  $sql = "DELETE FROM bookings WHERE SN='$bookingid'";
  mysqli_query($conn,$sql);
  header("location:booking_details.php");

?>