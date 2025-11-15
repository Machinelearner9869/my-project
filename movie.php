<!DOCTYPE html>
<html>
<head>
  <title>Movie Ticket Booking</title>
  <link rel="stylesheet" href="./styles/slider.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
    }

    header {
      background-color: #333333;
      padding: 10px;
    }

    nav {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    nav ul {
      list-style-type: none;
      margin: 0;
      padding: 0;
    }

    nav ul li {
      display: inline-block;
      margin: 0 10px;
    }

    nav ul li a {
      color: #ffffff;
      text-decoration: none;
      font-weight: bold;
      padding: 5px;
    }

    nav ul li a:hover {
      background-color: #ffffff;
      color: #333333;
      border-radius: 5px;
    }

    .container {
      max-width: 800px;
      margin: 0 auto;
      padding: 20px;
    }

    h1 {
      text-align: center;
    }
    
    body {
      font-family: Arial, sans-serif;
    }

    header {
      background-color: #333;
      color: #fff;
      padding: 10px;
    }

    nav {
      margin-top: 10px;
    }

    nav ul {
      list-style-type: none;
      padding: 0;
      margin: 0;
      overflow: hidden;
      background-color: #333;
    }

    nav ul li {
      float: left;
    }

    nav ul li a {
      display: block;
      color: white;
      text-align: center;
      padding: 14px 16px;
      text-decoration: none;
    }

    nav ul li a:hover {
      background-color: #111;
    }

    .movies-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      margin-top: 20px;
    }

    .movie-card {
      width: 200px;
      margin: 10px;
      padding: 10px;
      border: 1px solid #ddd;
      border-radius: 5px;
      text-align: center;
    }

    .movie-card img {
      width: 150px;
      height: 200px;
      margin-bottom: 10px;
    }

    .movie-card h3 {
      margin: 0;
      font-size: 16px;
    }
    .m-container{
        display:flex;
    }
    .m-container > .left{
        flex:1;
        flex-direction: column;
    }
    .left {
        padding: 50px 100px;
        background:transparent;
    }
    .left > img{
        height:400px;
    }
    .left > button{
        width:100%;
        padding:10px;
        border-radius: 5px;
        font-size: 20px;
        color: white;
        background:transparent;
    }
    .left > button:hover{
      color: orange;
      cursor: pointer;
      transition: 0.2s all linear;
    }
    .m-container > .right{
        flex:4;
        padding: 50px 20px;
    }

    .m-container > .right p{
      max-width: 500px;
    }
  </style>
  <link rel="stylesheet" href="css/styles.css">
 <link rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <!-- Link Swiper's CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
</head>
<body>
    <!-- Navbar -->
    <header class="navbar-container">
        <a href="home.php" class="logo">
            <i class='bx bxs-movie'></i> Movies
        </a>
        <div class="bx bx-menu" id="menu-icon"></div>

        <!-- Menu -->
        <ul class="navbar">
            <li><a href="home.php" class="home-active">Home</a></li>
            <li><a href="home.php">Movies</a></li>
            <li><a href="home.php ">Coming soon</a></li>
        </ul>
        
        <?php
        session_start();
        if(isset($_SESSION["username"])){
            echo '
            <li style=" padding:5px; margin:10px; color:white; display:flex; gap:5px; justify-content=center;"class="navbar">
            <i  style=";" class="fas fa-user icon"></i>
            <a href="logout.php" style="text-decoration=none;"class="log">Logout</a>
            </li>';
        }else{
            echo '
            <div class="button-container">
            <a href="login.php" class="btn">Sign in</a>
        <a href="register.php" class="btn">Sign up</a>
        </div>';
    }
        ?>
    </header>
<?php 
if(empty($_GET["movieid"])){
  echo'<script>alert("Comming Soon");</script>';
  echo'<script>window.location.href="home.php";</script>';
}else{
    $movieid = $_GET["movieid"];
    $sql = "SELECT * FROM movies where Movie_id = '$movieid'";
  
    $db_host = "localhost";
    $db_user = "root";
    $db_pass = "";
    $db_name = "movie_db";

    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
    if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
    }

    $result = mysqli_query($conn, $sql);

    // Check if a row is found
    if ($row = mysqli_fetch_assoc($result)) {
    // Access the data for the row
    $movieName = $row['Name'];
    $movieImg = $row['Movie_img'];
    $movieDesc = $row['Description'];
?>
<div class="m-container">
    <div class="left">
        <img src="./img/<?php echo $movieImg ?>" alt="Movie img">
        <button class="book-now" onclick="window.location.href = 'bookings.php?movieid=<?php echo $movieid; ?>';"
"> Book now</button>
    </div>
    <div class="right">
        <h1 style="text-align:left"><?php echo $movieName ?></h1>
        <p><?php echo $movieDesc ?></p>
    </div>
</div>
<?php

    } else {
    echo "No movie found with the given ID.";
    }
  }
    $conn->close();
?>
</body>
</html>
