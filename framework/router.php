<?php

namespace Framework;
use App\Controller\errorController;

class Router{
    protected $routes = [];
    public function registerRoutes($method, $uri, $action)
    {
        list($controller, $controllerMethod) = explode('@', $action);

        $this->routes[]= [
            'method' => $method,
            'uri' => $uri,
            'controller' => $controller,
            'controllerMethod' => $controllerMethod
        ];
    }

    public function get($uri, $controller){
        $this->registerRoutes('GET', $uri, $controller);
    }

    public function post($uri, $controller){
        $this->registerRoutes('POST', $uri, $controller);
    }

    public function put($uri, $controller){
        $this->registerRoutes('PUT', $uri, $controller);
    }

    public function delete($uri, $controller){
        $this->registerRoutes('DELETE', $uri, $controller);
    }

    public function route($uri){
        $requestMethod = $_SERVER ['REQUEST_METHOD'];
        
        foreach($this->routes as $route){

        $uriSegments = explode('/' , trim($uri, '/'));

        $routeUriSegments = explode('/' , trim($route['uri'], '/'));

        // FIX B: $match starts false each iteration
        $match = false;

        if(count($uriSegments) === count($routeUriSegments) && $requestMethod === $route['method']){
            $params = [];

            // FIX A: set true only when counts match, loop may set it back to false
            $match = true;

            for($i = 0 ; $i < count ($uriSegments); $i++)
                {
                    if($routeUriSegments[$i]!== $uriSegments[$i] && !preg_match('/^\{.*\}$/', $routeUriSegments[$i]))
                    {
                        $match = false;
                        break;
                    }
                    if(preg_match('/\{(.+?)\}/', $routeUriSegments[$i], $matches))
                    {
                        $params[$matches[1]] = $uriSegments[$i];
                    }
                }
        }

        // FIX B: dispatch block is now INSIDE the foreach loop
        if($match)
        {
            $controller = 'App\\Controller\\' . $route['controller'];
            $controllerMethod = $route['controllerMethod'];

            $controllerInstance = new $controller();
            $controllerInstance->$controllerMethod($params);
            return;
        }
      }

        // FIX C: correct method name is notfound (lowercase f)
        errorController::notfound();
    }
}