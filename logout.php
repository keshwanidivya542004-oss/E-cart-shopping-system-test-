<?php
// logout.php - Destroys session
session_start();
session_destroy();
header("location: index.php");
exit();
?>