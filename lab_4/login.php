<?php
session_start();
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = htmlspecialchars(trim($_POST['email']));
    $password = $_POST['password'];
    $stmt = $conn->prepare("SELECT id, password FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($id, $hashed_password);
    $stmt->fetch();
    if($stmt->num_rows>0 && password_verify($password, $hashed_password)){
        $_SESSION['user_id']=$id;
        header("Location: dashboard.php");
        exit;
    } else $error="Invalid email or password!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login</title>
<style>
body {font-family: Inter,sans-serif; background:#f7fafc; padding:50px;}
form {max-width:400px; margin:auto; background:#fff; padding:20px; border-radius:10px; box-shadow:0 4px 12px rgba(0,0,0,0.1);}
input {width:100%; padding:10px; margin:8px 0; border-radius:6px; border:1px solid #ccc;}
button {padding:10px; width:100%; background:#2563eb; color:white; border:none; border-radius:6px; cursor:pointer;}
.error {color:red;}
</style>
</head>
<body>
<h2>Login</h2>
<?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
<form method="POST">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>
</form>
<p>Don't have an account? <a href="register.php">Register</a></p>
</body>
</html>
