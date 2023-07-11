<?php

namespace Module\Recruitment\Services;

use App\Services\HRM\HrmService;
use Illuminate\Support\Facades\Cache;

class EmpDocumentService
{
    private const CACHE_LIST_DOCUMENT_KEY = 'DOCUMENT_LIST_DOCUMENT';

    public function getListDocument()
    {
        $cacheKey      = self::CACHE_LIST_DOCUMENT_KEY;
        $listDocuments = json_decode(Cache::get($cacheKey, '[]'), true);
        if (empty($listDocuments)) {
            $hrmService = resolve(HrmService::class);
            $result     = $hrmService->getListDocument();
            if ($result && $result['success']) {
                $listDocuments = $result['data'];
                Cache::put($cacheKey, json_encode($listDocuments), now()->addDay());
            }
        }

        return $listDocuments;
    }
}
