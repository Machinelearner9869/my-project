<?php
if (isset($_POST["updatemovie"])) {
    // Retrieve form data
    $movieid = $_POST["mid"];
    $ustartdate = $_POST["ustartDate"];
    $uenddate = $_POST["uendDate"];
    $udescription = $_POST["udescription"];
    $umoviename = $_POST["umovieName"];
    $umovieimage = $_POST["umovieImage"];
    $umovieprice = $_POST["umoviePrice"];
    
    $currentdatetime = new DateTime();
    $startDateTime = new DateTime($ustartdate);
    $endDateTime = new DateTime($uenddate);
    
    if ($startDateTime <= $currentdatetime) {
        echo "<script>alert('Start date must be greater than current date');</script>";
        echo '<script>window.location.href="updatemovie.php?movieid=' . $movieid . '";</script>';
    } else if ($endDateTime <= $startDateTime) {
        echo "<script>alert('End date must be greater than start date');</script>";
        echo '<script>window.location.href="updatemovie.php?movieid=' . $movieid . '";</script>';
        exit;
    } else {
        include("../config.php");
        $sql = "UPDATE movies SET Name='$umoviename', Start_date='$ustartdate', End_date='$uenddate', Movie_img='$umovieimage', Description='$udescription', Ticket_price='$umovieprice' WHERE Movie_id='$movieid'";
        $qry = mysqli_query($conn, $sql) or die(mysqli_error($conn));
        if ($qry) {
            echo "<script>alert('Movie Record Updated.');</script>";
            echo "<script>window.location.href='movie_details.php';</script>";
        } else {
            echo "<script>alert('Movie Record cannot be updated.');</script>";
            echo "<script>window.location.href='movie_details.php';</script>";
        }
        mysqli_close($conn);
    }
}
?>
