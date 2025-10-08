<?php
$peliculas_favoritas = [
    [
        'titulo' => 'Naruto the last',
        'director' => 'Masashi Kishimoto',
        'imagen' => '../assets/naruto.jpg',
        'duracion' => "112 mins"
    ],
    [
        'titulo' => 'Project X',
        'director' => 'Nourizadeh Nima',
        'imagen' => '../assets/projectx.jpg',
        'duracion' => "88 mins"
    ],
    [
        'titulo' => 'El castillo infinito',
        'director' => 'Haruo Sotozaki',
        'imagen' => '../assets/kimetsu.jpg',
        'duracion' => "155 mins"
    ]
];

function tarjetas_peliculas($peliculas_favoritas) {
    $list = "<div class='fila-peliculas'>";
    $i = 0;
    foreach ($peliculas_favoritas as $pelicula) {
        if ($i > 0 && $i % 3 == 0) {
            $list .= "</div><div class='fila-peliculas'>";
        }
        $list .= "<div class='tarjeta-pelicula'>";
        $list .= "<img class='imagenPelicula' src='" .($pelicula['imagen']) . "' alt='imagen de la pelicula'>";
        $list .= "<p class='tituloPelicula'>" . ($pelicula['titulo']) . "</p>";
        $list .= "<p class='directorPelicula'>" . ($pelicula['director']) . "</p>";
        $list .= "<p class='duracionPelicula'>" . ($pelicula['duracion']) . "</p>";
        $list .= "</div>";
        $i++;
    }
    $list .= "</div>";
    return $list;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peliculas</title>
    <link rel="stylesheet" href="../assets/styles.css">
    <style>
    .fila-peliculas {
        display: flex;
        flex-wrap: wrap;
        gap: 30px;
        justify-content: center;
        margin: 40px 0;
    }
    .tarjeta-pelicula {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.12);
        padding: 28px 20px;
        width: 300px;
        display: flex;
        flex-direction: column;
        align-items: center;
        transition: box-shadow 0.2s;
    }
    .tarjeta-pelicula:hover {
        box-shadow: 0 4px 16px rgba(0,120,215,0.18);
    }
    .imagenPelicula {
        width: 140px;
        height: 200px;
        object-fit: cover;
        border-radius: 8px;
        margin-bottom: 18px;
        border: 3px solid #0078d7;
    }
    .tituloPelicula {
        font-size: 20px;
        font-weight: bold;
        margin-bottom: 8px;
        color: #222;
        text-align: center;
    }
    .directorPelicula {
        font-size: 15px;
        color: #444;
        margin-bottom: 6px;
        text-align: center;
    }
    .resumen-maraton {
        margin: 40px auto;
        max-width: 500px;
        background: #f0f4ff;
        border-radius: 10px;
        padding: 24px;
        text-align: center;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    }
    .resumen-maraton h2 {
        font-size: 24px;
        color: #0078d7;
        margin-bottom: 16px;
    }
    .resumen-maraton p {
        font-size: 16px;
        margin: 8px 0;
        color: #333;
    }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <h1 class="tituloPerfiles">Peliculas</h1>
    <?php
        echo tarjetas_peliculas($peliculas_favoritas);
        $cantidad_peliculas = count($peliculas_favoritas);
        $horas_reservadas = $cantidad_peliculas * 2; 
    ?>
    <div class="resumen-maraton" style="margin: 40px auto; max-width: 500px; background: #f0f4ff; border-radius: 10px; padding: 24px; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.08);">
        <h2>Resumen del maratón</h2>
        <p><strong>Películas a ver:</strong> <?php echo $cantidad_peliculas; ?></p>
        <p><strong>Horas reservadas:</strong> <?php echo $horas_reservadas; ?> horas</p>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>