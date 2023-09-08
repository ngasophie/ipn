<?php

namespace Module\Deposit\Supports\GraphqlQueries;

class DepositQueries
{
    public static function DepositListing(array $args): string
    {
        $page  = $args['page'] ?? 1;
        $limit = $args['limit'] ?? 10000;

        return "{
          DepositListing(
            limit: $limit
            page: $page
          ){
            data {
              id
              master_profile_id
              user_id
              payment_money
              total_deposited_money
              receivables_at_work
              refund_money
              status
              state
              note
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
