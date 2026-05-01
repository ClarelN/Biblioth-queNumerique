<?php

return [
    'driver'  => env('SCOUT_DRIVER', 'tntsearch'),
    'prefix'  => '',
    'queue'   => env('SCOUT_QUEUE', false),
    'after_commit' => false,
    'chunk'   => [
        'searchable'   => 500,
        'unsearchable' => 500,
    ],
    'soft_delete' => false,
    'identify'    => false,

    'tntsearch' => [
        'storage'           => storage_path(),
        'fuzziness'         => env('TNTSEARCH_FUZZINESS', true),
        'fuzzy'             => [
            'prefix_length'    => 2,
            'max_expansions'   => 50,
            'minimum_should_match' => '3<90%',
        ],
        'asYouType'         => false,
        'searchBoolean'     => false,
        'maxDocs'           => 500,
    ],
];
