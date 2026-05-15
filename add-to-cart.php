<?php
session_start();
if(isset($_GET['n'])) {
    if(!isset($_SESSION['cart'])) { $_SESSION['cart'] = array(); }
    
    $_SESSION['cart'][] = array(
        "name" => $_GET['n'],
        "price" => $_GET['p'],
        "img" => $_GET['i']
    );
}
header('Location: cart.php');
exit();
?>