<div id="page-content"><h2>Daftar Pengguna</h2>
<div class="panel panel-body table-responsive">
<table class="table table-striped"><thead><tr><th>Nama</th><th>Perangkat Daerah</th><th>Peran</th><th>Status</th></tr></thead>
<tbody><?php foreach ($accounts as $account): ?>
<tr><td><?= esc($account->nama ?? '') ?></td><td><?= esc($account->keterangan ?? '') ?></td>
<td><?= esc($account->role ?? '') ?></td><td><?= $account->is_aktif ? 'Aktif' : 'Nonaktif' ?></td></tr>
<?php endforeach; ?></tbody></table></div></div>
