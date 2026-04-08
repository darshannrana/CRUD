<?php 

include 'connect.php';

// Function to validate and sanitize input
function validateInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

if(isset($_POST['submit'])) {
    $errors = [];
    $name = $email = $phone = $address = '';

    // Name validation - NOW ALLOWS NUMBERS
    if (empty($_POST["name"])) {
        $errors[] = "Name is required";
    } else {
        $name = validateInput($_POST["name"]);
        if (!preg_match("/^[a-zA-Z0-9 ]*$/", $name)) {
            $errors[] = "Only letters, numbers and spaces allowed in name";
        }
    }

    // Email validation
    if (empty($_POST["email"])) {
        $errors[] = "Email is required";
    } else {
        $email = validateInput($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid email format";
        }
    }

    // Phone validation
    if (empty($_POST["phone"])) {
        $errors[] = "Phone number is required";
    } else {
        $phone = validateInput($_POST["phone"]);
        if (!preg_match("/^\d{10}$/", $phone)) {
            $errors[] = "Invalid phone number (must be 10 digits)";
        }
    }

    // Address validation
    if (empty($_POST["address"])) {
        $errors[] = "Address is required";
    } else {
        $address = validateInput($_POST["address"]);
    }

    // If no errors, insert
    if (empty($errors)) {

        $stmt = $con->prepare("INSERT INTO `crud` (`name`, `email`, `phone`, `address`) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $phone, $address);

        if ($stmt->execute()) {
            echo "<div class='success-msg'>Data inserted successfully.</div>";
        } else {
            echo "<div class='error-msg'>Insert error: " . $stmt->error . "</div>";
        }

        $stmt->close();

    } else {
        foreach ($errors as $error) {
            echo "<div class='error-msg'>Error: " . $error . "</div>";
        }
    }
}

?>


<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Operation</title>
    <link rel="stylesheet" href="userCreate.css">
    <style>

    body {
      font-family: Arial, Helvetica, sans-serif;
      background-color: #f4f6f9;
    }

    .register-title {
      margin-top: 80px;
      font-weight: 700;
      font-size: 28px;
      text-align: center;
    }

    input {
      display: block;
      width: 100%;
      margin: 5px 0;
      padding: 10px;
      box-sizing: border-box;
      border-radius: 4px;
      border: none;
    }

    .container {
      color: white;
      margin: auto;
      width: 40%;
      padding: 30px 20px;
      background-color: rgb(0, 0, 0);
      border-radius: 8px;
    }

    .submit-button {
      margin-top: 15px;
      background-color: rgb(255, 255, 255);
      color: rgb(0, 0, 0);
      border: none;
      padding: 10px;
      font-size: 16px;
      border-radius: 30px;
      cursor: pointer;
      transition: background-color 0.15s;
    }

    .submit-button:hover, .review-btn:hover, .reset-btn:hover {
      background-color: rgb(187, 187, 187);
    }

    .customize-section {
      display: flex;
      justify-content: center;
      gap: 20px;
      margin: 20px auto 0;
      width: 50%;

    }

    .review-btn, .reset-btn {
      display: inline-block;
      padding: 12px 24px;
      background: rgb(255, 255, 255);
      color: rgb(0, 0, 0);
      text-decoration: none;
      border-radius: 20px;
      box-sizing: border-box;       
      transition: background-color 0.15s;                                                                
    }

    .success-msg, .error-msg {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      background-color: rgb(38, 157, 14);
      color: white;
      text-align: center;
      margin-left: auto;
      margin-right: auto;
      align-items: center;
      padding: 20px;
    }

    .error-msg {
      background-color: red;
    }

    </style>
  </head>
  <body>

    <p class="register-title">Register</p>
    
    <div class="container">
      
      <form method="post">
        <label>Name:</label>
        <input type="text" name="name" class="name-input" required placeholder="Enter Name" autocomplete="off">
        
        <label>Email:</label>
        <input type="email" name="email" class="email-input" placeholder="Enter Email" autocomplete="off">
        
        <label>Phone:</label> 
        <input type="text" name="phone" class="phone-input" placeholder="Enter Phone Number" autocomplete="off">
        
        <label>Address:</label>
        <input type="text" name="address" class="address-input" placeholder="Enter Address" autocomplete="off">
        
        <input type="submit" value="Submit" name="submit" class="submit-button">
      </form>

      <div class="customize-section">
        <a href="display.php" class="review-btn">Review</a>
        <a href="user.php" class="reset-btn">Reset</a>
      </div>
    </div>

  </body>
</html>