<?php
session_start();
include '../inc/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, email, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($userId, $userEmail, $hashedPassword);
        $stmt->fetch();

        if (password_verify($password, $hashedPassword)) {
            $_SESSION['user_id'] = $userId;
            $_SESSION['email'] = $userEmail;

            header("Location: ../user/index.php");
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "No account found with that email.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body {
    background-color: #212529;
    color: #f8f9fa;
}

.container {
    max-width: 500px;
    margin-top: 80px;
}

.card {
    background-color: #343a40;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
}

.logo {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    display: block;
    margin: 0 auto 15px;
}

.form-control {
    background-color: #495057;
    color: #fff;
    border: 1px solid #6c757d;
}

.form-control::placeholder {
    color: #ddd;
}

.form-control:focus {
    background-color: #6c757d;
    color: #fff;
}

.btn-primary {
    border-radius: 25px;
}

/* Forgot password styling */
.forgot-link {
    display: block;
    text-align: right;
    margin-top: 8px;
    font-size: 13px;
    color: #ccc;
    text-decoration: none;
    transition: 0.3s;
}

.forgot-link:hover {
    color: #fff;
    text-decoration: underline;
}

/* Register section */
.register-text {
    text-align: center;
    margin-top: 20px;
    font-size: 14px;
    color: #ccc;
}

.register-text a {
    color: #0d6efd;
    text-decoration: none;
    font-weight: 500;
}

.register-text a:hover {
    text-decoration: underline;
}
</style>
</head>

<body>

<div class="container">
<div class="card">

<img src="../img/zexpaids.new.jpeg" class="logo">

<h4 class="text-center mb-4">User Login</h4>

<?php if (!empty($error)): ?>
<div class="alert alert-danger">
    <?= htmlspecialchars($error) ?>
</div>
<?php endif; ?>

<form method="POST">

<div class="mb-3">
<input type="email" class="form-control" name="email"
value="<?= isset($email) ? htmlspecialchars($email) : '' ?>"
placeholder="Enter Your Email" required>
</div>

<div class="mb-3">
<div class="input-group">
<input type="password" class="form-control" id="password"
name="password" placeholder="Enter your password" required>

<button type="button" class="btn btn-outline-secondary" id="togglePassword">
<i class="fas fa-eye"></i>
</button>
</div>

<!-- Forgot Password -->
<a href="forgot_password.php" class="forgot-link">
Forgot Password?
</a>

</div>

<div class="d-grid">
<button type="submit" class="btn btn-primary">Login</button>
</div>

</form>

<!-- Register Section -->
<div class="register-text">
Don’t have an account? 
<a href="user_register.php">Register here</a>
</div>

</div>
</div>

<script>
const togglePassword = document.getElementById('togglePassword');
const passwordField = document.getElementById('password');

togglePassword.addEventListener('click', function () {
    const type = passwordField.type === 'password' ? 'text' : 'password';
    passwordField.type = type;

    this.innerHTML = type === 'password'
        ? '<i class="fas fa-eye"></i>'
        : '<i class="fas fa-eye-slash"></i>';
});
</script>

</body>
</html>