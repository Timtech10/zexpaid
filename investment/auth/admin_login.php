<?php
session_start();
include '../inc/db.php'; // Include your database connection file

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Prepare SQL statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if user exists
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $user['password'])) {
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];

            // Redirect to user dashboard
            header("Location: ../admin/index.php");
            exit();
        } else {
            echo "Invalid password.";
        }
    } else {
        echo "No user found with that email.";
    }

    $stmt->close();
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #212529; /* Dark background */
            color: #f8f9fa; /* Light text color */
        }
        .container {
            max-width: 500px; /* Limit container width */
            margin-top: 100px; /* Center vertically */
        }
        .card {
            background-color: #343a40; /* Card background */
            border-radius: 15px; /* Rounded corners */
            padding: 20px; /* Padding inside card */
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5); /* Shadow effect */
        }
        .form-label {
            color: #fff; /* White label text */
        }
        .form-control {
            background-color: #495057; /* Darker input fields */
            color: #ffffff; /* White text in input fields */
            border: 1px solid #6c757d; /* Border color */
        }
        .form-control::placeholder {
            color: #fff; /* White placeholder text */
            opacity: 0.7; /* Slightly transparent for placeholder */
        }
        .form-control:focus {
            background-color: #6c757d; /* Lighter focus color */
            color: #ffffff; /* White text on focus */
            border-color: #80bdff; /* Bootstrap focus border color */
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25); /* Focus shadow */
        }
        .btn-primary {
            background-color: #007bff; /* Bootstrap primary color */
            border-color: #007bff; /* Bootstrap primary border color */
            border-radius: 25px; /* Rounded button */
        }
        .btn-primary:hover {
            background-color: #0056b3; /* Darker on hover */
            border-color: #0056b3; /* Darker border on hover */
        }
        a {
            color: #007bff; /* Link color */
        }
        a:hover {
            text-decoration: underline; /* Underline on hover */
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
          <h3 class="text-center mb-4" style="color: #F4F4F4; font-size: 2rem; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 1rem;">Admin~Login</h3>
          <form action="" method="POST">
            <div class="mb-3">
                <label for="username" class="form-label">Email</label>
                <input type="text" class="form-control" id="email" name="email" placeholder="Enter your email" required>
            </div>
           <div class="mb-3">
                <label for="password" class="form-label" style="color: #F4F4F4;">Password</label>
                <div class="input-group">
                    <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                    <button type="button" class="btn btn-outline-secondary" id="togglePassword" tabindex="-1" style="background-color: black; border: none;">
                        <i class="fas fa-eye" style="color: red;"></i>
                    </button>
                </div>
            </div>


            <div class="d-grid">
                <button type="submit" class="btn btn-primary">Login</button>
            </div>
          </form>
        </div>
    </div>

    <script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordField = document.getElementById('password');

    togglePassword.addEventListener('click', function () {
        // Toggle the type attribute
        const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordField.setAttribute('type', type);

        // Toggle the icon
        const eyeIcon = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
        this.innerHTML = eyeIcon;

        // Ensure the icon color matches the desired color
        this.querySelector('i').style.color = '#fff';
        });
    </script>


</body>
</html>
