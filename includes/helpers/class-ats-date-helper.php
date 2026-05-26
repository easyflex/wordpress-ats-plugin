<?php

class Ats_Date_Helper extends Ats_Base_Singleton
{
    public function time_stamp_to_date_time_with_wp_time_zone(int $timestamp, string $format = 'H:i:s d-m-Y'): string
    {
        return (new \DateTime())->setTimestamp($timestamp)->setTimezone(new \DateTimeZone(wp_timezone_string()))->format($format);
    }
}