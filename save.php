<?php

$con = mysqli_connect('localhost', 'root', '', 'travel');

$firstname = $_POST['fname'];
$password  = $_POST['password'];
$email     = $_POST['email'];
$city      = $_POST['city'];
$phone     = $_POST['phone'];

// Check if username already exists before inserting
$check = mysqli_query($con, "SELECT `fname` FROM `customer` WHERE fname='$firstname'");

if (mysqli_num_rows($check) > 0) {
    ?>
    <script type="text/javascript">
        alert("Username already taken. Please choose a different username.");
        window.history.back();
    </script>
    <?php
} else {
    $sql = "INSERT INTO `customer`(`id`,`fname`,`password`,`email`,`city`,`phone`) VALUES (0,'$firstname','$password','$email','$city','$phone')";
    $result = mysqli_query($con, $sql);

    if ($result) {
        if ($firstname == "admin" && $password == "ad123") {
            header("location:admin.php");
        } else {
            header("location:mainPage.html");
        }
    } else {
        ?>
        <script type="text/javascript">
            alert("Registration failed. Please try again.");
            window.history.back();
        </script>
        <?php
    }
}

?>
