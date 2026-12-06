<?php

declare(strict_types=1);

// Halaman error 500 kalau terjadi gangguan di server.

http_response_code(500);

require_once __DIR__ . '/../views/errors/500.php';
