<?php
require __DIR__ . '/../includes/role_check.php';
require_role('admin');
delete_row('DELETE FROM lokasi WHERE id_lokasi = ?', 'lokasi/index.php', 'Lokasi tidak dapat dihapus karena masih digunakan oleh data inventaris.');
