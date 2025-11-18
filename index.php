<?php session_start() ?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Optiweb - Inicio de Sesión</title>
    <link rel="stylesheet" href="node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script src="node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
    <!-- Main Header -->
    <header class="main-header">
        <nav class="navbar navbar-expand-lg bg-primary " data-bs-theme="dark">
            <div class="container justify-content-center align-items-center">
                <h1 class="text-white text-center">Bienvenido</h1>
            </div>
        </nav>
    </header>
    <main class="login-container mt-5 d-flex justify-content-center align-items-center h-100">
        <div class="container h-100">
            <div class="row justify-content-center h-100">
                <div class="col-12 col-md-8 col-lg-6 h-100">
                    <div class="login-box h-100 d-flex justify-content-center align-items-center w-200 p-5 mb-5">
                        <form action="Controlador/validarUsuario.php" method="POST" class="h-100">
                            <div class="form-group tyle=">
                                <h2 class="text-center mb-4 fw-bold size-5">BEWE</h2>
                                <p class="text-center text-muted mb-4">Sistema de optometría y seguimiento de pacientes
                                </p>
                            </div>
                            <div class="mb-3 form-group">

                                <!-- usuario -->
                                <label for="usuario" class="form-label fw-bold">Usuario</label>
                                <div class="input-group">
                                    <span class="input-group-text input-group-icon">
                                        <i class="bi bi-person-fill"></i>
                                    </span>
                                    <input type="text" class="form-control" id="usuario" name="usuario"
                                        placeholder="ingresa tu usuario" required>
                                </div>
                            </div>
                            <div class="mb-4 form-group">
                                <label for="contraseña" class="form-label fw-bold">Contraseña</label>
                                <div class="input-group">
                                    <span class="input-group-text input-group-icon">
                                        <i class="bi bi-lock-fill"></i>
                                    </span>

                                    <!-- Contraseña -->
                                    <input type="password" class="form-control" id="contraseña" name="contrasena"
                                        placeholder="ingresa tu contraseña" required>
                                </div><br>

                                <button type="submit" class="btn btn-success" name="iniciarSesion">Iniciar
                                    Sesión</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>

</html>