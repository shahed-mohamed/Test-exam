<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <fieldset style="width: 250px; margin: auto;">
        <legend>Login</legend>
        <form action="login.php" method="post">
            <label for="username"> User ID:</label><br>
            <input type="text" id="username" name="username" required><br><br>
            <label for="password">Password:</label><br>
            <input type="password" id="password" name="password" required><br><br>
        
        </form>
        <br>
         
            <label for="remember_me">
                <input type="checkbox" id="remember_me" name="remember_me"> Remember Me
            </label>
    
           <div>
                <input type="submit" value="Login">
                <a href="register.php">Register</a>
            </div>
    </fieldset> 

</body>
</html>