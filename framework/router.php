<?php

namespace Framework;
use App\Controller\errorController;
use Framework\Middleware\Authorize;

class Router{
    protected $routes = [];
    public function registerRoutes($method, $uri, $action, $middleware = [])
    {
        list($controller, $controllerMethod) = explode('@', $action);

        $this->routes[]= [
            'method' => $method,
            'uri' => $uri,
            'controller' => $controller,
            'controllerMethod' => $controllerMethod,
            'middleware' => $middleware
        ];
    }

    public function get($uri, $controller, $middleware  = []){
        $this->registerRoutes('GET', $uri, $controller, $middleware);
    }

    public function post($uri, $controller, $middleware  = []){
        $this->registerRoutes('POST', $uri, $controller, $middleware);
    }

    public function put($uri, $controller, $middleware  = []){
        $this->registerRoutes('PUT', $uri, $controller, $middleware);
    }

    public function delete($uri, $controller, $middleware  = []){
        $this->registerRoutes('DELETE', $uri, $controller, $middleware);
    }

    public function route($uri){
        $requestMethod = $_SERVER ['REQUEST_METHOD'];
        
        foreach($this->routes as $route){

        // ensure $params is always defined for later controller invocation
        $params = [];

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
            foreach($route['middleware'] as $middleware)
            {
                (new Authorize())->handle($middleware);
                
            }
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