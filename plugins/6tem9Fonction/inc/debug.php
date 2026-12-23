<?php
# -------------------------------------------------------------------------------------------------------------------------------
#  Affichage plus graphique de print_r
if ( !function_exists('n_print') )
{
	function n_print($data, $name = '') 
	{
		$aBackTrace = debug_backtrace();
		echo '<h4>', $name, '</h4>';
		echo '<fieldset style="border: 1px solid orange; padding: 5px;color: #333; background-color: #fff;">';
		echo '<legend style="border:1px solid orange;padding: 1px;background-color:#eee;color:orange;">', basename($aBackTrace[0]['file']), ' ligne => ', $aBackTrace[0]['line'], '</legend>';
		echo '<pre>', htmlentities(print_r($data, 1)), '</pre>';
		echo '</fieldset><br />';
	}
}

?>