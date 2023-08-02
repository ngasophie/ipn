<?php

return [
    'host'        => env('GNOTIFY_HOST', 'https://gnotify-service.ghtklab.com'),
    'scope'       => env('GNOTIFY_SCOPE', 'gnotify:notify.write-direct'),
    'template_id' => env('GNOTIFY_TEMPLATE_ID'),
];
