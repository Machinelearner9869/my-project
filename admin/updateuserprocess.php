<?php

if(isset($_POST["updateuser"])){
    $userid = $_POST["uid"];
    $uuname = $_POST["name"];
    $uaddress = $_POST["address"];
    $ucontact = $_POST["contact"];
    $udob = $_POST["dob"];
    $uemail = $_POST["email"]; 
    $upass = $_POST["password"];

    include("config.php"); 
    $sql = "UPDATE users SET Name='$uuname', Address='$uaddress', Contact='$ucontact', DOB='$udob', Gender='$ugender', Email='$uemail',Password='$upass' WHERE u_id='$userid'";
    $qry = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    if($qry){
        echo "<script>alert('User record has been updated.');</script>";
        echo "<script>window.location.href='users.php';</script>";
    } else {
        
        echo "<script>alert('User record cannot be updated.');</script>";
        echo "<script>window.location.href='users.php';</script>";
    }
    mysqli_close($conn);
}
?>
