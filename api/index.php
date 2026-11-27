<?php

declare(strict_types=1);

/**
 * Vercel Serverless Entry Point
 * Meneruskan seluruh request HTTP ke Front-Controller PHP di public/index.php.
 */
require dirname(__DIR__) . '/public/index.php';
