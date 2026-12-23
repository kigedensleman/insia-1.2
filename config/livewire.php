<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Temporary File Uploads
    |--------------------------------------------------------------------------
    |
    | Excel files are uploaded to this directory before the import is run.
    | Keep the directory on the local disk so it is available to PHP and
    | Livewire during the same request.
    |
    */
    'temporary_file_upload' => [
        'disk' => 'local',
        'directory' => 'livewire-tmp',
        'rules' => 'file|max:40960',
        'middleware' => 'throttle:60,1',
        'preview_mimes' => [
            'png', 'gif', 'jpg', 'jpeg', 'mp4', 'mov', 'avi', 'wmv', 'mp3', 'wav',
        ],
        'max_upload_time' => 5,
        'cleanup' => true,
    ],

];
