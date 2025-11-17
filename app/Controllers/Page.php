<?php
namespace App\Controllers;

class Page {
    function index($f3) {
        $f3->set('title', 'Accueil');
        $f3->set('content', $f3->get('UI') . 'pages/index.html');
        echo \Template::instance()->render('layout.html');
    }
    function about($f3) {
        $f3->set('title', 'À propos');
        $f3->set('content', $f3->get('UI') . 'pages/about.html');
        echo \Template::instance()->render('layout.html');
    }
    function grid($f3) {
        $f3->set('title', 'Grid');
        $f3->set('content', $f3->get('UI') . 'pages/grid.html');
        echo \Template::instance()->render('layout.html');
    }
    function masonry($f3) {
        $f3->set('title', 'Masonry');
        $f3->set('content', $f3->get('UI') . 'pages/masonry.html');
        echo \Template::instance()->render('layout.html');
    }
    function blog($f3) {
        $f3->set('title', 'Blog');
        $f3->set('content', $f3->get('UI') . 'pages/blog.html');
        echo \Template::instance()->render('layout.html');
    }
    function singlePost($f3) {
        $f3->set('title', 'Article');
        $f3->set('content', $f3->get('UI') . 'pages/single-post.html');
        echo \Template::instance()->render('layout.html');
    }
}
