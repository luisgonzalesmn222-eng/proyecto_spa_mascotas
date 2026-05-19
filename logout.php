<?php
session_start();
session_destroy(); // Borra todo
header("Location: login.php");
exit();
?>