<!DOCTYPE html>
<html lang="fr">

<head>
    <title>Créer un compte</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('css_login/vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css_login/fonts/font-awesome-4.7.0/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css_login/vendor/animate/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('css_login/vendor/select2/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css_login/css/util.css') }}">
    <link rel="stylesheet" href="{{ asset('css_login/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('css_login/css/custom.css') }}">
    <style>
        .step {
            display: none;
            transition: opacity 0.3s ease-in-out;
        }

        .step.active {
            display: block;
            opacity: 1;
        }

        .btn-primary,
        .btn-secondary {
            background-color: green;
            display: block;
            width: 100%;
            margin-bottom: 10px;
        }

        .btn-primary:hover,
        .btn-success:hover {
            background-color: #7ab159;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
        }


        .login-wrapper {
            display: flex;
            flex-direction: row;
            background: white;
            padding: 40px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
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

        .login100-form-btn {
            width: 200px;
            /* Ajustez cette valeur pour réduire la longueur */
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="login-wrapper">
            <div class="login-image js-tilt" data-tilt>
                <img src="{{ asset('css_login/images/img-01.png') }}" alt="IMG">
            </div>

            <form class="login-form validate-form" method="POST" action="{{ route('register.store') }}"
                id="registrationForm">
                @csrf

                <div class="text-center mb-4">
                    <a class="txt2" href="/">
                        <i class="fa fa-long-arrow-left m-l-5" aria-hidden="true"></i>
                        Accueil
                    </a>
                </div>

                <!-- Gestion des erreurs -->
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Étape 1 -->
                <div id="step-1" class="step active" aria-hidden="false">
                    <span class="login100-form-title mb-4">
                        <i class="" aria-hidden="true"></i>
                        Incrivez vous ici ?
                    </span>

                    <div class="wrap-input100 validate-input">
                        <input class="input100" type="email" name="email" placeholder="E-mail" required>
                        <span class="symbol-input100"><i class="fa fa-envelope" aria-hidden="true"></i></span>
                    </div>


                    <br>


                    <div class="wrap-input100 validate-input">
                        <select class="input100" name="role_id" required>
                            <option value="" disabled selected>--Sélectionnez--</option>
                            @foreach ($roles as $role)
                                @if ($role->role !== 'Administrateur')
                                    <option value="{{ $role->id }}">{{ $role->role }}</option>
                                @endif
                            @endforeach
                        </select>
                        <span class="symbol-input100"><i class="fa fa-briefcase" aria-hidden="true"></i></span>
                    </div>

                    <div class="input-group" id="categorySelect" style="display: none;">
                        <label for="categories">Vos préférences</label>
                        @foreach ($categories as $category)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="categories_id[]"
                                    value="{{ $category->id }}">
                                <label class="form-check-label">{{ $category->designation }}</label>
                            </div>
                        @endforeach
                    </div>

                    <br>
                    <br>

                    <div class="container-login100-form-btn">
                        <button type="button" class="login100-form-btn" onclick="navigateStep(1, 2)">Suivant</button>
                    </div>
                </div>

                <!-- Étape 2 -->
                <div id="step-2" class="step" aria-hidden="true">
                    <span class="login100-form-title mb-4">
                        <i class="" aria-hidden="true"></i>
                        <br>
                        <h5>Veuillez entrer votre informations personnelles ?</h5>
                    </span>

                    <div class="wrap-input100 validate-input">
                        <input class="input100" type="text" name="name" placeholder="Nom" required>
                        <span class="symbol-input100"><i class="fa fa-user" aria-hidden="true"></i></span>
                    </div>

                    <br>

                    <div class="wrap-input100 validate-input">
                        <input class="input100" type="tel" name="numero" placeholder="Téléphone" required>
                        <span class="symbol-input100"><i class="fa fa-phone" aria-hidden="true"></i></span>
                    </div>

                    <br>

                    <div class="wrap-input100 validate-input">
                        <input class="input100" type="text" name="adresse" placeholder="Adresse" required>
                        <span class="symbol-input100"><i class="fa fa-home" aria-hidden="true"></i></span>
                    </div>


                    <div class="container-login100-form-btn">
                        <button type="button" class="login100-form-btn mb-3" onclick="goBack()">Précédent</button>

                        <button type="button" class="login100-form-btn" onclick="navigateStep(2, 3)">Suivant</button>
                    </div>



                </div>

                <!-- Étape 3 -->
                <div id="step-3" class="step" aria-hidden="true">
                    <span class="login100-form-title mb-4">
                        <i class="" aria-hidden="true"></i>
                        <br>
                        <h5>Votre mot de passe s'il vous plait?</h5>
                    </span>
                    <div class="wrap-input100 validate-input">
                        <input class="input100" type="password" name="password" placeholder="Mot de passe" required>
                        <span class="symbol-input100"><i class="fa fa-lock" aria-hidden="true"></i></span>
                    </div>
                    <br>
                    <div class="wrap-input100 validate-input">
                        <input class="input100" type="password" name="password_confirmation"
                            placeholder="Confirmer le mot de passe" required>
                        <span class="symbol-input100"><i class="fa fa-lock" aria-hidden="true"></i></span>
                    </div>

                    <div class="container-login100-form-btn">
                        <button type="button" class="login100-form-btn mb-3"
                            onclick="navigateStep(3, 2)">Précédent</button>
                        <button type="submit" class="login100-form-btn">Finaliser</button>
                    </div>
                </div>

                <br>
                    <br>
                    <a class="txt2" href="{{ route('login') }}">
                        Vous avez de compte ?
                        <i class="fa fa-long-arrow-right m-l-5" aria-hidden="true"></i>
                    </a>
            </form>
        </div>
    </div>

    <script>
        // Fonction pour revenir à la page précédente dans l'historique du navigateur
        function goBack() {
            window.history.back();
        }
    </script>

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




    <!-- Scripts -->
    <script>
        // Navigation avec validation des étapes
        function validateStep(step) {
            const inputs = document.querySelectorAll(`#step-${step} input[required], #step-${step} select[required]`);
            for (let input of inputs) {
                if (!input.value.trim()) {
                    alert(`Veuillez remplir le champ : ${input.name}`);
                    input.focus();
                    return false;
                }
            }
            return true;
        }

        function navigateStep(currentStep, nextStep) {
            if (!validateStep(currentStep)) return;
            document.getElementById(`step-${currentStep}`).classList.remove('active');
            document.getElementById(`step-${currentStep}`).setAttribute('aria-hidden', 'true');
            document.getElementById(`step-${nextStep}`).classList.add('active');
            document.getElementById(`step-${nextStep}`).setAttribute('aria-hidden', 'false');
        }

        // Afficher ou masquer les préférences
        document.querySelector('select[name="role_id"]').addEventListener('change', function() {
            const categorySelect = document.getElementById('categorySelect');
            const selectedRole = this.options[this.selectedIndex].text;

            if (selectedRole === 'Clients') {
                categorySelect.style.display = 'block';
            } else {
                categorySelect.style.display = 'none';
            }
        });
    </script>
</body>

</html>
