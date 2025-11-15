<?php
include 'adlayout.php';
?>
<!DOCTYPE html>
<html>
<head>
  <title>Registration</title>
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
input[type="email"],
input[type="password"],
textarea,select {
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
    input[type="email"],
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
if(isset($_GET['uid'])){
$userid = $_GET['uid'];

include("../config.php"); 
$sql = "SELECT * FROM users WHERE u_id='$userid'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$uuname = $row['Name'];
$uaddress = $row['Address'];
$ucontact = $row['Contact'];
$udob = $row['DOB'];
$ugender = $row['Gender'];
$uemail = $row['Email'];
$upass=$row['Password'];

// Close database connection
mysqli_close($conn);
}
?>
    <form method="post" name="myForm" action="updateuserprocess.php">
    <legend><?php echo "<h2>EDIT $uuname</h2>";?></legend>
    <input type="hidden" name="uid" value="<?= $userid; ?>" readonly> <br>
      <div class="formdesign" id="name">
      <label for="startDate">Name:</label>
      <input type="text" name="name"  class="box" value="<?= $uuname; ?>" required><b><span class="formerror"> </span></b>
  </div>
      <div class="formdesign" id="address">
      <label for="startDate">Address:</label>
      <input type="text"  name="address" class="box" value="<?= $uaddress; ?>" required><b><span class="formerror"> </span></b>
  </div>
        <div class="formdesign" id="contact">
        <label for="startDate">Contact:</label>
        <input type="text"  name="contact" class="box" value="<?= $ucontact; ?>" required><span class="formerror"> </span></b>
  </div>
        <div class="formdesign" id="dob">
        <label for="startDate">DOB:</label>
        <input type="date" name="dob" value="<?= $udob; ?>" required><b><span class="formerror"> </span></b>
  </div>
      <!-- /*<div class="formdesign" id="gender">
      <label for="startDate">Gender:</label>
      <select name="gender"  >
      <option value="">Select Gender</option>
        <option value="male">Male</option>
        <option value="female">Female</option>
      </select><b><span class="formerror"> </span></b>
      </div>*/ -->
      <div class="formdesign" id="email">
      <label for="startDate">Email:</label>
      <input type="email"  name="email" class="box" value="<?= $uemail; ?>" required><b><span class="formerror"> </span></b>
      </div>
      <div class="formdesign" id="pass">
      <label for="startDate">Password:</label>
      <input type="password"  name="password" class="box" value="<?= $upass; ?>" required><b><span class="formerror"> </span></b>
      </div>
      <input type="submit" class="btn" value="Update" name="updateuser">
    </form>
</body>
</html>
