<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Support\Constants\AppErrorCodes;
use App\Support\GstorageHelper;
use Illuminate\Http\Request;
use OpenApi\Annotations as OA;

class StorageController extends Controller
{
    /**
     * @OA\Get(
     *     security={{"bearer_token":{}}},
     *     path="/erp/storage/get-origin-file",
     *     tags={"Storage"},
     *     summary="Lấy file gốc",
     *
     *     @OA\Parameter(
     *         description="File url",
     *         in="query",
     *         required=true,
     *         name="file_url",
     *
     *         @OA\Schema(type="string"),
     *     ),
     *
     *     @OA\Response(
     *          response=200,
     *          description="Successful",
     *
     *          @OA\JsonContent(ref="#/components/schemas/Response")
     *      )
     *  )
     */
    public function getOriginFile(Request $request)
    {
        $request->validate([
            'file_url' => 'required|string',
        ]);
        try {
            $gsService = new GstorageHelper();
            $result    = $gsService->getPrivateFile($request->file_url);
            if (!empty($result['success'])) {
                return response_success($result);
            }

            return response_error(AppErrorCodes::CODE_1104);
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000);
        }
    }
}
