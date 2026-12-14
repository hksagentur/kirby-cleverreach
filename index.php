<?php

use Kirby\Cms\App as Kirby;

Kirby::plugin('hksagentur/cleverreach', [
    'options' => [
        'cache.tokens' => true,

        'api' => [
            'url' => 'https://rest.cleverreach.com',
            'timeout' => 5,
        ],

        'credentials' => [
            'id' => getenv('CLEVERREACH_CLIENT_ID') ?: null,
            'secret' => getenv('CLEVERREACH_CLIENT_SECRET') ?: null,
        ],

        'newsletter' => [
            'group' => null,
            'flow' => null,
            'source' => null,
        ],
    ],
]);
