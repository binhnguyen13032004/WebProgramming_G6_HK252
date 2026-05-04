<?php
/*require 'db.php';
$error = '';

// If user is already logged in, redirect them away from the login page
if (isset($_SESSION['user_id'])) {
    header("Location: public/index.php"); // Or search.php
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Fetch user by email
    $stmt = $pdo->prepare("SELECT id, password FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // password_verify() safely compares the plain text input against the hashed DB entry
    if ($user && password_verify($password, $user['password'])) {
        // Login Success! Set session variables.
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email'] = $email;
        
        header("Location: public/index.php"); // Redirect to a protected page
        exit;
    } else {
        $error = "Invalid email or password.";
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
    <title>Login</title>
    
</head>
<body>

<div class="login-container">
    <h2>Login</h2>
    <div id="message"></div>

    <form id="login-form">
        <div class="form-group">
            <label for="role">Login as:</label>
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
            <input type="password" name="password" id="password" placeholder="Enter your password" required>
        </div>

        <button type="submit">Login</button>
    </form>

    <div class="links-container">
        <a href="register_1.php">Need an account? Register</a>
        <span class="links-separator">|</span>
        <a href="#">Forgot Password?</a>
    </div>
</div>

<script>
const messageEl = document.getElementById('message');
const loginForm = document.getElementById('login-form');

loginForm.addEventListener('submit', async (event) => {
    event.preventDefault();
    messageEl.textContent = '';

    const role = document.getElementById('role').value;
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;

    const payload = { email, password, role };

    try {
        const response = await fetch('http://127.0.0.1:5001/login', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            credentials: 'include',
            body: JSON.stringify(payload)
        });

        const data = await response.json();
        if (response.ok) {
            messageEl.innerHTML = `<div class="success-message">${data.msg || 'Logged in successfully!'}</div>`;
            setTimeout(() => {
                let redirectUrl = '/WEBPROGRAMMING/public/index.php';
                if (role === 'admin') {
                    redirectUrl = 'admin/dashboard.php';
                } else if (role === 'employer') {
                    redirectUrl = 'job_vacancy.php';
                }
                window.location.href = redirectUrl;
            }, 1200);
        } else {
            messageEl.innerHTML = `<div class="error-message">${data.error || data.msg || 'Login failed.'}</div>`;
        }
    } catch (error) {
        messageEl.innerHTML = `<div class="error-message">Request failed: ${error.message}</div>`;
    }
});
</script>

</body>
</html>