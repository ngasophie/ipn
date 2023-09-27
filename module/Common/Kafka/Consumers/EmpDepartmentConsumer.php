<?php

namespace Module\Common\Kafka\Consumers;

use App\Kafka\Consumers\KafkaConsumer;
use Illuminate\Support\Facades\Log;
use Module\Common\Services\EmpDepartmentService;

class EmpDepartmentConsumer extends KafkaConsumer
{
    public $groupId     = 'hrm_policy_emp_departments_consumer';
    public $topicNames  = ['ghtk_avro_operations.ghtk.emp_departments'];
    public $avroSubject = 'ghtk_avro_operations.ghtk.emp_departments-value';
    public $avroVersion = 1;

    public function processMessage($payload)
    {
        $empDepartmentService = resolve(EmpDepartmentService::class);
        $empDepartmentService->handleData($payload);

        Log::info('save emp_departments success');
    }
}
