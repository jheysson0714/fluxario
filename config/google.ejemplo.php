<?php
// PLANTILLA de configuración para iniciar sesión con Google.
// 1. Copia este archivo y renómbralo a "google.php" en esta misma carpeta (config/).
// 2. Reemplaza los valores con los que te da Google Cloud Console → Credenciales → ID de cliente de OAuth.
// 3. "google.php" está en .gitignore, así que tus claves reales nunca se suben a GitHub.

// Devuelve un arreglo con la configuración; quien haga "require" de este archivo recibe este arreglo
return [
    // ID de cliente de OAuth (termina en .apps.googleusercontent.com); identifica a tu app ante Google
    'client_id'     => 'TU_CLIENT_ID.apps.googleusercontent.com',

    // Secreto del cliente; es como la contraseña de tu app ante Google. NUNCA lo compartas ni lo subas
    'client_secret' => 'TU_CLIENT_SECRET',

    // URL a la que Google devuelve al usuario después de elegir su cuenta.
    // Debe ser EXACTAMENTE igual a la registrada en "URI de redireccionamiento autorizados" en Google Cloud
    'redirect_uri'  => 'http://localhost:8000/app/controladores/GoogleControlador.php',
];
