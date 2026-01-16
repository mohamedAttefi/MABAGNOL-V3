<?php
session_start();
require "vendor/autoload.php";

$uri = $_SERVER['REQUEST_URI'];
$uri = explode('/', parse_url($uri, PHP_URL_PATH));
// echo $uri[2];
$controllerName = $uri[2] === ''?'home':$uri[2];
$methodName = $uri[3] ?? 'index';
$params = array_slice($uri, 4);
echo $methodName;


$controllerClass = "controller\\" . ucfirst($controllerName) . "Controller";
echo $controllerClass;
// echo $methodName;
if (!class_exists($controllerClass)) {
    http_response_code(404);
    die("Controller not found");
}
$controller = new $controllerClass;
if (!method_exists($controller, $methodName)) {
    http_response_code(404);
    die("Method not found");
}
call_user_func_array([$controller, $methodName], $params);



// class mohamed{
//     public static $name = "mohamed";

//     public static function name(){
//         echo self::$name;
//     }
// }

// class fadi extends mohamed{
//     public static $name = "fadi";
// }

// fadi::name();