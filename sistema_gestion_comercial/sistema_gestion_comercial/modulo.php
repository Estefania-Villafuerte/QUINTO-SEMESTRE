<?php
require_once 'config/database.php';
require_once 'config/helpers.php';
require_once 'includes/entity_config.php';

$entity = $_GET['entidad'] ?? 'clientes';
if (!isset($entities[$entity])) { http_response_code(404); exit('Módulo no encontrado.'); }
$config = $entities[$entity];
$table = $config['table'];
verify_csrf();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $action = $_POST['action'] ?? '';
  $id = (int)($_POST['id'] ?? 0);
  try {
    if ($action === 'delete' && $id > 0) {
      $stmt = $pdo->prepare("DELETE FROM `$table` WHERE id = ?");
      $stmt->execute([$id]);
      flash('Registro eliminado correctamente.');
    } elseif ($action === 'save') {
      $data = [];
      foreach ($config['fields'] as $name=>$field) {
        if (($field['write_only'] ?? false) && trim($_POST[$name] ?? '') === '') continue;
        $value = trim($_POST[$name] ?? '');
        if ($field['type'] === 'password' && $value !== '') $value = password_hash($value, PASSWORD_DEFAULT);
        $data[$name] = $value === '' ? null : $value;
      }
      if ($entity === 'productos') {
        if (!is_numeric($data['precio'] ?? null) || (float)$data['precio'] < 0) throw new RuntimeException('El precio debe ser un número igual o mayor que cero.');
        if (!is_numeric($data['stock'] ?? null) || (int)$data['stock'] < 0) throw new RuntimeException('El stock debe ser un entero igual o mayor que cero.');
      }
      if ($id > 0) {
        if (!$data) throw new RuntimeException('No hay cambios para guardar.');
        $sets = implode(', ', array_map(fn($k)=>"`$k` = ?", array_keys($data)));
        $stmt = $pdo->prepare("UPDATE `$table` SET $sets WHERE id = ?");
        $stmt->execute([...array_values($data), $id]);
        flash('Registro actualizado correctamente.');
      } else {
        if ($entity === 'usuarios' && empty($data['clave'])) throw new RuntimeException('La contraseña es obligatoria para crear un usuario.');
        $cols = array_keys($data);
        $sql = "INSERT INTO `$table` (`".implode('`,`',$cols)."`) VALUES (".implode(',',array_fill(0,count($cols),'?')).")";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(array_values($data));
        flash('Registro creado correctamente.');
      }
    }
  } catch (PDOException $ex) {
    flash('No se pudo guardar. Verifica que no exista un dato duplicado (por ejemplo, correo o cédula).', 'error');
  } catch (Throwable $ex) {
    flash($ex->getMessage(), 'error');
  }
  redirect("modulo.php?entidad=".urlencode($entity));
}

$editing = false;
$record = [];
if (isset($_GET['editar'])) {
  $stmt = $pdo->prepare("SELECT * FROM `$table` WHERE id = ?");
  $stmt->execute([(int)$_GET['editar']]);
  $record = $stmt->fetch() ?: [];
  $editing = (bool)$record;
}
$search = trim($_GET['q'] ?? '');
$sql = "SELECT * FROM `$table`";
$params = [];
if ($entity === 'productos') {
  $sql = "SELECT p.*, c.nombre AS categoria, pr.empresa AS proveedor FROM productos p LEFT JOIN categorias c ON p.categoria_id=c.id LEFT JOIN proveedores pr ON p.proveedor_id=pr.id";
}
if ($search !== '') {
  $alias = $entity === 'productos' ? 'p.' : '';
  $parts = [];
  foreach ($config['search'] as $col) { $parts[] = "$alias`$col` LIKE ?"; $params[] = "%$search%"; }
  $sql .= " WHERE ".implode(' OR ', $parts);
}
$sql .= " ORDER BY ".($entity==='productos'?'p.':'')."id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$records = $stmt->fetchAll();

$pageTitle = $config['title'];
require 'includes/header.php';
$notice = get_flash();
?>
<div class="page-heading">
  <div><p class="eyebrow">MÓDULO</p><h1><?= e($config['title']) ?></h1><p>Registrar, consultar, editar y eliminar <?= e($config['singular']) ?>s.</p></div>
  <a class="btn light" href="index.php">Volver al inicio</a>
</div>
<?php if ($notice): ?><div class="alert <?= e($notice['type']) ?>"><?= e($notice['message']) ?></div><?php endif; ?>
<h2><?= $editing ? 'Editar registro' : 'Nuevo registro' ?></h2>
<?php require 'includes/form.php'; ?>
<div class="list-heading"><h2>Registros existentes</h2>
<form method="get" class="search">
  <input type="hidden" name="entidad" value="<?= e($entity) ?>">
  <input type="search" name="q" placeholder="Buscar..." value="<?= e($search) ?>">
  <button class="btn primary" type="submit">Buscar</button>
  <?php if ($search !== ''): ?><a class="btn light" href="modulo.php?entidad=<?= e($entity) ?>">Limpiar</a><?php endif; ?>
</form></div>
<?php require 'includes/table.php'; ?>
<?php require 'includes/footer.php'; ?>
