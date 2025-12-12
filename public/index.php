<?php
use App\routers\Router;
require dirname(__DIR__).'/vendor/autoload.php';

$router= new Router(dirname(__DIR__).'/views');

$router
        ->get ('/blog','post/index','blog')
        ->get ('/blog/category','category/show','Categorie')
        ->run();



?>