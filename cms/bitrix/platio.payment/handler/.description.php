<?php

$data = [
    'NAME' => 'Platio',
    'SORT' => 500,
    'CODES' => [
        'PLATIO_API_TOKEN' => [
            'NAME' => 'API токен',
            'SORT' => 100,
            'GROUP' => 'CONNECT_SETTINGS_PLATIO',
            'DESCRIPTION' => 'Bearer токен для API Platio',
        ],
        'PLATIO_SHOP_ID' => [
            'NAME' => 'ID магазина',
            'SORT' => 200,
            'GROUP' => 'CONNECT_SETTINGS_PLATIO',
            'DESCRIPTION' => 'ID магазина в системе Platio',
        ],
        'PLATIO_API_URL' => [
            'NAME' => 'URL API',
            'SORT' => 300,
            'GROUP' => 'CONNECT_SETTINGS_PLATIO',
            'DESCRIPTION' => 'URL API Platio',
            'DEFAULT' => [
                'PROVIDER_VALUE' => 'https://platio.by/api/v3',
                'PROVIDER_KEY' => 'VALUE',
            ],
        ],
        'PLATIO_LANGUAGE' => [
            'NAME' => 'Язык формы оплаты',
            'SORT' => 400,
            'GROUP' => 'CONNECT_SETTINGS_PLATIO',
            'DESCRIPTION' => 'ru или en',
            'DEFAULT' => [
                'PROVIDER_VALUE' => 'ru',
                'PROVIDER_KEY' => 'VALUE',
            ],
        ],
    ],
];
