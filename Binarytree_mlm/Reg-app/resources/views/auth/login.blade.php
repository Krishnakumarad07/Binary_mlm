<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="icon" href="{{ asset('img/verify(2).png') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        body {
            font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: url('{{ asset('img/background-img(1).jpg') }}') no-repeat center center fixed;
            background-size: cover;
        }

        .login-card {
            width: 65%;
            display: flex;
            border-radius: 1.2rem;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            margin: 2%;
        }

        .login-image {
            flex: 1;
            background-image: url('{{ asset('img/background1(1).png') }}');
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
            background-color: hsla(0, 0%, 100%, 0.164);
        }

        .login-form {
            flex: 1;
            padding: 3rem 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(15px);
            border-left: 1px solid rgba(255, 255, 255, 0.2);
        }

        .login-form h3 {
            font-weight: 600;
            margin-bottom: 2rem;
            color: hsla(0, 2%, 12%, 0.87);
            text-align: center;
            font-size: 2rem;
        }

        .login-form input {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 0.5rem;
            color: #1f1f1f;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .login-form input::placeholder {
            color: rgba(32, 32, 32, 0.6);
        }

        .login-form input:focus {
            background: rgba(255, 255, 255, 0.2);
            border-color: #b8b6ff;
            box-shadow: 0 0 10px rgba(108, 99, 255, 0.5);
            outline: none;
        }

        label.form-label {
            font-weight: 500;
            color: #303030;
        }

        .btn-primary {
            background: linear-gradient(to right, #6c63ff, #5a54e4);
            border: none;
            font-weight: 600;
            padding: 0.75rem;
            border-radius: 0.6rem;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(to right, #5a54e4, #6c63ff);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(108, 99, 255, 0.3);
        }

        .login-form p {
            color: rgba(53, 53, 53, 0.8);
            font-size: 0.95rem;
        }

        .login-form a {
            color: #5a54e4;
            font-weight: 500;
            text-decoration: none;
        }

        .login-form a:hover {
            text-decoration: underline;
        }

        @media (max-width: 600px) {
            .login-card {
                flex-direction: column;
                max-width: 500px;
            }

            .login-image {
                height: 200px;
            }
        }
    </style>
</head>

<body>

    <div class="login-card">
        <!-- Left Image -->
        <div class="login-image d-none d-md-block"></div>

        <!-- Right Form -->
        <div class="login-form">
            <h3>Login</h3>

            <form action="{{ route('login') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Email or Username</label>
                    <input type="text" name="email" id="email"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="Enter your email or username" value="{{ old('email') }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password"
                        class="form-control @error('password') is-invalid @enderror" placeholder="Enter your password"
                        required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember">Remember Me</label>
                    </div>
                    <a href="{{ route('login') }}">Forgot Password?</a>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg">Login</button>
                </div>
            </form>

            <p class="text-center mt-3">
                Don’t have an account? <a href="{{ route('register') }}">Register here</a>
            </p>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.querySelector('form');

            form.addEventListener('submit', function(e) {
                let valid = true;
                let messages = [];

                const email = form.email.value.trim();
                const password = form.password.value.trim();

                if (email === '') {
                    valid = false;
                    messages.push('Email or Username is required');
                }

                if (password === '') {
                    valid = false;
                    messages.push('Password is required');
                }

                if (!valid) {
                    e.preventDefault();
                    alert(messages.join("\n"));
                }
            });
        });
    </script>

</body>

</html>
