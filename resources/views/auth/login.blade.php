<!DOCTYPE html>
<html lang="en" class="h-100">
<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="keywords" content="UMA, Universidad María Auxiliadora, Plataforma, Informes" />
    <meta name="author" content="Universidad María Auxiliadora" />
    <meta name="robots" content="index, follow" />
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="Plataforma de Gestión de Informes - UMA" />
    <meta property="og:title" content="UMA - Plataforma de Gestión de Informes" />
    <meta property="og:description" content="Accede y gestiona informes académicos y administrativos desde la plataforma oficial de la Universidad María Auxiliadora." />
    <meta property="og:image" content="/uma/img/logo-uma-blanco.png" />
    <meta name="format-detection" content="telephone=no">

	<!-- PAGE TITLE HERE -->
	<title>Universidad María Auxiliadora</title>

	<!-- FAVICONS ICON -->
	<link rel="shortcut icon" type="image/png" href="/uma/img/logo-uma.ico" />

    <link href="/css/style.css" rel="stylesheet">

</head>

<style>
    html{
    background: url("/uma/login/img/uma.jpg") no-repeat center center fixed !important;
    -webkit-background-size: cover !important;
    -moz-background-size: cover !important;
    -o-background-size: cover !important;
    background-size: cover !important;
  }

  /* Estilos para los tabs */
  .active-tab {
    font-weight: bold;
    transition: all 0.3s ease;
  }

  .btn-outline-primary:hover, .btn-outline-secondary:hover {
    transform: translateY(-1px);
  }

  /* Animación suave para los campos */
  .form-group {
    transition: all 0.3s ease;
  }

  /* Mejorar el aspecto de los campos de entrada */
  .form-control:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
  }

  /* Efecto hover para el botón submit */
  #submitBtn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    transition: all 0.3s ease;
  }

  /* Estilo para mensajes de éxito */
  .alert-success {
    background-color: #d4edda;
    border-color: #c3e6cb;
    color: #155724;
  }

  /* Mejorar el contenedor principal */
  .auth-form {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 10px;
    padding: 30px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    backdrop-filter: blur(10px);
  }
</style>
<body class="h-100" style="background-color: #fff2f2e3!important;">


    <div class="authincation h-100">
        <div class="container h-100">
            <div class="row justify-content-center h-100 align-items-center">
                <div class="col-md-4">
                    <div class="authincation-content">
                        <div class="row no-gutters">
                            <div class="col-xl-12">
                                <div class="auth-form">
                                    <h4 class="text-center mb-4"><img width="280" src="/uma/login/img/logo_uma2.png" alt="logo"></h4>
                                    
                                    <!-- Tabs para alternar entre Login y Registro -->
                                    <div class="text-center mb-4">
                                        <button type="button" id="loginTab" class="btn btn-outline-primary btn-sm mx-2 active-tab">Iniciar Sesión</button>
                                        <button type="button" id="registerTab" class="btn btn-outline-secondary btn-sm mx-2">Registrarse</button>
                                    </div>

                                    <form id="authForm" action="{{route('auth.handler')}}" method="post">
                                        @csrf
                                        <input type="hidden" id="formType" name="form_type" value="login">
                                        
                                        <!-- Campo Nombre (solo visible en registro) -->
                                        <div class="form-group" id="nameField" style="display: none;">
                                            <label class="mb-1"><strong>Nombre Completo</strong></label>
                                            <input type="text" class="form-control" name="name" placeholder="Nombre completo" value="{{ old('name') }}">
                                        </div>

                                        <div class="form-group">
                                            <label class="mb-1"><strong>Correo</strong></label>
                                            <input type="email" class="form-control" name="email" placeholder="Correo" value="{{ old('email') }}" required>
                                        </div>

                                        @if(session('success'))
                                        <div class="alert alert-block alert-success">
                                            <button data-dismiss="alert" class="close close-sm" type="button"><i class="fa fa-times"></i></button>
                                            {{ session('success') }}
                                        </div>
                                        @endif

                                        @if($errors->any())
                                        <div class="alert alert-block alert-danger">
                                            <button data-dismiss="alert" class="close close-sm" type="button"><i class="fa fa-times"></i></button>
                                            @foreach($errors->all() as $error)
                                                {{ $error }}<br>
                                            @endforeach
                                        </div>
                                        @endif

                                        <div class="form-group">
                                            <label class="mb-1" form='password'><strong>Contraseña</strong></label>
                                            <div style="position: relative;">
                                            <input type="password" class="form-control" name="password" id='password' placeholder="Contraseña" required style="padding-right: 30px;">
                                            <span id="togglePassword" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;">
                                                &#128065;
                                            </span>
                                        </div>
                                        </div>

                                        <!-- Campo Confirmar Contraseña (solo visible en registro) -->
                                        <div class="form-group" id="confirmPasswordField" style="display: none;">
                                            <label class="mb-1"><strong>Confirmar Contraseña</strong></label>
                                            <div style="position: relative;">
                                            <input type="password" class="form-control" name="password_confirmation" id='password_confirmation' placeholder="Confirmar contraseña" style="padding-right: 30px;">
                                            <span id="togglePasswordConfirmation" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;">
                                                &#128065;
                                            </span>
                                        </div>
                                        </div>
                                        <!-- Opciones adicionales solo para login -->
                                        <div class="form-row d-flex justify-content-between mt-4 mb-2" id="loginOptions">
                                            <div class="form-group">
                                               <div class="custom-control custom-checkbox ml-1">
													<input type="checkbox" class="custom-control-input" id="basic_checkbox_1">
													<label class="custom-control-label" for="basic_checkbox_1">Recordar mis credenciales</label>
												</div>
                                            </div>
                                            <div class="form-group">
                                                <a href="page-forgot-password.html">¿Has olvidado tu contraseña?</a>
                                            </div>
                                        </div>
                                        
                                        <div class="text-center">
                                            <button type="submit" class="btn btn-primary btn-block" id="submitBtn">INGRESAR</button>
                                        </div>
                                    </form>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!--**********************************
        Scripts
    ***********************************-->
    <!-- Required vendors -->
    <script src="/vendor/global/global.min.js"></script>
	<script src="/vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
    <script src="/js/custom.min.js"></script>
    <script src="/js/deznav-init.js"></script>

    <!-- JavaScript para funcionalidad login/registro -->
    <script>
        // Mostrar/ocultar contraseña
        document.getElementById('togglePassword').addEventListener('click', function () {
            const passwordField = document.getElementById('password');
            const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordField.setAttribute('type', type);
            this.innerHTML = type === 'password' ? '&#128065;' : '&#128064;';
        });

        // Mostrar/ocultar confirmación de contraseña
        document.addEventListener('DOMContentLoaded', function() {
            const togglePasswordConfirmation = document.getElementById('togglePasswordConfirmation');
            if (togglePasswordConfirmation) {
                togglePasswordConfirmation.addEventListener('click', function () {
                    const passwordField = document.getElementById('password_confirmation');
                    const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordField.setAttribute('type', type);
                    this.innerHTML = type === 'password' ? '&#128065;' : '&#128064;';
                });
            }
        });

        // Alternar entre login y registro
        document.getElementById('loginTab').addEventListener('click', function() {
            switchToLogin();
        });

        document.getElementById('registerTab').addEventListener('click', function() {
            switchToRegister();
        });

        // Mantener el estado correcto si hay errores de validación
        @if(old('form_type') === 'register' || $errors->has('name') || $errors->has('password_confirmation'))
            switchToRegister();
        @endif

        // Agregar indicador de carga al enviar el formulario
        document.getElementById('authForm').addEventListener('submit', function() {
            const submitBtn = document.getElementById('submitBtn');
            const originalText = submitBtn.textContent;
            
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Procesando...';
            submitBtn.disabled = true;
            
            // Si hay un error de validación del navegador, restaurar el botón
            setTimeout(function() {
                if (submitBtn.disabled) {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
            }, 500);
        });

        function switchToLogin() {
            // Cambiar tabs activos
            document.getElementById('loginTab').classList.add('active-tab');
            document.getElementById('loginTab').classList.remove('btn-outline-primary');
            document.getElementById('loginTab').classList.add('btn-primary');
            
            document.getElementById('registerTab').classList.remove('active-tab');
            document.getElementById('registerTab').classList.remove('btn-primary');
            document.getElementById('registerTab').classList.add('btn-outline-secondary');

            // Ocultar campos de registro
            document.getElementById('nameField').style.display = 'none';
            document.getElementById('confirmPasswordField').style.display = 'none';
            
            // Mostrar opciones de login
            document.getElementById('loginOptions').style.display = 'flex';
            
            // Cambiar tipo de formulario y botón
            document.getElementById('formType').value = 'login';
            document.getElementById('submitBtn').textContent = 'INGRESAR';
            
            // Quitar required de campos de registro
            document.querySelector('input[name="name"]').removeAttribute('required');
            document.querySelector('input[name="password_confirmation"]').removeAttribute('required');
        }

        function switchToRegister() {
            // Cambiar tabs activos
            document.getElementById('registerTab').classList.add('active-tab');
            document.getElementById('registerTab').classList.remove('btn-outline-secondary');
            document.getElementById('registerTab').classList.add('btn-primary');
            
            document.getElementById('loginTab').classList.remove('active-tab');
            document.getElementById('loginTab').classList.remove('btn-primary');
            document.getElementById('loginTab').classList.add('btn-outline-primary');

            // Mostrar campos de registro
            document.getElementById('nameField').style.display = 'block';
            document.getElementById('confirmPasswordField').style.display = 'block';
            
            // Ocultar opciones de login
            document.getElementById('loginOptions').style.display = 'none';
            
            // Cambiar tipo de formulario y botón
            document.getElementById('formType').value = 'register';
            document.getElementById('submitBtn').textContent = 'REGISTRARSE';
            
            // Agregar required a campos de registro
            document.querySelector('input[name="name"]').setAttribute('required', 'required');
            document.querySelector('input[name="password_confirmation"]').setAttribute('required', 'required');
        }

        // Validación en tiempo real para confirmación de contraseña
        document.addEventListener('DOMContentLoaded', function() {
            const passwordField = document.getElementById('password');
            const confirmPasswordField = document.getElementById('password_confirmation');
            
            if (confirmPasswordField) {
                confirmPasswordField.addEventListener('input', function() {
                    if (this.value !== passwordField.value) {
                        this.setCustomValidity('Las contraseñas no coinciden');
                    } else {
                        this.setCustomValidity('');
                    }
                });

                passwordField.addEventListener('input', function() {
                    if (confirmPasswordField.value && confirmPasswordField.value !== this.value) {
                        confirmPasswordField.setCustomValidity('Las contraseñas no coinciden');
                    } else {
                        confirmPasswordField.setCustomValidity('');
                    }
                });
            }
        });
    </script>

</body>

</html>
