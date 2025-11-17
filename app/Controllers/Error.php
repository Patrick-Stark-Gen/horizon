<?php
namespace App\Controllers;

final class Error
{
    public function handle(\Base $f3): void
    {
        // 1) Statut HTTP
        $code   = (int)($f3->get('ERROR.code') ?: 500);
        $status = (string)($f3->get('ERROR.status') ?: 'Error');
        $text   = trim((string)$f3->get('ERROR.text'));

        if (!headers_sent()) {
            http_response_code($code);
        }

        // 2) Log minimal
        error_log(sprintf('[%s] %d %s — %s', date('c'), $code, $status, $text));

        // 3) Rendu du fragment
        $view = \Template::instance();

        // Choix du fragment : 404 dédié, sinon générique
        $fragment = ($code === 404) ? 'pages/404.html' : 'pages/error.html';

        // Variables exposées à la vue
        $f3->set('title', "$code – $status");
        $f3->set('error_code', $code);
        $f3->set('error_status', $status);
        $f3->set('error_text', $text);

        // Rendu sécurisé
        $content = '';
        $uiPath = $f3->get('UI') . $fragment;
        if (is_file($uiPath)) {
            $content = $view->render($fragment, 'text/html');
        } else {
            // Fallback si le fichier manque
            $content = '<section class="wrapper"><div class="inner">'
                . "<h1>$status ($code)</h1>"
                . "<p>" . htmlspecialchars($text) . "</p>"
                . '</div></section>';
        }

        $f3->set('content', $content);

        // 4) Rendu unique du layout
        echo $view->render('layout.html', 'text/html');
    }
}
