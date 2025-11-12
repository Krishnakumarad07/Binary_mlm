<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
        <link rel="icon" href="{{ asset('img/verify(2).png') }}">
    <style>
        *{
            scroll-behavior: smooth;
            scrollbar-width: none;
        }
        /* Body Styling */
        body {
            font-family: Cambria Cochin, Georgia, Times, 'Times New Roman', serif;
            min-height: 100vh;,
            display: flex;
            display:flex;
            justify-content: center;
            align-items: center;
            background: url('{{ asset('img/background-img(1).jpg') }}') no-repeat center center fixed;
            background-size: cover;
        }

        /* Card Container */
        .register-card {
            width: 70%;
            display: flex;
            border-radius: 1.2rem;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
            background: rgba(255, 255, 255, 0.15);


            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            margin: 2%;

        }

        /* Left Image Panel with Frosted Glass */
        .register-image {
            flex: 1;
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
            background-color: hsla(0, 0%, 100%, 0.164);
            transition: transform 0.5s ease;
        }

        /* Right Form Panel (also frosted) */
        .register-form {
            flex: 1;
            padding: 3rem 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-left: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* Form Header */
        .register-form h3 {
            font-weight: 600;
            margin-bottom: 2rem;
            color: hsla(0, 2%, 12%, 0.87);
            text-align: center;
            font-size: 2rem;
        }

        /* Input Styling */
        .register-form input,
        .register-form select {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 0.5rem;
            color: #1f1f1f;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .register-form input::placeholder {
            color: rgba(32, 32, 32, 0.6);
        }

        /* Focus effect (no white fill) */
        .register-form input:focus,
        .register-form select:focus {
            background: rgba(255, 255, 255, 0.2);
            border-color: #b8b6ff;
            box-shadow: 0 0 10px rgba(108, 99, 255, 0.5);
            outline: none;
        }

        /* Labels */
        label.form-label {
            font-weight: 500;
            color: #303030;
        }

        /* Buttons */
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

        /* Form Footer */
        .register-form p {
            color: rgba(53, 53, 53, 0.8);
            font-size: 0.95rem;
        }
        .register-form input::placeholder{
              color: rgba(32, 32, 32, 0.6);
              font-size: 13px;
        }

        .register-form a {
            color: #5a54e4;
            font-weight: 500;
            text-decoration: none;
        }

        .register-form a:hover {
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 600px) {
            .register-card {
                flex-direction: column;
                max-width: 500px;
            }

            .register-image {
                height: 200px;
            }
        }
    </style>
</head>

<body>

    <div class="register-card">
        <!-- Left Image -->
        <div class="register-image d-none d-md-block"
            style="background-image: url('{{ asset('img/background1(1).png') }}');">
        </div>

        <!-- Right Form -->
        <div class="register-form">
            <h3>Register</h3>

            <form action="{{ route('register') }}" method="POST">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="firstname" class="form-label">First Name</label>
                        <input type="text" name="firstname"
                            class="form-control @error('firstname') is-invalid @enderror" id="firstname"  placeholder="Enter your Firstname"
                            value="{{ old('firstname') }}" required>
                        @error('firstname')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="lastname" class="form-label">Last Name</label>
                        <input type="text" name="lastname" placeholder="Enter your Lastname"
                            class="form-control @error('lastname') is-invalid @enderror" id="lastname"
                            value="{{ old('lastname') }}" required>
                        @error('lastname')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" name="username" placeholder="Enter your Username"
                            class="form-control @error('username') is-invalid @enderror" id="username"
                            value="{{ old('username') }}" required>
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" placeholder="Enter your Email" class="form-control @error('email') is-invalid @enderror"
                            id="email" value="{{ old('email') }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" placeholder="Enter your Password"
                            class="form-control @error('password') is-invalid @enderror" id="password" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label">Confirm Password</label>
                        <input type="password" name="password_confirmation" placeholder="Enter your Confirm Password" class="form-control"
                            id="password_confirmation" required>
                    </div>

                    <div class="col-md-6">
                        <label for="sponsor_ref_code" class="form-label">Sponsor Referral Code</label>
                        <input type="text" name="sponsor_ref_code" placeholder="Enter your Refferal code " class="form-control" id="sponsor_ref_code"
                            value="{{ old('sponsor_ref_code') }}">
                    </div>

                    <div class="col-md-6">
                        <label for="position" class="form-label">Position</label>
                        <select name="position" class="form-select @error('position') is-invalid @enderror"
                            id="position" required>
                            <option value="">-- Select Position --</option>
                            <option value="left" {{ old('position') == 'left' ? 'selected' : '' }}>Left</option>
                            <option value="right" {{ old('position') == 'right' ? 'selected' : '' }}>Right</option>
                        </select>
                        @error('position')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-primary btn-lg">Register</button>
                </div>
            </form>

            <p class="text-center mt-3">
                Already have an account? <a href="{{ route('login') }}">Login here</a>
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

                const firstname = form.firstname.value.trim();
                const lastname = form.lastname.value.trim();
                const username = form.username.value.trim();
                const email = form.email.value.trim();
                const password = form.password.value;
                const password_confirmation = form.password_confirmation.value;
                const position = form.position.value;

                // First & Last Name
                if (firstname === '') {
                    valid = false;
                    messages.push('First name is required');
                }
                if (lastname === '') {
                    valid = false;
                    messages.push('Last name is required');
                }

                // Username
                if (username === '') {
                    valid = false;
                    messages.push('Username is required');
                } else if (username.length < 3) {
                    valid = false;
                    messages.push('Username must be at least 3 characters');
                }

                // Email
                const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
                if (email === '') {
                    valid = false;
                    messages.push('Email is required');
                } else if (!emailPattern.test(email)) {
                    valid = false;
                    messages.push('Invalid email format');
                }

                // Password
                if (password.length < 8) {
                    valid = false;
                    messages.push('Password must be at least 8 characters');
                }
                if (password !== password_confirmation) {
                    valid = false;
                    messages.push('Passwords do not match');
                }

                // Position
                if (position === '') {
                    valid = false;
                    messages.push('Please select a position');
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
