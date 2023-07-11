<?php

namespace Module\Recruitment\Services;

use App\Support\Constants\AppErrorCodes;
use Illuminate\Support\Facades\DB;
use Module\Recruitment\Models\Candidate;
use Module\Recruitment\Models\CandidateReview;
use Module\Recruitment\Repositories\CandidateLogRepository;
use Module\Recruitment\Repositories\CandidateRepository;
use Module\Recruitment\Repositories\CandidateReviewRepository;

class CandidateReviewService
{
    protected CandidateReviewRepository $candidateReviewRepository;
    protected CandidateRepository $candidateRepository;

    protected CandidateLogRepository $candidateLogRepository;

    public function __construct(
        CandidateReviewRepository $candidateReviewRepository,
        CandidateRepository $candidateRepository,
        CandidateLogRepository $candidateLogRepository
    ) {
        $this->candidateReviewRepository = $candidateReviewRepository;
        $this->candidateRepository       = $candidateRepository;
        $this->candidateLogRepository    = $candidateLogRepository;
    }

    public function createOrUpdateCandidateReview($data)
    {
        //kiem tra candidate da ton tai hay chua
        $candidate = $this->candidateRepository->getCandidateById($data['candidate_id']);
        if (!isset($candidate)) {
            return [
                'success'    => false,
                'error_code' => AppErrorCodes::CODE_1400,
            ];
        }
        // check review type va status cua candidate
        if (
            !(
                (
                    in_array($data['review_type'], [CandidateReview::TYPE_CONTACT_EXPECT_JOIN, CandidateReview::TYPE_CONTACT_INTERVIEW])
                    && $candidate->status == Candidate::STATUS_CONTACT->value
                )
                || (
                    CandidateReview::TYPE_INTERVIEW_EXPECT_JOIN == $data['review_type'] && $candidate->status == Candidate::INTERVIEW->value
                )
            )
        ) {
            return [
                'success'    => false,
                'error_code' => AppErrorCodes::CODE_1401,
            ];
        }
        DB::beginTransaction();
        $candidateReview         = $this->candidateReviewRepository->getByReviewType($data['candidate_id'], $data['review_type']);
        $isUpdateCandidateReview = false;
        if (isset($candidateReview)) {
            $candidateReviewAttributes = $candidateReview->getAttributes();
            //check thay đổi cua candidate review
            if (!$candidateReview->fill($data)->isDirty()) {
                DB::rollBack();

                return [
                    'success' => true,
                ];
            }
            $candidateReviewId = $candidateReview->id;
            $candidateReview   = $candidateReview->fill($candidateReviewAttributes);
            $candidateReview   = $this->candidateReviewRepository->deleteCandidateReview($candidateReview);
            //check ket qua xoa candidate review
            if (!$candidateReview) {
                DB::rollBack();

                return [
                    'success'    => false,
                    'error_code' => AppErrorCodes::CODE_1402,
                ];
            }
            $isUpdateCandidateReview = true;
        }

        //tao candidate review
        $candidateReviewNew = $this->candidateReviewRepository->createCandidateReview($data);
        if (!isset($candidateReviewNew)) {
            DB::rollBack();

            return [
                'success'    => false,
                'error_code' => AppErrorCodes::CODE_1402,
            ];
        }
        //tao candidate log
        $candidateReviewIdOld = $isUpdateCandidateReview ? $candidateReviewId : null;
        $candidateLog         = $this->candidateLogRepository->addCandidateReviewLog($candidate, $candidateReviewNew, $candidateReviewIdOld);

        if (!isset($candidateLog)) {
            DB::rollBack();

            return [
                'success'    => false,
                'error_code' => AppErrorCodes::CODE_1402,
            ];
        }
        DB::commit();

        return ['success' => true];
    }

    public function getCandidateReview($data)
    {
        $candidateReview = $this->candidateReviewRepository->getByReviewType($data['candidate_id'], $data['review_type']);

        $data = isset($candidateReview) ? $candidateReview->toArray() : [];

        return $data;
    }
}
