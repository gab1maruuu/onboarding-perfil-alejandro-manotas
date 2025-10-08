<?php
    $comida_favorita=[
        [
            'nombre' => 'Pizza',
            'tipo' => 'Rápida',
            'ingredientes' => ['masa', 'salsa de tomate', 'queso', 'pepperoni'],
            'fotografia' => '../assets/pizza.jpg'
        ],
        [
            'nombre' => 'Sushi',
            'tipo' => 'Japonesa',
            'ingredientes' => ['arroz', 'pescado', 'alga nori', 'aguacate'],
            'fotografia' => '../assets/sushi.jpg'
        ],
        [
            'nombre' => 'Tacos',
            'tipo' => 'Mexicana',
            'ingredientes' => ['tortilla', 'carne', 'cebolla', 'cilantro'],
            'fotografia' => '../assets/tacos.jpg'
        ],
        [
            'nombre' => 'Ensalada César',
            'tipo' => 'Saludable',
            'ingredientes' => ['lechuga', 'pollo', 'queso parmesano', 'aderezo César'],
            'fotografia' => '../assets/ensalada.jpg'
        ],
        [
            'nombre' => 'Pasta Carbonara',
            'tipo' => 'Italiana',
            'ingredientes' => ['pasta', 'huevos', 'queso parmesano', 'tocino'],
            'fotografia' => '../assets/pasta.jpg'
        ],
        [
            'nombre' => 'Hamburguesa',
            'tipo' => 'Rápida',
            'ingredientes' => ['pan', 'carne', 'lechuga', 'tomate', 'queso'],
            'fotografia' => '../assets/hamburguesa.jpg'
        ]
    ];

function mostrar_comida($comida_favorita) {
    echo '<div class="tarjetas-comida">';
    foreach ($comida_favorita as $comida) {
        echo '<div class="tarjeta-comida">';
        echo '<h2>' . $comida['nombre'] . '</h2>';
        echo '<p><strong>Tipo:</strong> ' . $comida['tipo'] . '</p>';
        echo '<img src="' . $comida['fotografia'] . '" alt="Foto de ' . $comida['nombre'] . '" class="foto-comida">';
        echo '<button class="ingredientes-button" onclick="this.nextElementSibling.style.display = this.nextElementSibling.style.display === \'block\' ? \'none\' : \'block\';">Ver Ingredientes</button>';
        echo '<ul class="ingredientes-list">';
        foreach ($comida['ingredientes'] as $ingrediente) {
            echo '<li>' . $ingrediente . '</li>';
        }
        echo '</ul>';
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
    <title>Comida</title>
    <link rel="stylesheet" href="../assets/styles.css">
    <style>
    .titulo {
        text-align: center;
        margin-top: 20px;
        font-size: 2.5em;
        color: blue;
        margin-top: 60px;
    }
    .tarjetas-comida {
    display: grid;
    grid-template-columns: repeat(3, 1fr); 
    gap: 24px;
    width: calc(100% - 60px);
    max-width: 1100px;
    margin: 40px auto; 
    box-sizing: border-box;
}

.tarjeta-comida {
    background: #ffffff;
    border-radius: 10px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    padding: 18px;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
}

.tarjeta-comida h2 {
    margin: 6px 0 8px 0;
    font-size: 1.25rem;
    color: #222;
}

.tarjeta-comida p {
    margin: 0 0 12px 0;
    color: #555;
    font-size: 0.95rem;
}

.foto-comida {
    width: 100%;
    height: 160px;
    object-fit: cover;
    border-radius: 8px;
    margin-bottom: 12px;
}

.ingredientes-button {
    background: #0078d7;
    color: #fff;
    border: none;
    padding: 8px 12px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 0.95rem;
    margin-bottom: 8px;
}


.ingredientes-list {
    list-style: disc;
    padding-left: 20px;
    margin: 0;
    color: #444;
    text-align: left;
    width: 100%;
    display: none; 
}

    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <h1 class="titulo">Comida Favorita</h1>
    <?php mostrar_comida($comida_favorita); ?>
    <?php include '../includes/footer.php'; ?>
</body>
</html>