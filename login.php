<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #000435;
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .login-container {
      background-color: #020307;
      padding: 20px;
      border-radius: 5px;
      box-shadow: 0 2px 5px rgba(255, 255, 255, 255);
      width: 300px;
      height: 350px;
    }

    .login-container h2 {
      text-align: center;
      color: white;
    }

    .login-container input[type="text"],
    .login-container input[type="password"] {
      width: 100%;
      padding: 10px;
      background-color: transparent;
      color: #ccc;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 4px;
      box-sizing: border-box;
    }
    .login-container select{
      padding: 4px;
      margin: 4px;
      margin-bottom: 20px;
      background-color: transparent;
      color: #ccc;
      width: 45%;
      border-radius: 5px;

    }
    .login-container button {
      padding: 10px;
      margin: 5px;
      margin-bottom: 20px;
      width: 100%;
      background-color:transparent;
      color: white;
      font-size: 20px;
      border: none;
      border-radius: 4px;
      box-shadow: 0 2px 5px rgba(255, 255, 255, 255);
      cursor: pointer;
    }

    .login-container button:hover {
      background-color: gray;
    }
.login-container a{
padding: 5px;
text-decoration: none;
color: blue;
}

.login-container a:hover{
  color:  #45a049;
}


  </style>
</head>
<body>
 
  <div class="login-container">
    <h2>Login</h2>
    <form method="post" action="admin/loginprocess2.php">
    <input type="text" placeholder="PhoneNumber" name="username" required>
    <input type="password" placeholder="Password" name="password" required>
    <select name="user_type">
        <option value="user">User</option>
        <option value="admin">Admin</option>
    </select>
    <button type="submit" name="login">Login</button>
    <a href="register.php">Create a new account ?</a>
</form>
  </div>
</body>
</html>
