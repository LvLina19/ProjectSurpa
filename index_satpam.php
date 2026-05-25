<?php
require_once 'Controllers/Satpam.php';

if (isset($_GET['page']) && $_GET['page'] == "login") {
    $controller = new Satpam();
    $controller->login();
}
else {
    $controller = new Satpam();
    $controller->login();
}

?>
