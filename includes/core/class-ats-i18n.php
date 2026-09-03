<?php

/**
 * Define the internationalization functionality
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @link       https://302.nl
 * @since      1.0.0
 *
 * @package    Ats
 * @subpackage Ats/includes
 */

/**
 * Define the internationalization functionality.
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @since      1.0.0
 * @package    Ats
 * @subpackage Ats/includes
 * @author     302 <info@302.nl>
 */
class Ats_i18n {


	/**
	 * Load the plugin text domain for translation.
	 *
	 * @since    1.0.0
     * @return void
	 */
	public function load_plugin_textdomain(): void
    {

		load_plugin_textdomain(
			'ats',
			false,
			dirname( dirname( plugin_basename( __FILE__ ) ) ) . '/languages/'
		);

	}



}
