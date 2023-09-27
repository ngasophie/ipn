<?php

namespace Module\Common\Kafka\Consumers;

use App\Kafka\Consumers\KafkaConsumer;
use Illuminate\Support\Facades\Log;
use Module\Common\Services\EmpDepartmentService;

class EmpDepartmentConsumer extends KafkaConsumer
{
    public $groupId     = '';
    public $topicNames  = [];
    public $avroSubject = '';
    public $avroVersion = 1;

    public function __construct()
    {
        $this->topicNames  = explode(',', env('EMP_DEPARTMENT_TOPIC', []));
        $this->avroSubject = env('EMP_DEPARTMENT_SCHEMA_AVRO', []);
        $this->groupId     =  env('EMP_DEPARTMENT_CONSUMER_GROUP', '');
        parent::__construct();
    }

    public function processMessage($payload)
    {
        $empDepartmentService = resolve(EmpDepartmentService::class);
        $empDepartmentService->handleData($payload);

        Log::info('save emp_departments success');
    }
}
