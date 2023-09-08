<?php

namespace Module\Deposit\Supports\GraphqlQueries;

class DepositRefundQueries
{
    public static function DepositRefundListing(array $args): string
    {
        $page  = $args['page'] ?? 1;
        $limit = $args['limit'] ?? 10000;

        return "{
          DepositRefundListing(
            limit: $limit
            page: $page
          ){
            data {
              id
              master_profile_id
              request_money
              status
              reason
              date_expect_refund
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
