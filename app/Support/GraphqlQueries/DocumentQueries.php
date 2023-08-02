<?php

namespace App\Support\GraphqlQueries;

class DocumentQueries
{
    public static function queryGetStationListing($args = [])
    {
        $page      = !empty($args['page']) ? $args['page'] : 1;
        $limit     = !empty($args['limit']) ? $args['limit'] : 10;
        $ids       = !empty($args['ids']) ? $args['ids'] : '';

        return "
        {
          DocumentListing(
            ids: \"$ids\"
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
}
