<?php
global $link;
include_once __DIR__.'/connect.php';
$link = mysqli_init();
if (!$link)
    die('Lỗi kết nối (1)');
$link->options(MYSQLI_OPT_CONNECT_TIMEOUT, 10);
if (!$link->real_connect('host.docker.internal', 'root', '2zmvPy3T4', 'webkhoa', '3306'))
    die('Lỗi kết nối (2)');
mysqli_set_charset($link, 'utf8');