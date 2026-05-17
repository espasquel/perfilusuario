<?php
session_start();

if (isset($_SESSION['identificador_usuario'])) {
    header('Location: perfil.php');
    exit;
}

$mensaje_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require 'config/db.php';

    $correo_electronico   = trim($_POST['correo_electronico'] ?? '');
    $contrasena_ingresada = $_POST['contrasena'] ?? '';

    if (empty($correo_electronico) || empty($contrasena_ingresada)) {
        $mensaje_error = 'Por favor completa todos los campos.';
    } elseif (!filter_var($correo_electronico, FILTER_VALIDATE_EMAIL)) {
        $mensaje_error = 'El correo electrónico no tiene un formato válido.';
    } else {
        $consulta_buscar_usuario = $conexion_base_datos->prepare(
            "SELECT id, nombre, password FROM usuarios WHERE correo = ? LIMIT 1"
        );
        $consulta_buscar_usuario->execute([$correo_electronico]);
        $datos_usuario_encontrado = $consulta_buscar_usuario->fetch();

        if ($datos_usuario_encontrado && password_verify($contrasena_ingresada, $datos_usuario_encontrado['password'])) {
            session_regenerate_id(true);
            $_SESSION['identificador_usuario'] = $datos_usuario_encontrado['id'];
            $_SESSION['nombre_usuario']        = $datos_usuario_encontrado['nombre'];
            header('Location: perfil.php');
            exit;
        } else {
            $mensaje_error = 'Correo electrónico o contraseña incorrectos.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión – MiSistema</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-50 flex flex-col">

    <main class="flex-1 flex items-center justify-center px-4 py-10">
        <div class="w-full max-w-md">
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

                <div class="bg-green-800 px-8 py-6 text-center">
                    <h1 class="text-2xl font-bold text-white tracking-tight">MiSistema</h1>
                    <p class="text-green-300 text-sm mt-1">Sistema de gestión de usuarios</p>
                </div>

                <div class="px-8 py-7">
                    <h2 class="text-lg font-semibold text-gray-800 mb-5">Iniciar sesión</h2>

                    <?php if ($mensaje_error): ?>
                    <div class="flex items-start gap-3 bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded-r-lg mb-5 text-sm">
                        <svg class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        <span><?= htmlspecialchars($mensaje_error) ?></span>
                    </div>
                    <?php endif; ?>

                    <form method="POST" action="index.php" novalidate>

                        <div class="mb-4">
                            <label for="correo_electronico" class="block text-sm font-medium text-gray-700 mb-1.5">
                                Correo electrónico
                            </label>
                            <input
                                type="email"
                                id="correo_electronico"
                                name="correo_electronico"
                                value="<?= htmlspecialchars($_POST['correo_electronico'] ?? '') ?>"
                                placeholder="ejemplo@correo.com"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition duration-200"
                                required
                            >
                        </div>

                        <div class="mb-6">
                            <label for="contrasena" class="block text-sm font-medium text-gray-700 mb-1.5">
                                Contraseña
                            </label>
                            <input
                                type="password"
                                id="contrasena"
                                name="contrasena"
                                placeholder="••••••••"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition duration-200"
                                required
                            >
                        </div>

                        <button
                            type="submit"
                            class="w-full bg-green-700 hover:bg-green-800 active:scale-95 text-white font-semibold py-2.5 px-4 rounded-lg transition duration-200 text-sm"
                        >
                            Ingresar al sistema
                        </button>

                    </form>

                    <p class="text-center text-sm text-gray-500 mt-6">
                        ¿No tienes cuenta?
                        <a href="registro.php" class="text-green-700 font-semibold hover:underline">Regístrate aquí</a>
                    </p>
                </div>

            </div>
        </div>
    </main>

    <footer class="text-center py-4 text-xs text-gray-400">
        &copy; <?= date('Y') ?> MiSistema
    </footer>

</body>
</html>
