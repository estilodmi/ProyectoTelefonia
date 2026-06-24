<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "Telefonia";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// Usuario temporal.

$idUsuario = 10;

$stmtUsuario = $conn->prepare(
    "SELECT Nombre, Saldo 
     FROM USUARIO 
     WHERE IdUsuario = ?"
);

$stmtUsuario->bind_param("i", $idUsuario);
$stmtUsuario->execute();

$resultadoUsuario = $stmtUsuario->get_result();

if ($resultadoUsuario->num_rows > 0) {
    $usuario = $resultadoUsuario->fetch_assoc();
    $nombreUsuario = $usuario["Nombre"];
    $saldoUsuario = $usuario["Saldo"];
} else {
    $nombreUsuario = "Usuario";
    $saldoUsuario = 0;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Usuario - Base de Datos</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { background-color: #eaf2f8; }
        .bg-navy { background-color: #0b2545 !important; }
        
        .sidebar { width: 240px; }
        .nav-link { color: white; margin-bottom: 5px; border-radius: 0; transition: 0.3s; }
        .nav-link:hover { background-color: rgba(255,255,255,0.1); color: white; }
        .nav-link.active { background-color: #e0e0e0 !important; color: black !important; font-weight: bold; border-left: 4px solid black; }

        .form-switch .form-check-input { width: 4.5em; height: 2.2em; border: 2px solid #000; background-color: white; cursor: pointer; }
        .form-switch .form-check-input:checked { background-color: #7bed9f; border-color: #000; }

        .circle-stat {
            width: 140px; height: 140px;
            border-radius: 50%;
            display: flex; flex-direction: column; justify-content: center; align-items: center;
            background: white; font-weight: bold; font-size: 1.1rem;
            margin: 0 auto 15px auto;
        }

        .circle-stat span { font-size: 1.8rem; line-height: 1; }
        .border-green { border: 6px solid #1abc9c; }
        .border-pink { border: 6px solid #fd79a8; }
        .border-red { border: 6px solid #ff7675; }
    </style>
</head>

<body class="d-flex vh-100 overflow-hidden">

    <div class="sidebar bg-navy d-flex flex-column flex-shrink-0">
        <div class="bg-white text-dark p-3 text-center fw-bold fs-5">
            Ventanas
        </div>

        <ul class="nav nav-pills flex-column mb-auto mt-2">
            <li class="nav-item">
                <a href="Inicio.php" class="nav-link active px-4 py-3">
                    <i class="fas fa-home fa-fw me-3 fs-5"></i> Inicio
                </a>
            </li>

            <li class="nav-item">
                <a href="Mensajeria.php" class="nav-link px-4 py-3">
                    <i class="fas fa-comment-dots fa-fw me-3 fs-5"></i> Mensajería
                </a>
            </li>

            <li class="nav-item">
                <a href="Saldo.php" class="nav-link px-4 py-3">
                    <i class="fas fa-phone-alt fa-fw me-3 fs-5"></i> Saldo
                </a>
            </li>

            <li class="nav-item">
                <a href="Configuracion.php" class="nav-link px-4 py-3">
                    <i class="fas fa-cog fa-fw me-3 fs-5"></i> Configuración
                </a>
            </li>

            <li class="nav-item">
                <a href="Perfil.php" class="nav-link px-4 py-3">
                    <i class="fas fa-user-circle fa-fw me-3 fs-5"></i> Perfil
                </a>
            </li>
        </ul>
    </div>

    <div class="d-flex flex-column flex-grow-1 overflow-auto">
        
        <header class="bg-navy text-white p-3 d-flex justify-content-end align-items-center gap-4 shadow-sm">
            <i class="fas fa-bell fs-4" style="cursor: pointer;"></i>
            <i class="fas fa-arrow-circle-right fs-3" style="cursor: pointer;"></i>
        </header>

        <div class="p-4 p-md-5">
            <h3 class="mb-4 fw-bold">
                Bienvenido <?= htmlspecialchars($nombreUsuario) ?>
            </h3>

            <div class="row g-4 mb-5 text-center">
                
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0 py-3">
                        <div class="card-body d-flex flex-column align-items-center justify-content-center">
                            <h5 class="card-title fw-bold mb-3">Estado: Activo</h5>

                            <div class="form-check form-switch m-0 p-0 d-flex justify-content-center">
                                <input class="form-check-input ms-0" type="checkbox" role="switch" checked>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0 py-3">
                        <div class="card-body d-flex flex-column justify-content-center">
                            <h5 class="card-title fw-bold mb-2">Saldo actual</h5>
                            <h1 class="card-text fw-bold mb-0 text-dark">
                                $<?= number_format($saldoUsuario, 2) ?>
                            </h1>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0 py-3">
                        <div class="card-body d-flex flex-column justify-content-center">
                            <h5 class="card-title fw-bold mb-3">Mensajes recientes</h5>
                            <i class="fas fa-comments fs-1 text-secondary"></i>
                        </div>
                    </div>
                </div>
            </div>

            <h3 class="mb-4 fw-bold">Estadísticas de consumo</h3>

            <div class="card shadow-sm border-0 p-4">
                <div class="row text-center gy-4">
                    
                    <div class="col-md-4 d-flex flex-column align-items-center">
                        <div class="circle-stat border-green">
                            3.73 GB <br> de <span>&infin;</span>
                        </div>

                        <h5 class="fw-bold mb-0">Navegación</h5>
                    </div>

                    <div class="col-md-4 d-flex flex-column align-items-center">
                        <div class="circle-stat border-pink">
                            2.58 GB <br> de <span>&infin;</span>
                        </div>

                        <h5 class="fw-bold mb-0">Redes sociales</h5>
                    </div>

                    <div class="col-md-4 d-flex flex-column align-items-center">
                        <div class="circle-stat border-red">
                            17 <br> de <span>&infin;</span>
                        </div>

                        <h5 class="fw-bold mb-0">Minutos</h5>
                    </div>

                </div>
            </div>

        </div>
    </div>

</body>
</html>