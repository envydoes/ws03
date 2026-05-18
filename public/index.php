<?php 
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
    
    require __DIR__ . '/../vendor/autoload.php';
    require '../helpers.php';

    use Framework\Router;
    use Framework\Database;
    use Framework\Session;

    Session::start();

    $config = require basePath('config/db.php');

    $db = new Database($config);
    
    $router = new Router();
    
    require basePath('routes.php');
    
    // Parse the requested URI
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    
    // Get the application base path (e.g., /ws03 for http://localhost/ws03)
    // We extract this from the directory structure
    $appDir = basename(dirname(__DIR__));  // Gets 'ws03' from /laragon/www/ws03/public
    $basePath = '/' . $appDir;
    
    // If the request starts with the application directory, remove it
    if ($uri === $basePath) {
        $uri = '/';
    } elseif (str_starts_with($uri, $basePath . '/')) {
        $uri = substr($uri, strlen($basePath));
    }
    
    if ($uri === '' || $uri === false) {
        $uri = '/';
    }
    
    $method = $_SERVER['REQUEST_METHOD'];
    
    // Support method spoofing for DELETE and PUT via _method POST parameter
    if ($method === 'POST' && isset($_POST['_method'])) {
        $method = strtoupper($_POST['_method']);
    }
    
    $router->route($uri, $method);
?>