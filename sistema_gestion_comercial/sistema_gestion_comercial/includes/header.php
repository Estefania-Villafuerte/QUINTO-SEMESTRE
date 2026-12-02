<?php require_once __DIR__ . '/../config/helpers.php'; ?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle ?? 'Sistema de Gestión Comercial') ?></title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="index.php">SGC <span>Gestión Comercial</span></a>
  <nav>
    <a href="index.php">Inicio</a>
    <a href="modulo.php?entidad=usuarios">Usuarios</a>
    <a href="modulo.php?entidad=clientes">Clientes</a>
    <a href="modulo.php?entidad=proveedores">Proveedores</a>
    <a href="modulo.php?entidad=categorias">Categorías</a>
    <a href="modulo.php?entidad=productos">Productos</a>
  </nav>
</header>
<main class="container">
