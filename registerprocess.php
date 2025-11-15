<?php

include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $name = $_POST['name'];
    $address = $_POST['address'];
    $contact = $_POST['contact'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);
    $confirmPassword = md5($_POST['confirmPassword']);

    // Convert date format
    $dateObj = DateTime::createFromFormat('Y-m-d', $dob); // Since the input is in yyyy-mm-dd format
    $formattedDate = $dateObj->format('Y-m-d');

    // Validate form data
    if (empty($name) || empty($address) || empty($contact) || empty($dob) || empty($gender) || empty($email) || empty($password) || empty($confirmPassword)) {
        echo 'Please fill in all fields.';
    } else if ($password != $confirmPassword) {
        echo 'Passwords do not match.';
    } else {
        // Check if email or contact already exists
        $select = "SELECT Contact, Email FROM users WHERE Contact='$contact' OR Email='$email'";
        $stmt = mysqli_query($conn, $select);
        if (mysqli_num_rows($stmt) > 0) {
            echo '<script>alert("User already exists."); </script>'; 
            echo '<script>window.location.href="register.php"; </script>';
        } else {
            $dateObj = DateTime::createFromFormat('Y-m-d', $dob); 
            $formattedDate = $dateObj->format('Y-m-d');
            $sql = "INSERT INTO users (Name, Address, Contact, DOB, Gender, Email, Password) VALUES ('$name', '$address', '$contact', '$formattedDate', '$gender', '$email', '$password')";
            $smt = mysqli_query($conn, $sql) or die('Data insertion unsuccessful: ' . mysqli_error($conn));
            if ($smt) {
                echo '<script>alert("Data insertion is successful."); </script>'; 
                echo '<script>window.location.href="login.php"; </script>';
            } else {
                echo '<script>alert("Data insertion is unsuccessful."); </script>';
            }
        }
    }
}
?>
