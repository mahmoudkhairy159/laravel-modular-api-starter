<?php

use Modules\Core\App\Models\CoreConfig;

return [
    'title_en' => [
        'key' => 'title_en',
        'type' => CoreConfig::TYPE_STRING,
        'value' => '',
        'validation' => ['nullable', 'string'],
        'section' => CoreConfig::SECTION_TYPE_GENERAL,
        'display_name' => 'Title (English)'
    ],
    'title_ar' => [
        'key' => 'title_ar',
        'type' => CoreConfig::TYPE_STRING,
        'value' => '',
        'validation' => ['nullable', 'string'],
        'section' => CoreConfig::SECTION_TYPE_GENERAL,
        'display_name' => 'Title (Arabic)'
    ],
    'slogan_en' => [
        'key' => 'slogan_en',
        'type' => CoreConfig::TYPE_STRING,
        'value' => '',
        'validation' => ['nullable', 'string'],
        'section' => CoreConfig::SECTION_TYPE_GENERAL,
        'display_name' => 'Slogan (English)'
    ],
    'slogan_ar' => [
        'key' => 'slogan_ar',
        'type' => CoreConfig::TYPE_STRING,
        'value' => '',
        'validation' => ['nullable', 'string'],
        'section' => CoreConfig::SECTION_TYPE_GENERAL,
        'display_name' => 'Slogan (Arabic)'
    ],
    'summary_en' => [
        'key' => 'summary_en',
        'type' => CoreConfig::TYPE_STRING,
        'value' => '',
        'validation' => ['nullable', 'string'],
        'section' => CoreConfig::SECTION_TYPE_GENERAL,
        'display_name' => 'Summary (English)'
    ],
    'summary_ar' => [
        'key' => 'summary_ar',
        'type' => CoreConfig::TYPE_STRING,
        'value' => '',
        'validation' => ['nullable', 'string'],
        'section' => CoreConfig::SECTION_TYPE_GENERAL,
        'display_name' => 'Summary (Arabic)'
    ],
    'maintenance_mode' => [
        'key' => 'maintenance_mode',
        'type' => CoreConfig::TYPE_BOOLEAN,
        'value' => '0',
        'validation' => ['nullable', 'in:1,0'],
        'section' => CoreConfig::SECTION_TYPE_GENERAL,
        'display_name' => 'Maintenance Mode'
    ],
    'mobile_app_guest_mode' => [
        'key' => 'mobile_app_guest_mode',
        'type' => CoreConfig::TYPE_BOOLEAN,
        'value' => '0',
        'validation' => ['nullable', 'in:1,0'],
        'section' => CoreConfig::SECTION_TYPE_GENERAL,
        'display_name' => 'Mobile App Guest Mode'
    ],
    'logo' => [
        'key' => 'logo',
        'type' => CoreConfig::TYPE_FILE,
        'value' => '',
        'validation' => ['nullable', 'image'],
        'section' => CoreConfig::SECTION_TYPE_GENERAL,
        'display_name' => 'Logo'
    ],
    'logo_light' => [
        'key' => 'logo_light',
        'type' => CoreConfig::TYPE_FILE,
        'value' => '',
        'validation' => ['nullable', 'image'],
        'section' => CoreConfig::SECTION_TYPE_GENERAL,
        'display_name' => 'Light Logo'
    ],
    'map_iframe' => [
        'key' => 'map_iframe',
        'type' => CoreConfig::TYPE_STRING,
        'value' => '',
        'validation' => ['nullable', 'string'],
        'section' => CoreConfig::SECTION_TYPE_CONTACTS,
        'display_name' => 'Map Iframe'
    ],
    'map_latitude' => [
        'key' => 'map_latitude',
        'type' => CoreConfig::TYPE_STRING,
        'value' => '',
        'validation' => ['nullable', 'string'],
        'section' => CoreConfig::SECTION_TYPE_CONTACTS,
        'display_name' => 'Map Latitude'
    ],
    'map_longitude' => [
        'key' => 'map_longitude',
        'type' => CoreConfig::TYPE_STRING,
        'value' => '',
        'validation' => ['nullable', 'string'],
        'section' => CoreConfig::SECTION_TYPE_CONTACTS,
        'display_name' => 'Map Longitude'
    ],
    'contact_email' => [
        'key' => 'contact_email',
        'type' => CoreConfig::TYPE_STRING,
        'value' => '',
        'validation' => ['nullable', 'email'],
        'section' => CoreConfig::SECTION_TYPE_CONTACTS,
        'display_name' => 'Contact Email'
    ],
    'contact_phone_number' => [
        'key' => 'contact_phone_number',
        'type' => CoreConfig::TYPE_STRING,
        'value' => '',
        'validation' => ['nullable', 'string'],
        'section' => CoreConfig::SECTION_TYPE_CONTACTS,
        'display_name' => 'Contact Phone Number'
    ],
    'contact_whatsapp_phone_number' => [
        'key' => 'contact_whatsapp_phone_number',
        'type' => CoreConfig::TYPE_STRING,
        'value' => '',
        'validation' => ['nullable', 'string'],
        'section' => CoreConfig::SECTION_TYPE_CONTACTS,
        'display_name' => 'Contact WhatsApp Phone Number'
    ],
    'facebook_link' => [
        'key' => 'facebook_link',
        'type' => CoreConfig::TYPE_STRING,
        'value' => '',
        'validation' => ['nullable', 'string'],
        'section' => CoreConfig::SECTION_TYPE_CONTACTS,
        'display_name' => 'Facebook Link'
    ],
    'instagram_link' => [
        'key' => 'instagram_link',
        'type' => CoreConfig::TYPE_STRING,
        'value' => '',
        'validation' => ['nullable', 'string'],
        'section' => CoreConfig::SECTION_TYPE_CONTACTS,
        'display_name' => 'Instagram Link'
    ],
    'twitter_link' => [
        'key' => 'twitter_link',
        'type' => CoreConfig::TYPE_STRING,
        'value' => '',
        'validation' => ['nullable', 'string'],
        'section' => CoreConfig::SECTION_TYPE_CONTACTS,
        'display_name' => 'Twitter Link'
    ],
    'linkedin_link' => [
        'key' => 'linkedin_link',
        'type' => CoreConfig::TYPE_STRING,
        'value' => '',
        'validation' => ['nullable', 'string'],
        'section' => CoreConfig::SECTION_TYPE_CONTACTS,
        'display_name' => 'LinkedIn Link'
    ],
    'tiktok_link' => [
        'key' => 'tiktok_link',
        'type' => CoreConfig::TYPE_STRING,
        'value' => '',
        'validation' => ['nullable', 'string'],
        'section' => CoreConfig::SECTION_TYPE_CONTACTS,
        'display_name' => 'TikTok Link'
    ],
    'google_maps_api_key' => [
        'key' => 'google_maps_api_key',
        'type' => CoreConfig::TYPE_STRING,
        'value' => '',
        'validation' => ['nullable', 'string'],
        'section' => CoreConfig::SECTION_TYPE_CREDENTIALS,
        'display_name' => 'Google Maps API Key'
    ],
    'google_recaptcha_api_key' => [
        'key' => 'google_recaptcha_api_key',
        'type' => CoreConfig::TYPE_STRING,
        'value' => '',
        'validation' => ['nullable', 'string'],
        'section' => CoreConfig::SECTION_TYPE_CREDENTIALS,
        'display_name' => 'Google Recaptcha API Key'
    ],
    'google_analytics_clint_id' => [
        'key' => 'google_analytics_clint_id',
        'type' => CoreConfig::TYPE_STRING,
        'value' => '',
        'validation' => ['nullable', 'string'],
        'section' => CoreConfig::SECTION_TYPE_CREDENTIALS,
        'display_name' => 'Google Analytics Client ID'
    ],
    'android_version' => [
        'key' => 'android_version',
        'type' => CoreConfig::TYPE_STRING,
        'value' => '',
        'validation' => ['nullable', 'string'],
        'section' => CoreConfig::SECTION_TYPE_MOBILE,
        'display_name' => 'Android Version'
    ],
    'ios_version' => [
        'key' => 'ios_version',
        'type' => CoreConfig::TYPE_STRING,
        'value' => '',
        'validation' => ['nullable', 'string'],
        'section' => CoreConfig::SECTION_TYPE_MOBILE,
        'display_name' => 'iOS Version'
    ],
    'mobile_app_force_update' => [
        'key' => 'mobile_app_force_update',
        'type' => CoreConfig::TYPE_BOOLEAN,
        'value' => '',
        'validation' => ['nullable'],
        'section' => CoreConfig::SECTION_TYPE_MOBILE,
        'display_name' => 'Mobile App Force Update'
    ],
    'mobile_app_google_store_link' => [
        'key' => 'mobile_app_google_store_link',
        'type' => CoreConfig::TYPE_STRING,
        'value' => '',
        'validation' => ['nullable', 'url'],
        'section' => CoreConfig::SECTION_TYPE_MOBILE,
        'display_name' => 'Mobile App Google Store Link'
    ],
    'mobile_app_apple_store_link' => [
        'key' => 'mobile_app_apple_store_link',
        'type' => CoreConfig::TYPE_STRING,
        'value' => '',
        'validation' => ['nullable', 'url'],
        'section' => CoreConfig::SECTION_TYPE_MOBILE,
        'display_name' => 'Mobile App Apple Store Link'
    ],

    //

    'privacy_policy_en' => [
        'key' => 'privacy_policy_en',
        'type' => CoreConfig::TYPE_STRING,
        'value' => '',
        'validation' => ['nullable', 'string'],
        'section' => CoreConfig::SECTION_TYPE_TERMS,
        'display_name' => 'Privacy Policy (English)'
    ],
    'privacy_policy_ar' => [
        'key' => 'privacy_policy_ar',
        'type' => CoreConfig::TYPE_STRING,
        'value' => '',
        'validation' => ['nullable', 'string'],
        'section' => CoreConfig::SECTION_TYPE_TERMS,
        'display_name' => 'Privacy Policy (Arabic)'
    ],

    'terms_of_services_en' => [
        'key' => 'terms_of_services_en',
        'type' => CoreConfig::TYPE_STRING,
        'value' => '',
        'validation' => ['nullable', 'string'],
        'section' => CoreConfig::SECTION_TYPE_TERMS,
        'display_name' => 'Terms of Services (English)'
    ],
    'terms_of_services_ar' => [
        'key' => 'terms_of_services_ar',
        'type' => CoreConfig::TYPE_STRING,
        'value' => '',
        'validation' => ['nullable', 'string'],
        'section' => CoreConfig::SECTION_TYPE_TERMS,
        'display_name' => 'Terms of Services (Arabic)'
    ],
];
