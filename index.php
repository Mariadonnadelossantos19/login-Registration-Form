<?php
session_start();
$errors =[
    'login'=> $_SESSION['login_error'] ?? '',
    'register' => $_SESSION['register_error'] ?? '',
];
$active_form = $_SESSION['active_form'] ?? 'login';
session_unset();
function showError($error){
    return !empty($error)? "<p class='error-message'>$error</p>":'';
}
function isActivateForm($formName, $activateForm){
    return $formName === $activateForm ? 'active' : '';

}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Authenticated Registration Form</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- You can add your CSS file here -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        

        <div class="form-box active" id="login-form" >
            <form action= "login_register.php" method="post">
                <h2>Login</h2>
                <?php echo showError($errors['login']); ?>
                <input type ="text" placeholder="Email" name="email" required>
                <input type="password" placeholder="Password" name="password" required>
                <button type="submit" name="login" >Login</button>
                <p>Don't have  an  account? <a href ="#" onclick="showForm('register-form')">Register</a></p>
        </form>
        </div>

        <div class="form-box" id="register-form" >
            <form action= "login_register.php" method="post">
                <h2>Register</h2>
                <?php echo showError($errors['register']); ?>
                <input type ="text" placeholder="Name" name="name" required>
                <input type ="email" placeholder="Email" name="email" required>
                <input type="password" placeholder="Password" name="password" required>
                <select name="role" required>
                    <option value="">Select Role</option>
                    <option value="student">User</option>
                    <option value="admin">Admin</option>
                </select>

                <button type="submit" name="register" >Register</button>
                <p>Already have an  Account? <a href ="#" onclick="showForm('login-form')">Login</a></p>
        </form>
        </div>
    </div>
    <script  src="script.js"></script>
</body>
</html>