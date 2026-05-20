<?php
session_start();

require_once '../vendor/autoload.php';
require_once "../framework/autoload.php";
require_once "../controllers/BaseBookTwigController.php";
require_once "../controllers/MainController.php";
require_once "../controllers/ObjectController.php";
require_once "../controllers/Controller404.php";
require_once "../controllers/SearchController.php";
require_once "../controllers/BookCreateController.php";
require_once "../controllers/BookDeleteController.php";
require_once "../controllers/AuthorCreateController.php";
require_once "../controllers/BookUpdateController.php";
require_once "../controllers/LoginController.php";
require_once "../controllers/LogoutController.php";
require_once "../middlewares/LoginRequiredMiddleware.php";
require_once "../middlewares/HistoryMiddleware.php";

$loader = new \Twig\Loader\FilesystemLoader('../views');
$twig = new \Twig\Environment($loader, [
    "debug" => true
]);
$twig->addExtension(new \Twig\Extension\DebugExtension());

$twig->addGlobal('session', $_SESSION);

$pdo = new PDO("mysql:host=localhost;dbname=outer_space;charset=utf8", "root", "");

$router = new Router($twig, $pdo);

$router->add("/login", LoginController::class);
$router->add("/logout", LogoutController::class);

$router->add("/", MainController::class)
    ->middleware(new LoginRequiredMiddleware())->middleware(new HistoryMiddleware());
$router->add("/book/(?P<id>\d+)", ObjectController::class)
    ->middleware(new LoginRequiredMiddleware())->middleware(new HistoryMiddleware());
$router->add("/search", SearchController::class)
    ->middleware(new LoginRequiredMiddleware())->middleware(new HistoryMiddleware());
$router->add("/book/create", BookCreateController::class)
    ->middleware(new LoginRequiredMiddleware())->middleware(new HistoryMiddleware());
$router->add("/book/(?P<id>\d+)/delete", BookDeleteController::class)
    ->middleware(new LoginRequiredMiddleware())->middleware(new HistoryMiddleware());
$router->add("/author/create", AuthorCreateController::class)
    ->middleware(new LoginRequiredMiddleware())->middleware(new HistoryMiddleware());
$router->add("/book/(?P<id>\d+)/edit", BookUpdateController::class)
    ->middleware(new LoginRequiredMiddleware())->middleware(new HistoryMiddleware());

$router->get_or_default(Controller404::class);
