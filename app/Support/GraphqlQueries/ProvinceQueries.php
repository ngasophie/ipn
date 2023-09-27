<?php

namespace App\Support\GraphqlQueries;

class ProvinceQueries
{
    public static function queryGetProvinceListing($args = [])
    {
        $page       = !empty($args['page']) ? $args['page'] : 1;
        $limit      = !empty($args['limit']) ? $args['limit'] : 10;
        $region     = !empty($args['region']) ? $args['region'] : null;

        return "
        {
          ProvinceListing(
            limit: $limit
            page: $page
            region: \"$region\"
          ){
            data {
              id
              name
            }
            total
            current_page
          }
        }";
    }

    public static function queryGetProvinceById($args = [])
    {
        $id = !empty($args['id']) ? $args['id'] : 0;

        return "
        {
          Province(
            id: $id
          ){
              id
              name
          }
        }";
    }
}
