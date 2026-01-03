<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SSEC</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
       body {
            height: 100vh;
            margin: 0;

            /* Set only the image as background */
            background: url("{{ asset('assets/images/white-logo.png') }}") no-repeat center center;
            background-size: cover;

            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card {
            width: 380px;
            background: rgba(255, 255, 255, 0.92);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            backdrop-filter: blur(5px);
        }

        .logo img {
            width: 160px;
            display: block;
            margin: 0 auto 20px auto;
        }

        .btn-primary {
            padding: 10px;
            font-weight: 600;
        }

        .form-control {
            padding: 12px;
        }
    </style>
</head>

<body>

    <div class="login-card">
        
        <!-- LOGO -->
        <div class="logo">
            <img src="{{ asset('assets/img/new-images/logo-full.webp') }}" >
        </div>

        <h4 class="text-center mb-3">Welcome Back</h4>

        <form method="POST" action="{{ route('login.check') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" class="form-control" name="email" required placeholder="Enter your email">
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" class="form-control" name="password" required placeholder="Enter your password">
            </div>

            <div class="d-flex justify-content-between mb-3">
                <div>
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Remember me</label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
