<?php
include 'config.php';

if (isset($_POST['Add'])) {

    
    $startDate = $_POST['startDate'];
    $endDate = $_POST['endDate'];
    $description = $_POST['description'];
    $movieName = $_POST['movieName'];
    $movieImage =  $_POST['movieImage'];
    $moviePrice =  $_POST['moviePrice'];

    // Check if the movie already exists
    $select = "SELECT Name, Movie_img FROM movies WHERE Name = '$movieName' AND Movie_img='$movieImage'";
    $stmt = mysqli_query($conn, $select);
    
    if (mysqli_num_rows($stmt) > 0) {
        echo '<script>alert("Movie already exists."); window.location.href="addMovie.php";</script>';
    } else {
        // Prepare and execute the SQL query to insert the movie details
        $sql = "INSERT INTO movies (Name, Start_Date, End_Date, Movie_img, Description,Ticket_price) VALUES ('$movieName', '$startDate', '$endDate', '$movieImage', '$description','$moviePrice')";
        
        if ($conn->query($sql) === TRUE) {
            echo '<script>alert("Movie added successfully."); </script>';
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
        echo'<script>window.location.href="dashboard.php";</script>';
    }

    // Close database connection
    $conn->close();
}
?>
