<?php
session_start();
// Aquí comparas el código recibido con el que guardaste en la sesión al hacer login
$codigo_ingresado = $_POST['codigo'];
$codigo_real = $_SESSION['codigo_verificacion']; // El que generaste en autenticar.php

if ($codigo_ingresado == $codigo_real) {
    $_SESSION['2fa_verificado'] = true;
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false]);
}
?>