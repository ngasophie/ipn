<?php
/**
 * Created by TungNT.
 * User: tungnt
 * Date: 12/3/18
 * Time: 09:25.
 */

namespace App\Support;

use App\Models\Erp\User\WorkType;
use Illuminate\Support\Carbon;
use SpomkyLabs\Pki\ASN1\Component\Length;

/**
 * Class Utility.
 */
class Utility
{
    /**
     * @return string
     */
    public static function makeFriendlyTime($time)
    {
        $now = date('Y-m-d H:i:s');

        $secondsToNow = round(strtotime($now) - strtotime($time));

        if ($secondsToNow < 60) {
            return "$secondsToNow giây trước";
        }
        if ($secondsToNow >= 60 && $secondsToNow < 3600) {
            $minutes = round($secondsToNow / 60);

            return "$minutes phút trước";
        }
        if ($secondsToNow > 3600 && $secondsToNow < 86400) {
            $hours = round($secondsToNow / 3600);

            return "$hours giờ trước";
        }
        if ($secondsToNow >= 86400 && $secondsToNow < 2592000) {
            $days = round($secondsToNow / 86400);

            return "$days ngày trước";
        }
        if ($secondsToNow >= 2592000 && $secondsToNow < 31104000) {
            $months = round($secondsToNow / 2592000);

            return "$months tháng trước";
        } else {
            $years = round($secondsToNow / 31104000);

            return "$years năm trước";
        }
    }

    /**
     * @return string
     */
    public static function getImageDefaultUrl()
    {
        return env('APP_URL') . '/img/image.png';
    }

    /**
     * @return string
     */
    public static function getStoragePath($objId, bool $isDir = false)
    {
        $step     = 15; // So bit de ma hoa ten thu muc tren 1 cap
        $layer    = 3; // So cap thu muc
        $max_bits = PHP_INT_SIZE * 8;
        $result   = '';

        for ($i = $layer; $i > 0; --$i) {
            $shift      = $step * $i;
            $layer_name = $shift <= $max_bits ? $objId >> $shift : 0;

            $result .= $isDir ? DIRECTORY_SEPARATOR . $layer_name : '/' . $layer_name;
        }

        return $result;
    }

    public static function makeDirectory($dir, int $mode = 0777, bool $recursive = true)
    {
        if (!file_exists($dir)) {
            $old_umask = umask(0);
            mkdir($dir, $mode, $recursive);
            umask($old_umask);
        }
    }

    /**
     * @param null  $symbol
     *
     * @return float|int|mixed|string
     *
     * @todo phân chia phần số nguyên
     */
    public static function numberFormat($value, int $min_money = 1000, $symbol = null)
    {
        $value = intval($value);
        $value = $value < $min_money ?
            $value : ($value / $min_money) * $min_money;
        if (intval($value) >= $min_money) {
            if ('' != $value and is_numeric($value)) {
                $value = number_format($value, 2, ',', '.');
                $value = str_replace(',00', '', $value);
            }
        }
        if ($symbol) {
            $value .= '' . $symbol;
        }

        return $value;
    }

    /**
     * @return bool|string
     *
     * Hiển thị thời gian hiện tại
     */
    public static function displayDatetime($time, string $format = 'H:i d/m/Y')
    {
        if ('00:00:00 0000:00:00' == $time
            || '0000:00:00 00:00:00' == $time
            || '0000-00-00 00:00:00' == $time
            || '' == $time
            || null == $time
            || 'null' == $time
        ) {
            return '';
        }
        if (is_numeric($time)) {
            return date($format, intval($time));
        }

        return date($format, strtotime($time));
    }

    /**
     * @param int   $fill
     *
     * @return string
     */
    public static function fillZero($num, $fill = 4)
    {
        return sprintf("%0{$fill}d", $num);
    }

    /**
     * Get substring.
     *
     * @param $str String to be cut
     * @param $len Length of substring
     * @param $more TRUE or FALSE Add ... or not
     *
     * @return array|string with specified length and
     */
    public static function cutString($str, $len, $more = false)
    {
        if ('' == $str || null == $str) {
            return $str;
        }
        if (is_array($str)) {
            return $str;
        }
        $str = trim($str);
        if (strlen($str) <= $len) {
            return $str;
        }
        $str = substr($str, 0, $len);
        if ('' != $str) {
            if (!substr_count($str, ' ')) {
                if ($more) {
                    $str .= ' ...';
                }

                return $str;
            }
            while (strlen($str) && (!str_ends_with($str, ' '))) {
                $str = substr($str, 0, -1);
            }
            $str = substr($str, 0, -1);
            if ($more) {
                $str .= ' ...';

                return $str;
            }
        }

        return $str . '...';
    }

    /**
     * Đếm các ngày công.
     *
     * @param string $groupType
     * @param string $currentMonth dang Y-m-d
     *
     * @return int
     */
    public static function countAllDateWithoutSunday($groupType, $currentMonth = null)
    {
        if (empty($currentMonth)) {
            $current = Carbon::now();
        } else {
            $current = Carbon::createFromFormat('Y-m-d', $currentMonth);
        }

        // Mốc thay đổi tính công hàng tháng 2019-02-01
        $staticDate = Carbon::createFromFormat('Y-m-d', '2019-02-01');

        if (WorkType::COD_TYPE === $groupType || $current->greaterThanOrEqualTo($staticDate)) {
            $toDate       = $current->setDay(20)->setHour(23);
            $fromDate     = $current->copy()->subMonth()->setDay(21)->setHour(0);
        } else {
            $toDate       = $current->setDay(25)->setHour(23);
            $fromDate     = $current->copy()->subMonth()->setDay(26)->setHour(0);
        }

        return $fromDate->diffInDaysFiltered(function (Carbon $date) {
            return Carbon::SUNDAY !== $date->dayOfWeek;
        }, $toDate);
    }
}
