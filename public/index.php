<?php 
    require '../helpers.php';
    require basePath('Router.php');
    require basePath('Database.php');

    $config = require basePath('config/db.php');

    $db = new Database($config);
    
    $router = new Router();
    
    $routes = require basePath('routes.php');
    
    // Get standard URI and strip subfolder paths for local development
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $scriptName = dirname($_SERVER['SCRIPT_NAME']);
    if ($scriptName !== '/' && str_starts_with($uri, $scriptName)) {
        $uri = substr($uri, strlen($scriptName));
    }
    if ($uri === '' || $uri === false) {
        $uri = '/';
    }
    
    $method = $_SERVER['REQUEST_METHOD'];
    
    $router->route($uri, $method);
?>