<?php
session_start();

if(isset($_GET['n'])) {
    // Buy Now ka matlab: Purana cart saaf karo aur sirf ye naya item rakho
    unset($_SESSION['cart']); 
    
    $_SESSION['cart'][] = array(
        "name" => $_GET['n'],
        "price" => $_GET['p'],
        "img" => $_GET['i']
    );

    // Seedha details bharne wale page par redirect karo
    header('Location: checkout.php');
    exit();
} else {
    header('Location: home.php');
    exit();
}
?>