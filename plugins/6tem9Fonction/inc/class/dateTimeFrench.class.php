<?php
/**
 * The file that defines the class DateTime french
 *
 * @link       http://www.6tem9.com
 * @since      1.0.0
 *
 * @package    6tem9Fonction
 * @subpackage 6tem9Fonction/inc/class
 */

/**
 * French translation of DateTime
 *
 * @package    6tem9Fonction
 * @subpackage 6tem9Fonction/inc/class
 * @author     6tem9 <contact@6tem9.com>
 */
if ( !class_exists('DateTimeFrench') )
{
	class DateTimeFrench extends DateTime 
	{
	 
	    /**
	     * Active language
	     *
	     * @var string
	     */
	    public $locale = 'fr';

	    /**
	    * Return french translation
	    *
	    * @since    1.0.0
	    */	    
	    public function format( $format ) 
	    {
	        if ( $this->locale == 'fr' )
	        {
		        $daysTranlsate = array('lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche');
	        	$monthsTranslate = array('janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre');
		    }
			
			$daysEnglish = array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday');
	        $monthsEnglish = array('January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December');

	        return str_replace( $monthsEnglish, $monthsTranslate, str_replace($daysEnglish, $daysTranlsate, parent::format($format)) );
	    }
	}

}