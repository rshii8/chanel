<?php include('server.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>

  <meta charset="UTF-8">
  <title>Login</title>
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
      width: 100%;
      max-width: 400px;
      padding: 40px;
      border-radius: 16px;
      background: rgba(255, 255, 255, 0.08);
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
      backdrop-filter: blur(12px);
      border: 3px solid transparent;
      animation: glowBorder 6s linear infinite;
    }

    @keyframes glowBorder {
      0%   { border-image: linear-gradient(45deg, #ff00cc, #3333ff) 1; }
      25%  { border-image: linear-gradient(45deg, #00fff0, #00ff8c) 1; }
      50%  { border-image: linear-gradient(45deg, #ffe600, #ff4d00) 1; }
      75%  { border-image: linear-gradient(45deg, #8a2be2, #00c3ff) 1; }
      100% { border-image: linear-gradient(45deg, #ff00cc, #3333ff) 1; }
    }

    .form-container h2 {
      text-align: center;
      color:rgb(87, 238, 0);
      margin-bottom: 25px;
    }

    .input-group {
      margin-bottom: 20px;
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
      background: rgba(255, 255, 255, 0.2);
      color: white;
    }

    .input-group input::placeholder {
      color: #dddddd;
    }

    .btn {
      width: 100%;
      padding: 10px;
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
      color: #fff;
    }

    p a {
        color: #ffcd1e;
      text-decoration: underline;
    }

    .error {
            background: rgba(255, 0, 0, 0.6);
            color: white;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 6px;
        }
    .success {
      background-color: rgba(40, 167, 69, 0.8);
      color: white;
      padding: 10px;
      border-radius: 5px;
      margin-bottom: 10px;
      text-align: center;
    }

    @media (max-width: 480px) {
      .form-container {
        padding: 30px 20px;
      }
    }
  </style>
</head>
<body>

  <div class="form-container">
    <h2>Login</h2>

    <form method="post" action="login.php">
      <?php if (isset($_SESSION['success'])) : ?>
        <div class="success">
          <?php
          echo $_SESSION['success'];
          unset($_SESSION['success']);
          ?>
        </div>
      <?php endif; ?>

      <?php include('errors.php'); ?>

      <div class="input-group">
        <label>Username</label>
        <input type="text" name="username" placeholder="Enter username" value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>">
      </div>
      <div class="input-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="Enter password">
      </div>
      <div class="input-group">
        <button type="submit" class="btn" name="login_user">Login</button>
      </div>
      <p>
        Not yet a member? <a href="register.php">Sign up</a>
      </p>
    </form>
  </div>

</body>
</html>
