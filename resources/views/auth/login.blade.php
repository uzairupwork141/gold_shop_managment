<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Gold Shop Management</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #f8f5ed, #eee5d2);
            font-family: Arial, sans-serif;
        }

        .login-wrapper {
            min-height: 100vh;
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.10);
        }

        .brand-icon {
            width: 65px;
            height: 65px;
            background: #b8860b;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin: auto;
        }

        .brand-title {
            color: #a4770a;
            font-weight: 700;
        }

        .form-control {
            padding: 12px;
            border-radius: 8px;
        }

        .form-control:focus {
            border-color: #b8860b;
            box-shadow: 0 0 0 0.2rem rgba(184, 134, 11, 0.15);
        }

        .btn-login {
            background: #b8860b;
            color: white;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            border: none;
        }

        .btn-login:hover {
            background: #967008;
            color: white;
        }

        .login-footer {
            font-size: 13px;
            color: #888;
        }
    </style>
</head>

<body>

    <div class="container login-wrapper d-flex align-items-center justify-content-center py-4">

        <div class="card login-card">

            <div class="card-body p-4 p-md-5">

                <!-- Brand -->
                <div class="text-center mb-4">

                    <div class="brand-icon mb-3">
                        <i class="bi bi-gem"></i>
                        G
                    </div>

                    <h3 class="brand-title">Gold Shop Management</h3>

                    <p class="text-muted mb-0">
                        Sign in to access your account
                    </p>

                </div>

                <!-- Session Status -->
                @if (session('status'))
                    <div class="alert alert-success">
                        {{ session('status') }}
                    </div>
                @endif

                <!-- Login Form -->
                <form method="POST" action="">

                    @csrf

                    <!-- Email -->
                    <div class="mb-3">

                        <label for="email" class="form-label fw-semibold">
                            Email Address
                        </label>

                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="form-control @error('email') is-invalid @enderror"
                            placeholder="Enter your email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                        >

                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <!-- Password -->
                    <div class="mb-3">

                        <label for="password" class="form-label fw-semibold">
                            Password
                        </label>

                        <div class="input-group">

                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Enter your password"
                                required
                                autocomplete="current-password"
                            >

                            <button
                                class="btn btn-outline-secondary"
                                type="button"
                                id="togglePassword"
                            >
                                Show
                            </button>

                            @error('password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>

                    <!-- Remember & Forgot Password -->
                    <div class="d-flex justify-content-between align-items-center mb-4">

                        <div class="form-check">

                            <input
                                class="form-check-input"
                                type="checkbox"
                                name="remember"
                                id="remember"
                            >

                            <label class="form-check-label" for="remember">
                                Remember me
                            </label>

                        </div>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                               class="text-decoration-none small">
                                Forgot password?
                            </a>
                        @endif

                    </div>

                    <!-- Login Button -->
                    <button type="submit" class="btn btn-login w-100">
                        Sign In
                    </button>

                </form>

                <hr class="my-4">

                <div class="text-center login-footer">
                    &copy; {{ date('Y') }} Gold Shop Management.
                    All rights reserved.
                </div>

            </div>

        </div>

    </div>

    <!-- Show / Hide Password -->
    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {

            const password = document.getElementById('password');

            if (password.type === 'password') {
                password.type = 'text';
                this.textContent = 'Hide';
            } else {
                password.type = 'password';
                this.textContent = 'Show';
            }

        });
    </script>

</body>
</html>
