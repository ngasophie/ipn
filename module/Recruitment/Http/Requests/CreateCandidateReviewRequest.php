<?php

namespace Module\Recruitment\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Module\Recruitment\Models\CandidateReview;

class CreateCandidateReviewRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'candidate_id'         => 'required|integer',
            'desired_salary'       => 'required|numeric|min:0',
            'family_circumstances' => 'required|string|max:255',
            'overall_rating'       => 'required|string|max:255',
            'review_type'          => 'required|' . Rule::in(CandidateReview::REVIEW_TYPES),
            'work_experience'      => 'required|' . Rule::in(CandidateReview::WORK_EXPERIENCE),
            'work_form'            => 'required|' . Rule::in(CandidateReview::WORK_FORM),
            'origin'               => 'required|' . Rule::in(CandidateReview::ORIGIN),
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

    public function attributes(): array
    {
        return [
            'candidate_id'         => __('attributes.candidate.candidate_id'),
            'desired_salary'       => __('attributes.candidate_review.desired_salary'),
            'family_circumstances' => __('attributes.candidate_review.family_circumstances'),
            'overall_rating'       => __('attributes.candidate_review.overall_rating'),
            'review_type'          => __('attributes.candidate_review.review_type'),
            'work_experience'      => __('attributes.candidate_review.work_experience'),
            'work_form'            => __('attributes.candidate_review.work_form'),
            'origin'               => __('attributes.candidate_review.origin'),
        ];
    }
}
