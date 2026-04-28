<?php 
    define('BASE_PATH', dirname(__DIR__));
    require BASE_PATH . '/helpers.php';
    require basePath('Router.php');

    $router = new Router();

    $routes = require basePath('routes.php');

    // Parse the URI and remove query strings, also handle subdirectories if accessed via localhost/ws03
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $uri = str_replace('/ws03', '', $uri);
    // If empty after replacing, make it root
    if ($uri === '') {
        $uri = '/';
    }

    $method = $_SERVER['REQUEST_METHOD'];
    $router->route($uri, $method);

?>