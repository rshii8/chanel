<?php include('server.php') ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            width: 100%;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('assets/img/front.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .form-container {
            position: relative;
            width: 400px;
            padding: 40px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(10px);
            border: 2px solid transparent;
            animation: glowBorder 8s linear infinite;
        }

        @keyframes glowBorder {
            0% { border-image: linear-gradient(45deg, #ff008c, #ffcd1e) 1; }
            25% { border-image: linear-gradient(45deg, #00f6ff, #00ffb3) 1; }
            50% { border-image: linear-gradient(45deg, #4dff00, #ffe600) 1; }
            75% { border-image: linear-gradient(45deg, #6a00ff, #00f6ff) 1; }
            100% { border-image: linear-gradient(45deg, #ff008c, #ffcd1e) 1; }
        }

        .form-container h2 {
            text-align: center;
            color:rgb(17, 247, 28);
            margin-bottom: 25px;
        }

        .input-group {
            margin-bottom: 15px;
        }

        .input-group label {
            color: #ffcd1e;
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }

        .input-group input {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 8px;
            outline: none;
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
        }

        .input-group input::placeholder {
            color: #e0e0e0;
        }

        .btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(45deg, #00c6ff, #0072ff);
            color: white;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .btn:hover {
            background: linear-gradient(45deg, #0072ff, #00c6ff);
        }

        p {
            text-align: center;
            margin-top: 15px;
            color: #ffffff;
        }

        p a {
            color: #ffcd1e;
            text-decoration: underline;
            font-weight: bold;
        }

        .error {
            background: rgba(255, 0, 0, 0.6);
            color: white;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 6px;
        }
    </style>
</head>
<body>

    <form method="post" action="register.php" class="form-container">
        <h2>Register</h2>

        <?php include('errors.php'); ?>

        <div class="input-group">
            <label>Username</label>
            <input type="text" name="username" placeholder="Enter username" value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>">
        </div>
        <div class="input-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="Enter email" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
        </div>
        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password_1" placeholder="Enter password">
        </div>
        <div class="input-group">
            <label>Confirm Password</label>
            <input type="password" name="password_2" placeholder="Confirm password">
        </div>
        <div class="input-group">
            <button type="submit" class="btn" name="reg_user">Register</button>
        </div>
        <p>Already a member? <a href="login.php">Login</a></p>
    </form>

</body>
</html>
