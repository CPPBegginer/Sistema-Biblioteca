<?php
namespace Core;

class Router {
    protected $routes = [];
    
    public function add($method, $uri, $controller) {
        $this->routes[$method][$uri] = $controller;
    }
    
    public function dispatch($uri) {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($uri, PHP_URL_PATH);
        
        // Buscar ruta exacta primero
        if (isset($this->routes[$method][$uri])) {
            return $this->callAction($this->routes[$method][$uri]);
        }
        
        // Buscar rutas con parámetros
        foreach ($this->routes[$method] as $route => $controller) {
            if (strpos($route, '{') !== false) {
                $pattern = preg_replace('/\{[^}]+\}/', '([^/]+)', $route);
                $pattern = "#^" . $pattern . "$#";
                
                if (preg_match($pattern, $uri, $matches)) {
                    array_shift($matches); // Remover el match completo
                    return $this->callAction($controller, $matches);
                }
            }
        }
        
        // 404 - No encontrado
        http_response_code(404);
        echo "Página no encontrada - 404";
    }
    
    private function callAction($controllerAction, $params = []) {
        list($controller, $action) = explode('@', $controllerAction);
        
        $controller = "App\\Controllers\\" . $controller;
        $controllerInstance = new $controller();
        
        return call_user_func_array([$controllerInstance, $action], $params);
    }
}