<?php
namespace App\Controllers;

class ErrorController extends Controller {
    public function notFound() {
        http_response_code(404);
        $part = strpos($this->url, '/admin') === 0 ? 'admin' : 'client';

        // Utilisez $part pour décider quelle méthode 'view' appeler
        if ($part === 'admin') {
            $this->view('admin.404');
        } elseif ($part === 'client') {
            $this->view('client.404');
        } else {
            echo 404;
        }
    }
}
