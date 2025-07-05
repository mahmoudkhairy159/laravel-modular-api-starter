<?php
return [
    "contactMessages" => [
        "name" => __('contactmessage::app.contactMessages.contactMessages'),
        "sort" => 12,
        "permissions" =>  [
            [
                'key' => 'contactMessages.show',
                'name' => __('contactmessage::app.contactMessages.show'),
            ],
            [
                'key' => 'contactMessages.destroy',
                'name' => __('contactmessage::app.contactMessages.destroy'),
            ],
        ]
    ],




];
