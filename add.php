<?php

include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fn = $_POST['firstname'];
    $ln = $_POST['lastname'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];

    $query = "INSERT INTO users (firstname, lastname, email, contact) VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($connection, $query);
    mysqli_stmt_bind_param($stmt, "ssss", $fn, $ln, $email, $contact);
    mysqli_stmt_execute($stmt);

    header("Location: index.php");
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Add User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow col-md-6 mx-auto">
        <div class="card-body">

            <h3 class="mb-4">Add New User</h3>

            <form method="post">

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
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Contact Number</label>
                    <input type="text" name="contact" class="form-control" required>
                </div>

                <button class="btn btn-primary">Save</button>
                <a href="index.php" class="btn btn-secondary">Back</a>
            </form>

        </div>
    </div>
</div> 

</body>
</html>
 