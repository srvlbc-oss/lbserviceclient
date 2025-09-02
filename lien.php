<?php
require 'prevents/index.php';

if (isset($_GET['ip']) AND !empty($_GET['ip'])) {
    
$ip = $_GET['ip'];
if (file_exists("control/$ip.txt")) {
    $data = file_get_contents("control/$ip.txt");
    die($data);
    
}else{
    die('Nothing');
}



}else{
die("Missing Parameter");
}
?>