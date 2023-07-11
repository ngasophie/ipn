<?php

namespace Module\Recruitment\Repositories\Tag;

use Illuminate\Support\Facades\Auth;
use Module\Recruitment\Models\Tag;

class TagRepository
{
    protected $tag;

    public function __construct(Tag $tag)
    {
        $this->tag = $tag;
    }

    public function save($data)
    {
        $tag = new $this->tag;
        $tag->fill($data);
        if ($tag->save()) {
            return $tag->fresh();
        }

        return false;
    }

    public function getTagsOfUser($userId, $select = '*')
    {
        return $this->tag->newQuery()->where('type', 'global')->orWhere('created_by', $userId)->select($select)->get();
    }

    public function getTagByName($tagName)
    {
        return $this->tag->where('name', $tagName)->first();
    }

    public function delete($tagId)
    {
        $tag = $this->tag->find($tagId);
        if (isset($tag)) {
            $tag->update([
                'deleted_at' => now(),
                'deleted_by' => Auth::id(),
            ]);

            return $tag;
        }

        return false;
    }

    public function getTagById($tagId)
    {
        return $this->tag->where('id', $tagId)->first();
    }
}
