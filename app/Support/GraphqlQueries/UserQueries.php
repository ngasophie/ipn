<?php

namespace App\Support\GraphqlQueries;

class UserQueries
{
    public static function getUserListing(array $args): string
    {
        $ids   = implode(',', $args['ids']);
        $page  = $args['page'] ?? 1;
        $limit = $args['limit'] ?? 10;

        return "{
          UserListing(
            ids: \"$ids\",
            page: $page,
            limit: $limit
          ) {
            data {
              id
              username
              fullname
              group_id
              status_id
              virtual_user
              station_id
              master_profile_id
              main_profile_id
              iam_id
              profile {
                id
                duty_id
                position_job
              }
              station {
                id
                name
                address
                province_id
              }
              position {
                id
                position_name
                status
              }
              masterProfile {
                id
                staff_code
                status
                image_profile
              }
            }
            total
            from
            to
            per_page
            current_page
            last_page
          }
        }";
    }

    public static function queryGetUserById(array $args): string
    {
        $id = $args['id'];

        return "{
          User(id: $id) {
            id
            username
            fullname
            group_id
            status_id
            virtual_user
            station_id
            master_profile_id
            main_profile_id
            iam_id
            profile {
              id
              duty_id
              position_job
            }
            station {
              id
              name
              address
              province_id
            }
            position {
              id
              position_name
              status
            }
            masterProfile {
              id
              staff_code
              status
              image_profile
            }
          }
        }";
    }

    public static function queryGetUserByUsername(array $args): string
    {
        $username = $args['username'];

        return "{
          User(username: \"$username\") {
            id
            username
            fullname
            group_id
            status_id
            virtual_user
            station_id
            master_profile_id
            main_profile_id
            iam_id
            profile {
              id
              duty_id
              position_job
            }
            station {
              id
              name
              address
              province_id
            }
            position {
              id
              position_name
              status
            }
            masterProfile {
              id
              staff_code
              status
              image_profile
            }
          }
        }";
    }
}
