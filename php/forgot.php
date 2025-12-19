<?php
$conn = mysqli_connect("localhost","root","","guvi");

$email = strtolower(trim($_POST['email']));

$sql = "SELECT * FROM users WHERE LOWER(email)='$email'";
$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result)==1){
    echo "exists";
}else{
    echo "not_exists";
}
?>
