<?php

namespace Module\Recruitment\Services\Tag;

use App\Support\Constants\AppErrorCodes;
use Illuminate\Support\Facades\Auth;
use Module\Recruitment\Repositories\Tag\CandidateTagRepository;
use Module\Recruitment\Repositories\Tag\TagRepository;

class TagService
{
    protected $tagRepository;
    protected $candidateTagRepository;

    public function __construct(TagRepository $tagRepository, CandidateTagRepository $candidateTagRepository)
    {
        $this->tagRepository          = $tagRepository;
        $this->candidateTagRepository = $candidateTagRepository;
    }

    public function saveTagData($data)
    {
        $existTag = $this->tagRepository->getTagByName($data['name']);
        if (isset($existTag)) {
            return [
                'success'    => false,
                'error_code' => AppErrorCodes::CODE_1301,
            ];
        }
        $data['created_by'] = Auth::id();
        $tag                = $this->tagRepository->save($data);
        if ($tag) {
            return [
                'success' => true,
                'data'    => $tag->toArray(),
            ];
        } else {
            return [
                'success'    => false,
                'error_code' => AppErrorCodes::CODE_1305,
            ];
        }
    }

    public function getTagsOfUser($userId)
    {
        $tags = $this->tagRepository->getTagsOfUser($userId, ['id', 'name', 'type']);
        $data = [
            'tag_global'   => $tags->where('type', 'global'),
            'tag_personal' => $tags->where('type', 'personal'),
        ];

        return $data;
    }

    public function deleteTag($tagId)
    {
        //kiem tra tag da dc gan cho candidate chua
        $candidateTag = $this->candidateTagRepository->getCandidateTagByTag($tagId);
        //neu ton tai thi khong duoc xoa tag
        if (isset($candidateTag)) {
            $result['error_code'] =  AppErrorCodes::CODE_1304;

            return [
                'success'    => false,
                'error_code' => AppErrorCodes::CODE_1304,
            ];
        }
        //neu khong ton tai thi xoa tag
        else {
            $resultTag = $this->tagRepository->delete($tagId);
            if (isset($resultTag)) {
                return [
                    'success' => true,
                ];
            }

            return [
                'success'    => false,
                'error_code' => AppErrorCodes::CODE_1303,
            ];
        }
    }
}
