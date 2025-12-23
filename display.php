<?php 
include 'kadiir.php';
 ?>
<h2>Registered Students</h2>
<a href="user.php">Add New Student</a>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>phone</th>
        <th>age</th>
        <th>departement</th>
        <th>password</th>
        <th>Actions</th>
    </tr>
    <?php
$sql ="select * from student";
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
           $id=$row['id'];
           $name=$row['name'];
           $email=$row['email'];
           $phone=$row['phone'];
           $age=$row['age'];
           $departement=$row['departement'];
           $password=$row['password'];
        echo "<tr>
            <td>$id</td>
            <td>$name</td>
            <td>$email</td>
            <td>$phone</td>
            <td>$age</td>
            <td>$departement</td>
            <td>$password</td>
            <td>
        <a href='update.php?updateid=$id'><button style='background-color:green;'>update</button></a>  
          <a href='delete.php?deleteid=$id'><button style='background-color:red;'>Delete</button></a>
            </td>
        </tr>";
    }
    ?>
</table>