<?php
return [

    "configs" => [
        "name" => __('core::app.configs.configs'),
        "sort" => 15,
        "permissions" =>  [
            [
                'key' => 'configs.show',
                'name' => __('core::app.configs.show'),
            ],
            [
                'key' => 'configs.update',
                'name' => __('core::app.configs.update'),
            ]
        ]
    ],


];
