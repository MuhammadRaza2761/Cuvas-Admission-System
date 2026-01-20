<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CUVAS - Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f5f5f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-container {
            max-width: 400px;
            margin: 80px auto;
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        .login-title {
            color: #800000;
            margin-bottom: 30px;
            text-align: center;
        }
        .form-control:focus {
            border-color: #800000;
            box-shadow: 0 0 0 0.2rem rgba(128, 0, 0, 0.25);
        }
        .btn-custom {
            background-color: #800000;
            color: #fff;
            width: 100%;
        }
        .btn-custom:hover {
            background-color: #a52a2a;
        }
        .footer {
            background-color: #343a40;
            color: #ccc;
            padding: 20px;
            margin-top: 50px;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <h2 class="login-title">Create Account</h2>
        <form method="POST" action="{{ url('register') }}">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Full Name</label>
                <input type="text" name="fullname" class="form-control" id="name" placeholder="Enter your full name" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input type="email" name="email" class="form-control" id="email" placeholder="Enter your email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" class="form-control" id="password" placeholder="Enter your password" required>
            </div>
            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirm Password</label>
                <input type="password" name="cpassword" class="form-control" id="password_confirmation" placeholder="Confirm your password" required>
            </div>
            <button type="submit" class="btn btn-custom">Register</button>
        </form>
        <div class="mt-3 text-center">
            <small>Already have an account? <a href="{{ url('login') }}">Sign In here</a></small>
        </div>
    </div>

    <footer class="footer text-center">
        <p>&copy; {{ date('Y') }} CUVAS Admission System. All Rights Reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
