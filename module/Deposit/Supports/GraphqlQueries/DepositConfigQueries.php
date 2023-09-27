<?php

namespace Module\Deposit\Supports\GraphqlQueries;

class DepositConfigQueries
{
    public static function DepositConfigListing(array $args): string
    {
        $page   = $args['page'] ?? 1;
        $limit  = $args['limit'] ?? 10000;
        $status = $args['status'] ?? null;

        return "{
          DepositConfigListing(
            limit: $limit
            page: $page
            status: \"$status\"
          ){
            data {
              id
              department_id
              position_ids
              work_type_id
              region
              provinceId
              stationId
              payment_money
              receivable_at_work
              from
              to
              status
              created
              created_by
              modified
              modified_by
            }
            total
            current_page
          }
        }";
    }
}
