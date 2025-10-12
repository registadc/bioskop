<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Bioskop</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #0f172a;
            color: #f8fafc;
            line-height: 1.6;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        
        /* Login Container */
        .login-container {
            background-color: #1e293b;
            border-radius: 10px;
            padding: 40px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.4);
            border: 1px solid #334155;
            margin-top: 40px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: #e2e8f0;
            font-weight: 500;
            font-size: 16px;
        }
        
        .form-group input {
            width: 100%;
            padding: 14px;
            border: 1px solid #334155;
            border-radius: 5px;
            background-color: #0f172a;
            color: #e2e8f0;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #fbbf24;
            box-shadow: 0 0 0 2px rgba(251, 191, 36, 0.2);
        }
        
        .login-btn {
            width: 100%;
            padding: 14px;
            background-color: #fbbf24;
            color: #0f172a;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            font-size: 16px;
            transition: background-color 0.3s;
            margin-top: 10px;
            margin-bottom: 20px;
        }
        
        .login-btn:hover {
            background-color: #f59e0b;
        }
        
        .register-link {
            text-align: center;
            margin-top: 20px;
            color: #cbd5e1;
            font-size: 15px;
        }
        
        .register-link a {
            color: #fbbf24;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        .register-link a:hover {
            color: #f59e0b;
            text-decoration: underline;
        }
        
    </style>
</head>
<body>
    
    <div class="login-container">
        <h1>Register</h1>
        <form action="proses_login.php" method="post">

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" required>
            </div>
            
            <input type="submit" value="Login" class="login-btn">
            
            <div class="register-link">
                Sudah punya akun ? <a href="register.php">Login</a>
            </div>
        </form>
    </div>

</body>
</html>