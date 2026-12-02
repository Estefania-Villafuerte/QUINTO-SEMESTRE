<?php
// Componente reutilizable para crear y editar cualquier entidad.
?>
<form method="post" class="panel form-grid">
  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
  <input type="hidden" name="action" value="save">
  <input type="hidden" name="id" value="<?= e($record['id'] ?? '') ?>">
  <?php foreach ($config['fields'] as $name => $field):
    if (($field['write_only'] ?? false) && $editing) continue;
    $value = $record[$name] ?? '';
  ?>
    <label class="field">
      <span><?= e($field['label']) ?><?= !empty($field['required']) ? ' *' : '' ?></span>
      <?php if ($field['type'] === 'textarea'): ?>
        <textarea name="<?= e($name) ?>" rows="3"><?= e($value) ?></textarea>
      <?php elseif ($field['type'] === 'select'): ?>
        <select name="<?= e($name) ?>" <?= !empty($field['required'])?'required':'' ?>>
          <?php foreach ($field['options'] as $v=>$label): ?>
            <option value="<?= e($v) ?>" <?= (string)$value===(string)$v?'selected':'' ?>><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>
      <?php elseif ($field['type'] === 'dbselect'):
        $opts = $pdo->query("SELECT id, {$field['display']} AS label FROM {$field['source']} ORDER BY label")->fetchAll(); ?>
        <select name="<?= e($name) ?>">
          <option value="">-- Sin asignar --</option>
          <?php foreach ($opts as $opt): ?>
            <option value="<?= e($opt['id']) ?>" <?= (string)$value===(string)$opt['id']?'selected':'' ?>><?= e($opt['label']) ?></option>
          <?php endforeach; ?>
        </select>
      <?php else: ?>
        <input type="<?= e($field['type']) ?>" name="<?= e($name) ?>" value="<?= $field['type']==='password'?'':e($value) ?>"
          <?= !empty($field['required'])?'required':'' ?>
          <?= isset($field['step'])?'step="'.e($field['step']).'"':'' ?>
          <?= $field['type']==='number'?'min="0"':'' ?>
          <?= $field['type']==='password'?'minlength="6"':'' ?>>
      <?php endif; ?>
    </label>
  <?php endforeach; ?>
  <div class="form-actions">
    <button class="btn primary" type="submit"><?= $editing ? 'Guardar cambios' : 'Registrar' ?></button>
    <?php if ($editing): ?><a class="btn light" href="modulo.php?entidad=<?= e($entity) ?>">Cancelar</a><?php endif; ?>
  </div>
</form>
