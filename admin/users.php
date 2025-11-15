<?php
include '../config.php';
include 'adlayout.php';

// Fetch movies data from the database
$sql = "SELECT * FROM users";
$result = mysqli_query($conn, $sql);

// Check if any movies were found
if (mysqli_num_rows($result) > 0) {
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Document</title>
<style>

body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    display: flex;
    margin: 0;
    padding: 0;
}

h1 {
    text-align: center;
    color: #333;
    margin-top: 20px;
}

table {
    padding: 20px;
    width: 80%;
    margin: 10px auto ;
    justify-content: center;
    border-collapse: collapse;
    background-color: #fff;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}
table thead {
    background-color: #333;
    color: #fff;
}

th, td {
    padding: 10px;
    text-align: left;
    border: 1px solid #ddd;
}

th {
    font-weight: bold;
}

table tbody tr:nth-child(even) {
    background-color: #f9f9f9;
}

.des {
    color: #a1a1a1;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 150px;
}

button {
    border-radius: 5px;
    font-size: 16px;
}

button.primary {
    background-color: #4CAF50;
    color: white;
    border: none;
    padding: 10px 20px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

button.primary:hover {
    background-color: #45a049;
}

button.danger {
    background-color: #f44336;
    color: white;
    border: none;
    padding: 10px 20px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

button.danger:hover {
    background-color: #da190b;
}

</style>
</head>
<body>
    <h1>Movie Details</h1>
    <table>
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Name</th>
                <th scope="col">Address</th>
                <th scope="col">Contact</th>
                <th scope="col">DOB</th>
                <th scope="col">Gender</th>
                <th scope="col">Email</th>
                <th scope="col">Password</th>
                <th scope="col" colspan="2">Action</th>
            </tr>
        </thead>
        <tbody>
        <?php
        
        while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <tr>
                <td><?php echo $row['u_id']; ?></td>
                <td><?php echo $row['Name']; ?></td>
                <td><?php echo $row['Address']; ?></td>
                <td><?php echo $row['Contact']; ?></td>
                <td><?php echo $row['DOB']; ?></td>
                <td><?php echo $row['Gender']; ?></td>
                <td><?php echo $row['Email']; ?></td>
                <td class="des"><?php echo $row['Password']; ?></td>
                <th><button class="primary" onclick="window.location.href='./updateuser.php?uid=<?php echo $row['u_id']; ?>'">Update</button></th>
                <th><button class="danger"onclick="window.location.href='./deleteuser.php?uid=<?php echo $row['u_id']; ?>'">Delete</button></th>
            </tr>
            <?php
        }
        ?>
        </tbody>
    </table>
    <?php
} else {
    echo "No movies found.";
}

// Close the database connection
mysqli_close($conn);
?>
</body>
</html>
