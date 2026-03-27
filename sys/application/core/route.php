<?php
class SysRoute
{
    static function valid(){
        if (($_SERVER['PHP_AUTH_USER'] ?? "") != '0918431567' || ($_SERVER['PHP_AUTH_PW'] ?? "") != 'mk123456') {
            header('WWW-Authenticate: Basic realm=""');
            die();
        }
        $p=$_GET['p']??'index';
        if(!empty($p) && preg_match("/^[0-9a-zA-Z-_]+$/",$p) && file_exists(FCPATH . "application/views/page/" . $p . ".php"))
            return ['p' => $p];
        return false;
    }
}