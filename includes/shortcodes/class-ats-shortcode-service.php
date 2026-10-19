<?php

class Ats_Shortcode_Service extends Ats_Base_Singleton
{
    public static function register(): void
    {
        foreach (Ats_Shortcode_Config_Provider::get_config() as $shortCode) {
            add_shortcode($shortCode['name'], $shortCode['callback']);
        }
    }

    /**
     * @param WP_REST_Request<array<string,mixed>> $request
     *
     * @return void
     */
    public function get_html_for_shortcode(WP_REST_Request $request): void
    {
        /** @var string $shortcode */
        $shortcode = $request->get_param('shortcode');

        if (empty($shortcode)) {
            wp_send_json_error('No shortcode provided', 404);
        }

        set_query_var('ats_vacancy_overview_prevent_form_in_filtering', true);
        set_query_var('shortcode_for_designer', true);
        wp_send_json_success(do_shortcode($shortcode));
    }
}