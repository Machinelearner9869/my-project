<!DOCTYPE html>
<html>
<head>
  <title>Movie Ticket Booking</title>
  <link rel="stylesheet" href="./styles/slider.css">
  <link rel="stylesheet" href="./styles/dropdown.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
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
  </style>
  
</head>
<body>
  <header>
    <nav>
        <h1>LOGO</h1>
      <ul>
        <li><a href="./home.php">Home</a></li>
        <li><a href="./nowshowing.php">Movies</a></li>
        
        
<?php
    session_start();
        if(isset($_SESSION["username"])){
            echo '
            <li class="navbar">
            <i class="fas fa-user icon"></i>
            <div class="dropdown">
                <div class="dropdown-content">
                    <a href="./logout.php">Logout</a>
                </div>
            </div>
            </li>';
        }else{
            echo '
            <li><a href="login.php">Login</a></li>
            <li><a href="register.php">Register</a></li>
            ';
        }
        ?>
        
      </ul>
    </nav>
</header>
<h1>Now Showing</h1>
    <div class="movies-container">
        <?php
        // Database connection
        $db_host = "localhost";
        $db_user = "root";
        $db_pass = "";
        $db_name = "movie_db";

        $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
        if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
        }

        // Fetch movies from the database
        $sql = "SELECT * FROM movie";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            ?>
            <div class="movie-card">
            <img src="./assets/<?php echo $row['Movie_img']; ?>" alt="<?php echo $row['Movie_Name']; ?>">
            <h3><?php echo $row['Movie_Name']; ?></h3>
            <p>
                <?php echo $row['Genre']; ?>
            </p>
            <button onclick="window.location.href='./movie.php?movieid=<?php echo $row['Movie_id']; ?>'">Select</button>

            </div>
            <?php
        }
        } else {
        echo "No movies found.";
        }

        // Close database connection
        $conn->close();
    ?>
  </div>
  <h1>Coming Soon</h1>
</html>
