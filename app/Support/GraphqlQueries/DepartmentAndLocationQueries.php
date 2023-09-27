<?php

namespace App\Support\GraphqlQueries;

class DepartmentAndLocationQueries
{
    public static function queryDepartmentAndLocationQueries($args = [])
    {
        $page         = !empty($args['page']) ? $args['page'] : 1;
        $limit        = !empty($args['limit']) ? $args['limit'] : 1000;
        $departmentId = $args['department_id'];
        $positionIds  = $args['position_ids'];
        $workTypeIds  = $args['work_type_ids'];
        $region       = $args['region'] ?? '';
        $provinceIds  = $args['province_ids'] ?? '';
        $stationIds   = $args['station_ids'] ?? '';

        return "
        {
          Department(id: $departmentId){
            id
          },
          PositionListing(
            limit: $limit
            page: $page
            ids: \"$positionIds\"
            department_id: $departmentId
          ){
            data {
              id
              group_type
            }
          },
          WorkTypeListing(
            limit: $limit
            page: $page
            ids: \"$workTypeIds\"
          ){
            data {
              id
              group_type
            }
          },
          ProvinceListing(
            limit: $limit
            page: $page
            region: \"$region\"
            ids: \"$provinceIds\"
          ){
            data {
              id
            }
          },
          StationListing(
            limit: $limit
            page: $page
            ids: \"$stationIds\"
            province_ids: \"$provinceIds\"
          ){
            data {
              id
              name
              province {
                id
              }
            }
          },
        }";
    }

    public static function queryDepartmentAndLocationInfoQueries($args = [])
    {
        $page          = !empty($args['page']) ? $args['page'] : 1;
        $limit         = !empty($args['limit']) ? $args['limit'] : 1000;
        $departmentIds = $args['department_ids'];
        $positionIds   = $args['position_ids'];
        $workTypeIds   = $args['work_type_ids'];
        $region        = $args['region'] ?? '';
        $provinceIds   = $args['province_ids'] ?? '';
        $stationIds    = $args['station_ids'] ?? '';

        return "
        {
          DepartmentListing(
            ids: \"$departmentIds\"
            limit: $limit
            page: $page
          ){
            data {
              id
              name
            }
          },
          PositionListing(
            limit: $limit
            page: $page
            ids: \"$positionIds\"
          ){
            data {
              id
              position_name
              group_type
            }
          },
          WorkTypeListing(
            limit: $limit
            page: $page
            ids: \"$workTypeIds\"
          ){
            data {
              id
              work_type
              work_type_description
              group_type
            }
          },
          ProvinceListing(
            limit: $limit
            page: $page
            ids: \"$provinceIds\"
          ){
            data {
              id
              name
            }
          },
          StationListing(
            limit: $limit
            page: $page
            ids: \"$stationIds\"
          ){
            data {
              id
              name
            }
          },
        }";
    }
}
