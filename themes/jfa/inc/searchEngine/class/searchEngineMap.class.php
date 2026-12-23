<?php
/**
 * The library function for the search map engine
 *
 * @link       http://www.6tem9.com
 * @since      1.0.0
 *
 * @package    searchEngine
 * @subpackage searchEngine/class
 */

/**
 * The library function for the search map engine.
 *
 * @package    searchEngine
 * @subpackage searchEngine/class
 * @author     6tem9 <contact@6tem9.com>
 */

class searchEngineMap extends searchEngine {

	/**
	 * Define scripts and css styles used in the theme by template archive-annonce-xxx
	 *
	 * @since    1.0.0
	 */
	public function fRegister() 
	{
	    parent::fRegister();

	    wp_register_script( 'infobox', get_template_directory_uri() . '/inc/searchEngine/assets/infobox.js', array( 'jquery' ), '1.0.0', true );
	    wp_enqueue_script( 'infobox' );

	    wp_register_script( 'birdseye', get_template_directory_uri() . '/inc/searchEngine/assets/jquery-birdseye/js/jquery.birdseye.js', array( 'jquery' ), rand(100, 1500), true );
	    wp_enqueue_script( 'birdseye' );
	}

}