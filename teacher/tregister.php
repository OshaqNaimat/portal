<?php include './tconfig.php';

$teachername = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
$phone = $_POST['number'];

$insert = "INSERT INTO teacher (Name,email,password,Phone) VALUES ('$teacher','$email','$password','$phone')" or die();


mysqli_query($connection,$insert);

// sessions





?>

