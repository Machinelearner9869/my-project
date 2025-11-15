<?php
include 'config.php';

if (isset($_POST['login'])) {

    // Retrieve form data
    $username =  $_POST['username'];
    $password =  $_POST['password'];
    $upass= md5($_POST['password']);
    $usertype =  $_POST['user_type'];
    // Check if the movie already exists
    if (empty($username) || empty($password)) {
        echo "Please fill in all fields.";
      } else if($usertype=='admin'){
        $select = "SELECT * FROM admin WHERE Admin_username = '$username' AND Admin_password='$password'";
        $stmt = mysqli_query($conn, $select) or die(mysqli_error($conn));
        if (mysqli_num_rows($stmt) > 0) {
            while($row=mysqli_fetch_array($stmt)){
                $usrid=$row['Admin_id'];
                $usrname=$row['Admin_username'];
                $pwd=$row['Admin_password'];
                $_SESSION["userid"]=$usrid;
                $_SESSION["username"]=$username;
                $_SESSION["accesstime"]=date("YmdhisaD");
                echo "<script>window.location.href='admin/dashboard.php';</script>";
        }
    }else {
            echo "Invalid username or password";
    }
    $conn->close();

}else{
    $select = "SELECT * FROM users WHERE Contact = '$username' AND Password='$upass'";
    $stmt = mysqli_query($conn, $select) or die(mysqli_error($conn));
    if (mysqli_num_rows($stmt) > 0) {
        while($row=mysqli_fetch_array($stmt)){
            $usrid=$row['u_id'];
            $usrname=$row['Contact'];
            $pwd=$row['Password'];
            $_SESSION["userid"]=$usrid;
            $_SESSION["username"]=$username;
            $_SESSION["accesstime"]=date("YmdhisaD");
            header("Location:home.php");
    }
}else {
        echo "<script>alert('Invalid username or password');</script>";
        echo "<script>window.location.href='login.php';</script>";
}
$conn->close();

}
}else{
    echo "Username and password is required";
}    
?>
