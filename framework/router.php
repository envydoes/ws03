<?php

namespace Framework;

//   $routes = require basePath('routes.php');

//    if (array_key_exists($uri, $routes)) {
//         require basePath($routes[$uri]);
//     } else {
//         http_response_code(404);
//         require basePath($routes['404']);
//     }

class Router {  
    protected $routes = [];

    public function registerRoute($method, $uri, $controller, $middleware = []) {
            $this->routes []= [
            'method' => $method,
            'uri' => $uri,
            'controller' => $controller,
            'middleware' => $middleware
        ];
    }
    /**
     * add get route 
     * 
     * @param string $uri
     * @param string $controller
     * @param array $middleware
     * return void
     * 
     */

    public function get(string $uri, string $controller, array $middleware = []) {
    $this->registerRoute('GET', $uri, $controller, $middleware);
    }

        /**
     * add post route 
     * 
     * @param string $uri
     * @param string $controller
     * @param array $middleware
     * return void
     * 
     */

    public function post(string $uri, string $controller, array $middleware = []) {
        $this->registerRoute('POST', $uri, $controller, $middleware);
    }

        /**
     * add put route 
     * 
     * @param string $uri
     * @param string $controller
     * @param array $middleware
     * return void
     * 
     */

    public function put(string $uri, string $controller, array $middleware = []) {
        $this->registerRoute('PUT', $uri, $controller, $middleware);
    }

        /**
     * add delete route 
     * 
     * @param string $uri
     * @param string $controller
     * @param array $middleware
     * return void
     * 
     */

    public function delete(string $uri, string $controller, array $middleware = []) {
        $this->registerRoute('DELETE', $uri, $controller, $middleware);
    }

    /**
     * Route the request with dynamic segment matching
     * 
     * @param string $uri
     * @param string $method
     * return void
     * 
     */
    public function route(string $uri, string $method) {
        // Split URI into segments
        $uriSegments = array_filter(explode('/', trim($uri, '/')));
        
        foreach($this->routes as $route) {
            // Split route pattern into segments
            $routeSegments = array_filter(explode('/', trim($route['uri'], '/')));
            
            // Check if segment counts match and methods match
            if (count($uriSegments) === count($routeSegments) && strtoupper($method) === $route['method']) {
                $params = [];
                $match = true;
                
                // Check each segment for a match
                for ($i = 0; $i < count($uriSegments); $i++) {
                    // Check if route segment is a parameter (contains {})
                    if (preg_match('/\{(.+?)\}/', $routeSegments[$i])) {
                        // Extract parameter name and value
                        preg_match('/\{(.+?)\}/', $routeSegments[$i], $matches);
                        $paramName = $matches[1];
                        $params[$paramName] = $uriSegments[$i];
                    } else {
                        // Static segment must match exactly
                        if ($routeSegments[$i] !== $uriSegments[$i]) {
                            $match = false;
                            break;
                        }
                    }
                }
                
                // If all segments matched, execute the controller
                if ($match) {
                    try {
                        // Check middleware
                        if (!empty($route['middleware'])) {
                            $authorize = new \Framework\Middleware\Authorize();
                            foreach ($route['middleware'] as $middleware) {
                                if (!$authorize->handle($middleware)) {
                                    return;
                                }
                            }
                        }

                        [$controller, $controllerMethod] = explode('@', $route['controller']);
                        
                        $controllerClass = 'App\\Controllers\\' . $controller;
                        
                        $controllerInstance = new $controllerClass();
                        $controllerInstance->$controllerMethod($params);
                    } catch (Exception $e) {
                        http_response_code(500);
                        echo "Error: " . $e->getMessage();
                    }
                    return;
                }
            }
        }
        \App\Controllers\ErrorController::notFound();
    }
}
?>
