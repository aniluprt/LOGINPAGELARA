<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>EV Login</title>
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">

    <style>
        /* Password toggle button with SVG eye icon */
        .password-wrapper {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            width: 20px;
            height: 20px;
        }

        .toggle-password svg {
            width: 100%;
            height: 100%;
            fill: #764ba2;
        }

        /* Extra links styling */
        .extra-links p {
            margin: 5px 0;
        }

        .extra-links a {
            color: #764ba2;
            text-decoration: none;
        }

        .extra-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="login-wrapper">
        <div class="logo">My App</div>

        @if (session('error'))
            <div class="error">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" placeholder="Enter your email" required>
            </div>

            <div class="form-group password-wrapper">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" placeholder="Enter your password" required>

                <!-- Eye toggle button -->
                <span class="toggle-password" onclick="togglePassword()">
                    <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12 5c-7 0-11 7-11 7s4 7 11 7 11-7 11-7-4-7-11-7zm0 12c-2.76 0-5-2.24-5-5s2.24-5 5-5
                    5 2.24 5 5-2.24 5-5 5zm0-8a3 3 0 100 6 3 3 0 000-6z" />
                    </svg>
                </span>
            </div>

            <button type="submit" class="login-btn">Login</button>
        </form>

        <div class="extra-links text-center">
            <p><a href="#">Forgot Password?</a></p>

            <!-- Register link added -->
            <p>Don't have an account? <a href="{{ route('register') }}">Register</a></p>
        </div>

        <div class="footer">
            &copy; 2026 EV App. All rights reserved.
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                // Eye-slash icon
                eyeIcon.innerHTML =
                    `<path d="M12 5c-7 0-11 7-11 7s4 7 11 7c2.24 0 4.28-.66 6-1.78l1.72 1.72 1.42-1.42-18-18-1.42 1.42 2.6 2.6C4.72 8.72 4 10.76 4 12c0 0 4 7 11 7 2.24 0 4.28-.66 6-1.78l1.72 1.72 1.42-1.42-18-18-1.42 1.42 1.72 1.72C7.72 7.72 9.76 8 12 8z"/>`;
            } else {
                passwordInput.type = 'password';
                // Eye icon
                eyeIcon.innerHTML = `<path d="M12 5c-7 0-11 7-11 7s4 7 11 7 11-7 11-7-4-7-11-7zm0 12c-2.76 0-5-2.24-5-5s2.24-5 5-5
                5 2.24 5 5-2.24 5-5 5zm0-8a3 3 0 100 6 3 3 0 000-6z"/>`;
            }
        }
    </script>

</body>

</html>
