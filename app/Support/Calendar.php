<?php

namespace App\Support;

use App\Models\Erp\EmpPosition;
use App\Models\Erp\TimeSheet;
use App\Models\Erp\WorkType;
use App\Repositories\HolidayWorkShiftConfig\HolidayWorkShiftConfigRepository;

class Calendar
{
    /**
     * Lấy ra danh sách tất cả các ngày trong 1 khoảng thời gian.
     *
     * @throws \Exception
     *
     * @return array
     */
    public static function getAllDate($from, $to)
    {
        $begin = new \DateTime($from);
        $end   = new \DateTime($to);

        $listDates = [];
        for ($i = $begin; $i <= $end; $i->modify('+1 day')) {
            $listDates[] = $i->format('Y-m-d');
        }

        return $listDates;
    }

    /**
     * Lấy ra danh sách tất cả các ngày cùng thứ/chủ nhật trong 1 khoảng thời gian.
     *
     * @param int   $dayOfWeek 0 (for Sunday) through 6 (for Saturday)
     *
     * @throws \Exception
     *
     * @return array
     */
    public static function getAllDayOfWeekInRange($from, $to, $dayOfWeek = 0)
    {
        $begin     = new \DateTime($from);
        $end       = new \DateTime($to);
        $startDt   = $begin;
        $listDates = [];
        for ($i = $begin; $i <= $end; $i->modify('+1 day')) {
            if ($i->format('w') == $dayOfWeek) {
                $startDt = $i;
                break;
            }
        }
        for ($i = $startDt; $i <= $end; $i->modify('+7 day')) {
            $listDates[] = $i->format(config('config.date_format'));
        }

        return $listDates;
    }

    /**
     * Lấy dữ liệu tháng lương của nhân viên theo ngày.
     *
     * @param string $typeStaff
     *
     * @return array - [month, year, from, to]
     */
    public static function getSalaryMonthByDate($date, $typeStaff = 'cod')
    {
        $flagDate = (strtotime($date) >= strtotime('2018-12-20')) ? 20 : 25;
        if ('cod' == $typeStaff) {
            $flagDate = 20;
        }

        $salaryMonth = date('Y-m-15', strtotime($date));

        if (date('d', strtotime($date)) > $flagDate) {
            $date        = date('Y-m-20', strtotime($date));
            $salaryMonth = date('Y-m-15', strtotime($date . ' + 1 months'));
        }

        $year  = date('Y', strtotime($salaryMonth));
        $month = date('m', strtotime($salaryMonth));
        $to    = "{$year}-{$month}-20";
        $from  = date('Y-m-', strtotime('-1 month', strtotime($to))) . '21';

        return [
            'month' => $month,
            'year'  => $year,
            'from'  => $from,
            'to'    => $to,
        ];
    }

    // TODO: Lấy list các mốc thời gian trong khoảng from - to theo định mức truyền vào.
    // Ex :from  07:00:00 , to : 20:00:00
    // $timeBetween = 20 mins.
    // OutPut : [07:00:00 , 07:20:00] ,...
    public static function getListRangeTime($from, $to, $timeInput = 15)
    {
        $result = [];
        $from   = strtotime($from);
        $to     = strtotime($to);
        $now    = $from;
        while ($now < $to) {
            $next     = $now + 60 * $timeInput;
            $result[] = [
                'start_time' => date(config('config.datetime_format'), $now),
                'end_time'   => date(config('config.datetime_format'), $next),
            ];
            $now = $next;
        }

        if (empty($result)) {
            return null;
        }
        if ($result[count($result) - 1]['end_time'] > date(config('config.datetime_format'), $to)) {
            $result[count($result) - 1]['end_time'] = date(config('config.datetime_format'), $to);
        }

        return $result;
    }

    public static function getCurrentSalaryMonth($groupType = null)
    {
        $beginDay    = '26';
        $endDay      = '25';
        $currentDate = date(config('config.date_format'));
        // Kỳ lương tháng 1 từ 26/12/2018 -> 20/01/2019
        if ('cod' != $groupType || (strtotime($currentDate) >= strtotime('2018-12-26'))) {
            $beginDay = '26';
            $endDay   = '20';
        }
        // ÁP dụng chung kỳ lương cho tất cả nhân viên từ tháng 2/2019
        if ('cod' === $groupType || (strtotime($currentDate) >= strtotime('2019-01-21'))) {
            $beginDay = '21';
            $endDay   = '20';
        }

        $arrDate = explode('-', $currentDate);
        $day     = $arrDate[2];
        $month   = $arrDate[1];
        $year    = $arrDate[0];

        if ($day <= $endDay) {
            $salaryMonth = $month;
            $salaryYear  = $year;
        } else {
            $salaryMonth = date('m', strtotime('+1 month'));
            $salaryYear  = date('Y', strtotime('+1 month'));
        }

        $prevYearMonth = date('Y-m', strtotime('-1 month', strtotime("{$salaryYear}-{$salaryMonth}-01")));
        $from          = "{$prevYearMonth}-{$beginDay}";
        $to            = "{$salaryYear}-{$salaryMonth}-{$endDay}";

        return [
            'month' => (int) $salaryMonth,
            'year'  => (int) $salaryYear,
            'from'  => $from,
            'to'    => $to,
        ];
    }
}
