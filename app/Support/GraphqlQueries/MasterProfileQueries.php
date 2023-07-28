<?php

namespace App\Support\GraphqlQueries;

class MasterProfileQueries
{
    public static function queryMasterProfileById(array $args): string
    {
        $id = $args['id'];

        return "{
          MasterProfile(id: $id) {
            id
            staff_code
            status
            image_profile
          }
        }";
    }
}
