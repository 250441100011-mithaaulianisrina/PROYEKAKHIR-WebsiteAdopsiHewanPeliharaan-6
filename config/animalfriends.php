<?php

return [

    /*
    |--------------------------------------------------------------------------
    | AnimalFriends Contact & Identity Config
    |--------------------------------------------------------------------------
    | Seluruh identitas website, kontak resmi, dan 5 akun media sosial
    | AnimalFriends terpusat di sini untuk digunakan di seluruh halaman.
    */

    'website_label'    => env('AF_WEBSITE_LABEL', 'Website Resmi AnimalFriends'),
    'website_url'      => env('AF_WEBSITE_URL', null),
    'contact_email'    => env('AF_CONTACT_EMAIL', 'animalfriends@gmail.com'),
    'whatsapp'         => env('AF_WHATSAPP', '6282322970113'),
    'whatsapp_label'   => env('AF_WHATSAPP_LABEL', '+62 823-2297-0113'),

    'instagram'        => env('AF_INSTAGRAM', 'https://www.instagram.com/animalfriendsalliance?knvt=MXE3ZGZ4b2Y3azFoZg=='),
    'instagram_handle' => env('AF_INSTAGRAM_HANDLE', '@animalfriendsalliance'),

    'twitter'          => env('AF_TWITTER', 'https://x.com/Animal_Friends'),
    'twitter_handle'   => env('AF_TWITTER_HANDLE', '@Animal_Friends'),

    'facebook'         => env('AF_FACEBOOK', 'https://www.facebook.com/share/1DdC6MBEax/'),
    'facebook_name'    => env('AF_FACEBOOK_NAME', 'AnimalFriends'),

    'tiktok'           => env('AF_TIKTOK', 'https://www.tiktok.com/@animalfriends.id?_r=1&_t=ZS-9Bgkojn9NKi'),
    'tiktok_handle'    => env('AF_TIKTOK_HANDLE', '@animalfriends.id'),

    'youtube'          => env('AF_YOUTUBE', 'https://youtube.com/@animals_friends?feature=shared'),
    'youtube_name'     => env('AF_YOUTUBE_NAME', '@animals_friends'),

    'contact' => [
        'email'            => env('AF_CONTACT_EMAIL', 'animalfriends@gmail.com'),
        'whatsapp_display' => env('AF_WHATSAPP_LABEL', '+62 823-2297-0113'),
        'whatsapp_link'    => 'https://wa.me/' . env('AF_WHATSAPP', '6282322970113'),
    ],

];
