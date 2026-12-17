<?php
require __DIR__ . '/../includes/role_check.php';
require_role('admin');
delete_row('DELETE FROM inventaris WHERE id_inventaris = ?', 'inventaris/index.php', 'Inventaris tidak dapat dihapus karena masih memiliki riwayat pemeliharaan atau pengajuan perbaikan.');
