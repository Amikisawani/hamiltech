<?php

return [
    'upload' => [
        'max_kilobytes' => 5120,
        'allowed_mimes' => [
            'image/jpeg',
            'image/png',
            'image/webp',
            'image/gif',
        ],
        'allowed_extensions' => ['jpg', 'jpeg', 'png', 'webp', 'gif'],
    ],

    'roles' => [
        'owner' => 'Propriétaire',
        'admin' => 'Administrateur',
        'editor' => 'Éditeur',
        'content_manager' => 'Gestionnaire de contenu',
    ],

    'admin_roles' => ['owner', 'admin', 'editor', 'content_manager'],
    'settings_roles' => ['owner', 'admin'],

    'login' => [
        'max_attempts' => 5,
        'decay_seconds' => 900,
    ],
];
