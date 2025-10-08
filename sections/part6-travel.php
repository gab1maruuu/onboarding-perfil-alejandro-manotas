<?php
    $viaje_favorito=[
        'destino' => 'París, Francia',
        'duracion' => '7 días',
        'actividades' => ['Visitar la Torre Eiffel','Recorrer el Museo del Louvre','Pasear por Montmartre','Navegar por el Sena','Explorar Notre-Dame'],
        'fotografia' => '../assets/paris.jpg'
    ];

    function tarjeta_viaje($viaje){
        echo '<div class="tarjeta-viaje">';
        echo '<h2>' . $viaje['destino'] . '</h2>';
        echo '<p><strong>Duración:</strong> ' . $viaje['duracion'] . '</p>';
        echo '<img src="' . $viaje['fotografia'] . '" alt="Foto de ' . $viaje['destino'] . '" class="foto-viaje">';
        echo '<button class="actividades-button" onclick="this.nextElementSibling.style.display = this.nextElementSibling.style.display === \'block\' ? \'none\' : \'block\';">Ver Actividades</button>';
        echo '<ul class="actividades-list">';
        foreach ($viaje['actividades'] as $actividad) {
            echo '<li>' . $actividad . '</li>';
        }
        echo '</ul>';
        echo '</div>';
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Viaje</title>
    <link rel="stylesheet" href="../assets/styles.css">
    <style>
        .titulo{
            text-align: center;
            margin-top: 20px;
            font-size: 2.5em;
            color: blue;
            margin-top: 60px;
        }
        .tarjeta-viaje {
    background: #ffffff;
    border-radius: 10px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    padding: 20px;
    max-width: 900px;
    width: calc(100% - 60px);
    margin: 30px auto;
    box-sizing: border-box;
    text-align: center;
}
.foto-viaje { 
    width: 100%; 
    max-height: 360px; 
    object-fit: cover; 
    border-radius: 8px; 
    margin: 12px 0; 
}
.actividades-button { 
    background: #28a745; 
    color: #fff; 
    border: none; 
    padding: 10px 14px; 
    border-radius: 6px; 
    cursor: pointer; 
    font-size: 1rem; 
    margin-top: 8px; 
}
.actividades-button:hover{
    background:#218838;
}

.actividades-list { 
    list-style: disc; 
    padding-left: 20px; 
    margin: 12px auto 0 auto; 
    color: #333; 
    text-align: left; 
    max-width: 760px; 
    display: none; 
}
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <h1 class="titulo">Mi viaje</h1>
    <?php tarjeta_viaje($viaje_favorito); ?>
    <?php include '../includes/footer.php'; ?>
</body>
</html>