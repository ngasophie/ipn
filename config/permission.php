<?php

return [
    /*
     * When set to true, the required permission names are added to the exception
     * message. This could be considered an information leak in some contexts, so
     * the default setting is false here for optimum safety.
     */

    'display_permission_in_exception' => true,

    /*
     * When set to true, the required role names are added to the exception
     * message. This could be considered an information leak in some contexts, so
     * the default setting is false here for optimum safety.
     */

    'display_role_in_exception' => true,

    'cache' => [
        /*
         * By default all permissions are cached for 2 hours to speed up performance.
         * When permissions or roles are updated the cache is flushed automatically.
         */
        'ttl' => \DateInterval::createFromDateString(env('USER_PERMISSION_CACHE_TTL', '2 hours')),

        /*
         * The cache key used to store user permissions.
         */
        'key' => 'user.permission.cache',
    ],
];
