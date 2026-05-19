<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dreamy Plushies - Pastel Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --pastel-pink: #f8c8dc;
            --soft-pink: #ffdce8;
            --light-rose: #fff0f5;
            --pink-hover: #f4a9c3;
            --text-dark: #5c4b51;
            --white-soft: #fffafb;
            --accent-rose: #d87093;
        }
        
        /* REGLAS GLOBALES DEL SITIO */
        body {
            background: linear-gradient(to bottom, #fff7fa, #ffeef5) !important;
            color: var(--text-dark) !important;
            font-family: 'Poppins', sans-serif !important;
            min-height: 100vh;
            overflow-x: hidden;
        }
        
        /* CONFIGURACIÓN DE TÍTULOS */
        h1, h2, h3, h4, h5, .navbar-brand {
            color: var(--accent-rose) !important;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            text-shadow: none !important;
        }
        
        /* BARRA DE NAVEGACIÓN PASTEL */
        .navbar {
            background: rgba(255, 240, 245, 0.95) !important;
            border-bottom: 2px solid var(--soft-pink) !important;
            box-shadow: 0 4px 20px rgba(255, 192, 203, 0.2) !important;
            backdrop-filter: blur(10px);
        }
        
        .navbar-brand {
            font-family: 'Great Vibes', cursive !important;
            font-size: 2.3rem !important;
            letter-spacing: 1px;
        }
        
        .nav-link {
            color: #8d6b75 !important;
            font-weight: 500;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }
        
        .nav-link:hover {
            color: var(--accent-rose) !important;
            transform: translateY(-1px);
        }
        
        /* TARJETAS GLOBALES (CARDS) */
        .card {
            background: var(--white-soft) !important;
            border: 1px solid rgba(255, 228, 236, 0.8) !important;
            border-radius: 22px !important;
            box-shadow: 0 6px 20px rgba(255, 192, 203, 0.12) !important;
            transition: all 0.3s ease !important;
        }
        
        .card:hover {
            transform: translateY(-5px) !important;
            box-shadow: 0 12px 30px rgba(255, 182, 193, 0.3) !important;
        }
        
        /* FORMULARIOS E INPUTS ANCHOS */
        .form-control, .form-select {
            background-color: #fff !important;
            border: 1px solid var(--pastel-pink) !important;
            color: var(--text-dark) !important;
            border-radius: 12px !important;
            padding: 10px 15px;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--accent-rose) !important;
            box-shadow: 0 0 10px rgba(216, 112, 147, 0.25) !important;
        }
        
        /* BOTONES DEL SISTEMA DESIGNADO */
        .btn-pastel-primary {
            background: var(--pastel-pink) !important;
            border: none !important;
            color: #fff !important;
            border-radius: 25px !important;
            padding: 10px 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(248, 200, 220, 0.4);
        }
        
        .btn-pastel-primary:hover {
            background: var(--pink-hover) !important;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(244, 169, 195, 0.5);
        }
        
        .btn-pastel-secondary {
            background: transparent !important;
            border: 2px solid var(--pastel-pink) !important;
            color: var(--accent-rose) !important;
            border-radius: 25px !important;
            padding: 10px 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-pastel-secondary:hover {
            background: var(--soft-pink) !important;
            transform: translateY(-2px);
        }

        /* TABLAS PASTEL MEJORADAS (Para Historiales y CRUDs) */
        .table {
            background: var(--white-soft) !important;
            color: var(--text-dark) !important;
        }
        
        .table thead th {
            background-color: var(--soft-pink) !important;
            color: var(--text-dark) !important;
            border-bottom: 2px solid var(--pastel-pink) !important;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
        }
        
        .table-hover tbody tr:hover {
            background-color: var(--light-rose) !important;
        }

        /* CORRECCIÓN DE MODALES */
        .modal-content {
            background: var(--white-soft) !important;
            border: 1px solid var(--soft-pink) !important;
            border-radius: 20px !important;
            color: var(--text-dark) !important;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top mb-4">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
            <i class="bi bi-stars text-danger"></i> Dreamy Plushies
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link" href="index.php">INICIO</a></li>
                <?php if(isset($_SESSION['id_usuario'])): ?>
                    <?php if($_SESSION['rol'] == 'admin'): ?>
                        <li class="nav-item"><a class="nav-link text-dark fw-bold" href="dashboard.php">DASHBOARD ADMIN</a></li>
                        <li class="nav-item"><a class="nav-link" href="historial_ventas.php">HISTORIAL GLOBAL</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link text-danger" href="favoritos.php"><i class="bi bi-heart-fill"></i> FAVORITOS</a></li>
                        <li class="nav-item"><a class="nav-link text-success" href="mis_compras.php"><i class="bi bi-bag-check-fill"></i> MIS COMPRAS</a></li>
                        <?php $items_carrito = isset($_SESSION['carrito']) ? count($_SESSION['carrito']) : 0; ?>
                        <li class="nav-item"><a class="nav-link text-info" href="carrito.php"><i class="bi bi-cart3"></i> CARRITO (<?php echo $items_carrito; ?>)</a></li>
                    <?php endif; ?>
                    <li class="nav-item ms-3"><span class="badge p-2 text-uppercase" style="background: var(--soft-pink); color: var(--accent-rose);"><?php echo $_SESSION['nombre']; ?></span></li>
                    <li class="nav-item ms-2"><a class="nav-link text-danger fw-bold" href="logout.php">SALIR</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="login.php">LOGIN</a></li>
                    <li class="nav-item"><a class="nav-link" href="registro.php">REGISTRO</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<div class="container">