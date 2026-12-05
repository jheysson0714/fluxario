<?php
// Configuración del inicio de sesión con Google.
// Ya NO tiene claves escritas: las lee del archivo .env, por eso este archivo sí se puede subir a GitHub.

// Carga Composer y las variables del archivo .env
require_once __DIR__ . '/entorno.php';

// Devuelve un arreglo con la configuración; quien haga "require" de este archivo recibe este arreglo
return [
    // ID de cliente de OAuth (termina en .apps.googleusercontent.com); vacío si no está en el .env
    'client_id'     => $_ENV['GOOGLE_CLIENT_ID'] ?? '',

    // Secreto del cliente; es como la contraseña de tu app ante Google
    'client_secret' => $_ENV['GOOGLE_CLIENT_SECRET'] ?? '',

    // URL a la que Google devuelve al usuario; debe coincidir con la registrada en Google Cloud
    'redirect_uri'  => $_ENV['GOOGLE_REDIRECT_URI'] ?? '',
];
