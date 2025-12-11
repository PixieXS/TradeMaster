<?php
$rol = $_SESSION['role'] ?? 'guest';

$cartCount = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cartCount += $item['qty'];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? "TradeMaster" ?></title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <style>
        html, body { height: 100%; margin: 0; display: flex; flex-direction: column; }
        .main-content { flex: 1; }
        body { background: #f0f0f0; }

        header {
            background: #0d6efd;
            padding-top: 18px;
            padding-bottom: 10px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.2);
        }

        .logo-box { text-align:center; margin-bottom:10px; }
        .logo-box h1 { margin:0; font-size:2rem; color:white; font-weight:bold; }

        nav ul { display:flex; justify-content:center; gap:25px; }
        nav ul li a { color:white !important; font-size:1.1rem; }

        .cart-icon { position: relative; padding-right: 10px; }
        .cart-badge {
            position: absolute; top:-5px; right:-5px;
            background:#ff3b3b; color:white; font-size:12px;
            width:20px; height:20px; border-radius:50%;
            display:flex; justify-content:center; align-items:center;
            font-weight:bold;
        }

        footer {
            background:#0d6efd; padding:20px 0; color:white;
            text-align:center; font-size:1.1rem;
            box-shadow:0 -2px 6px rgba(0,0,0,0.2);
        }
    </style>
</head>

<body>

<header>
    <div class="logo-box"><h1>TradeMaster</h1></div>

    <nav class="transparent z-depth-0">
        <ul>

            <li><a href="/TradeMaster/public/?controller=home&action=index">Home</a></li>

            <?php if (in_array($rol, ['admin','empleado'])): ?>
                <li><a href="/TradeMaster/public/?controller=product&action=index">Productos</a></li>
                <li><a href="/TradeMaster/public/?controller=category&action=index">Categorías</a></li>
                <li><a href="/TradeMaster/public/?controller=order&action=index">Pedidos</a></li>
                <li><a href="/TradeMaster/public/?controller=purchase&action=index">Compras</a></li>
                <li><a href="/TradeMaster/public/?controller=customer&action=index">Clientes</a></li>
                <li><a href="/TradeMaster/public/?controller=provider&action=index">Proveedores</a></li>

                <?php if ($rol === 'admin'): ?>
                    <li><a href="/TradeMaster/public/?controller=user&action=index">Usuarios</a></li>
                <?php endif; ?>
            <?php endif; ?>

                <?php if ($rol === 'vendedor'): ?>
                    <li><a href="/TradeMaster/public/?controller=product&action=index">Productos</a></li>
                    <li><a href="/TradeMaster/public/?controller=order&action=index">Pedidos</a></li>
                <?php endif; ?>

            <?php if ($rol === 'cliente'): ?>
                <li><a href="/TradeMaster/public/?controller=product&action=index">Productos</a></li>
            <?php endif; ?>

            <?php if ($rol !== 'guest'): ?>

                <li>
                    <a href="/TradeMaster/public/?controller=cart&action=index" class="cart-icon">
                        <i class="material-icons">shopping_cart</i>
                        <?php if ($cartCount > 0): ?>
                            <span class="cart-badge"><?= $cartCount ?></span>
                        <?php endif; ?>
                    </a>
                </li>

                <li><a href="/TradeMaster/public/?controller=auth&action=logout">Cerrar sesión</a></li>

            <?php else: ?>
                <li><a href="/TradeMaster/public/?controller=auth&action=login">Login</a></li>
            <?php endif; ?>

        </ul>
    </nav>
</header>


<div class="main-content">
    <div class="container container-box">
        <?= $content ?? "" ?>
    </div>
</div>

<footer>
    <?= date('Y') ?> TradeMaster — Sistema de Gestión Empresarial
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var elems = document.querySelectorAll('.carousel');
    M.Carousel.init(elems, {
        indicators: true
    });
});
</script>

</body>
</html>
