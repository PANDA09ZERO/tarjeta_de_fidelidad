<?php
session_start();
require_once __DIR__ . '/../controller/AuthController.php';
$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre = trim($_POST['txtUser'] ?? '');
    $clave = trim($_POST['txtPass'] ?? '');

    if ($nombre === '' || $clave === '') {

        $mensaje = 'Complete todos los campos';

    } else {

        $auth = new AuthController();

        if ($auth->login($nombre, $clave)) {

            header('Location: home.php');
            exit;
        }

        $mensaje = 'Correo o clave incorrectos';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="index, follow">
    <meta name="description" content="Software de agenda util y facil de usar">
    <meta name="keywords" content="agenda,gratis,facil,interctiva">
    <meta name="author" content="Panda">

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="icon"  href="../image/icono.ico" type="icon/icon">

    <title>login - Tarjeta de Fidelidad</title>

</head>
<body>
    <header>
    </header>
    <main>
        <div class="cabezera">
            <h2>HEllO!</h2>
             <H1>Good Morning</H1>
        </div>
        <div class="caja">
            <form action="" method="post" id="frmLogin">
                <h1><h style="color: blueviolet;">Login</h> your account </h1>
                <p>Username</p>
                <input type="text" name="txtUser" id="txtUser"  required>
                <p>Password</p>
                <input type="password" name="txtPass" id="txtPass"  required>
                <a href="#">forget password?</a>
               <div class="buttons">
                <button type="submit" id="btnPrimary">Login</button>
                <button type="submit" id="btnSecondary">Create Account</button>
               </div>
            </form>
        </div>

    </main>
    <footer>

    </footer>
</body>
</html>