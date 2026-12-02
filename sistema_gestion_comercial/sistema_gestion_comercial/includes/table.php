<?php
// Componente reutilizable de tabla: recibe columnas y registros del módulo activo.
?>
<div class="table-wrap">
<table>
  <thead><tr>
    <?php foreach ($config['columns'] as $label): ?><th><?= e($label) ?></th><?php endforeach; ?>
    <th>Acciones</th>
  </tr></thead>
  <tbody>
  <?php if (!$records): ?>
    <tr><td colspan="<?= count($config['columns'])+1 ?>" class="empty">No hay registros todavía.</td></tr>
  <?php else: foreach ($records as $row): ?>
    <tr>
      <?php foreach ($config['columns'] as $key=>$label): ?><td><?= e($row[$key] ?? '—') ?></td><?php endforeach; ?>
      <td class="actions">
        <a class="btn small light" href="modulo.php?entidad=<?= e($entity) ?>&editar=<?= e($row['id']) ?>">Editar</a>
        <form method="post" onsubmit="return confirm('¿Seguro que deseas eliminar este registro?')">
          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= e($row['id']) ?>">
          <button class="btn small danger" type="submit">Eliminar</button>
        </form>
      </td>
    </tr>
  <?php endforeach; endif; ?>
  </tbody>
</table>
</div>
