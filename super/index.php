<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In || YOUTH EMPOWERMENT AGAINST DRUGS (YEAD)</title>
    <link rel="stylesheet" href="../assets/vendors/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/vendors/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/oxpins.css">
    <style>
        body {
            background: #fdfaf5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            font-family: 'Catamaran', sans-serif;
        }

        .login-card {
            background: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        .login-card img {
            margin-bottom: 20px;
        }

        .login-card h2 {
            font-weight: 700;
            margin-bottom: 30px;
            color: #222;
        }

        .btn-login {
            background: #f15a24;
            color: #fff;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 8px;
            font-weight: 600;
            margin-top: 20px;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #d4491c;
            color: #fff;
        }

        .form-control {
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>
    <div class="login-card">
        <a href="../index.html"><img src="../assets/images/resources/logo-1.png" alt="YEAD Logo" width="120"></a>
        <h2>Sign In</h2>
        <form action="login_process.php" method="POST">
            <input type="email" name="email" class="form-control" placeholder="Email Address" required>
            <input type="password" name="password" class="form-control" placeholder="Password" required>
            <button type="submit" class="btn-login">Sign In</button>
        </form>
        <p class="mt-4"><a href="../index.html" class="text-muted">Return to Home</a></p>
    </div>
</body>

</html>