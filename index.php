<?php
$insert = false;

if(isset($_POST['name'])){
    $server = "localhost";
    $username = "root";
    $password = "";
    $database = "travel website";

    $con = mysqli_connect($server, $username, $password, $database);

    if (!$con){
        die("Connection failed: " . mysqli_connect_error());
    }

    $name = $_POST["name"];
    $gender = $_POST["gender"];
    $age = $_POST["age"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $description = $_POST["description"];

    $sql = "INSERT INTO `travel website`.`travel` 
            (`name`, `age`, `gender`, `email`, `phone`, `description`, `datetime`) 
            VALUES ('$name', '$age', '$gender', '$email', '$phone', '$description', current_timestamp())";

    if($con->query($sql) == true){
        $insert = true;
    } else {
        echo "ERROR: $sql <br> $con->error";
    }

    $con->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Travel Booking</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">
    <h1>Travel Booking Form</h1>
    <p>Fill in your details to book your travel</p>

    <?php
    if($insert == true){
        echo "<p class='submitMsg'>Your booking has been submitted successfully.</p>";
    }
    ?>

    <form action="index.php" method="post">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="number" name="age" placeholder="Age" required>
        <input type="text" name="gender" placeholder="Gender" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="text" name="phone" placeholder="Phone Number" required>
        <textarea name="description" placeholder="Special Requirements" rows="5" required></textarea>

        <button class="btn">Submit Booking</button>
    </form>
</div>

</body>
</html>
