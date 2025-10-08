<?php
$canciones_favoritas = [
    [
        'titulo' => 'Despacito',
        'cantante' => 'Luis Fonsi',
        'imagen' => '../assets/image.png'
    ],
    [
        'titulo' => 'Esclava remix',
        'cantante' => 'Ozuna, Bad Bunny, Almighty',
        'imagen' => '../assets/esclavaremix.jpg'
    ],
    [
        'titulo' => 'Tusa',
        'cantante' => 'Karol G, Nicki Minaj',
        'imagen' => '../assets/tusa.png'
    ],
    [
        'titulo' => 'Bendita Mujer',
        'cantante' => 'Tommy Figueroa Canta',
        'imagen' => '../assets/tommyfiguerocanta.jpg'
    ],
    [
        'titulo' => 'Hawái',
        'cantante' => 'Maluma',
        'imagen' => '../assets/hawai.jpg'
    ],
    [
        'titulo' => 'La Jeepeta',
        'cantante' => 'Nio Garcia, Anuel AA, Myke Towers',
        'imagen' => '../assets/lajeepeta.jpg'
    ]
];

function listar_canciones($canciones_favoritas) {
    $list = "<div class='fila-canciones'>";
    $i = 0;
    foreach ($canciones_favoritas as $cancion) {
        if ($i > 0 && $i % 3 == 0) {
            $list .= "</div><div class='fila-canciones'>";
        }
        $list .= "<div class='tarjeta-cancion'>";
        $list .= "<img class='imagenCancion' src='" .($cancion['imagen']) . "' alt='imagen de la cancion'>";
        $list .= "<p class='tituloCancion'>" . ($cancion['titulo']) . "</p>";
        $list .= "<p class='cantanteCancion'>" . ($cancion['cantante']) . "</p>";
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
    <link rel="stylesheet" href="../assets/styles.css">
    <title>Canciones</title>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <div class="container">
        <h1 class="titulo">Mis canciones favoritas</h1>
    <?php echo listar_canciones($canciones_favoritas); ?>
    </div>
    <?php include '../includes/footer.php'; ?>
</body>
</html>
