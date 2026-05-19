<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Neon Plushies - Cyber Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Quicksand:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --neon-pink: #ff007f; --neon-purple: #b026ff; --neon-cyan: #00f3ff; --dark-bg: #1a0510; --panel-bg: rgba(26, 5, 16, 0.85); }
        body { background-color: var(--dark-bg); color: #ffe6f2; font-family: 'Quicksand', sans-serif; background-image: radial-gradient(circle at 50% 0%, #2e001f 0%, #1a0510 70%); min-height: 100vh; overflow-x: hidden; }
        h1, h2, h3, h4, h5, .navbar-brand { font-family: 'Orbitron', sans-serif; color: var(--neon-pink); text-shadow: 0 0 15px rgba(255, 0, 127, 0.6); }
        .flotar { animation: float 4s ease-in-out infinite; }
        @keyframes float { 0% { transform: translateY(0px); } 50% { transform: translateY(-10px); } 100% { transform: translateY(0px); } }
        .navbar { background: rgba(26, 5, 16, 0.95) !important; border-bottom: 2px solid var(--neon-pink); box-shadow: 0 0 20px rgba(255, 0, 127, 0.3); backdrop-filter: blur(10px); }
        .nav-link { color: #ffb3d9 !important; font-family: 'Orbitron', sans-serif; font-size: 0.85rem; letter-spacing: 1px; transition: 0.3s; }
        .nav-link:hover { color: var(--neon-cyan) !important; text-shadow: 0 0 10px var(--neon-cyan); }
        .card { background: var(--panel-bg); border: 1px solid rgba(255, 0, 127, 0.3); border-radius: 15px; backdrop-filter: blur(8px); box-shadow: 0 8px 32px rgba(0,0,0,0.5); transition: 0.4s; }
        .card:hover { border-color: var(--neon-purple); box-shadow: 0 0 25px rgba(176, 38, 255, 0.4); transform: translateY(-5px); }
        
        .form-control { background-color: rgba(0,0,0,0.5) !important; border: 1px solid var(--neon-purple) !important; color: white !important; border-radius: 8px; }
        .form-control:focus { border-color: var(--neon-pink) !important; box-shadow: 0 0 15px rgba(255, 0, 127, 0.5) !important; }
        .form-control::placeholder { color: rgba(255, 179, 217, 0.6) !important; }
        input:-webkit-autofill, input:-webkit-autofill:hover, input:-webkit-autofill:focus { -webkit-box-shadow: 0 0 0 30px #1a0510 inset !important; -webkit-text-fill-color: #ffffff !important; transition: background-color 5000s ease-in-out 0s; }
        label { color: var(--neon-pink) !important; font-weight: bold; }
        .btn-neon-pink { background: transparent; color: var(--neon-pink); border: 2px solid var(--neon-pink); font-family: 'Orbitron', sans-serif; border-radius: 8px; transition: 0.3s; }
        .btn-neon-pink:hover { background: var(--neon-pink); color: #fff; box-shadow: 0 0 20px var(--neon-pink); }
        .btn-neon-purple { background: transparent; color: var(--neon-purple); border: 2px solid var(--neon-purple); font-family: 'Orbitron', sans-serif; border-radius: 8px; transition: 0.3s; }
        .btn-neon-purple:hover { background: var(--neon-purple); color: #fff; box-shadow: 0 0 20px var(--neon-purple); }
        .btn-neon-cyan { background: transparent; color: var(--neon-cyan); border: 2px solid var(--neon-cyan); font-family: 'Orbitron', sans-serif; border-radius: 8px; transition: 0.3s; }
        .btn-neon-cyan:hover { background: var(--neon-cyan); color: #000; box-shadow: 0 0 20px var(--neon-cyan); }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark mb-4 sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php"><i class="bi bi-stars"></i> NEON PLUSHIES</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link" href="index.php">INICIO</a></li>
                <?php if(isset($_SESSION['id_usuario'])): ?>
                    <?php if($_SESSION['rol'] == 'admin'): ?>
                        <li class="nav-item"><a class="nav-link text-warning" href="dashboard.php">DASHBOARD ADMIN</a></li>
                        <li class="nav-item"><a class="nav-link" style="color: var(--neon-cyan) !important;" href="historial_ventas.php">HISTORIAL GLOBAL</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link text-danger" href="favoritos.php"><i class="bi bi-heart-fill"></i> FAVORITOS</a></li>
                        <li class="nav-item"><a class="nav-link text-success" href="mis_compras.php"><i class="bi bi-bag-check-fill"></i> MIS COMPRAS</a></li>
                        <?php $items_carrito = isset($_SESSION['carrito']) ? count($_SESSION['carrito']) : 0; ?>
                        <li class="nav-item"><a class="nav-link text-info" href="carrito.php"><i class="bi bi-cart3"></i> CARRITO (<?php echo $items_carrito; ?>)</a></li>
                    <?php endif; ?>
                    <li class="nav-item ms-3"><span class="nav-link" style="color: var(--neon-purple);">USUARIO: <?php echo strtoupper($_SESSION['nombre']); ?></span></li>
                    <li class="nav-item"><a class="nav-link" style="color: red !important;" href="logout.php">SALIR</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="login.php">LOGIN</a></li>
                    <li class="nav-item"><a class="nav-link" href="registro.php">REGISTRO</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<div class="container">