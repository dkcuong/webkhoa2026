<?php
try
{
    define('FCPATH', dirname(__FILE__).DIRECTORY_SEPARATOR);
    include_once FCPATH."application/core/route.php";
    $route=SysRoute::valid();
    if(empty($route)) {
        die("PAGE NOT FOUND");
    }
    include_once FCPATH."application/core/core.php";
    SysCore::init(['route'=>$route]);
}
catch(\Throwable $e)
{
    echo $e->getMessage().' _ '.$e->getTraceAsString();
}
