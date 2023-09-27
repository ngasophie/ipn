<?php

/**
 * Created by PhpStorm.
 * User: phuongnm
 * Date: 3/29/2019
 * Time: 9:59 AM.
 */

use App\Support\AppErrorMessages;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

if (!function_exists('platform_path')) {
    function platform_path($name = '', $path = ''): ?string
    {
        $platformDir = base_path('platform');

        if (empty($name)) {
            return file_exists($platformDir) ? $platformDir : null;
        }

        $nameVariants = [
            $name,
            mb_strtolower($name),
            mb_convert_case($name, MB_CASE_TITLE, 'UTF-8'),
            mb_strtoupper($name),
        ];

        foreach ($nameVariants as $variant) {
            $tempPlatformDir = $platformDir . DIRECTORY_SEPARATOR . $variant;
            if (file_exists($tempPlatformDir)) {
                $platformDir = $tempPlatformDir;
                break;
            }
        }

        if (!isset($tempPlatformDir)) {
            return null;
        }

        return $platformDir . (!empty($path) ? DIRECTORY_SEPARATOR . $path : $path);
    }
}

if (!function_exists('isDev')) {
    /**
     * Get environment.
     */
    function isDev(): bool
    {
        $environment = config('config.environment');
        if ('production' == env('APP_ENV') || (!empty($_SERVER['SERVER_NAME']) && in_array($_SERVER['SERVER_NAME'], $environment))) {
            return false;
        }

        return true;
    }
}

if (!function_exists('baseUrl')) {
    /**
     * Lấy domain hiện tại.
     */
    function baseUrl(string $path = ''): string
    {
        $base_url = (isset($_SERVER['HTTP_HOST'])) ? 'https://' . $_SERVER['HTTP_HOST'] : env('APP_URL');
        if ($path) {
            $base_url .= $path;
        }

        return $base_url;
    }
}

if (!function_exists('getIp')) {
    function getIp()
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? Request::ip();
        if (!empty($_SERVER['X-ORIGIN-CLIENT-IP'])) {
            $ip = $_SERVER['X-ORIGIN-CLIENT-IP'];
        } elseif (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        }

        return $ip;
    }
}

if (!function_exists('removeSlashes')) {
    /**
     * @return string
     */
    function removeSlashes($string)
    {
        $string = implode('', explode('\\', $string));

        return stripslashes(trim($string));
    }
}

if (!function_exists('crypto_rand_secure')) {
    function crypto_rand_secure($min, $max)
    {
        $range = $max - $min;
        if ($range < 0) {
            return $min;
        } // not so random...
        $log    = log($range, 2);
        $bytes  = (int) ($log / 8) + 1; // length in bytes
        $bits   = (int) $log + 1; // length in bits
        $filter = (1 << $bits) - 1; // set all lower bits to 1
        do {
            $rnd = hexdec(bin2hex(openssl_random_pseudo_bytes($bytes)));
            $rnd = $rnd & $filter; // discard irrelevant bits
        } while ($rnd >= $range);

        return $min + $rnd;
    }
}

if (!function_exists('_getRandomString')) {
    /**
     * Generate 1 chuỗi duy nhất có độ dài $length.
     *
     * @return string
     */
    function _getRandomString(int $length, bool $upperCase = true, bool $lowerCase = true, bool $number = true)
    {
        $token        = '';
        $codeAlphabet = '';
        if ($upperCase) {
            $codeAlphabet .= 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        }
        if ($lowerCase) {
            $codeAlphabet .= 'abcdefghijklmnopqrstuvwxyz';
        }
        if ($number) {
            $codeAlphabet .= '0123456789';
        }
        for ($i = 0; $i < $length; ++$i) {
            $token .= $codeAlphabet[crypto_rand_secure(0, strlen($codeAlphabet))];
        }

        return $token;
    }
}

if (!function_exists('getProtocol')) {
    function getProtocol(): string
    {
        return ((!empty($_SERVER['HTTPS']) && 'off' !== $_SERVER['HTTPS'])
            || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && 'https' == $_SERVER['HTTP_X_FORWARDED_PROTO'])
            || 443 == $_SERVER['SERVER_PORT']
            || (!empty($_SERVER['HTTP_X_FORWARDED_PORT']) && 443 == $_SERVER['HTTP_X_FORWARDED_PORT'])) ? 'https://' : 'http://';
    }
}

/*
 * remove Accent
 * @return string
 */
if (!function_exists('removeAccent')) {
    function removeAccent($mystring)
    {
        $marTViet = [
            // Chữ thường
            'à', 'á', 'ạ', 'ả', 'ã', 'â', 'ầ', 'ấ', 'ậ', 'ẩ', 'ẫ', 'ă', 'ằ', 'ắ', 'ặ', 'ẳ', 'ẵ',
            'è', 'é', 'ẹ', 'ẻ', 'ẽ', 'ê', 'ề', 'ế', 'ệ', 'ể', 'ễ',
            'ì', 'í', 'ị', 'ỉ', 'ĩ',
            'ò', 'ó', 'ọ', 'ỏ', 'õ', 'ô', 'ồ', 'ố', 'ộ', 'ổ', 'ỗ', 'ơ', 'ờ', 'ớ', 'ợ', 'ở', 'ỡ',
            'ù', 'ú', 'ụ', 'ủ', 'ũ', 'ư', 'ừ', 'ứ', 'ự', 'ử', 'ữ',
            'ỳ', 'ý', 'ỵ', 'ỷ', 'ỹ',
            'đ', 'Đ', "'",
            // Chữ hoa
            'À', 'Á', 'Ạ', 'Ả', 'Ã', 'Â', 'Ầ', 'Ấ', 'Ậ', 'Ẩ', 'Ẫ', 'Ă', 'Ằ', 'Ắ', 'Ặ', 'Ẳ', 'Ẵ',
            'È', 'É', 'Ẹ', 'Ẻ', 'Ẽ', 'Ê', 'Ề', 'Ế', 'Ệ', 'Ể', 'Ễ',
            'Ì', 'Í', 'Ị', 'Ỉ', 'Ĩ',
            'Ò', 'Ó', 'Ọ', 'Ỏ', 'Õ', 'Ô', 'Ồ', 'Ố', 'Ộ', 'Ổ', 'Ỗ', 'Ơ', 'Ờ', 'Ớ', 'Ợ', 'Ở', 'Ỡ',
            'Ù', 'Ú', 'Ụ', 'Ủ', 'Ũ', 'Ư', 'Ừ', 'Ứ', 'Ự', 'Ử', 'Ữ',
            'Ỳ', 'Ý', 'Ỵ', 'Ỷ', 'Ỹ',
            'Đ', 'Đ', "'",
        ];
        $marKoDau = [
            // / Chữ thường
            'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a',
            'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e',
            'i', 'i', 'i', 'i', 'i',
            'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o',
            'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u',
            'y', 'y', 'y', 'y', 'y',
            'd', 'D', '',
            // Chữ hoa
            'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A', 'A',
            'E', 'E', 'E', 'E', 'E', 'E', 'E', 'E', 'E', 'E', 'E',
            'I', 'I', 'I', 'I', 'I',
            'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O', 'O',
            'U', 'U', 'U', 'U', 'U', 'U', 'U', 'U', 'U', 'U', 'U',
            'Y', 'Y', 'Y', 'Y', 'Y',
            'D', 'D', '',
        ];

        return str_replace($marTViet, $marKoDau, $mystring);
    }
}

if (!function_exists('removeHTML')) {
    function removeHTML($string)
    {
        $string = preg_replace('/<script.*?\>.*?<\/script>/si', ' ', $string);
        $string = preg_replace('/<style.*?\>.*?<\/style>/si', ' ', $string);
        $string = preg_replace('/<.*?\>/si', ' ', $string);
        $string = str_replace('&nbsp;', ' ', $string);
        $string = mb_convert_encoding($string, 'UTF-8', 'UTF-8');
        $string = str_replace([chr(9), chr(10), chr(13)], ' ', $string);
        for ($i = 0; $i <= 5; ++$i) {
            $string = str_replace('  ', ' ', $string);
        }

        return $string;
    }
}

if (!function_exists('showQueryExecute')) {
    function showQueryExecute()
    {
        $queries    = DB::getQueryLog();
        $last_query = end($queries);
        $query      = '';
        if (!empty($last_query)) {
            foreach ($last_query['bindings'] as $i => $binding) {
                if ($binding instanceof \DateTime) {
                    $last_query['bindings'][$i] = $binding->format('\'Y-m-d H:i:s\'');
                } elseif (is_string($binding)) {
                    $last_query['bindings'][$i] = "'$binding'";
                }
            }

            // Insert bindings into query
            $query = str_replace(['%', '?'], ['%%', '%s'], $last_query['query']);

            $query = vsprintf($query, $last_query['bindings']);
        }

        return $query;
    }
}

if (!function_exists('getLastQuery')) {
    /**
     * @param bool   $secondLast truyền true nếu func repo query thêm ví dụ save/update có gọi thêm fresh()
     * @param string $connection
     *
     * @return string
     */
    function getLastQuery($secondLast = false, $connection = 'mysql')
    {
        $arrQueries = DB::connection($connection)->getQueryLog();
        if ($secondLast) {
            array_pop($arrQueries);
        }
        $queryLog   = last($arrQueries);

        return !empty($queryLog) ? $queryLog['query'] . ' --- time: ' . $queryLog['time'] . ' ms --- bindings:' . json_encode($queryLog['bindings']) : '';
    }
}

if (!function_exists('response_success')) {
    /**
     * @return \Illuminate\Http\JsonResponse
     */
    function response_success(array $data = [], string $message = null, array $extraData = [])
    {
        $responseData = [
            'success' => true,
            'message' => !empty($message) ? $message : 'Thành công',
            'data'    => $data ?? new stdClass(),
        ];

        $responseData = array_merge($responseData, $extraData);

        return response()->json($responseData);
    }
}

if (!function_exists('response_error')) {
    /**
     * @param null|mixed $message
     *
     * @return \Illuminate\Http\JsonResponse
     */
    function response_error(int $errorCode = 1000, string $message = null, array $errors = [], array $extraData = [], int $httpStatusCode = 200)
    {
        if ($message instanceof \Throwable && !isDev()) {
            $message = null;
        }

        $body = [
            'success'  => false,
            'code'     => $errorCode,
            'errors'   => empty($errors) ? $extraData['errors'] ?? [] : $errors,
            'message'  => !empty($message) ? $message : AppErrorMessages::getErrorMessage($errorCode, $extraData),
        ];

        $body = array_merge($body, \Arr::except($extraData, ['errors']));

        return response()->json($body, $httpStatusCode);
    }
}

if (!function_exists('extractErrorTraceId')) {
    /**
     * Get trace id from error response.
     *
     * @return numeric|string
     */
    function extractErrorTraceId(array $data)
    {
        $traceId        = data_get($data, 'trace_id');

        $traceIdPattern = '/Trace\s*ID\s*(.+)$/i';
        $message        = data_get($data, 'message');
        if (empty($traceId) && !empty($message) && preg_match($traceIdPattern, $message, $matches)) {
            $traceId = str_replace([':', ' ', '(', ')'], '', $matches[1]);
        }

        return $traceId;
    }
}

if (!function_exists('hiddenPhoneNumberUser')) {
    function hiddenPhoneNumberUser($phoneNumber, $positionShow = 'LAST', $numberShow = 3)
    {
        $length = strlen($phoneNumber);
        if ($numberShow >= $length - 1) {
            return $phoneNumber;
        }
        switch ($positionShow) {
            case 'LAST':
                $lastNumber        = substr($phoneNumber, -$numberShow);
                $lengthHidden      = $length - $numberShow;
                $phoneNumberHidden = str_repeat('*', $lengthHidden);

                return $phoneNumberHidden . $lastNumber;
            case 'START':
                $startNumber       = substr($phoneNumber, 0, $numberShow - 1);
                $lengthHidden      = $length - $numberShow;

                return str_pad($startNumber, $lengthHidden + strlen($startNumber), '*');
            default:
                $startNumber = substr($phoneNumber, 0, $numberShow);
                $lastNumber  = substr($phoneNumber, -$numberShow);
                if (($numberShow * 2) >= 10) {
                    return $phoneNumber;
                }
                $lengthHidden      = $length - ($numberShow * 2);
                $phoneNumberHidden = str_pad($startNumber, $lengthHidden + strlen($startNumber), '*');

                return $phoneNumberHidden . $lastNumber;
        }
    }
}
if (!function_exists('pushValueTokey')) {
    function pushValueTokey($data, $key)
    {
        $result = [];
        foreach ($data as $item) {
            $result[$data[$key]] = $item;
        }

        return $result;
    }
}
if (!function_exists('getEachIpInRange')) {
    /**
     * Lấy cả dải ip.
     *
     * @param string $cidr
     *
     * @return array
     */
    function getEachIpInRange($cidr)
    {
        $ips   = [];
        $range = getIpRange($cidr);
        for ($ip = $range['firstIP']; $ip <= $range['lastIP']; ++$ip) {
            $ips[] = long2ip($ip);
        }

        return $ips;
    }
}
if (!function_exists('getIpRange')) {
    /**
     * Lấy IP đầu và cuối của dải IP.
     *
     * @param string $cidr
     *
     * @return array
     */
    function getIpRange($cidr)
    {
        list($ip, $mask) = explode('/', $cidr);

        $maskBinStr        = str_repeat('1', $mask) . str_repeat('0', 32 - $mask);      // net mask binary string
        $inverseMaskBinStr = str_repeat('0', $mask) . str_repeat('1', 32 - $mask); // inverse mask

        $ipLong            = ip2long($ip);
        $ipMaskLong        = bindec($maskBinStr);
        $inverseIpMaskLong = bindec($inverseMaskBinStr);
        $netWork           = $ipLong & $ipMaskLong;

        $start = $netWork + 1; // ignore network ID(eg: 192.168.1.0)

        $end = ($netWork | $inverseIpMaskLong) - 1; // ignore brocast IP(eg: 192.168.1.255)

        return ['firstIP' => $start, 'lastIP' => $end];
    }
}

if (!function_exists('decode_jwt')) {
    /**
     * Decode JWT.
     *
     * @return array
     */
    function decode_jwt($token)
    {
        if (empty($token)) {
            return [];
        }
        $tokenParts = explode('.', $token);
        if (empty($tokenParts[1])) {
            return [];
        }
        $tokenPayload = base64_decode($tokenParts[1]);

        return json_decode($tokenPayload, true);
    }
}

/*
 * Kiểm tra mảng có bị trùng theo key
 *
 */
if (!function_exists('array_is_distinct_by_keys')) {
    function array_is_distinct_by_keys($array, $keys)
    {
        $arrCheck = [];
        foreach ($array as $element) {
            $temp = '';
            foreach ($keys as $key) {
                if (isset($element[$key])) {
                    $temp = $temp . '_' . $element[$key];
                }
            }
            $arrCheck[] = $temp;
        }

        return count($array) == count(array_unique($arrCheck));
    }
}

if (!function_exists('array_key_exists_wildcard')) {
    function array_key_exists_wildcard($needed, array $array, $returnKeys = false): array|bool|null
    {
        $keys   = array_keys($array);
        $needed = str_replace('.', '\.', $needed);
        $re     = "/{$needed}.*/m";
        $result = preg_grep($re, $keys);
        if ($returnKeys) {
            return !empty($result) ? array_values($result) : null;
        } else {
            return !empty($result);
        }
    }
}

if (!function_exists('in_array_wildcard')) {
    function in_array_wildcard($needed, array $array, $returnValues = false): array|bool|null
    {
        $values = array_values($array);
        $needed = str_replace('.', '\.', $needed);
        $re     = "/{$needed}.*/m";
        $result = preg_grep($re, $values);
        if ($returnValues) {
            return !empty($result) ? $result : null;
        } else {
            return !empty($result);
        }
    }
}

/*
 * Hàm trả về mảng kết quả dùng cho service -> controller
 */
if (!function_exists('res')) {
    function res($message, $success = false, $data = null): array
    {
        return [
            'success' => $success,
            'message' => $message,
            'data'    => $data,
        ];
    }
}

/*
 *  Hàm kiểm tra 2 mảng có giống nhau không
 */
if (!function_exists('array_equal')) {
    function array_equal($a, $b)
    {
        return
            is_array($a)
            && is_array($b)
            && count($a) == count($b)
            && array_diff($a, $b) === array_diff($b, $a)
        ;
    }
}

/*
 *  Hàm lấy path from link
 */
if (!function_exists('get_path_from_link')) {
    function get_path_from_link(string $link)
    {
        $array  = explode('/', $link);
        $length = count($array);
        if ($length < 2) {
            return $link;
        }

        return '/' . implode('/', [$array[$length - 2], $array[$length - 1]]);
    }
}

/*
 *  Hàm chuyển từ số sang chữ cái in hoa
 */
if (!function_exists('num_to_alphabet')) {
    function num_to_alphabet($num)
    {
        $alpha = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X ', 'Y', 'Z'];

        return $alpha[$num] ?? '';
    }
}

if (!function_exists('get_full_url')) {
    /**
     * Lấy full link url bao gồm domain storage.
     *
     * @param string $link
     */
    function get_full_url($link): string
    {
        if (!empty($link) && is_string($link) && !str_starts_with($link, config('storage.host'))
        ) {
            return config('storage.host') . $link;
        }

        return $link;
    }
}

if (!function_exists('set_path_url')) {
    /**
     * Remove domain ở url, chỉ lưu path.
     *
     * @param string $link
     */
    function set_path_url($link): string
    {
        if (!empty($link) && is_string($link)) {
            return preg_replace('%' . config('storage.host') . '%', '', $link, 1);
        }

        return $link;
    }
}

if (!function_exists('get_id_file')) {
    /**
     * Lấy id của file từ link.
     *
     * @param string $link
     */
    function get_id_file($link)
    {
        $partOfFile = explode('/', $link);
        $partOfFile = explode('.', $partOfFile[count($partOfFile) - 1]);

        return $partOfFile[count($partOfFile) - 2] ?? null;
    }
}

if (!function_exists('format_time')) {
    /**
     * @param int    $t số giây
     * @param string $f kí tự
     *
     * @return string
     */
    function format_time($t, $f = ':') // t = seconds, f = separator
    {
        return sprintf('%02d%s%02d%s%02d', floor($t / 3600), $f, ($t / 60) % 60, $f, $t % 60);
    }
}

if (!function_exists('validate_date')) {
    /**
     * Check xem date format có hợp lệ ko.
     *
     * @return bool
     */
    function validate_date($date, $format = 'Y-m-d H:i:s')
    {
        $d = DateTime::createFromFormat($format, $date);

        return $d && $d->format($format) == $date;
    }
}

if (!function_exists('convertToNewFormatPhoneNumber')) {
    /**
     * Chuyển đổi sdt sang format mới.
     */
    function convertToNewFormatPhoneNumber(mixed $input_tel = null): bool|string|null
    {
        if (empty($input_tel)) {
            return null;
        }
        $convert_header = [
            // mobiFone
            '120' => '70',
            '121' => '79',
            '122' => '77',
            '126' => '76',
            '128' => '78',
            // Vinaphone
            '123' => '83',
            '124' => '84',
            '125' => '85',
            '127' => '81',
            '129' => '82',
            // Viettel
            '162' => '32',
            '163' => '33',
            '164' => '34',
            '165' => '35',
            '166' => '36',
            '167' => '37',
            '168' => '38',
            '169' => '39',
            // Vietnamobile
            '186' => '56',
            '188' => '58',
            // Gmobile
            '199' => '59',
        ];
        $input_tel = preg_replace("/\D/", '', $input_tel);
        $input_tel = preg_replace('/^(84|0*)/', '', $input_tel);
        if (7 == strlen($input_tel)) {
            return '084'.$input_tel;
        }
        foreach ($convert_header as $old => $new) {
            $input_tel = preg_replace("/^$old/", $new, $input_tel);
        }

        return '0'.$input_tel;
    }
}

if (!function_exists('fetchGraphQl')) {
    /**
     * Get data api graphql.
     *
     * @param string $query
     * @param array  $headers
     * @param string $domain
     */
    function fetchGraphQl($query, $headers, $domain)
    {
        $urlApi = $domain . '/graphql';

        $data    = [
            'query' => $query,
        ];
        $data     = http_build_query($data);
        $response = Http::withHeaders($headers)
            ->connectTimeout(10)
            ->timeout(10)
            ->retry(2, 1000)
            ->post($urlApi, $data);

        return $response->json();
    }
}

if (!function_exists('timestamp_ms_utc')) {
    /*
    ** Convert timestamp to date UTC+0.
    *
    ** @param string $format
    ** @param int $timestamp
    *
    ** @return string
    **/

    function timestamp_ms_utc($timestamp = null, $format = 'Y-m-d H:i:s')
    {
        $date = \Illuminate\Support\Carbon::createFromTimestampMsUTC($timestamp);

        return $date->format($format);
    }
}

if (!function_exists('timestamp_utc')) {
    /*
    ** Convert timestamp to date UTC+0.
    *
    ** @param string $format
    ** @param int $timestamp
    *
    ** @return string
    **/

    function timestamp_utc($days = null, $format = 'Y-m-d')
    {
        $datetime = \Illuminate\Support\Carbon::createFromTimestamp(0)->addDays($days);

        return $datetime->format($format);
    }
}
