<?php
session_start();

if (!isset($_SESSION['identificador_usuario'])) {
    header('Location: index.php');
    exit;
}

require 'config/db.php';

$mensaje_error  = '';
$mensaje_exito  = '';

$consulta_datos_usuario = $conexion_base_datos->prepare(
    "SELECT id, cedula, nombre, correo, fecha_registro FROM usuarios WHERE id = ? LIMIT 1"
);
$consulta_datos_usuario->execute([$_SESSION['identificador_usuario']]);
$datos_usuario_actual = $consulta_datos_usuario->fetch();

if (!$datos_usuario_actual) {
    session_unset();
    session_destroy();
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre_completo_nuevo = trim($_POST['nombre_completo'] ?? '');
    $correo_electronico_nuevo = trim($_POST['correo_electronico'] ?? '');

    if (empty($nombre_completo_nuevo) || empty($correo_electronico_nuevo)) {
        $mensaje_error = 'El nombre y el correo electrónico no pueden estar vacíos.';

    } elseif (!filter_var($correo_electronico_nuevo, FILTER_VALIDATE_EMAIL)) {
        $mensaje_error = 'El correo electrónico no tiene un formato válido.';

    } else {
        $consulta_verificar_correo_duplicado = $conexion_base_datos->prepare(
            "SELECT id FROM usuarios WHERE correo = ? AND id != ? LIMIT 1"
        );
        $consulta_verificar_correo_duplicado->execute([
            $correo_electronico_nuevo,
            $_SESSION['identificador_usuario'],
        ]);

        if ($consulta_verificar_correo_duplicado->fetch()) {
            $mensaje_error = 'Ese correo electrónico ya está en uso por otra cuenta.';

        } else {
            $consulta_actualizar_perfil = $conexion_base_datos->prepare(
                "UPDATE usuarios SET nombre = ?, correo = ? WHERE id = ?"
            );
            $consulta_actualizar_perfil->execute([
                $nombre_completo_nuevo,
                $correo_electronico_nuevo,
                $_SESSION['identificador_usuario'],
            ]);

            $_SESSION['nombre_usuario'] = $nombre_completo_nuevo;

            $mensaje_exito = 'Perfil actualizado correctamente.';

            $datos_usuario_actual['nombre'] = $nombre_completo_nuevo;
            $datos_usuario_actual['correo'] = $correo_electronico_nuevo;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil – MiSistema</title>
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
                   class="text-white bg-green-700 text-sm font-medium px-3 py-1.5 rounded-lg transition duration-200">
                    Mi Perfil
                </a>
                <a href="cambiar_password.php"
                   class="text-green-200 hover:text-white text-sm font-medium px-3 py-1.5 rounded-lg hover:bg-green-700 transition duration-200">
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
        <div class="w-full max-w-lg">

            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

                <!-- Encabezado de la tarjeta -->
                <div class="bg-green-800 px-8 py-5">
                    <h1 class="text-xl font-bold text-white">Mi Perfil</h1>
                    <p class="text-green-300 text-sm mt-0.5">Consulta y actualiza tu información personal</p>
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

                    <!-- Datos de solo lectura -->
                    <div class="bg-gray-50 rounded-xl px-5 py-4 mb-6 grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-0.5">Cédula</p>
                            <p class="text-gray-800 font-medium text-sm"><?= htmlspecialchars($datos_usuario_actual['cedula']) ?></p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-0.5">Miembro desde</p>
                            <p class="text-gray-800 font-medium text-sm">
                                <?= htmlspecialchars(date('d/m/Y', strtotime($datos_usuario_actual['fecha_registro']))) ?>
                            </p>
                        </div>
                    </div>

                    <!-- Formulario de actualización de nombre y correo -->
                    <form method="POST" action="perfil.php" novalidate>

                        <div class="mb-4">
                            <label for="nombre_completo" class="block text-sm font-medium text-gray-700 mb-1.5">
                                Nombre completo
                            </label>
                            <input
                                type="text"
                                id="nombre_completo"
                                name="nombre_completo"
                                value="<?= htmlspecialchars($datos_usuario_actual['nombre']) ?>"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition duration-200"
                                required
                            >
                        </div>

                        <div class="mb-6">
                            <label for="correo_electronico" class="block text-sm font-medium text-gray-700 mb-1.5">
                                Correo electrónico
                            </label>
                            <input
                                type="email"
                                id="correo_electronico"
                                name="correo_electronico"
                                value="<?= htmlspecialchars($datos_usuario_actual['correo']) ?>"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition duration-200"
                                required
                            >
                        </div>

                        <div class="flex gap-3">
                            <button
                                type="submit"
                                class="flex-1 bg-green-700 hover:bg-green-800 active:scale-95 text-white font-semibold py-2.5 px-4 rounded-lg transition duration-200 text-sm"
                            >
                                Guardar cambios
                            </button>
                            <a
                                href="cambiar_password.php"
                                class="flex-1 text-center border border-gray-300 hover:border-gray-400 text-gray-700 hover:text-gray-900 font-medium py-2.5 px-4 rounded-lg transition duration-200 text-sm"
                            >
                                Cambiar contraseña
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
