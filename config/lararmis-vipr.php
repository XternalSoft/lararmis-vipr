<?php

return [
    /**
     * Base URL for the Armis VIPR API.
     */
    'base_url' => env('ARMIS_VIPR_BASE_URL', 'https://silkapi.us1.app.silk.security'),

    /**
     * API Credentials.
     * These will be used to automatically retrieve a valid JWT token
     * if no token is pre-obtained and set below.
     */
    'client_id' => env('ARMIS_VIPR_CLIENT_ID'),
    'client_secret' => env('ARMIS_VIPR_CLIENT_SECRET'),

    /**
     * Optional pre-obtained JWT token. If provided, the client credentials will not be used.
     */
    'token' => env('ARMIS_VIPR_TOKEN'),
];
