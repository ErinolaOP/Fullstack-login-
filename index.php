<?php

//Starts continues an active session
session_start();

/*Array : Errors
Stores error messages that occur during login or register phase
This data is retrieved from the session
If no stored errors it will be filled with an empty string 
using the null coalescing operator
*/
$errors = [
    'login' => $_SESSION['login_error'] ?? '',
    'register'=> $_SESSION['register_error'] ??''

];

//Used to determine which form is active; login or register
$activeForm = $_SESSION['active_form'] ??'login';

//Used to remove all existing session variables however the session itself remains active
session_unset();

//Accepts one parameter called error and returns an error message of is not empty. Used to display error messages on the form
function showError($error) {
    return !empty($error)? "<p class='error-message'>$error</p>" : '';

}

//This function checks whether the giving form name, matches the active form. If it does it will return string 'activee'
function isActiveForm($forName, $activeForm){
    return $forName === $activeForm ? 'active' : '';
}


?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Full-Stack Login & Register Form With User & Admin Page</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">
        <div class="form-box <?= isActiveForm('login', $activeForm); ?>" id="login-form">
            <form action="Login.php" method="post">
                <h2>Login</h2>
                <?= showError($errors['login']); ?>   
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="login">Login</button>
                <p>Don't have an account? <a href="#" onclick="showForm('register-form')">Register</a></p>
            </form>
        </div>
    </div>

    
       <div class="form-box <?= isActiveForm('register', $activeForm); ?>" id="register-form">
            <form action="Login.php" method="post">
                <h2>Sign Up</h2>
                <?= showError($errors['register']); ?> 
                <input type="text" name="name" placeholder="Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <select name="role" required>
                    <option value="">--Select Role--</option>
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
                <button type="submit" name="register">Register</button>
                <p>Already have an account? <a href="#" onclick="showForm('login-form')">Login</a></p>
            </form>
        </div>
    </div>

    <script src="script.js"></script>
</body>



</html> 