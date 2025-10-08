<?php
$evento=[
    [
        'nombre'=>'Reggaeton beach festival',
        'fecha'=>'2025-07-12',
        'ubicacion'=>'Playa de la ciudad',
        'descripcion'=>'Un festival de música reggaeton con artistas internacionales.',
        'fotografia'=>'../assets/rbf.jpg'
    ]
];

function mostrar_evento($evento) {
    echo '<div class="tarjetas-evento">';
    foreach ($evento as $evento) {
        echo '<div class="tarjeta-evento">';
        echo '<h2>' . $evento['nombre'] . '</h2>';
        echo '<p><strong>Fecha:</strong> ' . $evento['fecha'] . '</p>';
        echo '<p><strong>Ubicación:</strong> ' . $evento['ubicacion'] . '</p>';
        echo '<img src="' . $evento['fotografia'] . '" alt="Foto de ' . $evento['nombre'] . '" class="foto-evento">';
        echo '<p>' . $evento['descripcion'] . '</p>';
        echo '<button class="pagar-button">Pagar</button>';
    }
    echo '</div>';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eventos</title>
    <link rel="stylesheet" href="../assets/styles.css">
    <style>
    .titulo {
        text-align: center;
        margin-top: 20px;
        font-size: 2.5em;
        color: blue;
        margin-top: 60px;
    }
    .tarjetas-evento {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 20px;
        margin: 20px;
        padding: 0 20px;
        box-sizing: border-box;
    }
    .tarjeta-evento {
        background: #ffffff;
        border-radius: 10px;
        box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        padding: 18px;
        width: 300px;
        text-align: center;
    }
    .tarjeta-evento h2 {
        margin-bottom: 10px;
        color: #333;
    }
    .foto-evento {
        width: 100%;
        height: auto;
        border-radius: 8px;
        margin: 10px 0;
    }
    .pagar-button {
        background-color: #28a745;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 5px;
        cursor: pointer;
        font-size: 1em;
        margin-top: 10px;
    }
    .pagar-button:hover {
        background-color: #218838;
    }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <h1 class="titulo">Eventos</h1>
    <?php mostrar_evento($evento); ?>
    <?php include '../includes/footer.php'; ?>
</body>
</html>