<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="index, follow">
    <meta name="description" content="Sistema administrador de tarjetas de fidelidad">
    <meta name="keywords" content="fidelidad,clientes,puntos,administrador">
    <meta name="author" content="Panda">

    <link rel="stylesheet" href="../assets/css/home.css">
    <link rel="icon" href="../image/icono.ico">

    <title>Panel Administrador - Fidelidad Plus</title>
</head>
<body>

    <!-- ================= HEADER ================= -->

    <header>

        <section class="lineaSuperior">

            <div class="lineaSupIzquierda">
                <img src="../image/agenda2.png" alt="logo sistema">
                <h1>Fidelidad Plus Admin</h1>
            </div>

            <div class="lineaSupDerecha">
                <a href="#">Administrador</a>
                <a href="#">Configuración</a>
            </div>

        </section>

        <section class="lienaInferior">

            <nav>
                <ul>
                    <li><a href="#">Dashboard</a></li>
                    <li><a href="#">Clientes</a></li>
                    <li><a href="#">Puntos</a></li>
                    <li><a href="#">Reportes</a></li>
                    <li><a class="cerrar_sesion" href="logout.php">Cerrar sesión</a></li>
                </ul>
            </nav>

            <div class="Buscar">

                <div class="cajaBuscar">

                    <button type="submit">Buscar</button>

                    <img src="../image/agenda.png" alt="buscar">

                    <input 
                        type="text" 
                        name="txtBuscar" 
                        id="txtBuscar" 
                        placeholder="Buscar cliente"
                    >

                </div>

            </div>

        </section>

    </header>

    <!-- ================= MAIN ================= -->

    <main>

        <!-- MENU LATERAL -->

        <section class="menuVertical">

            <ul>
                <li><a href="#">Inicio</a></li>
                <li><a href="cliente.php">Registrar cliente</a></li>
                <li><a href="#">Asignar puntos</a></li>
                <li><a href="#">Canjes</a></li>
                <li><a href="#">Promociones</a></li>
                <li><a href="#">Historial</a></li>
            </ul>

        </section>

        <!-- CONTENIDO -->

        <section class="contenido">

            <!-- BIENVENIDA -->

            <div class="cajaContenido">

                <img src="../image/agenda.png" alt="logo sistema">

                <h1>Panel Administrativo</h1>

                <p>
                    Gestiona clientes, puntos y recompensas del sistema de fidelidad.
                </p>

                <span>
                    Control total de tarjetas y beneficios
                </span>

            </div>

            <!-- ESTADISTICAS -->

            <div class="estadisticas">

                <div class="cardEstadistica">
                    <h2>1,250</h2>
                    <p>Clientes registrados</p>
                </div>

                <div class="cardEstadistica">
                    <h2>35,900</h2>
                    <p>Puntos entregados</p>
                </div>

                <div class="cardEstadistica">
                    <h2>320</h2>
                    <p>Premios canjeados</p>
                </div>

            </div>

            <!-- TABLA -->

            <div class="tablaClientes">

                <h2>Últimos clientes</h2>

                <table>

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Puntos</th>
                            <th>Nivel</th>
                            <th>Estado</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td>001</td>
                            <td>Cristian Vásquez</td>
                            <td>12,450</td>
                            <td>Gold</td>
                            <td>Activo</td>
                        </tr>

                        <tr>
                            <td>002</td>
                            <td>María López</td>
                            <td>8,200</td>
                            <td>Silver</td>
                            <td>Activo</td>
                        </tr>

                        <tr>
                            <td>003</td>
                            <td>Carlos Pérez</td>
                            <td>3,500</td>
                            <td>Bronze</td>
                            <td>Pendiente</td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </section>

    </main>

    <!-- ================= FOOTER ================= -->

    <footer>

        <section class="redesSociales">

            <div class="redes">

                <img src="../image/agenda.png" alt="">
                <a href="#">Facebook</a>

                <img src="../image/agenda.png" alt="">
                <a href="#">Instagram</a>

                <img src="../image/agenda.png" alt="">
                <a href="#">WhatsApp</a>

            </div>

        </section>

        <section class="contacto">
            <a href="#">Soporte</a>
            <a href="#">Políticas</a>
            <a href="#">Ayuda</a>
        </section>

    </footer>

</body>
</html>