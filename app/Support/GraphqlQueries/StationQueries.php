<?php

namespace App\Support\GraphqlQueries;

class StationQueries
{
    public static function queryGetStationListing($args = [])
    {
        $page      = !empty($args['page']) ? $args['page'] : 1;
        $limit     = !empty($args['limit']) ? $args['limit'] : 10;

        return "
        {
          StationListing(
            limit: $limit
            page: $page
          ){
            data {
              id
              name,
              province {
                id,
                name
              }
            }
            total
            current_page
          }
        }";
    }

    public static function queryGetStationById($args = [])
    {
        $id = !empty($args['id']) ? $args['id'] : 0;

        return "
        {
          Station(
            id: $id
          ){
              id
              name,
              province {
                id,
                name
              }
          }
        }";
    }
}
