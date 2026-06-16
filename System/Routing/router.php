<?php

class Router {

    public function run() {
        $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $routes = [
            '/' => 'Src/Pages/main.php',
            '/custom' => 'Src/Pages/custom.php',
            '/feedback' => 'Src/Pages/feedback.php',
        ];

        if (array_key_exists($requestUri, $routes) && file_exists($routes[$requestUri])) {
            include_once $routes[$requestUri];
        } else {
            http_response_code(404);
            require_once 'Src/Pages/404.php';
        }
    }
}