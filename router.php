<?php
// Hanya untuk server bawaan PHP: php -S localhost:8000 router.php (Apache memakai .htaccess).
if (PHP_SAPI !== 'cli-server') {
    http_response_code(403);
    exit;
}
$path = urldecode((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
if (preg_match('#(^|/)(config|includes|database|docs|\.[^/]+)(/|$)|\.(sql|md)$|router\.php#i', str_replace('\\', '/', $path))) {
    http_response_code(403);
    exit('Akses ditolak.');
}
return false;
