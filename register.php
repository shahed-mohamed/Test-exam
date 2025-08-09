<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=<if, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <fieldset style="width: 250px; margin: auto;">
        <legend>Register</legend>
        <form action="register.php" method="post">
            <label for="username">ID:</label><br>
            <input type="text" id="username" name="username" required><br><br>
            <label for="password">Password:</label><br>
            <input type="password" id="password" name="password" required><br><br>
            Confirm Password:<br>
            <input type="password" id="confirm_password" name="confirm_password" required><br><br>
          
            <label for ="name">Name:</label><br>
            <input type="text" id="name" name="name" required><br><br>
            <label for ="email">Email:</label><br>
            <input type="email" id="email" name="email" required><br><br>
          
            <label> User Type: <i> [User name]</label><br>
            <select id="usertype" name="usertype">
                <option value="admin">Admin</option>
                <option value="user">User</option> <br> <br>
                <option value="guest">Guest</option>
                <div>
            <input type="submit" value="Register">
            <a href="login.php">Login</a>
            </div>
        </fieldset>
        </form>
</body>
</html>

 
