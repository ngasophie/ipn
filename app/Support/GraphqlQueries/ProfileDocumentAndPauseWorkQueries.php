<?php

namespace App\Support\GraphqlQueries;

class ProfileDocumentAndPauseWorkQueries
{
    public static function ProfileDocumentAndPauseWork($args = [])
    {
        $page      = !empty($args['page']) ? $args['page'] : 1;
        $limit     = !empty($args['limit']) ? $args['limit'] : 10;
        $masterProfileId     = $args['master_profile_id'];
        $status     = $args['status'];
        $startDate     = date(config('config.date_format'));
        $profileDoc = $args['document_ids'];

        return "
        {
          ProfileDocumentListing(
            limit: $limit
            page: $page
            master_profile_id: $masterProfileId
            status: \"$status\"
            document_ids: \"$profileDoc\"
          ){
            data {
              document_id
            }
            total
            current_page
        },
          PauseWorkHistoryListing(
            limit: $limit
            page: $page
            master_profile_id: $masterProfileId
            start_date: \"$startDate\"
          ){
            data {
              type
            }
            total
            current_page
          }
        }";
    }
}
