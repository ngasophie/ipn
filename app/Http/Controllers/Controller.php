<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use OpenApi\Annotations as OA;

/**
 * @OA\Info(
 *      version="1.0.0",
 *      title="ERP HRM-POLICY API Documentation",
 *      description="L5 Swagger OpenApi description",
 *      x={
 *          "logo": {
 *              "url": "https://admin.giaohangtietkiem.vn/img/logo_57.png"
 *          }
 *      },
 *
 *      @OA\Contact(
 *          email="phuongnm110@ghtk.co"
 *      ),
 *
 *      @OA\License(
 *          name="Apache 2.0",
 *          url="https://www.apache.org/licenses/LICENSE-2.0.html"
 *      )
 * )
 *
 * @OA\Server(
 *      url=L5_SWAGGER_CONST_HOST,
 *      description="HRM-POLICY API Server"
 * )
 *
 * @OA\Schema(
 *     schema="Response",
 *
 *     @OA\Property(
 *         property="success",
 *         type="boolean",
 *     ),
 *     @OA\Property(
 *         property="message",
 *         type="string"
 *     ),
 *     @OA\Property(
 *         property="data",
 *         type="object"
 *     ),
 *     @OA\Property(
 *         property="errors",
 *         type="object"
 *     )
 * )
 */
class Controller extends BaseController
{
    use AuthorizesRequests;
    use DispatchesJobs;
    use ValidatesRequests;
}
