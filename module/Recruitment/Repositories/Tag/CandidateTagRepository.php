<?php

namespace Module\Recruitment\Repositories\Tag;

use Illuminate\Support\Facades\Auth;
use Module\Recruitment\Models\CandidateTag;

class CandidateTagRepository
{
    protected $CandidateTag;

    public function __construct(CandidateTag $candidateTag)
    {
        $this->candidateTag = $candidateTag;
    }

    public function create($data)
    {
        $this->candidateTag->fill($data);
        if ($this->candidateTag->save()) {
            return true;
        }

        return false;
    }

    public function getTagsOfCandidate($tagId, $candidateId)
    {
        return $this->candidateTag->where([
            'tag_id'       => $tagId,
            'candidate_id' => $candidateId,
        ])->first();
    }

    public function delete($data)
    {
        $candidateTag = $this->candidateTag->where([
            'tag_id'       => $data['tag_id'],
            'candidate_id' => $data['candidate_id'],
        ])->first();
        if (isset($candidateTag)) {
            $candidateTag->update([
                'deleted_at' => date('Y-m-d H:i:s'),
                'deleted_by' => Auth::id(),
            ]);

            return true;
        }

        return false;
    }

    public function deleteByTag($tagId)
    {
        $this->candidateTag->where([
            'tag_id' => $tagId,
        ])->update([
            'deleted_at' => date('Y-m-d H:i:s'),
            'deleted_by' => Auth::id(),
        ]);
    }

    public function getCandidateTagByTag($tagId)
    {
        return $this->candidateTag->where('tag_id', $tagId)->first();
    }
}
