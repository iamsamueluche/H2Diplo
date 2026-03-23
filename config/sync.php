<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Peer Application URL
    |--------------------------------------------------------------------------
    |
    | This is the base URL of the peer application that you want to sync
    | profiles with. Both your online and offline apps can use the same
    | configuration file. Make sure to set it in your .env file.
    |
    */

    'peer_url' => env('PEER_APP_URL', 'https://your-peer-app.com'),

    /*
    |--------------------------------------------------------------------------
    | Sync Options
    |--------------------------------------------------------------------------
    |
    | You can define additional options for syncing, such as whether to
    | auto-update records based on timestamp, the field to use as the
    | unique identifier, or a batch size for sending large datasets.
    |
    */

    // Field to uniquely identify profiles
    'unique_field' => 'uuid',

    // Automatically update remote record if local is newer
    'update_if_newer' => true,

    // Timestamp field to compare updates
    'timestamp_field' => 'updated_at',

    // Maximum records to send per batch (useful for large datasets)
    'batch_size' => 500,

];
