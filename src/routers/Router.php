<?php
namespace App\routers;

use AltoRouter;

class Router {
    private $path;
    private $router;
    public  function __construct($path)
    {
        $this->path=$path;
        $this->router= new \AltoRouter();

    }
    public function get ( string $url, string $view, ?string $name= null):self {
        $this->router->map('GET',$url,$view,$name);
        return $this;
    }
    public function run() :self {
        $match= $this->router->match();
        $view = $match['target'];
        ob_start();
        require $this->path.DIRECTORY_SEPARATOR.$view.'.php';
        $content= ob_get_clean();
        require $this->path.DIRECTORY_SEPARATOR.'layout/default.php';

        return $this;
    }
}
?>