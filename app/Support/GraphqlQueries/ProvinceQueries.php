<?php

namespace App\Support\GraphqlQueries;

class ProvinceQueries
{
    public static function queryGetProvinceListing($args = [])
    {
        $page      = !empty($args['page']) ? $args['page'] : 1;
        $limit     = !empty($args['limit']) ? $args['limit'] : 10;

        return "
        {
          ProvinceListing(
            limit: $limit
            page: $page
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
