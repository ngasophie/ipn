<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Rules\DatetimeIntervalRule;
use App\Services\Cache\CacheService;
use Illuminate\Http\Request;

class CacheController extends Controller
{
    /**
     * @var CacheService
     */
    protected $cacheService;

    public function __construct(CacheService $cacheService)
    {
        $this->cacheService = $cacheService;
    }

    /**
     * @OA\Get(
     *   path="/api/cache/flush",
     *   security={{"bearer_token":{}}},
     *   summary="Flush specific cache tags or keys",
     *   operationId="flushCache",
     *   tags={"Cache-Manager"},
     *
     *   @OA\Parameter(
     *     name="tags[]",
     *     in="query",
     *     description="Cache tags",
     *     explode=true,
     *
     *     @OA\Schema(type="array", @OA\Items(type="string")),
     *   ),
     *
     *   @OA\Parameter(
     *     name="keys[]",
     *     in="query",
     *     description="Cache keys",
     *     explode=true,
     *
     *     @OA\Schema(type="array", @OA\Items(type="string")),
     *   ),
     *
     *   @OA\Response(
     *     response=200,
     *     description="Success",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Response")
     *   )
     * )
     */
    public function flushCache(Request $request)
    {
        $request->validate([
            'tags'   => 'required_without:keys|array',
            'tags.*' => 'string',
            'keys'   => 'required_without:tags|array',
            'keys.*' => 'string',
        ]);

        \Auth::user()->canPer('cache.get');

        try {
            $success = $this->cacheService->flushCache($request->only(['tags', 'keys']));
            if ($success) {
                return response_success([], 'Flush cache successfully');
            } else {
                return response_error(message: 'Flush cache failed');
            }
        } catch (\Throwable $e) {
            report($e);

            return response_error();
        }
    }

    /**
     * @OA\Post(
     *   path="/api/cache/set",
     *   security={{"bearer_token":{}}},
     *   summary="Set specific cache key value",
     *   operationId="setCache",
     *   tags={"Cache-Manager"},
     *
     * @OA\RequestBody(
     *         required=true,
     *
     *         @OA\MediaType(
     *             mediaType="application/json",
     *
     *             @OA\Schema(
     *
     *                 @OA\Property(
     *                     property="key",
     *                     description="Cache key",
     *                     type="string",
     *                     default="hello",
     *                 ),
     *                 @OA\Property(
     *                     property="value",
     *                     description="Value",
     *                     default="Hello World",
     *
     *                     @OA\Schema(type="any"),
     *                 ),
     *
     *                 @OA\Property(
     *                     property="ttl",
     *                     description="Time to live of cache, example: 5 minutes, 2 hours, 1 day,...",
     *                     type="string",
     *                     default="2 hours",
     *                 ),
     *                 @OA\Property(
     *                     property="tags",
     *                     description="Cache tags",
     *                     default={"common"},
     *
     *                     @OA\Schema(type="array", @OA\Items(type="string")),
     *                 ),
     *             ),
     *         ),
     *     ),
     *
     *   @OA\Response(
     *     response=200,
     *     description="Success",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Response")
     *   )
     * )
     */
    public function setCache(Request $request)
    {
        $request->validate([
            'key'    => 'required|string',
            'value'  => 'required',
            'ttl'    => ['nullable', new DatetimeIntervalRule()],
            'tags'   => 'nullable|array',
            'tags.*' => 'string',
        ]);

        \Auth::user()->canPer('cache.add');

        try {
            $success = $this->cacheService->setCache(
                $request->string('key'),
                $request->input('value'),
                $request->input('ttl'),
                $request->input('tags')
            );

            if ($success) {
                return response_success([], 'Set cache successfully');
            } else {
                return response_error(message: 'Set cache failed');
            }
        } catch (\Throwable $e) {
            report($e);

            return response_error(message: $e->getMessage());
        }
    }

    /**
     * @OA\Get(
     *   path="/api/cache/get",
     *   security={{"bearer_token":{}}},
     *   summary="Get specific cache keys",
     *   operationId="getCache",
     *   tags={"Cache-Manager"},
     *
     *   @OA\Parameter(
     *     name="tags[]",
     *     in="query",
     *     description="Cache tags",
     *     explode=true,
     *
     *     @OA\Schema(type="array", @OA\Items(type="string")),
     *   ),
     *
     *   @OA\Parameter(
     *     name="keys[]",
     *     in="query",
     *     description="Cache keys",
     *     explode=true,
     *     required=true,
     *
     *     @OA\Schema(type="array", @OA\Items(type="string")),
     *   ),
     *
     *   @OA\Response(
     *     response=200,
     *     description="Success",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Response")
     *   )
     * )
     */
    public function getCache(Request $request)
    {
        $request->validate([
            'keys'   => 'required|array',
            'keys.*' => 'string',
            'tags'   => 'nullable|array',
            'tags.*' => 'string',
        ]);

        \Auth::user()->canPer('cache.flush');

        try {
            $result = $this->cacheService->getCache($request->input('keys'), $request->input('tags'));

            if ($result['success']) {
                return response_success($result['data'], 'Get cache successfully');
            } else {
                return response_error(message: 'Get cache failed');
            }
        } catch (\Throwable $e) {
            report($e);

            return response_error(message: $e->getMessage());
        }
    }
}

