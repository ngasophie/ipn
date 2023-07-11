<?php

namespace Module\Recruitment\Http\Controllers;

use App\Support\Constants\AppErrorCodes;
use Illuminate\Http\Request;
use Module\Recruitment\Services\JobService;
use OpenApi\Annotations as OA;

class JobController extends Controller
{
    private JobService $jobService;

    public function __construct(JobService $jobService)
    {
        $this->jobService = $jobService;
    }

    /**
     * @OA\Get(
     *     path="/recruitment/job/list",
     *     tags={"Job"},
     *     summary="Lấy danh sách job khi ứng tuyển",
     *
     *     @OA\Response(
     *          response=200,
     *          description="Successful",
     *
     *          @OA\JsonContent(ref="#/components/schemas/Response")
     *      )
     * )
     */
    public function getJobs(Request $request)
    {
        try {
            $listJobs = $this->jobService->getListJob();

            return response_success($listJobs, 'Lấy danh sách công việc thành công!');
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000, $e->getMessage());
        }
    }

    /**
     * @OA\Get(
     *     path="/recruitment/job/configs",
     *     tags={"Job"},
     *     summary="Lấy config của job",
     *
     *     @OA\Parameter(
     *         description="Tìm theo Id của job",
     *         in="query",
     *         name="job_id",
     *
     *         @OA\Schema(type="integer"),
     *     ),
     *
     *     @OA\Response(
     *          response=200,
     *          description="Successful",
     *
     *          @OA\JsonContent(ref="#/components/schemas/Response")
     *      )
     * )
     */
    public function getJobConfig(Request $request)
    {
        $request->validate([
            'job_id' => 'required|numeric',
        ]);
        try {
            $configs = $this->jobService->getJobConfigByGroupWithDetailInfo($request['job_id']);

            return response_success($configs, 'Lấy config thành công');
        } catch (\Exception $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000, $e->getMessage());
        }
    }
}
