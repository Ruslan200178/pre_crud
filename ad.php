<?php
include "db.php";

if ($_SERVER['REQUEST_METHOD']=="POST"){

    $fn= $_POST ['firstname'];
    $ln= $_POST ['lastname'];
    $email= $_POST ['email'];
    $job= $_POST ['jobtitle'];
    
    $query = "INSERT INTO user (firstname, lastname, email, jobtitle) VALUES (?, ?, ?, ?)";
   
    $stmt =mysqli_prepare($connection, $query );
    mysqli_stmt_bind_param($stmt,"ssss", $fn, $ln, $email, $job );
    mysqli_stmt_execute($stmt);
    header(" location: index.php");
    exit;

    
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class= "card shadow">
            <div class="card-body">
               <h3>add new user</h3>
            <form class="post">
                <div class="mb-3">
                    <label class="form-label">First Name</label>
                    <input type="text" name="firstname" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Last Name</label>
                    <input type="text" name="lastname" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="text" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Job Title</label>
                    <input type="text" name="jobtitle" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary">Submit</button>
                <a href="index.php" class="btn btn-secondary">Back </a>
            </form>
            </div>
           
        </div>
    </div>
</body>
</html>