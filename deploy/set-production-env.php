<?php

$path = $argv[1] ?? null;
if ($path === null) {
    fwrite(STDERR, "Environment file path is required.\n");
    exit(1);
}

$contents = file_get_contents($path);
if ($contents === false) {
    fwrite(STDERR, "Unable to read production environment file.\n");
    exit(1);
}

$settings = [
    'APP_NAME' => '"Amigo Shines"',
    'APP_ENV' => 'production',
    'APP_DEBUG' => 'false',
    'APP_URL' => 'https://www.amigoshines.com',
    'APP_TIMEZONE' => 'Asia/Dhaka',
];

foreach ($settings as $key => $value) {
    $pattern = '/^'.preg_quote($key, '/').'=.*/m';
    if (preg_match($pattern, $contents)) {
        $contents = preg_replace($pattern, $key.'='.$value, $contents, 1);
    } else {
        $contents = rtrim($contents, "\r\n")."\n{$key}={$value}\n";
    }
}

if (file_put_contents($path, $contents, LOCK_EX) === false) {
    fwrite(STDERR, "Unable to write production environment file.\n");
    exit(1);
}
