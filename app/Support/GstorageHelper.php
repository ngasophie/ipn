<?php

namespace App\Support;

use App\Services\GhtkIdAuth\GhtkIdAuthService;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;

class GstorageHelper
{
    public const PATH_UPLOAD_IMAGE   = '/image/upload';
    public const PATH_UPLOAD_FILE    = '/file/upload';
    public const PATH_GET_FILE       = '/api/v1/file/request';
    public const PATH_GET_FILES_INFO = '/api/v1/files';
    public const SERVICE_RETRY_LIMIT = 2;
    public const SERVICE_TIMEOUT     = 10;

    private $host;

    public const ALLOW_FILE_TYPES = [
        // Word processor and text file formats by file extension
        'pdf', 'doc', 'docx', 'odt', 'txt', 'tex', 'wpd', 'xps', 'rtf',
        // Spreadsheet file formats by file extension
        'xlsx', 'xls', 'ods', 'xlsm',
        // Presentation file formats by file extension
        'ppt', 'pptx', 'pps ', 'odp',
        // Image file formats by file extension
        'jpeg', 'jpg', 'jpe', 'jif', 'jfif', 'gif', 'tiff', 'tif', 'psd', 'eps',
        'ai', 'indd', 'raw', 'png', 'svg', 'webp', 'xbm', 'ico', 'cur', 'bmp', 'avif', 'apng',
        // Audio file formats by file extensions
        'mp3 ', 'aif', 'cda', 'mpa', 'ogg', 'wav', 'wma', 'wpl', 'mid', 'midi',
        // Compressed file extensions
        'zip', '7z', 'z', 'gz', 'arj', 'deb', 'pkg', 'rar', 'rpm',
        // Data and database file extensions
        'csv', 'log', 'tar', 'xml',
        // Video file formats by file extension
        'mp4', 'mpg', 'mpeg', 'avi', 'flv', 'm4v', 'rm', 'swf', 'vob',
        'wmv', 'mov', 'mkv', 'h264', '3gp', '3g2',
    ];

    public function __construct()
    {
        $this->host = config('storage.host');
    }

    public function validateFileType($file)
    {
        $ext = $file->extension();
        if (in_array($ext, self::ALLOW_FILE_TYPES)) {
            return true;
        }

        return false;
    }

    /**
     * Create an UploadedFile object from absolute path.
     *
     * @param string $path
     * @param bool   $test default true
     *
     * @return UploadedFile
     *
     * Based of Alexandre Thebaldi answer here:
     * https://stackoverflow.com/a/32258317/6411540
     */
    public static function pathToUploadedFile($path, $test = true)
    {
        $filesystem = new Filesystem;

        $name         = $filesystem->name($path);
        $extension    = $filesystem->extension($path);
        $originalName = $name . '.' . $extension;
        $mimeType     = $filesystem->mimeType($path);
        $error        = null;

        return new UploadedFile($path, $originalName, $mimeType, $error, $test);
    }

    /**
     * Upload 1 file sang GS.
     *
     * @param UploadedFile $file
     * @param string       $fileName
     * @param int          $expireMs       millisecond Neu truyen vao thì file sẽ private, nếu = null se public
     *
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     *
     * @return array
     */
    public function uploadSingle($file, $fileName = '', $expireMs = 60000, $useBearerToken = true)
    {
        $result = [
            'success' => false,
            'message' => '',
            'data'    => null,
        ];

        if (empty($file)) {
            return $result;
        }

        $apiUrl    = $this->host . self::PATH_UPLOAD_FILE;

        if (!$this->validateFileType($file)) {
            return [
                'error'   => true,
                'message' => 'Định dạng file không được hỗ trợ upload.',
            ];
        }
        if (empty($fileName)) {
            $fileName = $file->getClientOriginalName();
        }

        $params = [];
        if (!empty($expireMs) && $expireMs > 0) {
            $params = [
                'expire_ms' => $expireMs,
            ];
        }

        $response = Http::withToken(GhtkIdAuthService::authenticateErp('gs'))
            ->attach(
                'file',
                $file->get(),
                $fileName
            )->connectTimeout(self::SERVICE_TIMEOUT)
            ->timeout(self::SERVICE_TIMEOUT)
            ->retry(self::SERVICE_RETRY_LIMIT, 1000)
            ->post($apiUrl, $params);

        $statusCode   = $response->status();
        $responseData = $response->json();

        if (200 == $statusCode) {
            $result['success'] = true;
            $result['data']    = $responseData['data'];
        } else {
            $result['message'] = !empty($responseData['message']) ? $responseData['message'] : 'Có lỗi xảy ra. code = ' . $statusCode;
        }

        return $result;
    }

    public function uploadMulti($files, $expireMs = 60000)
    {
        $result = [
            'success' => false,
            'message' => '',
            'data'    => null,
        ];

        if (empty($files)) {
            return $result;
        }

        $apiUrl    = $this->host . self::PATH_UPLOAD_FILE;

        foreach ($files as $file) {
            if (!$this->validateFileType($file)) {
                return [
                    'error'   => true,
                    'message' => 'Định dạng file không được hỗ trợ upload.',
                ];
            }
        }
        $token   = GhtkIdAuthService::authenticateErp('gs');

        $headers = [
            'authorization' => 'Bearer ' . $token,
        ];
        $response = Http::withHeaders($headers)
            ->connectTimeout(self::SERVICE_TIMEOUT)
            ->timeout(self::SERVICE_TIMEOUT)
            ->retry(self::SERVICE_RETRY_LIMIT, 1000);
        foreach ($files as $k => $file) {
            $response = $response->attach('file', $file->get(), $file->getClientOriginalName());
        }
        $params = [];
        if (!empty($expireMs) && $expireMs > 0) {
            $params = [
                'expire_ms' => $expireMs,
            ];
        }
        $response = $response->post($apiUrl, $params);

        $statusCode   = $response->status();
        $responseData = $response->json();

        if (200 == $statusCode) {
            $result['success'] = true;
            $result['data']    = $responseData['data'];
        } else {
            $result['message'] = !empty($responseData['message']) ? $responseData['message'] : 'Có lỗi xảy ra. code = ' . $statusCode;
        }

        return $result;
    }

    /**
     * @param string $path Url của file
     *
     * @throws \Illuminate\Http\Client\RequestException
     *
     * @return array
     */
    public function getPrivateFile($path)
    {
        $apiUrl  = $this->host . self::PATH_GET_FILE;

        $data = [
            'path' => [str_replace($this->host, '', $path)],
        ];

        $response = Http::withToken(GhtkIdAuthService::authenticateErp('gs'))
            ->timeout(self::SERVICE_TIMEOUT)
            ->retry(3, 1000, throw: false)
            ->asJson()
            ->post($apiUrl, $data);

        /*
         * {
         *  "success": true,
         *  "message": "success",
         *  "host": "ghtk-storages-54fb87bf5-w5p74",
         *  "data": [
         *      {
         *          "path": "/d/92233427ebbd406eafcb1ce43ad055de.jpg",
         *          "start": 1670568577749,
         *          "expire_ms": 60000,
         *          "au": "${secret_key}"
         *      }
         *  ]
         * }
         */
        $result = $response->throw()->json();

        return [
            'success' => $result['success'],
            'path'    => $path . '?au=' . (!empty($result['data'][0]['au']) ? $result['data'][0]['au'] : ''),
        ];
    }

    public function getFilesInfo(array $fileIds)
    {
        $api      = $this->host . self::PATH_GET_FILES_INFO . '?id=' . implode(',', $fileIds);

        $response = Http::withToken(GhtkIdAuthService::authenticateErp('gs'))
            ->timeout(self::SERVICE_TIMEOUT)
            ->retry(3, 1000, throw: false)
            ->get($api);

        /*
         * {
         *  "success": true,
         *  "message": "success",
         *  "host": "ghtk-storages-54fb87bf5-w5p74",
         *  "data": [
            0 => array:7 [
              "id" => "41af3130a6514900a49e096662dd55db"
              "name" => "1674029207831374423.pdf"
              "mime" => "application/pdf"
              "mine" => "application/pdf"
              "path" => "/d/41af3130a6514900a49e096662dd55db.pdf"
              "url" => "https://gs.ghtklab.com/d/41af3130a6514900a49e096662dd55db.pdf"
              "size" => 1482293
            ]
           ]
         *
         * }
         */
        $result = $response->throw()->json();

        return [
            'success' => $result['success'],
            'data'    => collect($result['data'])->keyBy('id')->toArray(),
        ];
    }
}
