<?php
session_start();
$registeredEmail = $_SESSION['registered_email'] ?? '';
?>
<form action="process_login.php" method="POST">
    <label for="email">Email:</label>
    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($registeredEmail); ?>" required>
    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required>
    <button type="submit">Login</button>
</form>
