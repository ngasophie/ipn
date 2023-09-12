<?php

namespace Module\Deposit\Supports\GraphqlQueries;

class ProfileDocumentAndPauseWorkQueries
{
    public static function ProfileDocumentAndPauseWork($args = [])
    {
        $page      = !empty($args['page']) ? $args['page'] : 1;
        $limit     = !empty($args['limit']) ? $args['limit'] : 10;
        $masterProfileId     = $args['master_profile_id'];
        $status     = $args['status'];
        $startDate     = date(config('config.date_format'));

        return "
        {
          ProfileDocumentListing(
            limit: $limit
            page: $page
            master_profile_id: $masterProfileId,
            status: $status
          ){
            data {
              document_id
            }
            total
            current_page
          }
        },
        {
          PauseWorkHistoryListing(
            limit: $limit
            page: $page
            master_profile_id: $masterProfileId
            start_date: $startDate
          ){
            data {
              type
            }
            total
            current_page
          }
        },
        {
          Deposit(
            master_profile_id: $masterProfileId
            state: new
          ){
            id
            status
            refund_money
            total_deposited_money
          }
        },";
    }
}
