<?php

namespace Module\Recruitment\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Module\Recruitment\Models\CandidateReview;

class GetCandidateReviewRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'candidate_id' => 'required|integer',
            'review_type'  => 'required|' . Rule::in(CandidateReview::REVIEW_TYPES),
        ];
    }

    public function attributes(): array
    {
        return [
            'candidate_id' => __('attributes.candidate.candidate_id'),
            'review_type'  => __('attributes.candidate_review.review_type'),
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }
}
