<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Identificación del tenant en cada petición API
    |--------------------------------------------------------------------------
    | El middleware resuelve el tenant usando, por orden de prioridad, los
    | headers o el host. El primer valor no vacío que encuentre se usa
    | para buscar el tenant en la base admin (frontend_url o domain).
    */

    'identifier_headers' => [
        'X-Tenant-Identifier',  // Explícito para clientes API (mobile, Postman, etc.)
        'X-Frontend-Url',       // URL del frontend (SPA)
        'Origin',               // En peticiones CORS desde el navegador
        'Referer',              // Referer de la petición
    ],

    /*
    |--------------------------------------------------------------------------
    | Usar host de la petición si no hay header
    |--------------------------------------------------------------------------
    | Si ningún header trae valor, se usa request()->getHttpHost() como
    | identificador (útil cuando cada tenant tiene su subdominio).
    */

    'fallback_to_host' => true,

    /*
    |--------------------------------------------------------------------------
    | Rutas excluidas del middleware (no requieren tenant)
    |--------------------------------------------------------------------------
    | Patrones de URI que no pasan por la resolución de tenant. Por ejemplo:
    | health check, rutas del panel admin central, webhooks externos.
    */

    'exclude_patterns' => [
        'up',           // Laravel health
        'api/health',   // Si tienes health en API
    ],

    /*
    |--------------------------------------------------------------------------
    | Métodos que no requieren tenant
    |--------------------------------------------------------------------------
    | OPTIONS siempre se deja pasar (CORS preflight). No hace falta listarlo.
    */

    'exclude_methods' => [],

    /*
    |--------------------------------------------------------------------------
    | Mensajes de error (respuesta JSON)
    |--------------------------------------------------------------------------
    */

    'errors' => [
        'missing_identifier' => [
            'message' => 'No se pudo determinar el tenant. Envía el header X-Tenant-Identifier o X-Frontend-Url (o usa el host correspondiente).',
            'status' => 400,
        ],
        'tenant_not_found' => [
            'message' => 'Tenant no encontrado o configuración inválida.',
            'status' => 403,
        ],
    ],

];
