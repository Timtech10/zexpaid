<?php


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Investment Website Registration</title>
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
        .form-control, .form-select {
            background-color: #495057; /* Darker input fields */
            color: #ffffff; /* White text in input fields */
            border: 1px solid #6c757d; /* Border color */
        }
        .form-control::placeholder, .form-select::placeholder {
            color: #fff; /* White placeholder text */
            opacity: 0.7; /* Slightly transparent for placeholder */
        }
        .form-control:focus, .form-select:focus {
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
        small.text-muted {
            color: #adb5bd; /* Muted text color */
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
          <h3 class="text-center mb-4" style="color: #F4F4F4; font-size: 2rem; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 1rem;">Register</h3>
          <form action="./register_process.php" method="POST">
            <input type="hidden" name="referred_by" value="<?= htmlspecialchars($referred_by) ?>">
            
            <div class="mb-3">
                <label for="fullName" class="form-label">Full Name</label>
                <input type="text" class="form-control" id="fullname" name="fullname" placeholder="Enter your full name" required>
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Phone Number</label>
                <input type="tel" class="form-control" id="phone" name="phone" pattern="[0-9]{10,15}" placeholder="Enter your phone number" required>
                <small style="color: #FFD700;">Enter a valid phone number (10-15 digits).</small>
            </div>
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" placeholder="Choose a username" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Create a password" required>
            </div>
            <div class="mb-3">
                <label for="confirmPassword" class="form-label">Confirm Password</label>
                <input type="password" class="form-control" id="confirmpassword" name="confirmpassword" placeholder="Re-enter your password" required>
            </div>
            <div class="mb-3">
                <label for="role" class="form-label">Register As</label>
                <select class="form-select" id="role" name="role" required>
                    <option value="user">User </option>
                </select>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary">Register</button>
            </div>
        </form>

            <p class="text-center mt-3" style="color: #fff;">
                Already have an account? <a href="user_login.php" style="color: #fff;">Login here</a>
            </p>
        </div>
    </div>
</body>
</html>
