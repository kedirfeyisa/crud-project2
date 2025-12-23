<?php
include 'kadiir.php';
if (isset($_POST['submit'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $age = $_POST['age'];
    $departement = $_POST['departement'];
    $password = $_POST['password'];
    if (!empty($id)) {
        $sql = "UPDATE student SET 
                name='$name', 
                email='$email', 
                phone='$phone', 
                age='$age', 
                departement='$departement', 
                password='$password' 
                WHERE id='$id'";  
        $result = mysqli_query($conn, $sql);
        if($result){
            header('location: display.php');
            exit(); 
        } 
    }
}
?>
<html>
<head><title>Update Student</title></head>
<body>
    <form method="POST">
        ID of student to update:<br>
        <input type="text" name="id" placeholder="Enter existing ID" required><br>
        Name:<br>
        <input type="text" name="name" required><br>
        Email:<br>
        <input type="email" name="email" required><br>
        Phone:<br>
        <input type="number" name="phone" required><br>
        Department:<br>
        <input type="text" name="departement" required><br>
        Age:<br>
        <input type="number" name="age" required><br>
        Password:<br>
        <input type="password" name="password" required><br>
        <button type="submit" name="submit">Update Student</button>
    </form>
</body>
</html>