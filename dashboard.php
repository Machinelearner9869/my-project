
<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 0;
            margin: 0;
            display: flex;
        }
        
        .sidebar {
            width: 200px;
            min-height: 100vh;
            background-color: #333;
            color: #fff;
            padding: 20px;
            position: fixed;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .sidebar ul {
            list-style-type: none;
            padding: 0;
            margin: 0;
        }

        .sidebar ul li {
            margin-bottom: 10px;
        }

        .sidebar ul li a {
            color: #fff;
            text-decoration: none;
            display: block;
            padding: 10px;
            border-radius: 4px;
            transition: background-color 0.3s;
        }

        .sidebar ul li a:hover {
            background-color: #575757;
        }

        .sidebar ul li a.active {
            background-color: #444;
        }

        .main-content {
            margin-left: 220px;
            padding: 20px;
            flex: 1;
            background-color: #f4f4f4;
            min-height: 100vh;
        }

        .main-content h1 {
            margin-top: 0;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>Admin Dashboard</h2>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="addMovie.php">Add Movies</a></li>
            <li><a href="movie_details.php">Movie Details</a></li>
            <li><a href="users.php">Users</a></li>
            <li><a href="booking_details.php">Bookings</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>
    <div class="main-content">
        <h1>Welcome to the Admin Dashboard</h1>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var currentUrl = window.location.href;
            var navLinks = document.querySelectorAll(".sidebar ul li a");
            navLinks.forEach(function(link) {
                if (link.href === currentUrl) {
                    link.classList.add("active");
                }
            });
        });
    </script>
</body>
</html>
