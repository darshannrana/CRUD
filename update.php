<?php 

include 'connect.php';

$id = $_GET['id'];
$sql = "SELECT * from `crud` where id = $id";
$result = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($result);
$name = $row['name'];
$email = $row['email'];
$phone = $row['phone'];
$address = $row['address'];

if(isset($_POST['submit'])) {
  $name=$_POST['name'];
  $email=$_POST['email'];
  $phone=$_POST['phone'];
  $address=$_POST['address'];
  
  $sql = "UPDATE `crud` set id=$id, name='$name', email='$email', phone=$phone, address='$address'
  where id=$id";


  $result = mysqli_query($con, $sql);
  if ($result) {
    // echo "<div class='success-msg'>Data inserted successfully.</div>";
    header('location: display.php');
  } else {
    die(mysqli_error($con));
  }
}

?>


<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update</title>
    <link rel="stylesheet" href="userCreate.css">
  </head>
  <body>

    <p class="register-title">
      Action
    </p>
    
    <div class="container">
      <form method="post">
        <label>Name:</label>
        <input type="text" name="name" class="name-input" required placeholder="Enter Name" autocomplete="off"
        value = "<?php echo htmlspecialchars($name);?>">

        <label>Email:</label>
        <input type="email" name="email" class="email-input" placeholder="Enter Email" autocomplete="off" 
        value = <?php echo $email;?>>

        <label>Phone:</label> 
        <input type="text" name="phone" class="phone-input" placeholder="Enter Phone Number" autocomplete="off"
        value = <?php echo $phone;?>>

        <label>Address:</label>
        <input type="text" name="address" class="address-input" placeholder="Enter Address" autocomplete="off"
        value = <?php echo $address;?>>
        
        <input type="submit" value="Update" name="submit" class="submit-button">
      </form>

  </body>
</html>