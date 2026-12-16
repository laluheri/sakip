<?php echo view('apps/header') ?>
<?php if (\App\Filters\AksesInspektorat::active() && !\App\Filters\AksesInspektorat::evaluation()): ?>
    <script defer src="<?= esc(base_url('assets/apps/pengawasan.js'), 'attr') ?>"></script>
<?php endif; ?>
<?php echo view($content); ?>
<?php echo view('apps/sidebar') ?>
<?php echo view('apps/footer') ?>