<?php
include 'adlayout.php';
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Movie - Movie Ticket Booking System</title>
  <style>
    body {
    font-family: Arial, sans-serif;
    padding: 0;
    margin: 0;
    display: flex;
    background-color: #f4f4f4;
}

h1 {
    color: #333;
    margin-bottom: 10px;
}

form {
    background-color: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    width: 80%;
    height: 70%;
    max-width: 500px;
    margin: auto;
    margin-top: 30px;
}

label {
    display: block;
    margin-bottom: 8px;
    color: #333;
    font-weight: bold;
}

input[type="text"],
input[type="date"],
input[type="file"],
input[type="number"],
textarea {
    width: 100%;
    padding: 10px;
    margin-bottom: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    box-sizing: border-box;
    font-size: 16px;
}

textarea {
    resize: vertical;
    height: 100px;
}

input[type="submit"] {
    background-color: #4CAF50;
    color: white;
    border: none;
    padding: 10px 20px;
    cursor: pointer;
    border-radius: 4px;
    font-size: 16px;
    transition: background-color 0.3s ease;
}

input[type="submit"]:hover {
    background-color: #45a049;
}

input[type="submit"]:active {
    background-color: #3e8e41;
}

@media (max-width: 600px) {
    form {
        padding: 10px;
    }

    input[type="text"],
    input[type="date"],
    input[type="file"],
    textarea {
        font-size: 14px;
    }

    input[type="submit"] {
        font-size: 14px;
    }
}
  </style>
</head>
<body>
<?php
if(isset($_GET['movieid'])){
$movieid = $_GET['movieid'];

include("../config.php"); 
$sql = "SELECT * FROM movies WHERE Movie_id='$movieid'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

// Assign fetched values to variables
$umoviename = $row['Name'];
$ustartdate = $row['Start_date'];
$uenddate = $row['End_date'];
$udescription = $row['Description'];
$umovieimage = $row['Movie_img'];
$umovieprice = $row['Ticket_price'];

// Close database connection
mysqli_close($conn);
}
?>
  <form action="updatemovieprocess.php" method="POST">
    <legend><?php echo "<h2>EDIT $umoviename</h2>";?></legend>
    <input type="hidden" name="mid" value="<?= $movieid; ?>" readonly> <br>
    <label for="startDate">Start Date:</label>
    <input type="date" id="startDate" name="ustartDate" value="<?= $ustartdate; ?>" required><br>
    <label for="endDate">End Date:</label>
    <input type="date" id="endDate" name="uendDate" value="<?= $uenddate; ?>" required><br>
    <label for="description">Description:</label>
    <textarea id="description" name="udescription" required><?= $udescription; ?></textarea><br>
    <label for="movieName">Movie Name:</label>
    <input type="text" id="movieName" name="umovieName" value="<?= $umoviename; ?>" required><br>
    <label for="movieImage">Movie Image:</label>
    <input type="file" id="movieImage" name="umovieImage" required><br>
    <label for="moviePrice">Movie Ticket Price:</label>
    <input type="number" id="moviePrice" name="umoviePrice" value="<?= $umovieprice; ?>" required><br>
    <input type="submit" name="updatemovie" value="Update">
  </form>
</body>
</html>
