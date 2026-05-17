<?php
session_start();

if (!isset($_SESSION['identificador_usuario'])) {
    header('Location: index.php');
    exit;
}

require 'config/db.php';

$mensaje_error = '';
$mensaje_exito = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $contrasena_actual       = $_POST['contrasena_actual']       ?? '';
    $contrasena_nueva        = $_POST['contrasena_nueva']        ?? '';
    $contrasena_confirmacion = $_POST['contrasena_confirmacion'] ?? '';

    if (empty($contrasena_actual) || empty($contrasena_nueva) || empty($contrasena_confirmacion)) {
        $mensaje_error = 'Por favor completa todos los campos.';

    } elseif (strlen($contrasena_nueva) < 6) {
        $mensaje_error = 'La nueva contraseña debe tener al menos 6 caracteres.';

    } elseif ($contrasena_nueva !== $contrasena_confirmacion) {
        $mensaje_error = 'La nueva contraseña y su confirmación no coinciden.';

    } else {
        $consulta_hash_actual = $conexion_base_datos->prepare(
            "SELECT password FROM usuarios WHERE id = ? LIMIT 1"
        );
        $consulta_hash_actual->execute([$_SESSION['identificador_usuario']]);
        $datos_contrasena_almacenada = $consulta_hash_actual->fetch();

        if (!password_verify($contrasena_actual, $datos_contrasena_almacenada['password'])) {
            $mensaje_error = 'La contraseña actual es incorrecta.';

        } else {
            $hash_contrasena_nueva = password_hash($contrasena_nueva, PASSWORD_DEFAULT);

            $consulta_actualizar_contrasena = $conexion_base_datos->prepare(
                "UPDATE usuarios SET password = ? WHERE id = ?"
            );
            $consulta_actualizar_contrasena->execute([
                $hash_contrasena_nueva,
                $_SESSION['identificador_usuario'],
            ]);

            $mensaje_exito = 'Contraseña actualizada correctamente.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cambiar Contraseña – MiSistema</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-50 flex flex-col">

    <!-- Barra de navegación (zona autenticada) -->
    <nav class="bg-green-800 shadow-md">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 py-3 flex items-center justify-between">
            <span class="text-white font-bold text-base tracking-tight">MiSistema</span>
            <div class="flex items-center gap-1 sm:gap-2">
                <span class="text-green-300 text-sm hidden sm:inline mr-2">
                    Hola, <?= htmlspecialchars($_SESSION['nombre_usuario']) ?>
                </span>
                <a href="perfil.php"
                   class="text-green-200 hover:text-white text-sm font-medium px-3 py-1.5 rounded-lg hover:bg-green-700 transition duration-200">
                    Mi Perfil
                </a>
                <a href="cambiar_password.php"
                   class="text-white bg-green-700 text-sm font-medium px-3 py-1.5 rounded-lg transition duration-200">
                    Contraseña
                </a>
                <a href="logout.php"
                   class="text-white text-sm font-medium px-3 py-1.5 rounded-lg bg-red-600 hover:bg-red-700 transition duration-200">
                    Salir
                </a>
            </div>
        </div>
    </nav>

    <main class="flex-1 flex items-start justify-center px-4 py-10">
        <div class="w-full max-w-md">

            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

                <!-- Encabezado -->
                <div class="bg-green-800 px-8 py-5">
                    <h1 class="text-xl font-bold text-white">Cambiar Contraseña</h1>
                    <p class="text-green-300 text-sm mt-0.5">Debes conocer tu contraseña actual para continuar</p>
                </div>

                <div class="px-8 py-7">

                    <?php if ($mensaje_error): ?>
                    <div class="flex items-start gap-3 bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded-r-lg mb-6 text-sm">
                        <svg class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        <span><?= htmlspecialchars($mensaje_error) ?></span>
                    </div>
                    <?php endif; ?>

                    <?php if ($mensaje_exito): ?>
                    <div class="flex items-start gap-3 bg-green-50 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded-r-lg mb-6 text-sm">
                        <svg class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span><?= htmlspecialchars($mensaje_exito) ?></span>
                    </div>
                    <?php endif; ?>

                    <form method="POST" action="cambiar_password.php" novalidate>

                        <div class="mb-4">
                            <label for="contrasena_actual" class="block text-sm font-medium text-gray-700 mb-1.5">
                                Contraseña actual
                            </label>
                            <input
                                type="password"
                                id="contrasena_actual"
                                name="contrasena_actual"
                                placeholder="••••••••"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition duration-200"
                                required
                            >
                        </div>

                        <div class="mb-4">
                            <label for="contrasena_nueva" class="block text-sm font-medium text-gray-700 mb-1.5">
                                Nueva contraseña
                                <span class="text-gray-400 font-normal">(mín. 6 caracteres)</span>
                            </label>
                            <input
                                type="password"
                                id="contrasena_nueva"
                                name="contrasena_nueva"
                                placeholder="••••••••"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition duration-200"
                                required
                            >
                        </div>

                        <div class="mb-6">
                            <label for="contrasena_confirmacion" class="block text-sm font-medium text-gray-700 mb-1.5">
                                Confirmar nueva contraseña
                            </label>
                            <input
                                type="password"
                                id="contrasena_confirmacion"
                                name="contrasena_confirmacion"
                                placeholder="••••••••"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition duration-200"
                                required
                            >
                        </div>

                        <div class="flex gap-3">
                            <button
                                type="submit"
                                class="flex-1 bg-green-700 hover:bg-green-800 active:scale-95 text-white font-semibold py-2.5 px-4 rounded-lg transition duration-200 text-sm"
                            >
                                Cambiar contraseña
                            </button>
                            <a
                                href="perfil.php"
                                class="flex-1 text-center border border-gray-300 hover:border-gray-400 text-gray-700 hover:text-gray-900 font-medium py-2.5 px-4 rounded-lg transition duration-200 text-sm"
                            >
                                Volver al perfil
                            </a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </main>

    <footer class="text-center py-4 text-xs text-gray-400">
        &copy; <?= date('Y') ?> MiSistema
    </footer>

</body>
</html>
