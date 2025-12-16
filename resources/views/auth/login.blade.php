<!DOCTYPE html>
<html lang="en" class="h-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TaskinAja</title>

    <!-- Favicon icon -->
    <link rel="shortcut icon" href="{{ asset('images/favicon.ico') }}" type="image/x-icon">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        /* Animated Background Pattern */
        body::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.08'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            animation: patternMove 30s linear infinite;
        }

        @keyframes patternMove {
            0% { background-position: 0 0; }
            100% { background-position: 60px 60px; }
        }

        /* Floating Shapes */
        .floating-shapes {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            pointer-events: none;
        }

        .shape {
            position: absolute;
            opacity: 0.15;
            animation: float 20s infinite ease-in-out;
        }

        .shape-1 {
            width: 120px;
            height: 120px;
            background: white;
            border-radius: 50%;
            top: 10%;
            left: 10%;
            animation-delay: 0s;
        }

        .shape-2 {
            width: 80px;
            height: 80px;
            background: #ffd93d;
            border-radius: 25px;
            top: 70%;
            right: 15%;
            animation-delay: 2s;
            transform: rotate(45deg);
        }

        .shape-3 {
            width: 150px;
            height: 150px;
            background: #6bcf7f;
            border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
            bottom: 15%;
            left: 15%;
            animation-delay: 4s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            25% { transform: translateY(-40px) rotate(5deg); }
            50% { transform: translateY(-80px) rotate(-5deg); }
            75% { transform: translateY(-40px) rotate(3deg); }
        }

        .login-container {
            width: 100%;
            max-width: 480px;
            padding: 20px;
            position: relative;
            z-index: 10;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            border-radius: 32px;
            padding: 48px 40px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3);
            animation: fadeInUp 0.8s ease;
            position: relative;
            overflow: hidden;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Top gradient bar */
        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
        }

        .logo-container {
            text-align: center;
            margin-bottom: 40px;
        }

        .logo-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 24px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            box-shadow: 0 10px 40px rgba(102, 126, 234, 0.4);
            animation: bounce 2s ease-in-out infinite;
            font-size: 40px;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .login-title {
            font-size: 36px;
            font-weight: 900;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 8px;
            letter-spacing: -1px;
        }

        .login-subtitle {
            font-size: 16px;
            color: #666;
            margin-bottom: 0;
            font-weight: 700;
        }

        .form-floating > label {
            color: #764ba2;
            font-weight: 700;
            font-size: 14px;
        }

        .form-control {
            background: #f8f9ff;
            border: 2px solid #e9ecef;
            border-radius: 14px;
            padding: 16px 20px;
            font-size: 15px;
            color: #333;
            transition: all 0.3s ease;
            font-weight: 600;
            height: 60px;
        }

        .form-control:focus {
            background: white;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            color: #333;
        }

        .form-control::placeholder {
            color: #999;
        }

        .form-floating {
            margin-bottom: 20px;
        }

        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 14px;
            padding: 18px;
            font-size: 17px;
            font-weight: 800;
            color: white;
            width: 100%;
            margin-top: 12px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 8px 28px rgba(102, 126, 234, 0.4);
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 36px rgba(102, 126, 234, 0.5);
        }

        .btn-login:active {
            transform: translateY(-1px);
        }

        .forgot-password {
            text-align: right;
            margin-top: -8px;
            margin-bottom: 24px;
        }

        .forgot-password a {
            color: #667eea;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            transition: all 0.2s;
        }

        .forgot-password a:hover {
            color: #764ba2;
        }

        .divider {
            text-align: center;
            margin: 32px 0;
            position: relative;
        }

        .divider::before {
            content: "";
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, #e9ecef, transparent);
        }

        .divider span {
            background: white;
            padding: 0 20px;
            color: #666;
            font-size: 14px;
            font-weight: 800;
            position: relative;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .signup-link {
            text-align: center;
            margin-top: 28px;
            color: #666;
            font-size: 15px;
            font-weight: 700;
        }

        .signup-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 900;
            transition: all 0.2s;
        }

        .signup-link a:hover {
            color: #764ba2;
        }

        .alert {
            border-radius: 14px;
            border: none;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            color: white;
            font-weight: 700;
            padding: 16px 20px;
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.3);
        }

        .alert.alert-success {
            background: linear-gradient(135deg, #6bcf7f 0%, #4ecca3 100%);
            box-shadow: 0 6px 20px rgba(107, 207, 127, 0.3);
        }

        .checkbox-container {
            margin-bottom: 20px;
        }

        .form-check-input {
            width: 22px;
            height: 22px;
            border: 2px solid #667eea;
            background: #f8f9ff;
            cursor: pointer;
            border-radius: 6px;
        }

        .form-check-input:checked {
            background-color: #667eea;
            border-color: #667eea;
            box-shadow: 0 0 10px rgba(102, 126, 234, 0.5);
        }

        .form-check-label {
            color: #666;
            font-size: 14px;
            font-weight: 700;
            margin-left: 8px;
        }

        .feature-badges {
            display: flex;
            gap: 12px;
            justify-content: center;
            margin-bottom: 32px;
            flex-wrap: wrap;
        }

        .badge-item {
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 13px;
            color: #ff6b6b;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 4px 12px rgba(252, 182, 159, 0.3);
        }

        @media (max-width: 576px) {
            .login-card {
                padding: 36px 28px;
            }

            .login-title {
                font-size: 32px;
            }

            .logo-icon {
                width: 70px;
                height: 70px;
                font-size: 35px;
            }
        }
    </style>
</head>

<body>
    <div class="floating-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
    </div>
    
    <div class="login-container">
        <div class="login-card">
            <div class="logo-container">
                <div class="logo-icon">✨</div>
                <h1 class="login-title">TaskinAja</h1>
                <p class="login-subtitle">Yuk login dulu biar bisa ngatur task kamu!</p>
            </div>

            <div class="feature-badges">
                <div class="badge-item">
                    <i class="bi bi-shield-check-fill"></i>
                    <span>Aman</span>
                </div>
                <div class="badge-item">
                    <i class="bi bi-lightning-fill"></i>
                    <span>Cepet</span>
                </div>
                <div class="badge-item">
                    <i class="bi bi-stars"></i>
                    <span>Keren</span>
                </div>
            </div>

            <!-- Error Messages -->
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    @foreach ($errors->all() as $error)
                        {{ $error }}
                    @endforeach
                </div>
            @endif

            <!-- Success Message -->
            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}
                </div>
            @endif

            <!-- Login Form -->
            <form action="{{ route('login') }}" method="POST">
                @csrf
                
                <div class="form-floating">
                    <input type="email" name="email" class="form-control" id="email" placeholder="name@example.com" value="{{ old('email') }}" required autofocus>
                    <label for="email"><i class="bi bi-envelope-fill me-2"></i>Email kamu</label>
                </div>

                <div class="form-floating">
                    <input type="password" name="password" class="form-control" id="password" placeholder="Password" required>
                    <label for="password"><i class="bi bi-lock-fill me-2"></i>Password</label>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="checkbox-container">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label" for="remember">
                                Inget aku
                            </label>
                        </div>
                    </div>
                    <div class="forgot-password">
                        <a href="{{ route('password.request') }}">Lupa Password?</a>
                    </div>
                </div>

                <button type="submit" class="btn btn-login">
                    <i class="bi bi-arrow-right-circle-fill me-2"></i>Masuk Yuk!
                </button>
            </form>

            <div class="divider">
                <span>Belum Punya Akun?</span>
            </div>

            <div class="signup-link">
                Bikin akun baru <a href="{{ route('register') }}">di sini aja!</a>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>