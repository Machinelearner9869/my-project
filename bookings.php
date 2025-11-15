<?php
include 'config.php';

if(!isset($_SESSION['userid'])){
  echo"<script> window.location.href='login.php';</script>";
} else if(empty($_GET['movieid'])){
   echo'<script>alert("Comming Soon");</script>';
  }else{
   $movieid=$_GET['movieid'];
  }

?>
<!DOCTYPE html>
<html>
<head>
  <title>Bookings - Movie Ticket Booking</title>
  <style>


.form-container {
  max-width: 400px;
  height: 500px auto;
  margin: 0 auto;
  margin-top: 10px;
  padding: 20px;
  background-color: #f0f0f0;
  border: 1px solid #ccc;
  border-radius: 5px;
}
.form-container h1{
  text-align: center;
  margin-bottom: 10px;
  font-size: 30px;
}
.booking-form {
  width: 100%;
}

.form-group {
  margin-bottom: 10px;
}

label {
  font-weight: bold;
}

.book {
  width: 100%;
  padding: 10px;
  font-size: 16px;
  border: 1px solid #ccc;
  border-radius: 4px;
}

#seats,
#amount {
  width: calc(100% - 22px); /* Adjusted width to fit inside border */
  padding: 10px;
  font-size: 16px;
  border: 1px solid #ccc;
  border-radius: 4px;
}

.book_btn {
  background-color: #4caf50;
  color: white;
  border: none;
  padding: 10px;
  width:100%;      
  margin-top: 5px;
  font-size: 18px;
  cursor: pointer;
  border-radius: 4px;
}

.book_btn:hover {
  background-color: #45a049;
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .form-container {
    width: 100%;
    margin: 0;
    padding: 10px;
  }
}


  </style>
</head>
<body>
  
  <div class="form-container">
    <h1>Movie Booking Form</h1>
      <form class="booking-form" method="post" action="bookings.php">
      <input type="hidden" value="<?=$movieid?>" id="mo_id" name="mo_id"required><br><br>
        <div class="form-group">
          <label for="movie">Select Movie</label>
          <select id="movie" class="book" name="movie" required>
          <option value="#">Select</option>
          <?php 
              include("config.php");
              $sql = "SELECT Movie_id,Name FROM movies";
              $result = $conn->query($sql);
              while ($row = $result->fetch_assoc()) {
                $movieName = $row['Name'];
                echo "<option value='" . $row['Movie_id'] . "'>" . $row['Name'] . "</option>";
              }
              ?>
                </select><br><br>
        </div>
    <div class="form-group">
    <label for="date">Select Day</label>
    <?php 
      $date=date('d-m-y');
      $new_date = date('d-m-y', strtotime($date . ' +1 day'));
      ?>
    <select id="date" class="book" name="date" required>
      <option value="">Select</option>
      <option value="<?=$date?>"><?=$date?></option>
      <option value="<?=$new_date?>"><?=$new_date?></option>
    </select><br><br>
    </div>
    <div class="form-group">
    <label for="time">Select Time</label>
    <select id="time" class="book" name="time" required>
      <option value="">Select</option>
      <option value="12:15:00">12:15 PM</option>
      <option value="03:00:00">3 PM</option>
      <option value="6:30:00">6:30 PM</option>
      <option value="9:15:00">9:15 PM</option>
    </select><br><br>
    </div>
    <div class="form-group">
    <label for="seats">Number of Seats</label>
    <input type="number" id="seats" name="seats" min="1" required><br><br>
    </div>
    <div class="form-group">
    <label for="amount">Total Amount</label>
    <input type="number" id="amount" name="amount" required><br><br>
    </div>
    <input type="hidden" id="us_id" name="us_id" value="<?php echo $_SESSION[ 'userid']; ?>" required><br><br>
    <input type="submit" class="book_btn" name="buy" value="Book Now">

</form>
    </div>
</body>
</html>
  
<?php
if (isset($_POST["buy"])) {

    // Get form data
    $mid = $_POST["mo_id"];
    $mname=$_POST["movie"];
    $mdate = $_POST["date"];
    $mtime = $_POST["time"];
    $mseats = $_POST["seats"];
    $mtotal=$_POST["amount"];
    
    // Assuming you have a username stored in session
    $cuname=$_SESSION['userid'];

    // Assuming you have a database connection established
    


    // Prepare and execute the SQL statement using prepared statements to prevent SQL injection
    $sql = "INSERT INTO bookings (SN,Date, Time, Movie_id, u_id, Seats,Total_amount) 
        VALUES ('','$mdate', '$mtime', '$mid', '$cuname', '$mseats','$mtotal')";

// Execute the SQL statement
if ($conn->query($sql) === TRUE) {
  echo '<script>window.location.href="bill.php"; </script>';
} else {
    echo "Error: " . $conn->error;
}
}
?>
