<?php

namespace Module\Deposit\Supports\GraphqlQueries;

class DepositHistoryQueries
{
    public static function DepositHistoryListing(array $args): string
    {
        $page  = $args['page'] ?? 1;
        $limit = $args['limit'] ?? 10000;

        return "{
          DepositHistoryListing(
            limit: $limit
            page: $page
          ){
            data {
              id
              sgw_deposit_id
              deposited_money
              date_time
              payment_method
              file
              type
              cashier_id
              bill_id
              status
              created_by
              modified_by
              created
              modified
            }
            total
            current_page
            last_page
          }
        }";
    }
}
