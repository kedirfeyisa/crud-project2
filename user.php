<?php
include 'kadiir.php';
if (isset($_POST['submit'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $age = $_POST['age'];
    $departement= $_POST['departement'];
    $password = $_POST['password'];
if ($id !="" || $name !="" || $email !="" || $phone !="" || $age !="" || $departement !="" || $password !="" ){
    $sql = "INSERT INTO student (id,name, email, phone,age, departement,password) VALUES ('$id','$name', '$email', '$phone','$age', '$departement','$password')";  
 $result =mysqli_query($conn, $sql);
      if($result){
               header('location:display.php');
             }
     else {
        die(mysqli_error($conn));
    }
}
else{
echo "all field not empty";
}
}
?>
<html>
<head>
<title>registration</title>
</head>
<body>
<form method="POST">
id:<br>
    <input type="text" name="id" placeholder="enter id" required><br>
name of student:<br>
    <input type="text" name="name" placeholder="Full Name" required><br>
Email:<br>
    <input type="email" name="email" placeholder="enter email" required><br>
phone:<br>
    <input type="number" name="phone" placeholder="enter number" required><br>
Departement:<br>
    <input type="text" name="departement" placeholder="enter departement" required><br>
age of student:<br>
    <input type="number" name="age" placeholder="enter age" required><br>
password:<br>
    <input type="password" name="password" placeholder="enter password" required><br>
    <button type="submit" name="submit">Register Student</button>
</form>
</body>
</html>
