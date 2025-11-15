<?php
include '../config.php';

if (isset($_POST['Add'])) {

    
    $startDate = $_POST['startDate'];
    $endDate = $_POST['endDate'];
    $description = $_POST['description'];
    $movieName = $_POST['movieName'];
    $movieImage =  $_POST['movieImage'];
    $moviePrice =  $_POST['moviePrice'];
    $currentdatetime= new DateTime();
    $startDateTime = new DateTime($startDate);
    $endDateTime = new DateTime($endDate);
     if($startDateTime<=$currentdatetime){
        echo "<script>alert('Start date must be greater than current date');</script>";
        echo'<script>window.location.href="addMovie.php";</script>';
     }
    else if ($endDateTime <= $startDateTime) {
        echo "<script>alert('End date must be greater than start date');</script>";
        echo'<script>window.location.href="addMovie.php";</script>';
        exit;
    }else{
    $select = "SELECT Name, Movie_img FROM movies WHERE Name = '$movieName' AND Movie_img='$movieImage'";
    $stmt = mysqli_query($conn, $select);
    
    if (mysqli_num_rows($stmt) > 0) {
        echo '<script>alert("Movie already exists."); window.location.href="addMovie.php";</script>';
    } else {
        $sql = "INSERT INTO movies (Name, Start_Date, End_Date, Movie_img, Description,Ticket_price) VALUES ('$movieName', '$startDate', '$endDate', '$movieImage', '$description','$moviePrice')";
        
        if ($conn->query($sql) === TRUE) {
            echo '<script>alert("Movie added successfully."); </script>';
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
        echo'<script>window.location.href="addMovie.php";</script>';
    }

    $conn->close();
}
}
?>
