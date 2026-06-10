<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Archipelago</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.05);
            width: 100%;
            max-width: 420px;
            padding: 40px;
        }
        .btn-primary {
            background-color: #ea580c;
            border-color: #ea580c;
        }
        .btn-primary:hover {
            background-color: #c2410b;
            border-color: #c2410b;
        }
        .form-control:focus {
            border-color: #ea580c;
            box-shadow: 0 0 0 0.25rem rgba(234, 88, 12, 0.25);
        }
        .password-toggle {
            cursor: pointer;
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #6b7280;
        }
        .password-toggle:hover { color: #ea580c; }
    </style>
</head>
<body>

    <div class="login-card text-center">
        <div class="mb-4">
            <div class="bg-warning-subtle text-warning d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 60px; height: 60px;">
                <i class="bi bi-shield-lock fs-3" style="color: #ea580c;"></i>
            </div>
        </div>

        <h4 class="fw-bold text-dark mb-2">Set New Password</h4>
        <p class="text-muted small mb-4">Your new password must be different from previously used passwords.</p>

        @if($errors->any())
            <div class="alert alert-danger py-2 small rounded-3 mb-3 text-start">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger py-2 small rounded-3 mb-3">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="email" value="{{ $email }}">

            <div class="mb-3 text-start">
                <label class="form-label small fw-bold text-secondary">New Password</label>
                <div class="position-relative">
                    <input type="password" name="password" id="password" class="form-control py-2 pe-5"
                           placeholder="Min. 8 characters" required minlength="8">
                    <span class="password-toggle" onclick="togglePassword('password', 'eye1')">
                        <i class="bi bi-eye" id="eye1"></i>
                    </span>
                </div>
            </div>

            <div class="mb-4 text-start">
                <label class="form-label small fw-bold text-secondary">Confirm New Password</label>
                <div class="position-relative">
                    <input type="password" name="password_confirmation" id="password2" class="form-control py-2 pe-5"
                           placeholder="Repeat new password" required minlength="8">
                    <span class="password-toggle" onclick="togglePassword('password2', 'eye2')">
                        <i class="bi bi-eye" id="eye2"></i>
                    </span>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 fw-bold py-2 mb-3">Reset Password</button>
        </form>

        <a href="{{ route('login') }}" class="text-decoration-none fw-bold small text-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Login
        </a>
    </div>

    <script>
        function togglePassword(fieldId, iconId) {
            const field = document.getElementById(fieldId);
            const icon  = document.getElementById(iconId);
            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                field.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }
    </script>
</body>
</html>
