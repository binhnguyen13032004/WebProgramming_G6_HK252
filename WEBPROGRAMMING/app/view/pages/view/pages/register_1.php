<?php
/*require 'db.php';
$error = '';
$success = '';*/

/*if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // 1. Input Validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters long.";
    } else {
        // 2. Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "Email is already registered.";
        } else {
            // 3. Hash Password (NEVER store plain text)
            // PASSWORD_DEFAULT currently uses bcrypt, which is highly secure
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // 4. Insert User
            $stmt = $pdo->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
            if ($stmt->execute([$email, $hashed_password])) {
                $success = "Registration successful! You can now login.";
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
    }
}*/
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="/WEBPROGRAMMING/app/view/pages/css/styles.css">
    <title>Register</title>
    
</head>
<body>

<div class="register-container">
    <h2>Register</h2>
    <div id="message"></div>

    <form id="register-form">
        <div class="form-group">
            <label for="name">Full name:</label>
            <input type="text" name="name" id="name" placeholder="Enter your full name" required>
        </div>

        <div class="form-group">
            <label for="role">I am registering as a(n):</label>
            <select name="role" id="role" required>
                <option value="" disabled selected>Select your role...</option>
                <option value="jobseeker">Jobseeker</option>
                <option value="employer">Employer</option>
                <option value="admin">Admin</option>
            </select>
        </div>

        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" placeholder="Enter your email" required>
        </div>
        
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" name="password" id="password" placeholder="Create a password" required>
        </div>

        <button type="submit">Register</button>
    </form>

    <div class="links-container">
        <a href="login_1.php">Already have an account? Login here</a>
    </div>
</div>

<script>
const messageEl = document.getElementById('message');
const registerForm = document.getElementById('register-form');

registerForm.addEventListener('submit', async (event) => {
    event.preventDefault();
    messageEl.textContent = '';

    const name = document.getElementById('name').value.trim();
    const role = document.getElementById('role').value;
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;

    const payload = { name, email, password, role };

    try {
        const response = await fetch('http://127.0.0.1:5001/register', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            credentials: 'include',
            body: JSON.stringify(payload)
        });

        const data = await response.json();
        if (response.ok) {
            messageEl.innerHTML = `<div class="success-message">${data.msg || 'Registered successfully!'}</div>`;
            setTimeout(() => {
                window.location.href = 'login_1.php';
            }, 1200);
        } else {
            messageEl.innerHTML = `<div class="error-message">${data.error || data.err || 'Registration failed.'}</div>`;
        }
    } catch (error) {
        messageEl.innerHTML = `<div class="error-message">Request failed: ${error.message}</div>`;
    }
});
</script>

</body>
</html>