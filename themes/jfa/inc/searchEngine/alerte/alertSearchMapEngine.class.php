<?php

/**
 * The library function for the alert search engine
 *
 * @link       http://www.6tem9.com
 * @since      1.0.0
 *
 * @package    searchMap
 * @subpackage searchMap/alerte
 */

/**
 * The library function for the alert search engine.
 *
 * @package    searchMap
 * @subpackage searchMap/alerte
 * @author     6tem9 <contact@6tem9.com>
 */

class alertSearchEngine {

    /**
     * Enregistrement d'une alerte
     *
     * @return bool
     */
    public function add( $email, $critere, $urlAlerte, $typeAlerte, $bounds, $center, $zoom, $nomAlerte, $dureeValidite='+3 month' )
	{
		global $wpdb;
		$dateFin = new DateTime();
		$dateFin->modify( $dureeValidite );
		$dateFin = $dateFin->format( 'Y-m-d' );
		$alertExiste = $this->searchAlertEmailSignature( $email, md5( $critere . $typeAlerte . $center . $zoom . $bounds ) );

		if ( $alertExiste === NULL )
		{
			return $wpdb->insert( 
				$wpdb->prefix . 'moteurRecherche_alerte', 
				array( 
					'email' => $email, 
					'critere' => $critere,
					'url' => $urlAlerte,
					'typeAlerte' => $typeAlerte,
					'dateFin' => $dateFin,
					'signature' => md5( $critere . $typeAlerte . $center . $zoom . $bounds ),
					'bounds' => $bounds,
					'center' => $center,
					'zoom' => $zoom,
					'nomAlerte' => $nomAlerte,
				)
			);
		}
	}

    /**
     * Suppression d'une alerte
     *
     * @param object $alert Une alerte
     * @return bool
     */
    public function delete( &$alerte )
	{
		global $wpdb;

		return $wpdb->delete( 
			$wpdb->prefix . 'moteurRecherche_alerte', 
			array( 'ID' => $alerte->id ), 
			array( '%s' ) );
	}

    /**
     * Liste des alertes expirées
     *
     * @param  string $periode
     * @return array
     */
    public function expiredAlerts( $dateFin )
    {
		global $wpdb;
		$sql = ' SELECT id, email, critere, url, typeAlerte, dateFin, signature, bounds, center, zoom, nomAlerte';
		$sql .= ' FROM ' . $wpdb->prefix . 'moteurRecherche_alerte';
		$sql .= " WHERE dateFin='" . $dateFin->format( 'Y-m-d' ) . "'";
		
		return $wpdb->get_results( $sql );		
    }

    /**
     * Supprime les alertes expirées
     *
     * @return array
     */
    public function removeExpiredAlerts( $dateFin )
	{
		global $wpdb;
		$tabAlerte = $this->expiredAlerts( $dateFin );

		if ( ! empty($tabAlerte) )
		{
			// Suppression des alertes correpondantes
			$result = $wpdb->delete( 
				$wpdb->prefix . 'moteurRecherche_alerte', 
				array( 'dateFin' => $dateFin ), 
				array( '%s' ) 
			);
			
			if ( $result===false )
				return false; // Le suppression des tuples a provoque une erreur
			else 
				return $tabAlerte; // Retourne le tableau des tuples supprimes
		}
		else
		{
			return array();
		}

	}

	/**
     * Liste des alertes expirées
     *
     * @param  strind $typeAlerte Type d'allerte devant être listées
     * @return array
     */
    public function activeAlerts( $typeAlerte )
	{
		global $wpdb;
		$sql = 'SELECT id, email, critere, url, typeAlerte, dateFin, signature, bounds, center, zoom, nomAlerte
				FROM ' . $wpdb->prefix . 'moteurRecherche_alerte
				WHERE dateFin >= NOW()
				AND typeAlerte LIKE "' . $typeAlerte . '"
				ORDER BY signature';
		return $wpdb->get_results( $sql );
	}

    /**
     * Creation de la table
     *
     */
 //    public fCreationTable6tem9Recherche() 
	// {
	//    global $wpdb;
	      
	//    $sql = "
	// 	CREATE TABLE IF NOT EXISTS `".$wpdb->prefix."moteurRecherche_alerte` (
	// 	  `id` int(100) NOT NULL,
	// 	  `email` varchar(300) NOT NULL,
	// 	  `url` varchar(600) NOT NULL,
	// 	  `critere` text NOT NULL,
	// 	  `typeAlerte` int(11) NOT NULL,
	// 	  `dateFin` int(11) NOT NULL,
	// 	  `signature` text NOT NULL,
	// 	  `bounds` varchar(500) NOT NULL,
	// 	  `center` varchar(300) NOT NULL,
	// 	  `zoom` int(2) NOT NULL,
	// 	  `nomAlerte` varchar(500) NOT NULL,
	// 	  PRIMARY KEY (`id`),
	// 	  KEY `email` (`email`)
	// 	) ENGINE=InnoDB DEFAULT CHARSET=latin1;
	//     ";

	//    require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
	//    dbDelta( $sql );
	// }	
	// // fCreationTable6tem9Recherche();
	// register_activation_hook( __FILE__, 'fCreationTable6tem9Recherche' );

    /**
     * Presence d'une alerte
     *
     * @param int $alert Identifiant de l'alerte
     * @return bool
     */
    public function searchAlertIs( $idAlerte )
	{
		global $wpdb;
	 	return $wpdb->get_row( 'SELECT * FROM ' . $wpdb->prefix . 'moteurRecherche_alerte  WHERE id LIKE "' . $idAlerte .'"' );
	}


    /**
     * teste si l'alerte est déjà présente pour l'email 
     *
     * @param int $alert Identifiant de l'alerte
     * @return bool
     */
    public function searchAlertEmailSignature( $email, $signature )
	{
		global $wpdb;
	 	return $wpdb->get_row( 'SELECT * FROM ' . $wpdb->prefix . 'moteurRecherche_alerte  WHERE signature LIKE "' . $signature .'" AND email LIKE "' . $email . '"' );
	}

    /**
     * Permet de prolonger l'alerte à partir de la date de fin de l'alerte
     *
     * @param object $alert Une alerte
     * @param string $dureeValidite Durée de la prologation d'une alerte
     * @return string
     */
    public function extendAlert( &$alerte, $dureeValidite='+3 month' )
	{
		global $wpdb;
		$dateFin = new DateTime( $alerte->dateFin );
		
		// Definir si l'utilisateur peut proloonger son alerte	
		$dateAujourdhui = new DateTime();
		$interval = $dateFin->diff($dateAujourdhui);

		// if ( $interval->format('%a') < 30 )
		// {
			// Nous sommes a moins de 30 jours de la date d'expiration
			// la prolongation de l'alerte est autorisee
			$dateFin->modify( $dureeValidite );
			$dateFin = $dateFin->format( 'Y-m-d' );

			$resultat = $wpdb->update( 
				$wpdb->prefix . 'moteurRecherche_alerte', 
				array( 'dateFin' => $dateFin ), 
				array( 'id' => $alerte->id ), 
				array( '%s' ), 
				array( '%s' ) 
			);
			if ( $resultat===false )
				$retour = 'erreur';
			else if ( $resultat > 0 ) 
				$retour = 'succes';
		// }
		// else
		// 	$retour = 'nonAutorise';

		return $retour;
	}

}