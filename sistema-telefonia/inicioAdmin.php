<?php
session_start();

if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] != 'admin') {
    header("Location: sesion.php");
    exit();
}


include("conexion.php");


$r = $conn->query("SELECT COUNT(IdUsuario) total FROM usuario");
$totalUsuarios = $r->fetch_assoc()['total'];


$r = $conn->query("SELECT COUNT(NumeroTelefono) total FROM telefono WHERE Estado='Activo'");
$totalDispositivos = $r->fetch_assoc()['total'];


$r = $conn->query("SELECT COUNT(IdMensaje) total FROM mensaje");
$mensajesEnviados = $r->fetch_assoc()['total'];


$r = $conn->query("SELECT IFNULL(SUM(Saldo),0) total FROM usuario");
$saldoTotal = $r->fetch_assoc()['total'];

?>


<!DOCTYPE html>

<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Inicio Administrador</title>


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


    <style>
        body {
            background: #eaf2f8;
        }


        .bg-navy {

            background: #0b2545 !important;

        }


        .sidebar {

            width: 240px;

        }


        .nav-link {

            color: white;
            margin-bottom: 5px;

        }


        .nav-link:hover {

            background: #ffffff22;
            color: white;

        }


        .nav-link.active {

            background: #e0e0e0 !important;
            color: black !important;
            font-weight: bold;

            border-left: 4px solid black;

        }


        .card {

            border: 0;

        }


        .stat {

            border-radius: 12px;

            box-shadow: 0 3px 8px #0002;

        }


        .icon {

            font-size: 35px;

        }


        .quick {

            background: white;
            padding: 20px;
            border-radius: 12px;

            text-decoration: none;
            color: black;

            box-shadow: 0 2px 5px #0002;

            text-align: center;

        }


        .quick i {

            font-size: 30px;
            color: #0b2545;

        }
    </style>


</head>



<body class="d-flex vh-100 overflow-hidden">





    <!-- SIDEBAR -->


    <div class="sidebar bg-navy d-flex flex-column">


        <div class="bg-white text-dark p-3 text-center fw-bold fs-5">

            <i class="fas fa-home"></i>
            Inicio

        </div>



        <a href="GestionUsuarios.php" class="nav-link px-4 py-3">

            <i class="fas fa-users me-3"></i>
            Usuarios

        </a>



        <a href="Dispositivos.php" class="nav-link px-4 py-3">

            <i class="fas fa-mobile-alt me-3"></i>
            Dispositivos

        </a>




        <a href="Recargas.php" class="nav-link px-4 py-3">

            <i class="fas fa-dollar-sign me-3"></i>
            Saldo y recargas

        </a>




        <a href="Desvio_Llamadas.php" class="nav-link px-4 py-3">

            <i class="fas fa-phone me-3"></i>
            Desvíos

        </a>




        <a href="tarifas.php" class="nav-link px-4 py-3">

            <i class="fas fa-file-invoice-dollar me-3"></i>
            Tarifas

        </a>




        <a href="Reportes.php" class="nav-link px-4 py-3">

            <i class="fas fa-chart-bar me-3"></i>
            Reportes

        </a>




        <a href="Perfil_Admin.php" class="nav-link px-4 py-3">

            <i class="fas fa-user me-3"></i>
            Perfil

        </a>


    </div>






    <!-- CONTENIDO -->


    <div class="d-flex flex-column flex-grow-1 overflow-auto">


        <header class="bg-navy text-white p-3 d-flex justify-content-between">


            <h4 class="fw-bold">

                Panel de Administración

            </h4>


            <a href="logout.php" class="text-white fs-4">

                <i class="fas fa-sign-out-alt"></i>

            </a>


        </header>






        <div class="p-4 p-md-5">


            <h3 class="fw-bold">

                Bienvenido Administrador

            </h3>


            <p class="text-muted">

                Resumen general del sistema de telefonía

            </p>





            <div class="row g-4">



                <div class="col-md-3">

                    <div class="card stat p-3 d-flex flex-row gap-3">


                        <i class="fas fa-users icon text-success"></i>


                        <div>

                            <h6>Usuarios</h6>

                            <h2>
                                <?= $totalUsuarios ?>
                            </h2>

                        </div>


                    </div>

                </div>






                <div class="col-md-3">

                    <div class="card stat p-3 d-flex flex-row gap-3">


                        <i class="fas fa-mobile-alt icon"></i>


                        <div>

                            <h6>Dispositivos</h6>

                            <h2>
                                <?= $totalDispositivos ?>
                            </h2>

                        </div>


                    </div>

                </div>







                <div class="col-md-3">

                    <div class="card stat p-3 d-flex flex-row gap-3">


                        <i class="fas fa-comments icon"></i>


                        <div>

                            <h6>Mensajes</h6>

                            <h2>
                                <?= $mensajesEnviados ?>
                            </h2>

                        </div>


                    </div>

                </div>






                <div class="col-md-3">

                    <div class="card stat p-3 d-flex flex-row gap-3">


                        <i class="fas fa-coins icon text-warning"></i>


                        <div>

                            <h6>Saldo</h6>

                            <h2>
                                $
                                <?= number_format($saldoTotal, 2) ?>
                            </h2>


                        </div>


                    </div>


                </div>



            </div>







            <div class="row mt-4">


                <div class="col-lg-8">


                    <div class="card shadow-sm p-4">


                        <h5 class="fw-bold">

                            Mensajes últimos días

                        </h5>


                        <canvas id="grafica"></canvas>


                    </div>


                </div>





                <div class="col-lg-4">


                    <div class="card shadow-sm p-4">


                        <h5>

                            <i class="fas fa-bell"></i>

                            Alertas

                        </h5>


                        <hr>


                        <div class="alert alert-success">

                            Servidor funcionando correctamente

                        </div>


                        <div class="alert alert-info">

                            Sistema activo

                        </div>


                    </div>


                </div>



            </div>







            <div class="card shadow-sm p-4 mt-4">


                <h5 class="fw-bold">

                    Accesos rápidos

                </h5>



                <div class="d-flex gap-3 flex-wrap">



                    <a href="GestionUsuarios.php" class="quick flex-fill">

                        <i class="fas fa-users"></i>

                        <br>

                        Usuarios

                    </a>




                    <a href="Dispositivos.php" class="quick flex-fill">

                        <i class="fas fa-mobile-alt"></i>

                        <br>

                        Dispositivos

                    </a>




                    <a href="Recargas.php" class="quick flex-fill">

                        <i class="fas fa-dollar-sign"></i>

                        <br>

                        Recargas

                    </a>




                    <a href="Reportes.php" class="quick flex-fill">

                        <i class="fas fa-chart-bar"></i>

                        <br>

                        Reportes

                    </a>



                </div>


            </div>



        </div>



    </div>






    <script>


        new Chart(document.getElementById("grafica"), {


            type: "line",


            data: {


                labels: ["Lun", "Mar", "Mie", "Jue", "Vie", "Sab", "Dom"],


                datasets: [{


                    label: "Mensajes",


                    data: [10, 25, 15, 40, 30, 20, 50],


                    borderWidth: 2


                }]


            }


        });


    </script>



</body>


</html>