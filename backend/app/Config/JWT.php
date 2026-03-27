<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class JWT extends BaseConfig
{
    // Secret key for signing tokens — override via .env
    public string $secretKey = 'your-super-secret-jwt-key-change-in-production';
    public int    $ttl       = 3600; // 1 hour in seconds
    public string $algorithm = 'HS256';
}
