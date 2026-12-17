    </main>
    <footer class="text-center text-muted small py-3">SIMANTIK FTI &middot; Data yang ditampilkan adalah data simulasi</footer>
  </div>
</div>
<script src="<?= e(url('assets/vendor/bootstrap.bundle.min.js')) ?>"></script>
<?php if (!empty($useChart)): ?>
<script src="<?= e(url('assets/vendor/chart.umd.min.js')) ?>"></script>
<?php endif; ?>
<?php if (!empty($useQr)): ?>
<script src="<?= e(url('assets/vendor/qrcode.js')) ?>"></script>
<?php endif; ?>
<script src="<?= e(url('assets/js/app.js')) ?>"></script>
</body>
</html>
