<?php

namespace App\Support\GraphqlQueries;

class DepartmentQueries
{
    public static function queryGetDepartmentListing($args = [])
    {
        $page      = !empty($args['page']) ? $args['page'] : 1;
        $limit     = !empty($args['limit']) ? $args['limit'] : 10;

        return "
        {
          DepartmentListing(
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

    public static function queryGetDepartmentById($args = [])
    {
        $id = !empty($args['id']) ? $args['id'] : 0;

        return "
        {
          Department(
            id: $id
          ){
            id
            name
          }
        }";
    }
}
