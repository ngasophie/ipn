<?php

namespace Module\Recruitment\Repositories;

use App\Repositories\Base\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Module\Recruitment\Models\UserDocument;

/** @property UserDocument $_model */
class UserDocumentRepository extends BaseRepository
{
    /**
     * @return string
     */
    public function getModelClass()
    {
        return UserDocument::class;
    }

    public function create($data)
    {
        $userDocument = new $this->_model;
        $userDocument->fill($data);
        if ($userDocument->save()) {
            return $userDocument->fresh();
        }

        return false;
    }

    public function findExistDocument($userId, $documentId)
    {
        return $this->_model->select(['*'])
            ->where('user_id', $userId)
            ->where('document_id', $documentId)
            ->groupBy('file_path')
            ->get();
    }

    public function deleteByModal(UserDocument $userDocument, $deletedBy)
    {
        $result = $userDocument->update([
            'deleted_at' => date(config('config.datetime_format')),
            'deleted_by' => $deletedBy,
        ]);

        if ($result) {
            return $userDocument->fresh();
        }

        return null;
    }

    /**
     * @return Collection<UserDocument>
     */
    public function getUserDocuments(array $input)
    {
        $query = $this->_model->newQuery();

        if (!empty($input['columns'])) {
            $query->select($input['columns']);
        }

        if (!empty($input['user_id'])) {
            $query->where('user_id', $input['user_id']);
        }

        if (!empty($input['document_id'])) {
            $query->where('document_id', $input['document_id']);
        }

        if (!empty($input['status'])) {
            $query->where('status', $input['status']);
        }

        if (!empty($input['with_deleted'])) {
            $query->withTrashed();
        }

        return $query->get();
    }
}
