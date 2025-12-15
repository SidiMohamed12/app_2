<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Banques supportées
    |--------------------------------------------------------------------------
    |
    | Liste des banques disponibles pour les paiements
    |
    */

    'banks' => [
        'bankily' => [
            'name' => 'Bankily',
            'code' => 'bankily',
            'active' => true,
        ],
        'sedad' => [
            'name' => 'Sedad',
            'code' => 'sedad',
            'active' => true,
        ],
        'masrivi' => [
            'name' => 'Masrivi',
            'code' => 'masrivi',
            'active' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Configuration des webhooks
    |--------------------------------------------------------------------------
    |
    | Paramètres pour l'envoi des notifications aux écoles
    |
    */

    'webhook' => [
        'timeout' => 30, // Timeout en secondes
        'max_retries' => 3, // Nombre maximum de tentatives
        'retry_delay' => 5, // Délai entre les tentatives (en secondes)
    ],

    /*
    |--------------------------------------------------------------------------
    | Préfixes de référence
    |--------------------------------------------------------------------------
    |
    | Préfixes utilisés pour générer les codes de référence
    |
    */

    'references' => [
        'invoice' => 'INV',
        'transaction' => 'TRX',
    ],

];
