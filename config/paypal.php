<?php
/**
 * PayPal Setting & API Credentials
 * Created by Raza Mehdi <srmk@outlook.com>.
 */

return [
    'mode'    => env('PAYPAL_MODE', 'sandbox'), // Can only be 'sandbox' Or 'live'. If empty or invalid, 'live' will be used.
    'sandbox' => [

        'username'    => env('PAYPAL_SANDBOX_API_USERNAME', 'sb-t843zl18057390_api1.business.example.com'),

        'password'    => env('PAYPAL_SANDBOX_API_PASSWORD', 'TT65YWD63PJFB84L'),

        'secret'      => env('PAYPAL_SANDBOX_API_SECRET', 'A33aGh-wBBpURZGfCtYsO6OZzj9JAQbhkNg8LpU903lBkFgL8GS-WpHj'),

        'certificate' => env('PAYPAL_SANDBOX_API_CERTIFICATE', ''),

        'app_id'      => 'APP-80W284485P519543T',
                             

    ],
    
    
    // 'live' => [
    //     'client_id'         => env('PAYPAL_LIVE_CLIENT_ID', ''),
    //     'client_secret'     => env('PAYPAL_LIVE_CLIENT_SECRET', ''),
    //     'app_id'            => 'APP-80W284485P519543T',
    // ],
    'live' => [

        'username'    => env('PAYPAL_LIVE_API_USERNAME', 'info_api1.brevityanderson.com'),

        'password'    => env('PAYPAL_LIVE_API_PASSWORD', 'L235L3ETFW4FXHHU'),

        'secret'      => env('PAYPAL_LIVE_API_SECRET', 'ENOonVObQ9y7C_gMrTgbrcy99LuNnsPICoPXQPbUBNPEaJqllSJZo5d4rCoVxSTWPd_5QAB9ksynrDNU'),

        'certificate' => env('PAYPAL_LIVE_API_CERTIFICATE', ''),

        'app_id'      => 'APP-80W284485P519543T',

    ],

    'payment_action' => env('PAYPAL_PAYMENT_ACTION', 'Sale'), // Can only be 'Sale', 'Authorization' or 'Order'
    'currency'       => env('PAYPAL_CURRENCY', 'USD'),
    'notify_url'     => env('PAYPAL_NOTIFY_URL', 'reg.nigeriaenergysummit.com/kingpay'), // Change this accordingly for your application.
    'locale'         => env('PAYPAL_LOCALE', 'en_US'), // force gateway language  i.e. it_IT, es_ES, en_US ... (for express checkout only)
    'validate_ssl'   => env('PAYPAL_VALIDATE_SSL', false), // Validate SSL when creating api client.
];
