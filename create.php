<?php 
    include "connect.php";

    if($_SERVER['REQUEST_METHOD']== 'POST'){
        $name=$_POST['name'];
        $lastname=$_POST['lname'];
        $email=$_POST['email'];
        
        

            $sql="INSERT INTO blog(name,lastname,email)
            VALUES('$name','$lastname','$email')";

            if($conn->query($sql)==TRUE){
                header("location: read.php");
            }
            else {
                echo "erorr".$conn->error;
            }
        }
    


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>My Users</h2>
    <a href="read.php">View users</a>
    <form method="post" action="">
        <input type="text" name="name" placeholder="Enter Name" required><br>
         <input type="text" name="lname" placeholder="Enter Lastname" required><br>
         <input type="email" name="email"  placeholder="Enter Email" required><br>
         <button type="submit">Add User</button>
</body>
</html>