<?php

return [
    'adminEmail' => 'admin@example.com',
    'senderEmail' => 'noreply@example.com',
    'senderName' => 'Example.com mailer',
    'jwt' => [
        'key' => 'sua-chave-secreta-jwt-muito-segura-aqui-123456789',
        'algorithm' => 'HS256',
        'expire' => 7 * 24 * 60 * 60, // 7 dias em segundos
    ],
];
