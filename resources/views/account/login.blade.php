<!DOCTYPE html>
<html lang="en">

<head>
    <title>Se connecter</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Favicon -->
    <!-- <link rel="icon" type="image/png" href="images/icons/favicon.ico"/> -->
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('css_login/vendor/bootstrap/css/bootstrap.min.css') }}">
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" type="text/css"
        href="{{ asset('css_login/fonts/font-awesome-4.7.0/css/font-awesome.min.css') }}">
    <!-- Additional CSS Libraries -->
    <link rel="stylesheet" type="text/css" href="{{ asset('css_login/vendor/animate/animate.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css_login/vendor/css-hamburgers/hamburgers.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css_login/vendor/select2/select2.min.css') }}">
    <!-- Custom CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('css_login/css/util.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css_login/css/main.css') }}">

    <style>
        .input-group {
            position: relative;
        }

        .form-label {
            transition: all 0.2s ease;
        }

        .form-control:not(:placeholder-shown)+.form-label {
            transform: translateY(-20px);
            font-size: 12px;
            color: #7ab159;
            /* Change this color as needed */
        }

        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            outline: none;
        }

        .login-container {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            padding: 15px;
            background: #9053c7;
            background: -webkit-linear-gradient(-135deg, #7ab159, #4158d0);
            background: -o-linear-gradient(-135deg, #7ab159, #4158d0);
            background: -moz-linear-gradient(-135deg, #7ab159, #4158d0);
            background: linear-gradient(-135deg, #7ab159, #4158d0);
        }

        .login-wrapper {
            display: flex;
            flex-direction: row;
            background: white;
            padding: 40px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        .login-image {
            margin-right: 40px;
        }

        .login-form {
            max-width: 350px;
        }

        .alert {
            margin-bottom: 20px;
        }

        .text-center a {
            color: #7ab159;
        }
    </style>
</head>

<body>

    <div class="login-container">
        <div class="login-wrapper">
            <div class="login-image js-tilt" data-tilt>
                <img src="{{ asset('css_login/images/img-01.png') }}" alt="IMG">
            </div>

            <form class="login-form validate-form" method="POST" action="{{ route('login.store') }}">

                @csrf
                <div class="text-center mb-4">
                    <a class="txt2" href="/">
                        <i class="fa fa-long-arrow-left m-l-5" aria-hidden="true"></i>
                        Accueil
                    </a>
                </div>

                <span class="login100-form-title mb-4">
                    <i class="fa fa-lock" aria-hidden="true"></i>
                    Bienvenue sur notre plateforme
                </span>
                @if ($errors->any())
                    <div class="alert alert-danger" style="font-size: 13px">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="wrap-input100 validate-input mb-4" data-validate="Valid email is required: ex@abc.xyz">
                    <input class="input100" type="email" name="email" value="{{ old('email') }}" required
                        placeholder="Email">
                    <span class="focus-input100"></span>
                    <span class="symbol-input100">
                        <i class="fa fa-envelope" aria-hidden="true"></i>
                    </span>
                </div>

                <div class="wrap-input100 validate-input mb-4" data-validate="Password is required">
                    <input class="input100" type="password" id="password" name="password" required
                        placeholder="Mot de passe">
                    <span class="focus-input100"></span>
                    <span class="symbol-input100">
                        <i class="fa fa-lock" aria-hidden="true"></i>
                    </span>
                    <button type="button" class="toggle-password" id="togglePassword">
                        <i class="fa fa-eye" id="eyeIcon"></i>
                    </button>
                </div>

                <div class="container-login100-form-btn mb-4">
                    <button class="login100-form-btn">
                        Se connecter
                    </button>
                </div>

                <div class="text-center p-t-12">
                    <span class="txt1">
                        Mot de passe
                    </span>
                    <a class="txt2" href="#">
                        Oublié?
                    </a>

                    <br>
                    <br>
                    <a class="txt2" href="{{ route('register') }}">
                        Créer votre compte
                        <i class="fa fa-long-arrow-right m-l-5" aria-hidden="true"></i>
                    </a>
                </div>


            </form>
        </div>
    </div>

    <!-- JS Libraries -->
    <script src="{{ asset('css_login/vendor/jquery/jquery-3.2.1.min.js') }}"></script>
    <script src="{{ asset('css_login/vendor/bootstrap/js/popper.js') }}"></script>
    <script src="{{ asset('css_login/vendor/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('css_login/vendor/select2/select2.min.js') }}"></script>
    <script src="{{ asset('css_login/vendor/tilt/tilt.jquery.min.js') }}"></script>
    <script>
        $('.js-tilt').tilt({
            scale: 1.1
        })
    </script>
    <script src="{{ asset('css_login/js/main.js') }}"></script>

    <script>
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordField = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');

            if (passwordField.type === "password") {
                passwordField.type = "text";
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordField.type = "password";
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        });
    </script>

</body>

</html>
