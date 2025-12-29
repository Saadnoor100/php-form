<?php
include "db.php";

if (isset($_POST['signup'])) {

    $name  = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $age   = trim($_POST['age']);
    $pass  = $_POST['password'];

    if ($name && $phone && $email && $age && $pass) {

        $hashed = password_hash($pass, PASSWORD_DEFAULT);

        $stmt = $conn->prepare(
            "INSERT INTO students (name, phone, email, password, age)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("ssssi", $name, $phone, $email, $hashed, $age);

        if ($stmt->execute()) {
            header("Location: signin.php");
            exit;
        } else {
            echo "Email already exists";
        }
    } else {
        echo "All fields required";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Sign Up</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container mt-5">
<div class="col-md-5 mx-auto card p-4">

<h3 class="text-center mb-3">Student Sign Up</h3>

<form method="POST">
    <input class="form-control mb-2" name="name" placeholder="Student Name" required>
    <input class="form-control mb-2" name="phone" placeholder="Phone" required>
    <input class="form-control mb-2" type="email" name="email" placeholder="Email" required>
    <input class="form-control mb-2" type="password" name="password" placeholder="Password" required>
    <input class="form-control mb-3" type="number" name="age" placeholder="Age" required>

    <button class="btn btn-primary w-100" name="signup">Sign Up</button>
</form>

</div>
</div>
</body>
</html>
