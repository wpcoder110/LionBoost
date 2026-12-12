<?php
return [
    'testShouldReturnEmptyWhenOptionIsEmpty' => [
        'config' => [
            'options' => []
        ],
        'expected' => [],
    ],
    'testShouldReturnEmptyWhenOptionNotEnabled' => [
        'config' => [
            'options' => [
                'remove_unused_css' => [
                    'service' => 'rucss_debug_subscriber',
                    'class'   => 'LionBoost\Engine\Debug\RUCSS\Subscriber',
                    'enabled' => false,
                ],
            ],
        ],
        'expected' => [],
    ],
];
