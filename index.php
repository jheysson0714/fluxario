<?php
    // Inicia la sesión para manejar los estados del usuario
    session_start();

    // Captura la URL amigable enviada por el .htaccess
    $url = $_GET['url'] ?? '';

?>