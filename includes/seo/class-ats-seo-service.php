<?php

class Ats_Seo_Service extends Ats_Base_Singleton
{
    /**
     * @param array<string, mixed> $availableFields
     * @param int|null $postId
     * @return string
     */
    public function get_meta_fields_for_job_posting(array $availableFields, ?int $postId = null): string
    {
        $title = get_the_title($postId);
        $hiringOrganization = get_option(Ats_Setting_Config_Provider::STRUCTURED_DATA_COMPANY_NAME);
        $datePosted = get_the_date('c', $postId);

        $html = "
            <meta itemprop='title' content='{$title}'>
            <meta itemprop='hiringOrganization' content='{$hiringOrganization}'>
            <meta itemprop='datePosted' content='{$datePosted}'>
        ";

        if (!array_key_exists('post_content', $availableFields)) {
            $fallbackDescription = get_option(Ats_Setting_Config_Provider::STRUCTURED_DATA_FALLBACK_DESCRIPTION);
            $html .= "<meta itemprop='description' content='{$fallbackDescription}'>";
        }

        if (!array_key_exists('_ats_vacancy_street', $availableFields) && get_option(Ats_Setting_Config_Provider::STRUCTURED_DATA_USE_FALLBACK_ADDRESS)) {
            $fallbackAddress = get_option(Ats_Setting_Config_Provider::STRUCTURED_DATA_FALLBACK_ADDRESS);
            $html .= "<div itemprop='jobLocation' itemscope itemtype='https://schema.org/Place'>
                        <meta itemprop='address' content='{$fallbackAddress}'>
                    </div>";
        }

        return "<div style='display:none'>{$html}</div>";
    }
}