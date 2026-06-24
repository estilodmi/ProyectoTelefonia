<?php
session_start();

if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] != 'admin') {
    header("Location: sesion.php");
    exit();
}

$host = "localhost";
$user = "root";
$pass = "";
$db = "Telefonia";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$conn->set_charset("utf8");

/* ==========================
   MENSAJES ENVIADOS
========================== */
$sql_enviados = "
    SELECT COUNT(*) AS total
    FROM mensaje
";

$res_enviados = $conn->query($sql_enviados);

$total_enviados = 0;

if ($res_enviados && $res_enviados->num_rows > 0) {
    $total_enviados =
        $res_enviados->fetch_assoc()['total'];
}

/* ==========================
   INGRESOS POR RECARGAS
========================== */
$sql_ingresos = "
    SELECT SUM(Monto) AS total_recargas
    FROM recarga
";

$res_ingresos = $conn->query($sql_ingresos);

$total_ingresos = 0;

if ($res_ingresos) {

    $fila = $res_ingresos->fetch_assoc();

    if ($fila['total_recargas'] != null) {
        $total_ingresos =
            $fila['total_recargas'];
    }
}

/* ==========================
   MENSAJES POR DÍA
========================== */
$mensajes_por_dia = [];

for ($i = 1; $i <= 12; $i++) {

    $sql_dia = "
        SELECT COUNT(*) AS total
        FROM mensaje
        WHERE DAY(Fecha) = $i
    ";

    $res_dia = $conn->query($sql_dia);

    $mensajes_por_dia[$i] = 0;

    if ($res_dia) {

        $fila = $res_dia->fetch_assoc();

        $mensajes_por_dia[$i] =
            $fila['total'];
    }
}
?>
<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport"
   content="width=device-width, initial-scale=1.0">

<title>Reportes</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
      rel="stylesheet">

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

body{
    background:#eaf2f8;
    margin:0;
}

.bg-navy{
    background:#0b2545 !important;
}

.sidebar{
    width:240px;
    min-height:100vh;
}

.nav-link{
    color:white;
    margin-bottom:5px;
    transition:.3s;
}

.nav-link:hover{
    background:rgba(255,255,255,.1);
    color:white;
}

.nav-link.active{
    background:#e0e0e0 !important;
    color:black !important;
    font-weight:bold;
}

.main-wrapper{
    flex:1;
    padding:30px;
}

.card{
    background:white;
    border-radius:12px;
    padding:20px;
    box-shadow:0 4px 10px rgba(0,0,0,.05);
}

.page-header h1{
    margin:0;
}

.page-header p{
    color:#64748b;
}

</style>

</head>

<body style="display:flex;">

<div class="sidebar bg-navy d-flex flex-column">

```
<div class="bg-white text-dark p-3 text-center fw-bold fs-5">
    <i class="fas fa-home"></i> Ventanas
</div>

<ul class="nav nav-pills flex-column mt-2">

    <li class="nav-item">
        <a href="inicioAdmin.php"
           class="nav-link px-4 py-3">
            <i class="fas fa-home me-3"></i>
            Inicio
        </a>
    </li>

    <li class="nav-item">
        <a href="GestionUsuarios.php"
           class="nav-link px-4 py-3">
            <i class="fas fa-users me-3"></i>
            Usuarios
        </a>
    </li>

    <li class="nav-item">
        <a href="Dispositivos.php"
           class="nav-link px-4 py-3">
            <i class="fas fa-mobile-alt me-3"></i>
            Dispositivos
        </a>
    </li>

    <li class="nav-item">
        <a href="Recargas.php"
           class="nav-link px-4 py-3">
            <i class="fas fa-dollar-sign me-3"></i>
            Saldo y recargas
        </a>
    </li>

    <li class="nav-item">
        <a href="Desvio_Llamadas.php"
           class="nav-link px-4 py-3">
            <i class="fas fa-phone me-3"></i>
            Desvíos
        </a>
    </li>

    <li class="nav-item">
        <a href="tarifas.php"
           class="nav-link px-4 py-3">
            <i class="fas fa-file-invoice-dollar me-3"></i>
            Tarifas
        </a>
    </li>

    <li class="nav-item">
        <a href="Reportes.php"
           class="nav-link px-4 py-3 active">
            <i class="fas fa-chart-bar me-3"></i>
            Reportes
        </a>
    </li>

    <li class="nav-item">
        <a href="Perfil_Admin.php"
           class="nav-link px-4 py-3">
            <i class="fas fa-user me-3"></i>
            Perfil
        </a>
    </li>

</ul>
```

</div>

<div class="main-wrapper">
<main>

```
<div class="page-header mb-4">

    <h1 class="fw-bold">
        Reportes
    </h1>

    <p>
        Genera reportes y estadísticas del sistema
    </p>

</div>

<!-- TARJETAS -->

<div
    style="
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:20px;
    margin-bottom:30px;
    ">

    <div class="card text-center">

        <p
            style="
            color:#64748b;
            margin:0;
            ">
            Mensajes enviados
        </p>

        <h2
            style="
            color:#1e3a8a;
            margin-top:10px;
            ">
            <?= number_format($total_enviados) ?>
        </h2>

    </div>

    <div class="card text-center">

        <p
            style="
            color:#64748b;
            margin:0;
            ">
            Mensajes registrados
        </p>

        <h2
            style="
            color:#dc2626;
            margin-top:10px;
            ">
            <?= number_format($total_enviados) ?>
        </h2>

    </div>

    <div class="card text-center">

        <p
            style="
            color:#64748b;
            margin:0;
            ">
            Ingresos por recargas
        </p>

        <h2
            style="
            color:#16a34a;
            margin-top:10px;
            ">
            $<?= number_format($total_ingresos,2) ?>
        </h2>

    </div>

    <div class="card text-center">

        <p
            style="
            color:#64748b;
            margin:0;
            ">
            Estado del sistema
        </p>

        <h2
            style="
            color:#6d28d9;
            margin-top:10px;
            ">
            Activo
        </h2>

    </div>

</div>

<!-- GRÁFICAS -->

<div
    style="
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:20px;
    ">

    <div class="card">

        <h4 class="mb-3">
            Mensajes enviados por día
        </h4>

        <div
            style="
            height:320px;
            ">

            <canvas id="graficaBarras"></canvas>

        </div>

    </div>

    <div class="card">

        <h4 class="mb-3">
            Distribución
        </h4>

        <div
            style="
            height:320px;
            ">

            <canvas id="graficaPastel"></canvas>

        </div>

    </div>

</div>
```

</main>

</div>

<script>

const ctxBarras =
document
.getElementById("graficaBarras")
.getContext("2d");

new Chart(ctxBarras, {

    type: "bar",

    data: {

        labels: [
            "1","2","3","4","5","6",
            "7","8","9","10","11","12"
        ],

        datasets: [{

            label: "Mensajes",

            data: [
                <?= implode(',', $mensajes_por_dia) ?>
            ],

            backgroundColor: "#3b82f6",

            borderRadius: 6

        }]

    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        scales: {

            y: {

                beginAtZero: true

            }

        }

    }

});

const ctxPastel =
document
.getElementById("graficaPastel")
.getContext("2d");

new Chart(ctxPastel, {

    type: "pie",

    data: {

        labels: [

            "Mensajes",
            "Recargas",
            "Usuarios",
            "Teléfonos"

        ],

        datasets: [{

            data: [

                <?= $total_enviados ?>,
                <?= max(1, $total_ingresos) ?>,
                10,
                5

            ],

            backgroundColor: [

                "#1e3a8a",
                "#10b981",
                "#f59e0b",
                "#ef4444"

            ]

        }]

    },

    options: {

        responsive: true,

        maintainAspectRatio: false

    }

});

</script>

<?php
$conn->close();
?>

</body>
</html>
