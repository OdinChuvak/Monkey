<?php

$dotenv = Dotenv\Dotenv::createMutable(__DIR__);
$dotenv->load();

foreach ($_ENV as $envName => $envValue) {
    define($envName, $envValue);
}
