<?php
$conn = mysqli_connect("localhost","root","","obcianal");
if(!$conn){
die("connection failed");
}
$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM ban WHERE email='$email' AND password='$password'";
$result = mysqli_query($conn,$sql);
if(mysqli_num_rows($result)>0){
header ("location: welcome.html");
exit();
}else{
    echo"login failed";
} 
    mysqli_close($conn);
    ?>