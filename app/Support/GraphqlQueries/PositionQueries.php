<?php

namespace App\Support\GraphqlQueries;

class PositionQueries
{
    public static function queryGetPositionListing($args = [])
    {
        $page      = !empty($args['page']) ? $args['page'] : 1;
        $limit     = !empty($args['limit']) ? $args['limit'] : 10;

        return "
        {
          PositionListing(
            limit: $limit
            page: $page
          ){
            data {
              id
              position_name,
              department_id,
              group_id,
              group_type

            }
            total
            current_page
          }
        }";
    }

    public static function queryGetPositionById($args = [])
    {
        $id = !empty($args['id']) ? $args['id'] : 0;

        return "
        {
          Position(
            id: $id
          ){
              id
              position_name,
              department_id,
              group_id,
              group_type
          }
        }";
    }
}
