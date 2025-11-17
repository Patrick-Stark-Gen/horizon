<?php
require __DIR__ . '/vendor/autoload.php';

$f3 = \Base::instance();
$f3->set('DEBUG', 3);
$f3->set('UI', __DIR__ . '/ui/');
$f3->set('AUTOLOAD', __DIR__ . '/app/');

// Routes
$f3->route('GET /', 'App\Controllers\Page->index');
$f3->route('GET /about', 'App\Controllers\Page->about');
$f3->route('GET /grid', 'App\Controllers\Page->grid');
$f3->route('GET /masonry', 'App\Controllers\Page->masonry');
$f3->route('GET /blog', 'App\Controllers\Page->blog');
$f3->route('GET /single-post', 'App\Controllers\Page->singlePost');

// Gestion des erreurs
$f3->set('ONERROR', function($f3) {
    $tpl = \Template::instance();
    $f3->set('title', 'Page non trouvée');
    $f3->set('content', $tpl->render('pages/404.html'));
    echo $tpl->render('layout.html');
});

$f3->run();
