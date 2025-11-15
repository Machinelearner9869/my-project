<?php
include 'config.php';
include 'adlayout.php';

// Fetch movies data from the database
$sql = "SELECT * FROM bookings";
$result = mysqli_query($conn, $sql);

// Check if any movies were found
if (mysqli_num_rows($result) > 0) {
    ?><!DOCTYPE html>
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
    <h1>Booking Details</h1>
    <table>
        <thead>
            <tr>
                <th>SN</th>
                <th>Date</th>
                <th>Time</th>
                <th>Movie_id</th>
                <th>User_id</th>
                <th>Seats</th>
                <th>Total Amount</th>
                <th >Action</th>
                
        </thead>
        <tbody>
        <?php
        // Loop through each movie and display the data
        while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <tr>
                <td><?php echo $row['SN']; ?></td>
                <td><?php echo $row['Date']; ?></td>
                <td><?php echo $row['Time']; ?></td>
                <td><?php echo $row['Movie_id']; ?></td>
                <td><?php echo $row['u_id']; ?></td>
                <td><?php echo $row['Seats']; ?></td>
                <td><?php echo $row['Total_amount']; ?></td>
                <th><button class="danger" onclick="window.location.href='./deletebooking.php?bid=<?php echo $row['SN']; ?>'">Delete</button></th>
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