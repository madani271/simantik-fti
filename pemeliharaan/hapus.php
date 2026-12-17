<?php
require __DIR__ . '/../includes/role_check.php';
require_role('admin');
delete_row('DELETE FROM pemeliharaan WHERE id_pemeliharaan = ?', 'pemeliharaan/index.php', 'Catatan pemeliharaan tidak dapat dihapus karena masih direlasikan.');
