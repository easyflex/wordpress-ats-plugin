<?php

/**
 * Provide a admin area view for the plugin
 *
 * This file is used to markup the admin-facing aspects of the plugin.
 *
 * @link       https://302.nl
 * @since      1.0.0
 *
 * @package    Ats
 * @subpackage Ats/admin/partials
 */

?>
<div class="wrap">
    <div id="ats_app"></div>
</div>

<style>
    .ats_designer__inner{
        <?php echo Ats_Frontend_Service::get_instance()->get_css_variables_from_settings(); ?>
    }
</style>
