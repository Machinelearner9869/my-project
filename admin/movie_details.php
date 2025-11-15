<?php
include '../config.php';
include 'adlayout.php';

// Fetch movies data from the database
$sql = "SELECT * FROM movies";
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
    padding: 0;
    margin: 0;
    display: flex;
    background-color: #f4f4f4;
}

h1 {
    text-align: center;
    color: #333;
    margin-top: 20px;
}

table {
    width: 80%;
    justify-content: center;
    margin: 10px auto;
    border-collapse: collapse;
    background-color: #fff;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

table thead {
    background-color: #333;
    color: #fff;
}

table th, table td {
    padding: 15px;
    text-align: left;
    border: 1px solid #ddd;
}

table th {
    font-weight: bold;
}

table tbody tr:nth-child(even) {
    background-color: #f9f9f9;
}

table tbody tr:hover {
    background-color: #f1f1f1;
}
table tbody .des{
    max-width: 400px;
    margin: 20px auto;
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
    background-color: #e53935;
}

button {
    border-radius: 5px;
    font-size: 16px;
}

</style>
</head>
<body>
    <h1>Movie Details</h1>
    <table>
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Movie Name</th>
                <th scope="col">Start Date</th>
                <th scope="col">End Date</th>
                <th scope="col">Movie Image</th>
                <th scope="col">Description</th>
                <th scope="col">Ticket Price</th>
                <th scope="col" colspan="2">Action</th>
            </tr>
        </thead>
        <tbody>
        <?php
        // Loop through each movie and display the data
        while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <tr>
                <th><?php echo $row['Movie_id']; ?></th>
                <td><?php echo $row['Name']; ?></td>
                <td><?php echo $row['Start_date']; ?></td>
                <td><?php echo $row['End_date']; ?></td>
                <td><?php echo $row['Movie_img']; ?></td>
                <td class="des"><?php echo $row['Description']; ?></td>
                <td><?php echo $row['Ticket_price']; ?></td>
                <th><button class="primary" onclick="window.location.href='./updatemovie.php?movieid=<?php echo $row['Movie_id']; ?>'">Update</button></th>
                <th><button class="danger" onclick="window.location.href='./deletemovie.php?movieid=<?php echo $row['Movie_id']; ?>'">Delete</button></th>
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
    
    