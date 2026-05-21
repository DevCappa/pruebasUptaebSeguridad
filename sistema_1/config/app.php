<?php

return [
    'name' => 'Portal Académico v1',
    'base_path' => dirname(__DIR__),
    'db_path' => dirname(__DIR__) . '/storage/database.sqlite',
    'session_name' => 'sistema1_lab',
    // Rate limit intencionalmente débil (solo demostración en aula)
    'max_login_attempts' => 5,
    'lockout_seconds' => 2,
];
