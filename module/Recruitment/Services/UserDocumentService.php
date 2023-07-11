<?php

namespace Module\Recruitment\Services;

use App\Support\Constants\AppErrorCodes;
use App\Support\GstorageHelper;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Module\Recruitment\Models\UserDocument;
use Module\Recruitment\Repositories\UserDocumentRepository;

class UserDocumentService
{
    public const STORAGE_PATH = '/public/documents/';

    protected $userDocumentRepository;

    public function __construct(
        UserDocumentRepository $userDocumentRepository
    ) {
        $this->userDocumentRepository = $userDocumentRepository;
    }

    public function uploadFiles($files, $isPrivate = false): array
    {
        $result = [
            'success' => false,
            'data'    => [],
        ];
        $uploadService = resolve(GstorageHelper::class);

        $convertFile        = [];
        $uploadedLocalFiles = [];
        foreach ($files as $file) {
            $fileName = time() . rand() . '.' . $file->getClientOriginalExtension();
            $file->move(storage_path('app') .self::STORAGE_PATH, $fileName);
            $fullPath             = storage_path('app') . self::STORAGE_PATH . $fileName;
            $uploadedLocalFiles[] = $fullPath;
            $convertFile[]        = GstorageHelper::pathToUploadedFile($fullPath);
        }

        $expireMs = !$isPrivate ? null : config('storage.expire_ms');
        $response = $uploadService->uploadMulti($convertFile, $expireMs);
        // Xóa file
        foreach ($uploadedLocalFiles as $filePath) {
            unlink($filePath);
        }
        if (!$response['success'] || empty($response['data'])) {
            $result['errorCode'] = AppErrorCodes::CODE_3000;

            return $result;
        }

        $result['success'] = true;
        $result['data']    = $response['data'];

        return $result;
    }

    public function uploadUserDocuments($files, $documentId, $requestId)
    {
        $authUserId    = Auth::id();

        $resultUpload = $this->uploadFiles($files, true);
        if (!$resultUpload['success'] || empty($resultUpload['data'])) {
            return [
                'success'    => false,
                'error_code' => AppErrorCodes::CODE_3000,
            ];
        }

        foreach ($resultUpload['data'] as $file) {
            if (!empty($file['path'])) {
                $createdUserDocument = $this->userDocumentRepository->create([
                    'status'      => UserDocument::STATUS_NEW,
                    'user_id'     => $authUserId,
                    'document_id' => $documentId,
                    'file_path'   => $file['path'],
                    'request_id'  => $requestId,
                    'created_by'  => $authUserId,
                ]);
            }
        }

        return ['success' => true];
    }

    public function updateUserDocument($newFiles, $documentId, $requestId, $userId, $updatedBy)
    {
        $result = [
            'success' => false,
        ];
        $existUserDocuments  = $this->userDocumentRepository->findExistDocument($userId, $documentId);

        // Lọc ra file path của file cũ và file mới
        $filePathsUpload = [];
        $filesUpload     = [];
        foreach ($newFiles as $newFile) {
            if (is_string($newFile)) {
                $filePathsUpload[] = $newFile;
            } else {
                $filesUpload[] = $newFile;
            }
        }

        // Xóa file không được gửi lên
        $deleteUserDocuments = $existUserDocuments->whereNotIn('file_path', $filePathsUpload);
        foreach ($deleteUserDocuments as $deleteUserDocument) {
            $deletedUserDocument = $this->userDocumentRepository->deleteByModal($deleteUserDocument, $updatedBy);
            if (!$deletedUserDocument) {
                return $result;
            }
        }

        // Tạo file path mới
        $newFilePaths = array_diff($filePathsUpload, $existUserDocuments->whereIn('file_path', $filePathsUpload)->pluck('file_path')->toArray());
        if (!empty($newFilePaths)) {
            foreach ($newFilePaths as $newFilePath) {
                $createdUserDocument = $this->userDocumentRepository->create([
                    'status'      => UserDocument::STATUS_NEW,
                    'user_id'     => $userId,
                    'document_id' => $documentId,
                    'file_path'   => $newFilePath,
                    'request_id'  => $requestId,
                    'created_by'  => $updatedBy,
                ]);
                if (!$createdUserDocument) {
                    return $result;
                }
            }
        }

        // Upload file mới
        if (!empty($filesUpload)) {
            $result = $this->uploadUserDocuments($filesUpload, $documentId, $requestId);
            if (!$result['success']) {
                return $result;
            }
        }

        return [
            'success' => true,
        ];
    }

    public function updateUserDocumentFilePath($newFilePaths, $documentId, $requestId)
    {
        $userId              = Auth::id();
        $existUserDocuments  = $this->userDocumentRepository->findExistDocument($userId, $documentId);

        // Xóa file không được gửi lên
        $deleteUserDocuments = $existUserDocuments->whereNotIn('file_path', $newFilePaths);
        foreach ($deleteUserDocuments as $deleteUserDocument) {
            $deletedUserDocument = $this->userDocumentRepository->deleteByModal($deleteUserDocument);
        }

        // Tạo bản ghi file mới
        $createFilePaths = array_diff($newFilePaths, $deleteUserDocuments->pluck('file_path')->toArray());
        foreach ($createFilePaths as $filePath) {
            $createdUserDocument = $this->userDocumentRepository->create([
                'status'      => UserDocument::STATUS_NEW,
                'user_id'     => $userId,
                'document_id' => $documentId,
                'file_path'   => $filePath,
                'request_id'  => $requestId,
                'created_by'  => $userId,
            ]);
        }

        return [
            'success' => true,
        ];
    }

    /**
     * @param $userId int
     * @param $documents Collection<UserDocument>
     */
    public function formatDocumentDataSyncToERP($userId, $documents = null): array
    {
        $result = [];

        if (empty($documents)) {
            $documents = $this->userDocumentRepository->getUserDocuments(['user_id' => $userId]);
        }

        if ($documents->isNotEmpty()) {
            $result['profile_document'] = $documents->where('document_id', '!==', UserDocument::DOCUMENT_CIC_CREDIT_INFO)
                ->groupBy('document_id')
                ->map(function (Collection $items, $documentId) {
                    return [
                        'document_id' => $documentId,
                        'files'       => $items
                            ->pluck('file_path')
                            ->map(fn ($item) => config('storage.host') . $item)
                            ->toArray(),
                        'num_of_pages' => $items->count(),
                    ];
                })
                ->toArray();

            $cicDocuments = $documents->where('document_id', UserDocument::DOCUMENT_CIC_CREDIT_INFO);

            if ($cicDocuments->isNotEmpty()) {
                $cicImageOrPdf = [];
                $cicVideos     = [];

                foreach ($cicDocuments as $item) {
                    $extension = pathinfo($item->file_path, PATHINFO_EXTENSION);
                    $name      = pathinfo($item->file_path, PATHINFO_FILENAME);

                    $file = [
                        'name' => $name,
                        'path' => $item->file_path,
                    ];

                    if (in_array($extension, UserDocument::VIDEO_EXTENSION)) {
                        $cicVideos[] = $file;
                    } else {
                        $cicImageOrPdf[] = $file;
                    }
                }

                $result['cic_document'] = [
                    'files'  => $cicImageOrPdf,
                    'videos' => $cicVideos,
                ];
            }
        }

        return $result;
    }
}
