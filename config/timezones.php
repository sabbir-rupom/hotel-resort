<?php

$identifiers = \DateTimeZone::listIdentifiers();

return [
    'default' => env('APP_TIMEZONE', 'UTC'),
    'all' => array_combine($identifiers, $identifiers),
];
