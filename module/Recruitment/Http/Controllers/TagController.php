<?php

namespace Module\Recruitment\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Support\Constants\AppErrorCodes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Module\Recruitment\Models\Tag;
use Module\Recruitment\Services\Tag\CandidateTagService;
use Module\Recruitment\Services\Tag\TagService;

class TagController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    protected $tagService;
    protected $candidateTagService;

    public function __construct(TagService $tagService, CandidateTagService $candidateTagService)
    {
        $this->tagService          = $tagService;
        $this->candidateTagService = $candidateTagService;
    }

    public function getTagsOfUser(Request $request)
    {
        Auth::user()->canPer('recruitment.candidate.list-tag');
        try {
            $result = $this->tagService->getTagsOfUser(Auth::id());

            return response_success($result);
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000, $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        Auth::user()->canPer('recruitment.candidate.create-tag');
        $request->validate(
            [
                'name' => 'required|string|max:50',
                'type' => Rule::in(Tag::TYPE),
            ],
            [],
            [
                'name' => __('attributes.tag.tag_name'),
                'type' => __('attributes.tag.tag_type'),
            ]);

        try {
            $result = $this->tagService->saveTagData($request->all());
            if ($result['success']) {
                return response_success($result['data']);
            }

            return response_error($result['error_code']);
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000, $e->getMessage());
        }
    }

    public function delete(Request $request)
    {
        Auth::user()->canPer('recruitment.candidate.delete-tag');
        $request->validate(
            [
                'tag_id' => 'required|integer',
            ],
            [],
            [
                'tag_id' => __('attributes.tag.tag_id'),
            ]
        );

        try {
            $result = $this->tagService->deleteTag($request->get('tag_id'));
            if ($result['success']) {
                return response_success();
            }

            return response_error($result['error_code']);
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000, $e->getMessage());
        }
    }

    public function attachTagToCandidate(Request $request)
    {
        Auth::user()->canPer('recruitment.candidate.attach-tag');
        $request->validate(
            [
                'tag_id'       => 'required|integer',
                'candidate_id' => 'required|integer',
            ],
            [],
            [
                'tag_id'       => __('attributes.tag.tag_id'),
                'candidate_id' => __('attributes.candidate.candidate_id'),
            ]
        );

        try {
            $result = $this->candidateTagService->attachTagToCandidate($request->all());

            if ($result['success']) {
                return response_success();
            }

            return response_error($result['error_code']);
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000, $e->getMessage());
        }
    }

    public function detachTagInCandidate(Request $request)
    {
        Auth::user()->canPer('recruitment.candidate.detach-tag');
        $request->validate(
            [
                'tag_id'       => 'required|integer',
                'candidate_id' => 'required|integer',
            ],
            [],
            [
                'tag_id'       => __('attributes.tag.tag_id'),
                'candidate_id' => __('attributes.candidate.candidate_id'),
            ]
        );

        try {
            $result = $this->candidateTagService->deleteTagCandidate($request->all());
            if ($result['success']) {
                return response_success();
            }

            return response_error($result['error_code']);
        } catch (\Throwable $e) {
            report($e);

            return response_error(AppErrorCodes::CODE_1000, $e->getMessage());
        }
    }
}
