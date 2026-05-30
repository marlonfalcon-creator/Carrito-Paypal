<?php
session_start();
require 'config/conexion.php';

// Lógica para añadir al carrito validando stock disponible
if (isset($_GET['agregar'])) {
    $id = intval($_GET['agregar']);
    $stmt = $pdo->prepare("SELECT * FROM productos WHERE id = ?");
    $stmt->execute([$id]);
    $producto = $stmt->fetch();

    if ($producto && $producto['stock'] > 0) {
        if (!isset($_SESSION['carrito'])) {
            $_SESSION['carrito'] = [];
        }
        
        $cantidad_actual = isset($_SESSION['carrito'][$id]) ? $_SESSION['carrito'][$id]['cantidad'] : 0;
        
        // No permitir agregar más de lo que hay en stock remoto
        if ($cantidad_actual < $producto['stock']) {
            if (isset($_SESSION['carrito'][$id])) {
                $_SESSION['carrito'][$id]['cantidad']++;
            } else {
                $_SESSION['carrito'][$id] = [
                    'id' => $producto['id'], // Guardamos el ID para restar el stock al pagar
                    'nombre' => $producto['nombre'],
                    'precio' => $producto['precio'],
                    'cantidad' => 1
                ];
            }
        }
    }
    header('Location: index.php');
    exit;
}

$stmt = $pdo->query("SELECT * FROM productos");
$productos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tienda Online</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header>
    <h1>Mi Tienda Virtual</h1>
    <div>
        <a href="index.php">Inicio</a>
        <a href="carrito.php">Carrito (<?php echo isset($_SESSION['carrito']) ? array_sum(array_column($_SESSION['carrito'], 'cantidad')) : 0; ?>)</a>
        <a href="admin.php">Panel Admin CRUD</a>
    </div>
</header>

<div class="contenedor">
    <?php foreach ($productos as $p): ?>
        <div class="card">
            <img src="<?php echo $p['imagen']; ?>" alt="<?php echo $p['nombre']; ?>">
            <h3><?php echo $p['nombre']; ?></h3>
            <p><?php echo $p['descripcion']; ?></p>
            <p><strong>$<?php echo number_format($p['precio'], 2); ?></strong></p>
            
            <p style="font-size: 0.9em; color: <?php echo $p['stock'] > 0 ? '#28a745' : '#dc3545'; ?>;">
                Stock disponible: <?php echo $p['stock']; ?>
            </p>

            <?php if ($p['stock'] > 0): ?>
                <a class="btn" href="index.php?agregar=<?php echo $p['id']; ?>">Agregar al carrito</a>
            <?php else: ?>
                <button class="btn btn-danger" disabled style="cursor: not-allowed;">Agotado</button>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>
</body>
</html>