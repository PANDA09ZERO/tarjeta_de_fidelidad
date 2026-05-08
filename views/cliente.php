<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="robots" content="index, follow">
    <meta name="description" content="Sistema de fidelización de clientes">
    <meta name="keywords" content="fidelidad,puntos,clientes,vip">
    <meta name="author" content="Panda">

    <link rel="stylesheet" href="../assets/css/clientes.css">
    <link rel="icon" href="../image/icono.ico">

    <title>Clientes VIP - Fidelidad Plus</title>
</head>

<body>

    <!-- ================= HEADER ================= -->

    <header>

        <section class="lineaSuperior">

            <div class="lineaSupIzquierda">

                <img src="../image/agenda2.png" alt="logo sistema">

                <h1>Fidelidad Plus</h1>

            </div>

            <div class="lineaSupDerecha">

                <a href="#">Beneficios</a>
                <a href="#">Promociones</a>
                <a href="#">Soporte</a>

            </div>

        </section>

        <!-- ================= NAV ================= -->

        <section class="lienaInferior">

            <nav>

                <ul>

                    <li>
                        <a href="home.php">Dashboard</a>
                    </li>

                    <li>
                        <a href="cliente.php">Clientes VIP</a>
                    </li>

                    <li>
                        <a href="#">Puntos</a>
                    </li>

                    <li>
                        <a href="#">Canjes</a>
                    </li>

                    <li>
                        <a class="cerrar_sesion" href="logout.php">
                            Cerrar sesión
                        </a>
                    </li>

                </ul>

            </nav>

            <!-- ================= BUSCADOR ================= -->

            <div class="Buscar">

                <div class="cajaBuscar">

                    <button type="submit">
                        Buscar
                    </button>

                    <img src="../image/agenda.png" alt="buscar">

                    <input
                        type="text"
                        name="txtBuscar"
                        id="txtBuscar"
                        placeholder="Buscar cliente VIP"
                    >

                </div>

            </div>

        </section>

    </header>

    <!-- ================= MAIN ================= -->

    <main>

        <!-- ================= SIDEBAR ================= -->

        <section class="menuVertical">

            <ul>

                <li>
                    <a href="home.php">Inicio</a>
                </li>

                <li>
                    <a href="cliente.php">Clientes</a>
                </li>

                <li>
                    <a href="#">Tarjetas VIP</a>
                </li>

                <li>
                    <a href="#">Puntos</a>
                </li>

                <li>
                    <a href="#">Premios</a>
                </li>

                <li>
                    <a href="#">Historial</a>
                </li>

                <li>
                    <a href="logout.php">Cerrar sesión</a>
                </li>

            </ul>

        </section>

        <!-- ================= CONTENIDO ================= -->

        <section class="contenido">

            <div class="panel-fidelidad">

                <!-- ================= ENCABEZADO ================= -->

                <div class="encabezado-panel">

                    <div>

                        <h1>Clientes VIP</h1>

                        <p>
                            Gestiona clientes, tarjetas y recompensas
                        </p>

                    </div>

                    <span class="usuario-activo">

                        <?php echo e($_SESSION['usuario'] ?? 'Administrador'); ?>

                    </span>

                </div>

                <!-- ================= MENSAJES ================= -->

                <?php if ($mensaje !== ''): ?>

                <div class="mensaje <?php echo e($tipoMensaje); ?>">

                    <?php echo e($mensaje); ?>

                </div>

                <?php endif; ?>

                <!-- ================= CARDS ================= -->

                <div class="cards-resumen">

                    <div class="card-resumen">

                        <h2><?php echo count($clientes); ?></h2>

                        <p>Clientes registrados</p>

                    </div>

                    <div class="card-resumen">

                        <h2>18,420</h2>

                        <p>Puntos acumulados</p>

                    </div>

                    <div class="card-resumen">

                        <h2>640</h2>

                        <p>Canjes realizados</p>

                    </div>

                </div>

                <!-- ================= FORMULARIO ================= -->

                <div class="tarjeta-formulario">

                    <div class="titulo-formulario">

                        <h2>

                            <?php echo $modoEditar
                            ? 'Editar Cliente VIP'
                            : 'Registrar Cliente VIP'; ?>

                        </h2>

                        <p>

                            <?php echo $modoEditar
                            ? 'Actualiza la información del cliente'
                            : 'Agrega nuevos clientes al sistema'; ?>

                        </p>

                    </div>

                    <form action="" method="post" class="form-cliente">

                        <input
                            type="hidden"
                            name="accion"
                            value="<?php echo $modoEditar ? 'actualizar' : 'registrar'; ?>"
                        >

                        <input
                            type="hidden"
                            name="idCliente"
                            value="<?php echo e($idCliente); ?>"
                        >

                        <!-- GRID -->

                        <div class="grid-formulario">

                            <!-- NOMBRE -->

                            <div class="grupo-input">

                                <label for="txtNombre">
                                    Nombre
                                </label>

                                <input
                                    type="text"
                                    name="txtNombre"
                                    id="txtNombre"
                                    maxlength="30"
                                    placeholder="Nombre"
                                    value="<?php echo e($nombre); ?>"
                                >

                            </div>

                            <!-- APELLIDO -->

                            <div class="grupo-input">

                                <label for="txtApellido">
                                    Apellido
                                </label>

                                <input
                                    type="text"
                                    name="txtApellido"
                                    id="txtApellido"
                                    maxlength="50"
                                    placeholder="Apellido"
                                    value="<?php echo e($apellido); ?>"
                                >

                            </div>

                            <!-- CORREO -->

                            <div class="grupo-input">

                                <label for="txtCorreo">
                                    Correo
                                </label>

                                <input
                                    type="email"
                                    name="txtCorreo"
                                    id="txtCorreo"
                                    maxlength="80"
                                    placeholder="correo@ejemplo.com"
                                    value="<?php echo e($correo); ?>"
                                >

                            </div>

                            <!-- DNI -->

                            <div class="grupo-input">

                                <label for="txtDni">
                                    DNI
                                </label>

                                <input
                                    type="text"
                                    name="txtDni"
                                    id="txtDni"
                                    maxlength="8"
                                    placeholder="DNI"
                                    value="<?php echo e($dni); ?>"
                                >

                            </div>

                            <!-- TELEFONO -->

                            <div class="grupo-input">

                                <label for="txtTelefono">
                                    Teléfono
                                </label>

                                <input
                                    type="text"
                                    name="txtTelefono"
                                    id="txtTelefono"
                                    maxlength="12"
                                    placeholder="Teléfono"
                                    value="<?php echo e($telefono); ?>"
                                >

                            </div>

                            <!-- DIRECCION -->

                            <div class="grupo-input">

                                <label for="txtDireccion">
                                    Dirección
                                </label>

                                <input
                                    type="text"
                                    name="txtDireccion"
                                    id="txtDireccion"
                                    maxlength="90"
                                    placeholder="Dirección"
                                    value="<?php echo e($direccion); ?>"
                                >

                            </div>

                            <!-- EDAD -->

                            <div class="grupo-input">

                                <label for="txtEdad">
                                    Edad
                                </label>

                                <input
                                    type="number"
                                    name="txtEdad"
                                    id="txtEdad"
                                    min="0"
                                    max="120"
                                    placeholder="Edad"
                                    value="<?php echo e($edad); ?>"
                                >

                            </div>

                        </div>

                        <!-- BOTONES -->

                        <div class="botones-cliente">

                            <button
                                type="submit"
                                class="btn-principal"
                            >

                                <?php echo $modoEditar
                                ? 'Actualizar Cliente'
                                : 'Registrar Cliente'; ?>

                            </button>

                            <?php if ($modoEditar): ?>

                            <a
                                href="cliente.php"
                                class="btn-secundario"
                            >
                                Cancelar
                            </a>

                            <?php else: ?>

                            <button
                                type="reset"
                                class="btn-secundario"
                            >
                                Limpiar
                            </button>

                            <?php endif; ?>

                        </div>

                    </form>

                </div>

            </div>

        </section>

    </main>

</body>
</html>