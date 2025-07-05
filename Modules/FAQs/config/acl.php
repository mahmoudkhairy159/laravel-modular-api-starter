<?php
return [
    "faqTopics" => [
        "name" => __('faqs::app.faqTopics.faqTopics'),
        "sort" => 13,
        "permissions" =>  [
            [
                'key' => 'faqTopics.show',
                'name' => __('faqs::app.faqTopics.show'),
            ],
            [
                'key' => 'faqTopics.create',
                'name' => __('faqs::app.faqTopics.create'),
            ],
            [
                'key' => 'faqTopics.update',
                'name' => __('faqs::app.faqTopics.update'),
            ],
            [
                'key' => 'faqTopics.destroy',
                'name' => __('faqs::app.faqTopics.destroy'),
            ],
        ]
    ],
    "faqs" => [
        "name" => __('faqs::app.faqs.faqs'),
        "sort" => 14,
        "permissions" =>  [
            [
                'key' => 'faqs.show',
                'name' => __('faqs::app.faqs.show'),
            ],
            [
                'key' => 'faqs.create',
                'name' => __('faqs::app.faqs.create'),
            ],
            [
                'key' => 'faqs.update',
                'name' => __('faqs::app.faqs.update'),
            ],
            [
                'key' => 'faqs.destroy',
                'name' => __('faqs::app.faqs.destroy'),
            ],
        ]
    ]


];
