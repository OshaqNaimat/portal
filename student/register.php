<?php include './config.php';
$studentname = $_POST['name'];
$class = $_POST['class'];
$section = $_POST['Section'];
$studentid = $_POST['student_id'];
$password = $_POST['password'];

$insert = "INSERT INTO student (student_name,class,section,student_id,Password) VALUES ('$studentname','$class','$section','$studentid','$password')" or die();
mysqli_query($connection,$insert);

// assign login/ticket

header("Location :http://localhost:3000/index.php")
?>