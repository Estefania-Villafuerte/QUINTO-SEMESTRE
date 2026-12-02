<?php
require_once 'config/database.php';
require_once 'config/helpers.php';
$pageTitle = 'Inicio';
require 'includes/header.php';
$counts = [];
foreach (['usuarios'=>'Usuarios','clientes'=>'Clientes','proveedores'=>'Proveedores','categorias'=>'Categorías','productos'=>'Productos'] as $table=>$label) {
  $counts[$label] = (int)$pdo->query("SELECT COUNT(*) FROM `$table`")->fetchColumn();
}
?>
<section class="hero">
  <p class="eyebrow">PANEL PRINCIPAL</p>
  <h1>Sistema de Gestión Comercial</h1>
  <p>Administra usuarios, clientes, proveedores, categorías y productos desde una sola aplicación.</p>
</section>
<div class="cards">
<?php foreach (['Usuarios'=>'usuarios','Clientes'=>'clientes','Proveedores'=>'proveedores','Categorías'=>'categorias','Productos'=>'productos'] as $label=>$slug): ?>
  <a class="stat-card" href="modulo.php?entidad=<?= e($slug) ?>">
    <span><?= e($label) ?></span><strong><?= e($counts[$label]) ?></strong><small>Ver módulo →</small>
  </a>
<?php endforeach; ?>
</div>
<section class="panel explanation">
  <h2>¿Dónde se aplica la reutilización?</h2>
  <p>Los cinco módulos utilizan el mismo formulario, la misma tabla, las mismas funciones de conexión y el mismo controlador CRUD. La configuración define los campos y columnas de cada entidad, evitando duplicar páginas y lógica.</p>
</section>
<?php require 'includes/footer.php'; ?>
