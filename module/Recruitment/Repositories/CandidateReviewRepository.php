<?php

namespace Module\Recruitment\Repositories;

use App\Support\Traits\BasicFetchQueriesTrait;
use Illuminate\Support\Facades\Auth;
use Module\Recruitment\Models\CandidateReview;

class CandidateReviewRepository
{
    use BasicFetchQueriesTrait;

    protected $model;

    public function __construct(CandidateReview $candidateReview)
    {
        $this->model = $candidateReview;
    }

    public function getByReviewType($candidateId, $reviewType)
    {
        return $this->model->where([
            'candidate_id' => $candidateId,
            'review_type'  => $reviewType,
        ])->first();
    }

    public function createCandidateReview($data)
    {
        $candidateReview    = new $this->model;
        $data['created_by'] = Auth::id();
        $candidateReview->fill($data);
        if ($candidateReview->save()) {
            return $candidateReview;
        }

        return false;
    }

    public function deleteCandidateReview($candidateReview)
    {
        $candidateReview->deleted_at = now();
        $candidateReview->deleted_by = Auth::id();

        return $candidateReview->save();
    }
}
