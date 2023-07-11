<?php

namespace Module\Recruitment\Services\Tag;

use App\Support\Constants\AppErrorCodes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Module\Recruitment\Models\CandidateLog;
use Module\Recruitment\Repositories\CandidateLogRepository;
use Module\Recruitment\Repositories\CandidateRepository;
use Module\Recruitment\Repositories\Tag\CandidateTagRepository;
use Module\Recruitment\Repositories\Tag\TagRepository;

class CandidateTagService
{
    protected $candidateTagRepository;
    protected $tagRepository;
    protected $candidateRepository;
    protected $candidateLogRepository;

    public function __construct(CandidateTagRepository $candidateTagRepository, TagRepository $tagRepository, CandidateRepository $candidateRepository, CandidateLogRepository $candidateLogRepository)
    {
        $this->candidateTagRepository = $candidateTagRepository;
        $this->tagRepository          = $tagRepository;
        $this->candidateRepository    = $candidateRepository;
        $this->candidateLogRepository = $candidateLogRepository;
    }

    public function attachTagToCandidate($data)
    {
        //kiem tra tag co ton tai khong
        $tag = $this->tagRepository->getTagById($data['tag_id']);

        if (!isset($tag)) {
            return [
                'success'    => false,
                'error_code' => AppErrorCodes::CODE_1302,
            ];
        }

        //kiem tra candidate co ton tai khong
        $candidate = $this->candidateRepository->getCandidateById($data['candidate_id']);

        if (!isset($candidate)) {
            return [
                'success'    => false,
                'error_code' => AppErrorCodes::CODE_1400,
            ];
        }

        $tagCandidate = $this->candidateTagRepository->getTagsOfCandidate($data['tag_id'], $data['candidate_id']);
        //neu tag da duoc gan cho candidate thi huy
        if (isset($tagCandidate)) {
            return [
                'success'    => false,
                'error_code' => AppErrorCodes::CODE_1304,
            ];
        }

        DB::beginTransaction();
        $data['created_by'] = Auth::id();
        $result             = $this->candidateTagRepository->create($data);
        if (!$result) {
            DB::rollBack();

            return [
                'success'    => false,
                'error_code' => AppErrorCodes::CODE_1305,
            ];
        }
        //tao candidate log
        $desc = __('recruitment::candidate_logs.desc.' . CandidateLog::ACTION_ATTACH_TAG, [
            'tag_name' => $tag->name,
        ]);
        $candidateLog = $this->candidateLogRepository->saveCandidateLog($candidate, CandidateLog::ACTION_ATTACH_TAG, $desc, $tag->id);
        if (!isset($candidateLog)) {
            DB::rollBack();

            return [
                'success'    => false,
                'error_code' => AppErrorCodes::CODE_1403,
            ];
        }
        DB::commit();

        return [
            'success' => true,
        ];
    }

    public function deleteTagCandidate($dataPost)
    {
        $data = [
            'tag_id'       => $dataPost['tag_id'],
            'candidate_id' => $dataPost['candidate_id'],
        ];
        DB::beginTransaction();
        $result = $this->candidateTagRepository->delete($data);
        if (!$result) {
            DB::rollBack();

            return [
                'success'    => false,
                'error_code' => AppErrorCodes::CODE_1306,
            ];
        }
        //tao candidate log
        $tag       = $this->tagRepository->getTagById($data['tag_id']);
        $candidate = $this->candidateRepository->getCandidateById($data['candidate_id']);
        $desc      = __('recruitment::candidate_logs.desc.' . CandidateLog::ACTION_DETACH_TAG, [
            'tag_name' => $tag->name,
        ]);
        $candidateLog = $this->candidateLogRepository->saveCandidateLog($candidate, CandidateLog::ACTION_DETACH_TAG, $desc, $tag->id);
        if (!isset($candidateLog)) {
            DB::rollBack();

            return [
                'success'    => false,
                'error_code' => AppErrorCodes::CODE_1403,
            ];
        }
        DB::commit();

        return [
            'success' => true,
        ];
    }
}
