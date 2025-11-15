<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movies</title>
    <link rel="stylesheet" href="css/styles.css">
    <!--Box icons-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <!-- Link Swiper's CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
</head>
<body>
    <!-- Navbar -->
    <header class="navbar-container">
        <a href="" class="logo">
            <i class='bx bxs-movie'></i> Movies
        </a>
        <div class="bx bx-menu" id="menu-icon"></div>

        <!-- Menu -->
        <ul class="navbar">
            <li><a href="#home" class="home-active">Home</a></li>
            <li><a href="#movies">Movies</a></li>
            <li><a href="#coming ">Coming soon</a></li>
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
    <!-- Home -->
    <section class="home swiper" id="home">
        <div class="swiper-wrapper">
             <!-- Box 1 -->
            <div class="swiper-slide container">
                <img src="img/home1.jpg" alt="">
                <div class="home-text">
                    <span>Marvel Universe</span>
                    <h1>Venom: Let There <br> Be Carnage</h1>
                    <a href="movie.php" class="btn">Book Now</a>
                    <a href="#" class="play">
                        <i class='bx bx-play'></i>
                    </a>
                </div>
            </div>
            <!-- Box 2 -->
            <div class="swiper-slide container">
                <img src="img/home2.jpg" alt="">
                <div class="home-text">
                    <span>Marvel Universe</span>
                    <h1> Avengers <br> Infinity war</h1>
                    <a href="movie.php" class="btn">Book Now</a>
                    <a href="#" class="play">
                        <i class='bx bx-play'></i>
                    </a>
                </div>
            </div>
            <!-- Box 2 -->
            <div class="swiper-slide container">
                <img src="img/home3.jpg" alt="">
                <div class="home-text">
                    <span>Marvel Universe</span>
                    <h1> Spider-Man <br> Far from Home</h1>
                    <a href="movie.php" class="btn">Book Now</a>
                    <a href="#" class="play">
                        <i class='bx bx-play'></i>
                    </a>
                </div>
            </div>

          </div>

          <div class="swiper-pagination"></div>
    </section>
    <!-- Movies -->
<section class="movies" id="movies">
    <h2 class="heading">Now Showing</h2>
    <!-- Movies Container -->
    <div class="movies-container">
        <?php
        $host = 'localhost';
        $username = 'root';
        $password = '';
        $database = 'movie_db';

        $conn = new mysqli($host, $username, $password, $database);

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Fetch movies from the database
        $sql = "SELECT * FROM movies";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                ?>
                <div class="box">
                <div class="box-img" onclick="window.location.href='./movie.php?movieid=<?php echo $row['Movie_id']; ?>';">
                    <img src="./img/<?php echo $row['Movie_img']; ?>" alt="<?php echo $row['Name']; ?>">
                </div>
                <h3><?php echo $row['Name']; ?></h3>
                <span>120 min</span>
                </div>
                <?php
            }
        } else {
            echo "<h2>No movies found.</h2>";
        }

        // Close database connection
        $conn->close();
        ?>
    </div>
</section>

    <!-- Coming -->
    <section class="coming" id="coming">
        <h2 class="heading">Coming soon</h2>
        <!-- Coming Container -->
        <div class="coming-container">
            <!-- Box 1 -->
            <div class="swiper-slidebox">
                <div class="box-img">
                    <img src="img/coming1.jpg" alt="">
                </div>
                <h3>Justice League</h3>
                <span>120 min |Action</span>
            </div>
            <!-- Box 2 -->
            <div class="swiper-slidebox">
                <div class="box-img">
                    <img src="img/coming3.jpg" alt="">
                </div>
                <h3>Rampage</h3>
                <span>120 min |Thriller</span>
            </div>
            <!-- Box 3 -->
            <div class="swiper-slidebox">
                <div class="box-img">
                    <img src="img/coming6.jpeg" alt="">
                </div>
                <h3>Doctor Strange</h3>
                <span>120 min |Action</span>
            </div>
            <!-- Box 4 -->
            <div class="swiper-slidebox">
                <div class="box-img">
                    <img src="img/coming7.jpg" alt="">
                </div>
                <h3>Captain Marvel</h3>
                <span>120 min |Adventure</span>
            </div>
            <!-- Box 5 -->
            <div class="swiper-slidebox">
                <div class="box-img">
                    <img src="img/coming8.jpg" alt="">
                </div>
                <h3>Black Widow</h3>
                <span>120 min |Thriller</span>
            </div>
            <!-- Box 6 -->
            <div class="swiper-slidebox">
                <div class="box-img">
                    <img src="img/coming9.jpg" alt="">
                </div>
                <h3>Ant-Man</h3>
                <span>120 min |Action</span>
            </div>
            <!-- Box 7 -->
            <div class="swiper-slidebox">
                <div class="box-img">
                    <img src="img/coming10.jpg" alt="">
                </div>
                <h3>Guardians of the Galaxy</h3>
                <span>120 min |Action</span>
            </div>
        </div>
    </section>
    <!-- Coming -->
    <section class="coming" id="coming">
        <h2 class="heading">Coming soon</h2>
        <!-- Coming container -->
        <div class="comng-container swiper">
            <div class="swiper-wrapper">

            </div>
        </div>
    </section>
    <!-- Footer -->
    <section class="footer">
        <a href="" class="logo">
            <i class='bx bxs-movie'></i> Movies
        </a>
        <div class="social">
        <a href="#"><i class='bx bxl-facebook' ></i></a>
        <a href="#"><i class='bx bxl-twitter' ></i></a>
        <a href="#"><i class='bx bxl-instagram' ></i></a>
        <a href="#"><i class='bx bxl-tiktok' ></i></a>
        </div>
    </section>
    <!-- Copyright -->
    <div class="copyright">
        <?php
        $year=date('Y');
        ?>
        <p> &copyCopyright <?=$year?>. All Right Reserved.</p><strong><span>Movies System</span></strong>
    </div>


    <!-- Swiper JS -->
  <script src="script/swiper-bundle.min.js"></script>

  <!-- Link To Custom JS -->
  <script src="js/script.js"></script>

    
</body>
</html>