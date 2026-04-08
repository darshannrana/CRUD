<?php
    include 'connect.php';
?>

<!--HTML-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f4f6f9;
        }

        .heading {
            display: flex;
            width: 80%;
            justify-content: space-between;
            padding: 10px;
            align-items: center;
            margin-left: auto;
            margin-right: auto;
            margin-bottom: 0;
        }

        .insert-button {
            background-color: black;
            color: white;
            border: none;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 4px;
        }

        .container {
            display: flex;
            width: 80%;
            justify-content: center;
            margin-left: auto;
            margin-right: auto;
            padding: 10px;
            background-color: white;
            border-width: 1px;
            border-style: solid;
            border-color: rgb(160, 160, 160);
            border-radius: 6px;
            margin-top: 0;
        }
    
        table, td, th{
            border-width: 1px;
            border-style: solid;
            border-color: rgb(187, 187, 187);
            border-collapse: collapse;
            border-spacing: 0;
        }

        th {
            font-weight: 700;
            padding: 10px 0;
            text-align: left;
            padding-left: 5px;
        }

        td {
        padding: 8px;
        }

        tr:nth-child(even) {
            background-color: rgb(211, 211, 211);
        }

        .update-btn {
            background-color: rgb(0, 98, 255);;
            color: white;
            text-decoration: none;
            padding: 5px 10px;
            font-size: 12px;
            border-radius: 4px;
        }

        .delete-btn {
            background-color: rgb(255, 0, 0);;
            color: white;
            text-decoration: none;
            padding: 5px 10px;
            font-size: 12px;
            border-radius: 4px;
        }

    </style>
</head>
<body>

    <div class="heading">
    <h2 class="title">Users List</h2>

    <a href="user.php" class="insert-button">Insert New Data</a>
    </div>

    <div class="container">
        <table style="width: 100%;">
        <tr>
            <th>ID</th>
            <th style="width: 20%;">Name</th>
            <th style="width: 20%;">Email</th>
            <th>Phone</th>
            <th style="width: 20%;">Address</th>
            <th style="width: 20%;">Action</th>
        </tr>
        <?php

            $sql = "SELECT * FROM `crud`";
            $result = mysqli_query($con, $sql);

            if ($result) {
                if (mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
                        $id = $row['id'];
                        $name = $row['name'];
                        $email = $row['email'];
                        $phone = $row['phone'];
                        $address = $row['address'];

                        echo '<tr>
                            <td>'.$id.'</td>
                            <td>'.$name.'</td>
                            <td>'.$email.'</td>
                            <td>'.$phone.'</td>
                            <td>'.$address.'</td>
                            <td>
                                <a href="update.php?id='.$id.'" class="update-btn" title="Update ID: '.$id.'">Update</a>
                                <a href="delete.php?id='.$id.'" class="delete-btn" title="Delete ID: '.$id.'" 
                                onclick="return confirm(\'Are you sure you want to delete ID: '.$id.'?\')">Delete</a>
                            </td>
                        </tr>';
                    }
                } else {
                    echo "<tr><td colspan='6'>No users found</td></tr>";
                }
            } else {
                echo "<tr><td colspan='6' style='color:red;'>Error: " . mysqli_error($con) . "</td></tr>";
            }
        ?>
        </table>
    </div>
    
</body>
</html>