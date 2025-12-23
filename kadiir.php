<?php
$host='localhost';
$username='root';
$password='';
$conn =mysqli_connect($host,$username,$password,'college_db');
if($conn){
echo "connected successfully";
}else{
die(mysqli_error($conn));
}

?>
