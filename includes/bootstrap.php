<?php

declare(strict_types=1);

$autoloadFile = dirname(__DIR__) . '/vendor/autoload.php';
if (is_file($autoloadFile)) {
    require_once $autoloadFile;
}

$appConfig  = require_once __DIR__ . '/../config/app.php';
$pdo        = require_once __DIR__ . '/../config/database.php';
$mailConfig = require_once __DIR__ . '/../config/mail.php';

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/../src/UserRepository.php';
require_once __DIR__ . '/../src/OtpRepository.php';
require_once __DIR__ . '/../src/MailerService.php';
