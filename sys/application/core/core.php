<?php
class SysCore
{
    static function init($options=[]){
        $route=$options['route'];
        include_once FCPATH."application/views/page/".$route['p']. ".php";
    }
}