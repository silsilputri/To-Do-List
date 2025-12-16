<!DOCTYPE html>
<html lang="en" class="h-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - TaskinAja</title>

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
            overflow-x: hidden;
            padding: 40px 0;
        }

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

        .register-container {
            width: 100%;
            max-width: 540px;
            padding: 20px;
            position: relative;
            z-index: 10;
        }

        .register-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            border-radius: 32px;
            padding: 44px 40px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3);
            animation: fadeInUp 0.8s ease;
            position: relative;
            overflow: hidden;
        }

        .register-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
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

        .logo-container {
            text-align: center;
            margin-bottom: 36px;
        }

        .logo-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 22px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
            box-shadow: 0 10px 40px rgba(102, 126, 234, 0.4);
            animation: bounce 2s ease-in-out infinite;
            font-size: 36px;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        .register-title {
            font-size: 34px;
            font-weight: 900;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 8px;
            letter-spacing: -1px;
        }

        .register-subtitle {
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
            margin-bottom: 18px;
        }

        .password-strength {
            margin-top: -10px;
            margin-bottom: 18px;
        }

        .strength-bar {
            height: 6px;
            background: #e9ecef;
            border-radius: 3px;
            overflow: hidden;
            margin-bottom: 8px;
        }

        .strength-bar-fill {
            height: 100%;
            width: 0%;
            transition: all 0.3s ease;
            border-radius: 3px;
        }

        .strength-bar-fill.weak {
            width: 33%;
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            box-shadow: 0 0 10px rgba(239, 68, 68, 0.5);
        }

        .strength-bar-fill.medium {
            width: 66%;
            background: linear-gradient(135deg, #ffd93d 0%, #f59e0b 100%);
            box-shadow: 0 0 10px rgba(245, 158, 11, 0.5);
        }

        .strength-bar-fill.strong {
            width: 100%;
            background: linear-gradient(135deg, #6bcf7f 0%, #4ecca3 100%);
            box-shadow: 0 0 10px rgba(107, 207, 127, 0.5);
        }

        .strength-text {
            font-size: 13px;
            color: #666;
            display: none;
            font-weight: 700;
        }

        .strength-text.show {
            display: block;
        }

        .btn-register {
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

        .btn-register:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 36px rgba(102, 126, 234, 0.5);
        }

        .terms-checkbox {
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

        .form-check-label a {
            color: #667eea;
            text-decoration: none;
            font-weight: 900;
        }

        .form-check-label a:hover {
            color: #764ba2;
        }

        .divider {
            text-align: center;
            margin: 28px 0;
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

        .login-link {
            text-align: center;
            margin-top: 28px;
            color: #666;
            font-size: 15px;
            font-weight: 700;
        }

        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 900;
        }

        .login-link a:hover {
            color: #764ba2;
        }

        .alert {
            border-radius: 14px;
            border: none;
            margin-bottom: 20px;
            font-size: 14px;
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            color: white;
            font-weight: 700;
            padding: 16px 20px;
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.3);
        }

        .alert ul {
            margin-bottom: 0;
            padding-left: 20px;
        }

        .password-toggle {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #667eea;
            font-size: 20px;
            z-index: 10;
            transition: color 0.2s;
        }

        .password-toggle:hover {
            color: #764ba2;
        }

        .form-floating.password-field {
            position: relative;
        }

        .benefits-section {
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 28px;
            box-shadow: 0 6px 20px rgba(252, 182, 159, 0.3);
        }

        .benefits-title {
            font-size: 15px;
            font-weight: 900;
            color: #ff6b6b;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .benefit-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 10px;
            font-size: 14px;
            color: #666;
            font-weight: 700;
        }

        .benefit-item:last-child {
            margin-bottom: 0;
        }

        .benefit-item i {
            color: #ff6b6b;
            font-size: 20px;
            flex-shrink: 0;
        }

        @media (max-width: 576px) {
            .register-card {
                padding: 36px 28px;
            }

            .register-title {
                font-size: 30px;
            }

            .benefits-section {
                padding: 16px;
            }

            .logo-icon {
                width: 60px;
                height: 60px;
                font-size: 32px;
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
    
    <div class="register-container">
        <div class="register-card">
            <div class="logo-container">
                <div class="logo-icon">✨</div>
                <h1 class="register-title">Gabung TaskinAja</h1>
                <p class="register-subtitle">Mulai kelola task kamu dengan mudah!</p>
            </div>

            <!-- Benefits Section -->
            <div class="benefits-section">
                <div class="benefits-title">
                    <i class="bi bi-stars"></i>
                    Kenapa Harus Daftar?
                </div>
                <div class="benefit-item">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Atur task dengan list yang rapi</span>
                </div>
                <div class="benefit-item">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Pantau progres task real-time</span>
                </div>
                <div class="benefit-item">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Akses dari mana aja, kapan aja</span>
                </div>
            </div>

            <!-- Error Messages -->
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Ada yang salah nih:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Register Form -->
            <form action="{{ route('register') }}" method="POST" id="registerForm">
                @csrf
                
                <div class="form-floating">
                    <input type="text" name="name" class="form-control" id="name" placeholder="Full Name" value="{{ old('name') }}" required autofocus>
                    <label for="name"><i class="bi bi-person-fill me-2"></i>Nama Lengkap</label>
                </div>

                <div class="form-floating">
                    <input type="email" name="email" class="form-control" id="email" placeholder="name@example.com" value="{{ old('email') }}" required>
                    <label for="email"><i class="bi bi-envelope-fill me-2"></i>Email kamu</label>
                </div>

                <div class="form-floating password-field">
                    <input type="password" name="password" class="form-control" id="password" placeholder="Password" required>
                    <label for="password"><i class="bi bi-lock-fill me-2"></i>Password</label>
                    <i class="bi bi-eye password-toggle" id="togglePassword"></i>
                </div>

                <div class="password-strength">
                    <div class="strength-bar">
                        <div class="strength-bar-fill" id="strengthBar"></div>
                    </div>
                    <small class="strength-text" id="strengthText">Kekuatan: <span id="strengthLevel"></span></small>
                </div>

                <div class="form-floating password-field">
                    <input type="password" name="password_confirmation" class="form-control" id="password_confirmation" placeholder="Confirm Password" required>
                    <label for="password_confirmation"><i class="bi bi-lock-fill me-2"></i>Konfirmasi Password</label>
                    <i class="bi bi-eye password-toggle" id="togglePasswordConfirm"></i>
                </div>

                <div class="terms-checkbox">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="terms" id="terms" required>
                        <label class="form-check-label" for="terms">
                            Setuju dengan <a href="#">Syarat & Ketentuan</a>
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-register">
                    <i class="bi bi-rocket-takeoff-fill me-2"></i>Daftar Sekarang!
                </button>
            </form>

            <div class="divider">
                <span>Udah Punya Akun?</span>
            </div>

            <div class="login-link">
                Login <a href="{{ route('login') }}">di sini aja!</a>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Password visibility toggle
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');
        const togglePasswordConfirm = document.getElementById('togglePasswordConfirm');
        const passwordConfirm = document.getElementById('password_confirmation');

        togglePassword.addEventListener('click', function() {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.classList.toggle('bi-eye');
            this.classList.toggle('bi-eye-slash');
        });

        togglePasswordConfirm.addEventListener('click', function() {
            const type = passwordConfirm.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordConfirm.setAttribute('type', type);
            this.classList.toggle('bi-eye');
            this.classList.toggle('bi-eye-slash');
        });

        // Password strength checker
        const strengthBar = document.getElementById('strengthBar');
        const strengthText = document.getElementById('strengthText');
        const strengthLevel = document.getElementById('strengthLevel');

        password.addEventListener('input', function() {
            const value = this.value;
            let strength = 0;

            if (value.length === 0) {
                strengthBar.className = 'strength-bar-fill';
                strengthText.classList.remove('show');
                return;
            }

            strengthText.classList.add('show');

            if (value.length >= 8) strength++;
            if (value.match(/[a-z]/) && value.match(/[A-Z]/)) strength++;
            if (value.match(/\d/)) strength++;
            if (value.match(/[^a-zA-Z\d]/)) strength++;

            strengthBar.className = 'strength-bar-fill';
            
            if (strength <= 2) {
                strengthBar.classList.add('weak');
                strengthLevel.textContent = 'Lemah';
                strengthLevel.style.color = '#ef4444';
            } else if (strength === 3) {
                strengthBar.classList.add('medium');
                strengthLevel.textContent = 'Lumayan';
                strengthLevel.style.color = '#f59e0b';
            } else {
                strengthBar.classList.add('strong');
                strengthLevel.textContent = 'Kuat';
                strengthLevel.style.color = '#22c55e';
            }
        });

        // Form validation
        const form = document.getElementById('registerForm');
        
        form.addEventListener('submit', function(e) {
            const pass = password.value;
            const passConfirm = passwordConfirm.value;

            if (pass !== passConfirm) {
                e.preventDefault();
                alert('Password ga sama nih! Coba cek lagi ya.');
                passwordConfirm.focus();
                return false;
            }

            if (pass.length < 8) {
                e.preventDefault();
                alert('Password minimal 8 karakter ya!');
                password.focus();
                return false;
            }
        });
    </script>
</body>
</html>