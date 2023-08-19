<?php

namespace App\Support\GraphqlQueries;

class WorkTypeQueries
{
    public static function queryGetWorkTypeListing($args = [])
    {
        $page      = !empty($args['page']) ? $args['page'] : 1;
        $limit     = !empty($args['limit']) ? $args['limit'] : 10;

        return "
        {
          WorkTypeListing(
            limit: $limit
            page: $page
          ){
            data {
              id
              group_type,
              work_type,
              shift,
              work_type_description

            }
            total
            current_page
          }
        }";
    }

    public static function queryGetWorkTypeById($args = [])
    {
        $id = !empty($args['id']) ? $args['id'] : 0;

        return "
        {
          WorkType(
            id: $id
          ){
              id
              group_type,
              work_type,
              shift,
              work_type_description
          }
        }";
    }
}
