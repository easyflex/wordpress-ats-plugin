<?php

/**
 * Emails the configured address(es) when the vacancies haven't been synced successfully for a while.
 * It watches the last success instead of errors, so it also fires when the sync fails silently or never runs.
 */
class Ats_Sync_Monitor_Service extends Ats_Base_Singleton
{
    public const ALERT_ENABLED_SETTING = 'ats_sync_alert_enabled';
    public const ALERT_EMAIL_SETTING = 'ats_sync_alert_email';
    public const ALERT_THRESHOLD_HOURS_SETTING = 'ats_sync_alert_threshold_hours';

    private const LAST_SUCCESSFUL_SYNC_OPTION = 'ats_last_successful_vacancy_sync';
    private const ALERT_SENT_OPTION = 'ats_sync_alert_sent_at';
    private const ALERT_LAST_ATTEMPT_OPTION = 'ats_sync_alert_last_attempt';

    public const INTERNAL_OPTIONS = [
        self::LAST_SUCCESSFUL_SYNC_OPTION,
        self::ALERT_SENT_OPTION,
        self::ALERT_LAST_ATTEMPT_OPTION,
    ];

    public const DEFAULT_THRESHOLD_HOURS = 3;

    public function register_successful_sync(): void
    {
        update_option(self::LAST_SUCCESSFUL_SYNC_OPTION, time());
        delete_option(self::ALERT_SENT_OPTION);
        delete_option(self::ALERT_LAST_ATTEMPT_OPTION);
    }

    /**
     * Runs on every request, so it only compares options and never calls the API.
     */
    public function check_and_notify(): void
    {
        $lastSuccessfulSync = (int) get_option(self::LAST_SUCCESSFUL_SYNC_OPTION, 0);
        if ($lastSuccessfulSync === 0) {
            update_option(self::LAST_SUCCESSFUL_SYNC_OPTION, time()); // nothing recorded yet (alert just enabled): count from now
            return;
        }

        if (time() - $lastSuccessfulSync < $this->get_threshold_hours() * HOUR_IN_SECONDS) {
            return;
        }

        if (get_option(self::ALERT_SENT_OPTION) !== false) {
            return;
        }

        // Sending may fail during the same outage (the mail server needs DNS too), so retry at most once an hour.
        if (time() - (int) get_option(self::ALERT_LAST_ATTEMPT_OPTION, 0) < HOUR_IN_SECONDS) {
            return;
        }

        update_option(self::ALERT_LAST_ATTEMPT_OPTION, time());

        if (wp_mail($this->get_recipients(), $this->get_subject(), $this->get_message($lastSuccessfulSync))) {
            update_option(self::ALERT_SENT_OPTION, time());
        }
    }

    private function get_threshold_hours(): int
    {
        $thresholdHours = (int) get_option(self::ALERT_THRESHOLD_HOURS_SETTING, self::DEFAULT_THRESHOLD_HOURS);

        return $thresholdHours < 1 ? self::DEFAULT_THRESHOLD_HOURS : $thresholdHours;
    }

    /**
     * @return string[]
     */
    private function get_recipients(): array
    {
        $configuredAddresses = explode(',', (string) get_option(self::ALERT_EMAIL_SETTING, ''));
        $recipients          = array_values(array_filter(array_map('trim', $configuredAddresses), 'is_email'));

        return empty($recipients) ? [(string) get_option('admin_email')] : $recipients;
    }

    private function get_subject(): string
    {
        $siteName = wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES);

        return "[{$siteName}] De vacatures worden niet meer automatisch bijgewerkt";
    }

    private function get_message(int $lastSuccessfulSync): string
    {
        $lastSuccessfulSyncDate = Ats_Date_Helper::get_instance()->time_stamp_to_date_time_with_wp_time_zone($lastSuccessfulSync, 'd-m-Y H:i');

        return implode("\n", [
            'De vacatures op ' . home_url() . " zijn sinds {$lastSuccessfulSyncDate} niet meer automatisch bijgewerkt vanuit ATS.",
            '',
            'Ververs de vacatures handmatig via ATS > Synchronisaties > SYNC ATS:',
            admin_url('admin.php?page=ats'),
            '',
            "Meer informatie over de oorzaak vindt u onder ATS > Debugger, als 'Synchronisatie mutaties en errors loggen' aan staat.",
            '',
            'U ontvangt deze e-mail één keer per storing. Zodra de synchronisatie weer is gelukt, wordt de melding gereset.',
        ]);
    }
}
