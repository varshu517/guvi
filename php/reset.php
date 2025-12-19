<?php
$conn = mysqli_connect("localhost","root","","guvi");

$email = strtolower(trim($_POST['email']));
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$sql = "UPDATE users SET password='$password' WHERE LOWER(email)='$email'";

if(mysqli_query($conn,$sql)){
    echo "success";
}else{
    echo "error";
}
?>
