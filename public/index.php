<?php

require __DIR__ . '/../vendor/autoload.php';




// require '../helpers.php';
// require basePath('framework/router.php');
// require basePath('framework/database.php');

use Framework\Router;
use Framework\Session;

Session::start();

require __DIR__ . '/../helpers.php';

$router = new Router();

$routes = require basePath('routes.php');

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);


$router->route($uri);

// if (array_key_exists($uri, $routes)) {
//     require basePath($routes[$uri]);
// } else {
//     require basePath($routes['404']);
// }

?>
