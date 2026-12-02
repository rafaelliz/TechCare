</main>
</div><!-- /.main -->
</div><!-- /.app -->
<div class="toast-stack" id="toasts">
<?php foreach (get_flashes() as $f): ?>
  <div class="toast toast-<?= e($f['type']) ?>"><i data-lucide="<?= $f['type'] === 'success' ? 'check-circle' : 'alert-circle' ?>"></i><span><?= e($f['msg']) ?></span></div>
<?php endforeach; ?>
</div>
<script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
<script src="<?= url('/assets/js/main.js') ?>"></script>
<script src="<?= url('/assets/js/dashboard.js') ?>"></script>
<script src="<?= url('/assets/js/animation.js') ?>"></script>
</body>
</html>
