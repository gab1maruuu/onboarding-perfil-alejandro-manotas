<?php
    $perfil = [
        [
            'nombre' => 'Alejandro Manotas',
            'fecha_nacimiento' => '02/06/2006',
            'altura' => '1.75m',
            'peso' => '70kg',
            'nacionalidad' => 'Española',
            'fotografia' => '../assets/fotoperfil.png'
        ]     
    ];

function tarjetas_informacion($perfil) {
    echo '<div class="tarjetas-perfil">';
    $i = 0;
    foreach ($perfil as $perfil) {
    echo '<div class="tarjeta-perfil">';
    echo '<img src="' . $perfil['fotografia'] . '" alt="Foto de ' . $perfil['nombre'] . '" class="foto-perfil">';
    echo '<div class="info-perfil">';
        $i++;
        echo '<h2>' . $perfil['nombre'] . '</h2>';
        echo '<p><strong>Fecha de nacimiento:</strong> ' . $perfil['fecha_nacimiento'] . '</p>';
        echo '<p><strong>Altura:</strong> ' . $perfil['altura'] . '</p>';
        echo '<p><strong>Peso:</strong> ' . $perfil['peso'] . '</p>';
        echo '<p><strong>Nacionalidad:</strong> ' . $perfil['nacionalidad'] . '</p>';
        echo '</div>';
        echo '</div>';
    }
    echo '</div>';
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfiles</title>
    <link rel="stylesheet" href="../assets/styles.css">
    <style>
    .fila-canciones {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 30px;
        margin-bottom: 30px;
        width: 100%;
    }
    .tarjetas-perfil {
        display: flex;
        flex-wrap: wrap;
        gap: 30px;
        justify-content: center;
        margin: 40px 0;
    }
    .tarjeta-perfil {
        margin-top:50px;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 4px 18px rgba(0,0,0,0.15);
        padding: 40px 32px;
        width: 250px;
        display: flex;
        flex-direction: column;
        align-items: center;
        transition: box-shadow 0.2s;
    }
    .tarjeta-perfil:hover {
        box-shadow: 0 4px 16px rgba(0,120,215,0.18);
    }
    .foto-perfil {
        width: 180px;
        height: 180px;
        object-fit: cover;
        border-radius: 50%;
        margin-bottom: 28px;
        border: 4px solid #0078d7;
    }
    .info-perfil {
        text-align: center;
    }
    .info-perfil h2 {
        font-size: 22px;
        margin-bottom: 10px;
        color: #222;
    }
    .info-perfil p {
        font-size: 15px;
        margin: 4px 0;
        color: #444;
    }
    .tituloPerfil{
        text-align: center;
        font-size: 40px;
        color: blue;
        margin-top: 150px;
    }
    </style>
    <script src="../assets/scripts.js"></script>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <h1 class="tituloPerfil">Informacion Personal</h1>
    <?php tarjetas_informacion($perfil); ?>
    <?php include '../includes/footer.php'; ?>
</body>
</html>
