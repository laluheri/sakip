<?php if (!empty($auditUnits)): ?>
<form class="panel panel-body form-inline" method="get">
    <label for="audit-unit">Perangkat Daerah</label>
    <select class="form-control" style="max-width:100%" id="audit-unit" name="unit">
        <?php foreach ($auditUnits as $opd): ?>
        <option value="<?= esc($opd->id_unit, 'attr') ?>" <?= $opd->id_unit === ($unit->id_unit ?? null) ? 'selected' : '' ?>><?= esc($opd->unit) ?></option>
        <?php endforeach; ?>
    </select>
    <button class="btn btn-primary" type="submit">Tampilkan</button>
</form>
<?php endif; ?>
