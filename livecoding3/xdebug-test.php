<?php

function formatGreeting(string $name): string
{
    $greeting = 'Hello, ' . $name;

    return $greeting;
}

$name = 'Xdebug';
$message = formatGreeting($name);
$details = [
    'message' => $message,
    'php_version' => PHP_VERSION,
    'php_binary' => PHP_BINARY,
];

foreach ($details as $key => $value) {
    echo $key . ': ' . $value . PHP_EOL;
}
