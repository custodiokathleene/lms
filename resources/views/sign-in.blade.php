<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laundry Management System | Admin Login</title>

    <!-- Google Font -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700&display=fallback">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">

    <!-- icheck bootstrap -->
    <link rel="stylesheet" href="{{ asset('plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">

    <!-- AdminLTE -->
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">

    <style>
        :root {
            --primary-teal: #0f766e;
            --teal-light: #14b8a6;
            --dark-bg: #0f172a;
            --glass-bg: rgba(30, 41, 59, 0.75);
            --border-soft: rgba(255, 255, 255, 0.08);
            --text-soft: #cbd5e1;
        }

        body.login-page {
            background: linear-gradient(135deg, #0f172a, #0f766e);
            overflow: hidden;
            position: relative;
        }

        /* Floating Bubbles */
        .bubble {
            position: absolute;
            bottom: -150px;
            border-radius: 50%;
            background: radial-gradient(circle at 30% 30%, rgba(255, 255, 255, 0.6), rgba(20, 184, 166, 0.1));
            opacity: 0.12;
            animation: floatUp linear infinite;
        }

        .bubble:nth-child(1) {
            left: 10%;
            width: 40px;
            height: 40px;
            animation-duration: 18s;
        }

        .bubble:nth-child(2) {
            left: 25%;
            width: 60px;
            height: 60px;
            animation-duration: 22s;
        }

        .bubble:nth-child(3) {
            left: 45%;
            width: 30px;
            height: 30px;
            animation-duration: 15s;
        }

        .bubble:nth-child(4) {
            left: 65%;
            width: 70px;
            height: 70px;
            animation-duration: 25s;
        }

        .bubble:nth-child(5) {
            left: 85%;
            width: 35px;
            height: 35px;
            animation-duration: 20s;
        }

        @keyframes floatUp {
            0% {
                transform: translateY(0);
            }

            100% {
                transform: translateY(-120vh);
            }
        }

        .login-box {
            position: relative;
            z-index: 2;
            width: 420px;
        }

        /* Glass Card */
        .card {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--border-soft);
            border-radius: 18px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
            color: white;
        }

        .login-box-msg {
            color: var(--text-soft);
        }

        .form-control {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-soft);
            color: #fff;
            border-radius: 10px;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: var(--teal-light);
            box-shadow: 0 0 0 0.2rem rgba(20, 184, 166, 0.25);
            color: #fff;
        }

        .input-group-text {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-soft);
            color: var(--text-soft);
        }

        /* Teal Gradient Button */
        .btn-primary {
            background: linear-gradient(90deg, #0f766e, #14b8a6);
            border: none;
            border-radius: 10px;
            font-weight: 600;
            transition: 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(90deg, #0d9488, #2dd4bf);
            box-shadow: 0 5px 20px rgba(20, 184, 166, 0.4);
            transform: translateY(-2px);
        }

        .brand-icon {
            font-size: 45px;
            color: var(--teal-light);
        }

        .footer-note {
            font-size: 13px;
            color: var(--text-soft);
            margin-top: 20px;
            text-align: center;
            position: relative;
            z-index: 2;
        }

        .icheck-primary label {
            color: var(--text-soft);
        }
    </style>
    <style>
        /* ===============================
       ENHANCED LOGIN CARD BODY
    =============================== */

        .login-card-body {
            background: linear-gradient(145deg,
                    rgba(255, 255, 255, 0.06),
                    rgba(255, 255, 255, 0.02));
            border-radius: 18px;
            padding: 40px 35px;
            position: relative;
        }

        /* Subtle inner glow */
        .login-card-body::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: 18px;
            background: radial-gradient(circle at top left,
                    rgba(20, 184, 166, 0.15),
                    transparent 60%);
            pointer-events: none;
        }

        /* Elegant divider under message */
        .login-box-msg {
            font-size: 14px;
            letter-spacing: 0.5px;
            text-align: center;
            margin-bottom: 25px;
            position: relative;
        }

        .login-box-msg::after {
            content: "";
            display: block;
            width: 60px;
            height: 2px;
            margin: 10px auto 0;
            background: linear-gradient(90deg, #0f766e, #14b8a6);
            border-radius: 10px;
            opacity: 0.6;
        }

        /* Improve spacing */
        .input-group {
            margin-bottom: 18px;
        }

        /* Soft focus glow animation */
        .form-control {
            transition: all 0.3s ease;
        }

        .form-control:focus {
            transform: translateY(-1px);
        }

        /* Button spacing */
        #login-btn {
            margin-top: 10px;
            padding: 10px 0;
            font-size: 15px;
            letter-spacing: 0.5px;
        }

        /* Subtle fade-in animation */
        .login-card-body {
            animation: fadeInUp 0.8s ease;
        }

        .card-teal.card-outline {
            border-top: 3px solid #20c997;
            border-left: 3px solid #20c997;
            border-right: 3px solid #20c997;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body class="hold-transition login-page">
    <span class="bubble"></span>
    <span class="bubble"></span>
    <span class="bubble"></span>
    <span class="bubble"></span>
    <span class="bubble"></span>

    <div class="login-box">

        <div class="text-center mb-3 text-white">
            <i class="fas fa-soap brand-icon"></i>
            <h3 class="mt-2 mb-0"><b>Laundry</b> Management</h3>
        </div>

        <div class="card card-outline card-teal">
            <div class="card-body login-card-body">

                <p class="login-box-msg">
                    Sign in to access your dashboard
                </p>

                <div id="alert" class="alert d-none"></div>

                <form id="login-form" method="POST">
                    @csrf

                    <!-- Email -->
                    <div class="input-group mb-3">
                        <input type="email" id="email" name="email" class="form-control"
                            placeholder="Email Address" required>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-envelope text-muted"></span>
                            </div>
                        </div>
                    </div>
                    <div id="email-error" class="text-danger small mb-2" style="display:none;"></div>

                    <!-- Password -->
                    <div class="input-group mb-3">
                        <input type="password" id="password" name="password" class="form-control"
                            placeholder="Password" required>
                        <div class="input-group-append">
                            <div class="input-group-text password-toggle" onclick="togglePassword()">
                                <span id="toggle-icon" class="fas fa-eye text-muted"></span>
                            </div>
                        </div>
                    </div>
                    <div id="password-error" class="text-danger small mb-2" style="display:none;"></div>

                    <!-- Remember + Button -->
                    <div class="row align-items-center">
                        <div class="col-6">
                            <div class="icheck-primary">
                                <input type="checkbox" id="remember" name="remember">
                                <label for="remember">Remember Me</label>
                            </div>
                        </div>
                        <div class="col-6">
                            <button type="submit" id="login-btn" class="btn btn-primary btn-block">
                                <span class="spinner-border spinner-border-sm mr-1" style="display:none;"></span>
                                Sign In
                            </button>
                        </div>
                    </div>

                </form>

            </div>
        </div>

        <div class="footer-note">
            © {{ date('Y') }} Laundry Management System. All rights reserved.
        </div>

    </div>

    <!-- Scripts -->
    <script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('dist/js/adminlte.min.js') }}"></script>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggle-icon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }

        $(document).ready(function() {
            $('#login-form').on('submit', function(e) {
                e.preventDefault();

                const $form = $(this);
                const $button = $('#login-btn');
                const $spinner = $button.find('.spinner-border');
                const $alert = $('#alert');

                $('#email-error, #password-error').hide().text('');
                $alert.removeClass('alert-success alert-danger').addClass('d-none');

                $button.prop('disabled', true);
                $spinner.show();

                $.ajax({
                    url: '{{ route('login') }}',
                    type: 'POST',
                    data: $form.serialize(),
                    success: function(response) {

                        let data = response.content;
                        localStorage.setItem('auth_token', data.token);

                        $alert.removeClass('d-none')
                            .addClass('alert alert-success')
                            .text(response.message);

                        setTimeout(function() {
                            if (data.user.role === 'Admin') {
                                window.location.href = '/admin/dashboard';
                            } else if (data.user.role === 'Owner') {
                                window.location.href = '/owner/dashboard';
                            } else if (data.user.role === 'Staff') {
                                window.location.href = '/staff/dashboard';
                            } else {
                                window.location.href = '/dashboard';
                            }
                        }, 800);
                    },
                    error: function(xhr) {
                        $button.prop('disabled', false);
                        $spinner.hide();

                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;

                            if (errors.email) {
                                $('#email-error').text(errors.email[0]).show();
                            }
                            if (errors.password) {
                                $('#password-error').text(errors.password[0]).show();
                            }
                        } else {
                            $alert.removeClass('d-none')
                                .addClass('alert alert-danger')
                                .text(xhr.responseJSON.message ||
                                    'Invalid credentials. Please try again.');
                        }
                    }
                });
            });
        });
    </script>

</body>

</html>
