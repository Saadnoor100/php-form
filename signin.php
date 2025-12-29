<?php
include "db.php"; // database connection

// Start session if needed
session_start();

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $pass  = $_POST['password'];

    // Prepare statement
    $stmt = $conn->prepare("SELECT password FROM students WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($dbPass);
        $stmt->fetch();

        if (password_verify($pass, $dbPass)) {
            // Correct credentials → redirect to index.html
            header("Location: index.html");
            exit;
        } else {
            $error = "Wrong Password";
        }
    } else {
        $error = "User Not Found";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign In</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f5f7fb; }
.card { border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); }
</style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center min-vh-100">
<div class="col-md-5">
<div class="card p-4">

<h3 class="text-center mb-4">Student Sign In</h3>

<?php if(isset($error)): ?>
<div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<form method="POST">
    <div class="mb-3">
        <input type="email" name="email" class="form-control" placeholder="Email" required>
    </div>

    <div class="mb-3">
        <input type="password" name="password" class="form-control" placeholder="Password" required>
    </div>

    <button type="submit" name="login" class="btn btn-success w-100">Sign In</button>
</form>

<p class="text-center mt-3">
    Don't have an account? <a href="signup.php">Sign Up</a>
</p>

</div>
</div>
</div>

</body>
</html>
