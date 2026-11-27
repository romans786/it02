<?php
declare(strict_types=1);
// Front controller: .htaccess sends every non-file URL here as ?route=path
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/render.php';

$route = (string)($_GET['route'] ?? '');
if ($route === 'sitemap.xml') {
    header('Content-Type: application/xml; charset=utf-8');
    echo '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    foreach (all_routes() as $r) {
        echo '<url><loc>' . e(rtrim(cfg('site_url'), '/') . u($r)) . '</loc></url>';
    }
    echo '</urlset>';
    exit;
}
render_route($route);
