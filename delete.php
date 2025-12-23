<?php
include 'kadiir.php'; 
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
if(isset($_GET['deleteid'])){
    $id = $_GET['deleteid'];
    $stmt = $conn->prepare("DELETE FROM student WHERE id = ?");
    $stmt->bind_param("i", $id); 

    if($stmt->execute()){
        header('location:display.php');
        exit();
    } 
}
?>