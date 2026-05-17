<?php
session_start();

if (isset($_SESSION['identificador_usuario'])) {
    header('Location: perfil.php');
    exit;
}

$mensaje_error    = '';
$mensaje_exito    = '';
$registro_exitoso = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require 'config/db.php';

    $numero_cedula           = trim($_POST['numero_cedula']           ?? '');
    $nombre_completo         = trim($_POST['nombre_completo']         ?? '');
    $correo_electronico      = trim($_POST['correo_electronico']      ?? '');
    $contrasena              = $_POST['contrasena']              ?? '';
    $contrasena_confirmacion = $_POST['contrasena_confirmacion'] ?? '';

    if (empty($numero_cedula) || empty($nombre_completo) || empty($correo_electronico)
        || empty($contrasena) || empty($contrasena_confirmacion)) {
        $mensaje_error = 'Por favor completa todos los campos.';

    } elseif (!filter_var($correo_electronico, FILTER_VALIDATE_EMAIL)) {
        $mensaje_error = 'El correo electrónico no tiene un formato válido.';

    } elseif (strlen($contrasena) < 6) {
        $mensaje_error = 'La contraseña debe tener al menos 6 caracteres.';

    } elseif ($contrasena !== $contrasena_confirmacion) {
        $mensaje_error = 'Las contraseñas no coinciden.';

    } else {
        $consulta_verificar_correo = $conexion_base_datos->prepare(
            "SELECT id FROM usuarios WHERE correo = ? LIMIT 1"
        );
        $consulta_verificar_correo->execute([$correo_electronico]);

        if ($consulta_verificar_correo->fetch()) {
            $mensaje_error = 'Ese correo electrónico ya está registrado.';

        } else {
            $consulta_verificar_cedula = $conexion_base_datos->prepare(
                "SELECT id FROM usuarios WHERE cedula = ? LIMIT 1"
            );
            $consulta_verificar_cedula->execute([$numero_cedula]);

            if ($consulta_verificar_cedula->fetch()) {
                $mensaje_error = 'Esa cédula ya está registrada.';

            } else {
                $hash_contrasena = password_hash($contrasena, PASSWORD_DEFAULT);

                $consulta_insertar_usuario = $conexion_base_datos->prepare(
                    "INSERT INTO usuarios (cedula, nombre, correo, password)
                     VALUES (?, ?, ?, ?)"
                );
                $consulta_insertar_usuario->execute([
                    $numero_cedula,
                    $nombre_completo,
                    $correo_electronico,
                    $hash_contrasena,
                ]);

                $mensaje_exito    = 'Cuenta creada exitosamente. Ya puedes iniciar sesión.';
                $registro_exitoso = true;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro – MiSistema</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-50 flex flex-col">

    <main class="flex-1 flex items-center justify-center px-4 py-10">
        <div class="w-full max-w-lg">
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

                <div class="bg-green-800 px-8 py-6 text-center">
                    <h1 class="text-2xl font-bold text-white tracking-tight">MiSistema</h1>
                    <p class="text-green-300 text-sm mt-1">Crea tu cuenta para comenzar</p>
                </div>

                <div class="px-8 py-7">
                    <h2 class="text-lg font-semibold text-gray-800 mb-5">Crear cuenta</h2>

                    <?php if ($mensaje_error): ?>
                    <div class="flex items-start gap-3 bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded-r-lg mb-5 text-sm">
                        <svg class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        <span><?= htmlspecialchars($mensaje_error) ?></span>
                    </div>
                    <?php endif; ?>

                    <?php if ($mensaje_exito): ?>
                    <div class="flex items-start gap-3 bg-green-50 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded-r-lg mb-5 text-sm">
                        <svg class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span><?= htmlspecialchars($mensaje_exito) ?></span>
                    </div>
                    <?php endif; ?>

                    <?php if (!$registro_exitoso): ?>
                    <form method="POST" action="registro.php" novalidate>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="numero_cedula" class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Cédula
                                </label>
                                <input
                                    type="text"
                                    id="numero_cedula"
                                    name="numero_cedula"
                                    value="<?= htmlspecialchars($_POST['numero_cedula'] ?? '') ?>"
                                    placeholder="Ej: 1234567890"
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition duration-200"
                                    required
                                >
                            </div>
                            <div>
                                <label for="nombre_completo" class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Nombre completo
                                </label>
                                <input
                                    type="text"
                                    id="nombre_completo"
                                    name="nombre_completo"
                                    value="<?= htmlspecialchars($_POST['nombre_completo'] ?? '') ?>"
                                    placeholder="Juan Pérez"
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition duration-200"
                                    required
                                >
                            </div>
                        </div>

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

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                            <div>
                                <label for="contrasena" class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Contraseña
                                    <span class="text-gray-400 font-normal">(mín. 6 car.)</span>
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
                            <div>
                                <label for="contrasena_confirmacion" class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Confirmar contraseña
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
                        </div>

                        <button
                            type="submit"
                            class="w-full bg-green-700 hover:bg-green-800 active:scale-95 text-white font-semibold py-2.5 px-4 rounded-lg transition duration-200 text-sm"
                        >
                            Crear cuenta
                        </button>

                    </form>
                    <?php else: ?>
                    <a
                        href="index.php"
                        class="block w-full bg-green-700 hover:bg-green-800 text-white font-semibold py-2.5 px-4 rounded-lg transition duration-200 text-sm text-center"
                    >
                        Ir al inicio de sesión
                    </a>
                    <?php endif; ?>

                    <p class="text-center text-sm text-gray-500 mt-6">
                        ¿Ya tienes cuenta?
                        <a href="index.php" class="text-green-700 font-semibold hover:underline">Inicia sesión</a>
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
