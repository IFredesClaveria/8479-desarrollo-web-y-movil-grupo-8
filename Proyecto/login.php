<?php
// login.php - Autenticación de Usuarios y Registro de Clientes

$pageTitle = "Acceso y Registro";
include 'includes/header.php';
include 'includes/navbar.php';

// Determinar pestaña activa mediante parámetro GET
$action = isset($_GET['action']) ? $_GET['action'] : 'login';

// Mensajes de feedback simulados
$mensajeExito = '';
$mensajeError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipoForm = isset($_POST['tipo_form']) ? $_POST['tipo_form'] : '';

    if ($tipoForm === 'login') {
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);
        $perfil = $_POST['perfil'];

        if (!empty($email) && !empty($password)) {
            // Simulación de autenticación (CU1)
            $mensajeExito = "¡Bienvenido a El Mariachi! Has ingresado con el perfil de <strong>" . htmlspecialchars(ucfirst($perfil)) . "</strong>.";
        } else {
            $mensajeError = "Por favor, completa todos los campos para iniciar sesión.";
        }
    } elseif ($tipoForm === 'registro') {
        $nombre = trim($_POST['nombre']);
        $rut = trim($_POST['rut']);
        $email = trim($_POST['email']);
        $telefono = trim($_POST['telefono']);
        $comuna = $_POST['comuna'];
        $direccion = trim($_POST['direccion']);
        $pass1 = $_POST['pass1'];
        $pass2 = $_POST['pass2'];

        if ($pass1 !== $pass2) {
            $mensajeError = "Las contraseñas no coinciden. Inténtalo de nuevo.";
            $action = 'register';
        } elseif (!empty($nombre) && !empty($email) && !empty($direccion)) {
            // Simulación de registro exitoso (CU3)
            $mensajeExito = "¡Registro completado con éxito, <strong>" . htmlspecialchars($nombre) . "</strong>! Ahora puedes iniciar sesión con tu correo.";
            $action = 'login';
        } else {
            $mensajeError = "Por favor, completa todos los campos obligatorios del registro.";
            $action = 'register';
        }
    }
}
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">

            <!-- Encabezado de la Sección -->
            <div class="text-center mb-4">
                <h1 class="display-5 font-mariachi text-mariachi mb-2">
                    <i class="bi bi-person-badge me-2"></i>Mi Cuenta El Mariachi
                </h1>
                <p class="text-muted">Accede a tu perfil o regístrate para pedir tus tacos favoritos a domicilio</p>
                <div class="divider-mariachi mx-auto"></div>
            </div>

            <!-- Alertas de Feedback -->
            <?php if (!empty($mensajeExito)): ?>
                <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2 fs-5"></i> <?php echo $mensajeExito; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (!empty($mensajeError)): ?>
                <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i> <?php echo $mensajeError; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Tarjeta Principal con Pestañas Navegables -->
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header bg-mariachi p-0 border-0">
                    <ul class="nav nav-tabs nav-justified border-0" id="authTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link font-weight-bold py-3 text-white border-0 rounded-0 <?php echo ($action === 'login') ? 'active bg-white text-mariachi fw-bold' : 'opacity-75'; ?>" 
                                    id="login-tab" data-bs-toggle="tab" data-bs-target="#login-pane" type="button" role="tab" aria-controls="login-pane" aria-selected="<?php echo ($action === 'login') ? 'true' : 'false'; ?>">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Iniciar Sesión
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link font-weight-bold py-3 text-white border-0 rounded-0 <?php echo ($action === 'register') ? 'active bg-white text-mariachi fw-bold' : 'opacity-75'; ?>" 
                                    id="register-tab" data-bs-toggle="tab" data-bs-target="#register-pane" type="button" role="tab" aria-controls="register-pane" aria-selected="<?php echo ($action === 'register') ? 'true' : 'false'; ?>">
                                <i class="bi bi-person-plus-fill me-2"></i>Registrarse
                            </button>
                        </li>
                    </ul>
                </div>

                <div class="card-body p-4 p-md-5 bg-white">
                    <div class="tab-content" id="authTabsContent">

                        <!-- PESTAÑA 1: INICIAR SESIÓN (CU1: Acceso por Perfiles) -->
                        <div class="tab-pane fade <?php echo ($action === 'login') ? 'show active' : ''; ?>" id="login-pane" role="tabpanel" aria-labelledby="login-tab">
                            <form action="login.php?action=login" method="POST" id="formLoginMain">
                                <input type="hidden" name="tipo_form" value="login">

                                <div class="mb-3">
                                    <label for="emailLogin" class="form-label fw-bold">Correo Electrónico / Usuario</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-mariachi"><i class="bi bi-envelope-fill"></i></span>
                                        <input type="email" class="form-control" id="emailLogin" name="email" placeholder="ejemplo@elmariachi.cl" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="passLogin" class="form-label fw-bold">Contraseña</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-mariachi"><i class="bi bi-lock-fill"></i></span>
                                        <input type="password" class="form-control" id="passLogin" name="password" placeholder="••••••••" required>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label for="perfilLogin" class="form-label fw-bold">Perfil de Usuario</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-mariachi"><i class="bi bi-shield-lock-fill"></i></span>
                                        <select class="form-select" id="perfilLogin" name="perfil">
                                            <option value="cliente" selected>Cliente</option>
                                            <option value="cajero">Cajero Virtual</option>
                                            <option value="despacho">Encargado de Despacho</option>
                                            <option value="admin">Administrador</option>
                                        </select>
                                    </div>
                                    <div class="form-text text-muted">Selecciona tu perfil según las funciones asignadas en la taquería.</div>
                                </div>

                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-mariachi btn-lg font-weight-bold rounded-pill shadow-sm py-3">
                                        <i class="bi bi-box-arrow-in-right me-2"></i>Ingresar al Sistema
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- PESTAÑA 2: REGISTRO DE CLIENTE (CU3) -->
                        <div class="tab-pane fade <?php echo ($action === 'register') ? 'show active' : ''; ?>" id="register-pane" role="tabpanel" aria-labelledby="register-tab">
                            <form action="login.php?action=register" method="POST" id="formRegistroMain">
                                <input type="hidden" name="tipo_form" value="registro">

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="nombreReg" class="form-label fw-bold">Nombre Completo *</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light text-mariachi"><i class="bi bi-person-fill"></i></span>
                                            <input type="text" class="form-control" id="nombreReg" name="nombre" placeholder="Juan Pérez" required>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="rutReg" class="form-label fw-bold">RUT / Identificación *</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light text-mariachi"><i class="bi bi-card-heading"></i></span>
                                            <input type="text" class="form-control" id="rutReg" name="rut" placeholder="12.345.678-9" required>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="emailReg" class="form-label fw-bold">Correo Electrónico *</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light text-mariachi"><i class="bi bi-envelope-fill"></i></span>
                                            <input type="email" class="form-control" id="emailReg" name="email" placeholder="juan.perez@email.com" required>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="telefonoReg" class="form-label fw-bold">Teléfono de Contacto *</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light text-mariachi"><i class="bi bi-telephone-fill"></i></span>
                                            <input type="tel" class="form-control" id="telefonoReg" name="telefono" placeholder="+56 9 1234 5678" required>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="comunaReg" class="form-label fw-bold">Comuna de Despacho *</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light text-mariachi"><i class="bi bi-geo-alt-fill"></i></span>
                                            <select class="form-select" id="comunaReg" name="comuna" required>
                                                <option value="" disabled selected>Selecciona tu comuna...</option>
                                                <option value="Santiago Central">Santiago Central</option>
                                                <option value="Providencia">Providencia</option>
                                                <option value="Ñuñoa">Ñuñoa</option>
                                                <option value="Las Condes">Las Condes</option>
                                                <option value="La Florida">La Florida</option>
                                                <option value="Maipú">Maipú</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="direccionReg" class="form-label fw-bold">Dirección (Calle, #, Depto) *</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light text-mariachi"><i class="bi bi-house-door-fill"></i></span>
                                            <input type="text" class="form-control" id="direccionReg" name="direccion" placeholder="Av. México #1910, Dpto 402" required>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="pass1Reg" class="form-label fw-bold">Contraseña *</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light text-mariachi"><i class="bi bi-lock-fill"></i></span>
                                            <input type="password" class="form-control" id="pass1Reg" name="pass1" placeholder="••••••••" required>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="pass2Reg" class="form-label fw-bold">Confirmar Contraseña *</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light text-mariachi"><i class="bi bi-check2-circle"></i></span>
                                            <input type="password" class="form-control" id="pass2Reg" name="pass2" placeholder="••••••••" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-grid gap-2 mt-4">
                                    <button type="submit" class="btn btn-gold btn-lg font-weight-bold rounded-pill shadow-sm py-3 text-dark">
                                        <i class="bi bi-person-check-fill me-2"></i>Crear Cuenta de Cliente
                                    </button>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>

                <div class="card-footer bg-light p-3 text-center text-muted small border-0">
                    <i class="bi bi-shield-check text-mariachi me-1"></i> Tus datos personales están protegidos conforme a la política de seguridad de El Mariachi.
                </div>
            </div>

        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
