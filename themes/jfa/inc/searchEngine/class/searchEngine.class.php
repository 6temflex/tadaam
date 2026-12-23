<?php
/**
 * The library function for the search engine
 *
 * @link       http://www.6tem9.com
 * @since      1.0.0
 *
 * @package    searchEngine
 * @subpackage searchEngine/class
 */

/**
 * The library function for the search engine.
 *
 * @package    searchEngine
 * @subpackage searchEngine/class
 * @author     6tem9 <contact@6tem9.com>
 */

class searchEngine {

    /**
     * Settings for search engine map or not map.
     *
     * @var array
     */
    public $settings = array();

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 */
	public function __construct( $settings = NULL ) 
	{
		$this->settings = $settings;
		$this->load_dependencies();
	}

	/**
	 * Define scripts and css styles used in the theme by template archive-annonce-xxx
	 *
	 * @since    1.0.0
	 */
	public function load_register() 
	{
		add_action( 'wp_enqueue_scripts', array($this, 'fRegister'), 50 );
	}

	/**
	 * Define scripts and css styles used in the theme by template archive-annonce-xxx
	 *
	 * @since    1.0.0
	 */
	private function load_dependencies() 
	{
	}

	/**
	 * Define scripts and css styles used in the theme by template archive-annonce-xxx
	 *
	 * @since    1.0.0
	 */
	public function fRegister() 
	{
	    wp_register_script( 'jquery-validate', get_template_directory_uri() . '/js/jqueryValidate/jquery.validate.min.js', array( 'jquery' ), '', true );
	    wp_enqueue_script( 'jquery-validate' );

	    wp_register_script( 'jquery-validate-lang', get_template_directory_uri() . '/js/jqueryValidate/localization/messages_' . explode('_', get_locale())[0] . '.min.js', array( 'jquery', 'jquery-validate' ), '', true );
	    wp_enqueue_script( 'jquery-validate-lang' );

	    wp_register_script( 'jquery-validate-additional-methods', get_template_directory_uri() . '/js/jqueryValidate/additional-methods.min.js', array( 'jquery' ), '', true );
	    wp_enqueue_script( 'jquery-validate-additional-methods' );

	    wp_register_script( 'jquery-forms', get_template_directory_uri() . '/js/jquery.forms.min.js', array( 'jquery' ), '', true );
	    wp_enqueue_script( 'jquery-forms' );

	    wp_register_script( 'history', get_template_directory_uri(). '/inc/searchEngine/js/jquery.history.js', array( 'jquery' ), '', true );
	    wp_enqueue_script( 'history' );	

	    wp_register_script( 'jquery-searchEngine-params', get_template_directory_uri() . '/inc/searchEngine/settings/' . $this->settings['post_type'] . '.js', array( 'jquery' ), rand(0, 15000), true );
	    wp_enqueue_script( 'jquery-searchEngine-params' );
		wp_localize_script( 'jquery-searchEngine-params', 'searchEngineParams', $this->settings );
		
	    wp_register_script( 'jquery-searchEngine', get_template_directory_uri() . '/inc/searchEngine/js/jquery.searchEngine.js', array( 'jquery', 'history', 'jquery-searchEngine-params' ), rand(0, 15000), true );
	    wp_enqueue_script( 'jquery-searchEngine' );

	}

    /**
     * Get the AJAX data that WordPress needs to output.
     *
     * @return array
     */
   //  private function getAjaxData()
   //  {
   //      $tab = array(
			// 'url' => get_template_directory_uri() . '/inc/searchEngine/traitement/updateServeur.php',
   //          'nonce' => wp_create_nonce( 'searchEngine' )
   //      );
   //      return $tab;
   //  }

	/**
	 * Filtre modifiant le tableau des parametres de la requete
	 * 
	 * @since    1.0.0
	 * @param    array  $tabNewArgs     New settings for request
	 */
	public function fInitFilterMetaQuerySearchEngine( $tabNewArgs )
	{
	    add_filter( 'filterMetaQuerySearchEngine', function( $tabArgsRequete ) use ( $tabNewArgs ) {
	 		// n_print ( $tabArgsRequete, 'fInitFilterRequeteSearchEngine');
	        return $this->fAddFilterMetaQuerySearchEngine( $tabArgsRequete, $tabNewArgs );
	    } );
	}

	/**
	 * Modification du tableau de parametres de la Query du moteur de recherche
	 * 
	 * @since    1.0.0
	 * @param    array  $tabArgsRequete     Tableau d'orgine
	 * @param    array  $tabNewArgs     Tableau contenant de nouveaux paramètres
	 */
	private function fAddFilterMetaQuerySearchEngine( $tabArgsRequete, $tabNewArgs )
	{
	    $tabArgsRequeteMeta_query = array_merge($tabArgsRequete['meta_query'], $tabNewArgs);
	 	$tabArgsRequete['meta_query'] = $tabArgsRequeteMeta_query;
	 	// n_print ( $tabArgsRequete, 'fAddFilterParametreRecherche');
	    return $tabArgsRequete;    
	}

	/**
	 * Filtre modifiant le tableau des parametres de la requete
	 * 
	 * @since    1.0.0
	 * @param    array  $tabNewArgs     New settings for request
	 */
	public function fInitFilterQuerySearchEngine( $tabNewArgs )
	{
	    add_filter( 'filterQuerySearchEngine', function( $tabArgsRequete ) use ( $tabNewArgs ) {
	 		// n_print ( $tabArgsRequete, 'fInitFilterRequeteSearchEngine');
	        return $this->fAddFilterQuerySearchEngine( $tabArgsRequete, $tabNewArgs );
	    } );
	}

	/**
	 * Modification du tableau de parametres de la Query du moteur de recherche
	 * 
	 * @since    1.0.0
	 * @param    array  $tabArgsRequete     Tableau d'orgine
	 * @param    array  $tabNewArgs     Tableau contenant de nouveaux paramètres
	 */
	private function fAddFilterQuerySearchEngine( $tabArgsRequete, $tabNewArgs )
	{
	    $tabArgsRequeteMeta_query = array_merge($tabArgsRequete, $tabNewArgs);
	 	$tabArgsRequete = $tabArgsRequeteMeta_query;
	 	// n_print ( $tabArgsRequete, 'fAddFilterParametreRecherche');
	    return $tabArgsRequete;    
	}

	/**
	 * Ajout de critères à la recherche utilisateur :
	 * - Recherche libre dans les usermetas
	 * - Plage d'utilisateur à renvoyer
	 * 
	 * @since    1.0.0
	 * @param    WP_query  $query     WP_query
	 */ 
	public function fModificationQueryUser( $query ) 
	{
	    global $wpdb;
	    global $rechercheLibre;
	    global $offset;
	    global $posts_per_page;
	    global $tabUserMetaRechercheLibre;
	    global $tabGroupeUtilisateur;

	    // Recherche libre dans les user_meta
	    if ( $rechercheLibre != '' && !empty($tabUserMetaRechercheLibre) )
	    {
	        $tabRechercheLibre = explode(" ", $rechercheLibre);
	        $ajoutQueryFrom = '';
	        $ajoutQueryWhere = ' AND ( ';

	        for ( $i=0; $i<sizeof($tabRechercheLibre); $i++ )
	        {
	            $j = $i + 100;
	            $ajoutQueryFrom .= ' INNER JOIN ' . $wpdb->prefix . 'usermeta AS mt' . $j . ' ON (' . $wpdb->prefix . 'users.ID = mt' . $j . '.user_id) ';
	            for ( $y=0; $y<sizeof($tabUserMetaRechercheLibre); $y++ )
	            {
	                $ajoutQueryWhere .= $y>0 ? ' OR ' : ''; 
	                $ajoutQueryWhere .= ' ( mt' . $j . '.meta_key = "' . $tabUserMetaRechercheLibre[$y] . '" AND CAST(mt' . $j . '.meta_value AS CHAR) LIKE "%' . $tabRechercheLibre[$i] . '%" ) ';
	            }
	            if ( $i+1 < sizeof($tabRechercheLibre) )
	            {
	                $ajoutQueryWhere .= ' OR ';
	            }
	        }
	        $ajoutQueryWhere .= ' )';
	    }

	    // Recherche les utilisateurs des groupes selectionnes
	    if ( sizeof($tabGroupeUtilisateur)>0 )
	    {
	        $groups = explode(',', $_GET['user-group']);
	        $ids = array();
	        for ( $i=0; $i<sizeof($tabGroupeUtilisateur); $i++ )
	        {
	            $term = get_term_by( 'slug', esc_attr($tabGroupeUtilisateur[$i]), 'user-group' );
	            $user_ids = get_objects_in_term( $term->term_id, 'user-group' );
	            $ids = array_merge( $user_ids, $ids );
	        }
	        $ids = implode( ',', wp_parse_id_list( $user_ids ) );

	        $ajoutQueryWhere .= " AND $wpdb->users.ID IN ($ids)";
	    }

	    $ajoutQueryWhere .= ' GROUP BY ID';

	    $query->query_limit .= ' LIMIT ' . $offset . ', ' . $posts_per_page;
	    $query->query_from .= $ajoutQueryFrom;
	    $query->query_where .= $ajoutQueryWhere;
	}

	/**
	* Générateur de requete WP_QUERY ou WP_USER_QUERY
	* 
	* @since    1.0.0
	*/
	function fRequestGenerator( $tabArgs=array() )
	{
		global $wpdb;
		global $parametrePourlien;

		// Default argument
		$tabArgsDefault['critere'] = null; // Envoie les criteres au moteur de recherche
		$tabArgsDefault['activationFiltreAlerte'] = false;

		$tabArgs = array_replace( $tabArgsDefault, $tabArgs );

		// n_print( $_REQUEST );
		$tabCritere 	= isset($_REQUEST['critere']) ? unserialize(stripslashes($_REQUEST['critere'])) : array();
		$tabCritere 	= $tabArgs['critere']!=null ? unserialize(stripslashes($tabArgs['critere'])) : $tabCritere;
		$paged 			= (isset($_REQUEST['page']) && $_REQUEST['page']!='') ? $_REQUEST['page'] : 1;
		$posts_per_page = isset($_REQUEST['posts_per_page']) && $_REQUEST['posts_per_page']!='' ? $_REQUEST['posts_per_page'] : _SEARCH_PER_PAGES_;//20;
		$typeRecherche 	= isset($_REQUEST['typeRecherche']) && $_REQUEST['typeRecherche']!='' ? $_REQUEST['typeRecherche'] : 'postType';
		// $order = isset($_REQUEST['order']) && $_REQUEST['order']!='' ? $_REQUEST['order'] : 'DESC';

		

		if ( empty($tabCritere) )
		{
		    $tabArgRecherche['post_type'] = isset($_REQUEST['postType']) && $_REQUEST['postType']!='' ? $_REQUEST['postType'][0][0] : 1;
		    $typeRecherche = isset($_REQUEST['typeRecherche']) && $_REQUEST['typeRecherche']!='' ? $_REQUEST['typeRecherche'] : 'postType';
		    $posts_per_page = isset($_REQUEST['posts_per_page']) && $_REQUEST['posts_per_page']!='' ? $_REQUEST['posts_per_page'] : _SEARCH_PER_PAGES_;//20;
		    $paged = isset($_REQUEST['page']) && $_REQUEST['page']!='' ? $_REQUEST['page'] : 1;
		}

		// ------------------------------------------------------
		// si order by passé en parametre c'est prioritaire
		// ------------------------------------------------------
		if ( !empty($tabArgs['orderby'] ) )
		{
			   //wp_mail("dev@6tem9.com","on rentre","3 ".$tabArgs['orderby'].' '.$tabArgs['order']);
			
				$tabCritere['order'] = isset($tabArgs['order']) ? $tabArgs['order'] : '';
				$tabCritere['orderby'] = isset($tabArgs['orderby']) ? $tabArgs['orderby'] : '';
		}
		// sinon tabCritere prendra le dessus 

		$footer 					= '';
		$parametrePresent 			= 0;
		$parametreSupplementaire 	= '?';
		$tabValeurRetour 			= array();  // Tableau contenant le contenu a afficher
		$tabRetour 					= array();  // Tableau contenant les valeurs en retour
		$taxQuery 					= array(); // Tableau contenant la recherche sur la ou les taxonomie
		$tabIdUser 					= array(); // Tableau contenant les ID des utilisateurs 
		$tabMetaQuery 				= array(); // Tableau contenant la recherche sur la ou les postmeta
		$tabDateQuery 				= array(); // Tableau contenant les criteres de recherche sur la date de publication
		$tabUserMetaRechercheLibre 	= array(); // Tableau des usermeta qui se voient appliquer la recherche libre
		$auteurUnique 				= false; // Si devient vrai, la recherche sur un unique auteur prend le pas sur la recherche par role
		$rechercheLibre 			= ''; // Variable contenant les mots de la recherche libre
		$tabGroupeUtilisateur 		= array(); // Tablea contenant les groupes d'utilisateurs

		
	 	if ( !empty($tabArgs['critere-abo'] ) )
	 	{

			//wp_mail("dev@6tem9.com","etape 3",$tabArgs['critere-abo']['type'].' '.$tabArgs['critere-abo']['nomTaxonomie'].' '.$tabArgs['critere-abo']['valeurRecherche']);

			$tabCritere['critere'][] = array(
			                     'type'				=> 'taxonomie',
			                     'nomTaxonomie'    => $tabArgs['critere-abo']['nomTaxonomie'],
			                     'valeurRecherche'  => $tabArgs['critere-abo']['valeurRecherche'],
			                     'typeRecherche'    => 'tems_id',
			                     'nomTaxonomie'    => $tabArgs['critere-abo']['nomTaxonomie'],
			                   );

			//wp_mail("dev@6tem9.com","on rentre",$tabArgs['critere2'][0]);			

		}

		# =================================================================================================
		# CONSTRUCTION DE LA REQUETE 


		for ( $i=0; $i<sizeof($tabCritere['critere']); $i++ )
		{

		    $tabCritereCourant = $tabCritere['critere'][$i];
		   
			//wp_mail("dev@6tem9.com","boucle",$i.' '.$tabCritereCourant['type'].' '.$tabCritereCourant['nomTaxonomie'].' '.$tabCritereCourant['valeurRecherche']);
			//n_print( $tabCritereCourant);

		    switch ( $tabCritereCourant['type'] )
		    {
		        case 'postType' :
		            if ( sizeof($tabCritereCourant['valeurRecherche'])!=0 )
		            {
		                $tabArgRecherche['post_type'] = array();
		                $tabArgRecherche['post_type'] = explode( ',', $tabCritereCourant['valeurRecherche'][0][0] ) ;
		            }
		            break;

		        case 'taxonomie':
		            if ( sizeof($tabCritereCourant['valeurRecherche'])!=0 && $tabCritereCourant['nomTaxonomie']!='' )
		            { 
		                $taxQuery['relation'] = $tabCritere['relationTaxonomie'];
		                $tabTaxonomie = explode( ',', $tabCritereCourant['nomTaxonomie'] );
		                // Generation du tableau contenant les valeurs de recherche
		                for ( $t=0; $t<sizeof($tabTaxonomie); $t++ )
		                {
			                for ( $j=0; $j<sizeof($tabCritereCourant['valeurRecherche']); $j++ )
			                {
			                    // $tabTaxonomieRecherche[] = $tabCritereCourant['valeurRecherche'][$i][0];                
			                    $taxQuery[] = array(
			                        'taxonomy' => $tabTaxonomie[$t],
			                        'field'    => $tabCritereCourant['typeRecherche'],
			                        'terms'    => $tabCritereCourant['valeurRecherche'][$j][0],
			                    );
			                    //wp_mail("dev@6tem9.com","boucle fin",'');

			                }
						}
		            }            
		            break;
		        case 'taxonomieUserGroupe':
		            if ( sizeof($tabCritereCourant['valeurRecherche'])!=0 && $tabCritereCourant['nomTaxonomie']!='' )
		            {
		                for ( $j=0; $j<sizeof($tabCritereCourant['valeurRecherche']); $j++ )
		                {
		                    $tabGroupeUtilisateur[] = $tabCritereCourant['valeurRecherche'][$j][0];
		                }                
		            }
		            break;

		        case 'rechercheLibre':
		            if ( sizeof($tabCritereCourant['valeurRecherche'])!=0 ) 
		                $rechercheLibre = $tabArgRecherche['s'] = $tabCritereCourant['valeurRecherche'][0][0];
		            
		            if ( $typeRecherche == 'user' )
		                $tabUserMetaRechercheLibre = isset($tabCritereCourant['userMeta']) ? $tabCritereCourant['userMeta'] : array(); // User meta pour la recherche libre
		            break;

		        case 'postmeta':
		            if ( sizeof($tabCritereCourant['valeurRecherche'])!=0 )
		            {
		                if ( $tabCritereCourant['typeRecherche']=='REGEX' )
		                {
		                    // Recherche SQL avec un REGEX ('xx|yy|zz')
		                    $tabValeurRecherche = array();
		                    for ( $j=0; $j<sizeof($tabCritereCourant['valeurRecherche']); $j++ )
		                    {    
		                        $tabValeurRecherche[] = $tabCritereCourant['valeurRecherche'][$j][0];   
		                    }
		                    $tabValeurRecherche = implode( '|', $tabValeurRecherche );
		                    array_push( $tabMetaQuery, 
		                        array( 
		                            'key' => $tabCritereCourant['nomPostmeta'],
		                            'value' => $tabValeurRecherche,
		                            'compare' => 'REGEX'
		                            )
		                    );  
		                }
		                elseif ( $tabCritereCourant['typeRecherche']=='slider' )
		                {
		                    // n_print( $tabCritereCourant['valeurRecherche'] );
		                    $tabValeur = explode( '|', $tabCritereCourant['valeurRecherche'][0][0] );
		                    if ( sizeof($tabValeur)>1 )
		                    {
		                        // Recherche avec une plage de valeur
		                        array_push( $tabMetaQuery, 
		                            array( 
		                                'key' => $tabCritereCourant['nomPostmeta'],
		                                'value' => intval($tabValeur[0]),
		                                'compare' => '>=',
		                                'type' => 'NUMERIC'
		                                )
		                        ); 
		                        array_push( $tabMetaQuery, 
		                            array( 
		                                'key' => $tabCritereCourant['nomPostmeta'],
		                                'value' => intval($tabValeur[1]),
		                                'compare' => '<=',
		                                'type' => 'NUMERIC'
		                                )
		                        );                        
		                    }
		                    else if ( sizeof($tabValeur)==1 )
		                    {
		                        // Recherche avec une valeur max
		                        array_push( $tabMetaQuery, 
		                            array( 
		                                'key' => $tabCritereCourant['nomPostmeta'],
		                                'value' => intval($tabValeur[0]),
		                                'compare' => '<=',
		                                'type' => 'NUMERIC'
		                                )
		                        ); 
		                    }
		                }
		                else if ( $tabCritereCourant['typeRecherche']=='startEvent' )
		                {
		                        array_push( $tabMetaQuery, 
		                        	array(
			                            'relation' => 'OR',
			                            array( 
			                                'key' => 'startEventTimestamp',
			                                'value' => $tabCritereCourant['valeurRecherche'][0][0],
			                                'compare' => '>=',
			                                'type' => 'NUMERIC'
			                                ),
			                            array( 
			                                'key' => 'endEventTimestamp',
			                                'value' => $tabCritereCourant['valeurRecherche'][0][0],
			                                'compare' => '>=',
			                                'type' => 'NUMERIC'
			                                )
			                            )
		                        );  
		                }
		                else if ( $tabCritereCourant['typeRecherche']=='endEvent' )
		                {
		                        array_push( $tabMetaQuery, 
		                        	array(
			                            'relation' => 'OR',
			                            array( 
			                                'key' => 'endEventTimestamp',
			                                'value' => $tabCritereCourant['valeurRecherche'][0][0],
			                                'compare' => '<=',
			                                'type' => 'NUMERIC'
			                                ),
			                            array( 
			                                'key' => 'startEventTimestamp',
			                                'value' => $tabCritereCourant['valeurRecherche'][0][0],
			                                'compare' => '<=',
			                                'type' => 'NUMERIC'
			                                ),
			                            )
		                        );	 
		                }
		                else 
		                {    
		                    $operateur = $tabCritereCourant['operateur']!='' ? $tabCritereCourant['operateur'] : 'LIKE';
		                    $typeValeur = $tabCritereCourant['typeValeur']!='' ? $tabCritereCourant['typeValeur'] : 'CHAR';
		                    
		                    // Recherche SQL avec un LIKE '%xxxx%'
		                    for ( $j=0; $j<sizeof($tabCritereCourant['valeurRecherche']); $j++ )
		                    {    
		                        array_push( $tabMetaQuery, 
		                            array( 
		                                'key' => $tabCritereCourant['nomPostmeta'],
		                                'value' => $tabCritereCourant['valeurRecherche'][$j][0],
		                                'compare' => $operateur,
		                                'type' => $typeValeur
		                                )
		                        );  
		                    }
		                }
		            }
		            break;

		        case 'auteur':
		            $tailleTab = sizeof($tabCritereCourant['valeurRecherche']);
		            if ( $tailleTab!=0 )
		            {
		                $tabArgRecherche['author'] = '';
		                for ( $j=0; $j<$tailleTab; $j++ )
		                {
		                    $tabArgRecherche['author'] .= $tabCritereCourant['valeurRecherche'][$j][0];
		                    if ( $j+1 != $tailleTab )
		                        $tabArgRecherche['author'] .= ',';
		                }

		                // $tabArgRecherche['author'] = implode( ',', $tabCritereCourant['valeurRecherche'] );
		                $auteurUnique = true;
		                if ( $tailleTab==1 )
		                {
		                    // Un seul auteur selectionne : Nous sommes dans les archives d'un auteur
		                    $parametrePourlien = 'ta=' . $tabCritereCourant['valeurRecherche'][0][0];
		                }
		            }     
		            break;

		        case 'role':
		            if ( sizeof($tabCritereCourant['valeurRecherche'])!=0 && !$auteurUnique && !in_array('defaut', $tabCritereCourant['valeurRecherche']) )
		            {
		                if ( $typeRecherche == 'postType' )
		                {       
		                    // Recupere les ID des utilisateurs ayant comme role
		                    for ( $j=0; $j<sizeof($tabCritereCourant['valeurRecherche']); $j++ )
		                    {
		                        if ( $tabCritereCourant['valeurRecherche'][$j][0] != 'all' )
		                        {
		                            $tabArg['role'] = $tabCritereCourant['valeurRecherche'][$j][0];
		                            $tabArg['fields'] = 'ID';
		                            $tabIdUser = array_merge( $tabIdUser, get_users( $tabArg ) );
		                        }
		                    }
		                    $tabArgRecherche['author'] = implode( ',', $tabIdUser );
		                }
		                else if ( $typeRecherche == 'user' )
		                {
		                    array_push( $tabMetaQuery, 
		                        array( 
		                            'key' => $wpdb->prefix . 'capabilities',
		                            'value' => '"('.str_replace($tabCritere['separateurValeurGet'], '|', $tabCritereCourant['valeurRecherche'][0][0]).')"',
		                            'compare' => 'REGEXP'
		                            )
		                    );  
		                }
		            }             
		            break;

		        case 'daterange' :
		            // var_dump($tabCritereCourant['valeurRecherche']);
		            $tailleTab = sizeof($tabCritereCourant['valeurRecherche']);
		            if ( $tailleTab!=0 )
		            {
		                $tabDate = explode( '_', $tabCritereCourant['valeurRecherche'][0][0] );
		                // var_dump($tabDate);
		                list( $jourAfter, $moisAfter, $anneeAfter ) = explode( '-', $tabDate[0] );
		                list( $jourBefore, $moisBefore, $anneeBefore ) = explode( '-', $tabDate[1] );
		                array_push( $tabDateQuery,
		                    array(
		                        'after'    => array(
		                            'year'  => $anneeAfter,
		                            'month' => $moisAfter,
		                            'day'   => $jourAfter,
		                        ),
		                        'before'    => array(
		                            'year'  => $anneeBefore,
		                            'month' => $moisBefore,
		                            'day'   => $jourBefore,
		                        ),
		                        'inclusive' => true,
		                    )
		                );            
		            }              
		            break;

		        default :
		            break;
		    }
		}

		// Critere supplementaire pour la partie alerte mail 
		// Recupere les elements datant de la veille
		if ( $tabArgs['activationFiltreAlerte'] )
		{
		    $dateJmoins1 = new DateTime();
		    $dateJmoins1->modify('-1 days');
		    $tabArgRecherche['date_query'] = array(
		                'year'  => $dateJmoins1->format( 'Y' ),
		                'month' => $dateJmoins1->format( 'n' ),
		                'day'   => $dateJmoins1->format( 'j' ),
		        );
		}

		// Finalisation des criteres
		$tabArgRecherche['posts_per_page'] = $posts_per_page;
		$tabArgRecherche['meta_query'] = $tabMetaQuery;
		$tabArgRecherche['meta_query']['relation'] = 'AND';
		// $tabArgRecherche['relation'] = $tabCritere['relationPostmeta'];

		$tabArgRecherche['order'] 		= isset($tabCritere['order']) ? $tabCritere['order'] : 'DESC';
		$tabArgRecherche['orderby'] 	= isset($tabCritere['orderby']) ? $tabCritere['orderby'] : 'post_date';
		if ( isset($tabCritere['orderby_meta_key']) )	$tabArgRecherche['meta_key'] = $tabCritere['orderby_meta_key'];

		$tabArgRecherche['tax_query'] 	= $taxQuery;
		$tabArgRecherche['paged']		 = $paged;
		// $tabArgRecherche['order'] = $order;

		//n_print( $tabArgRecherche, 'tabArgRecherche avant filterMetaQuerySearchEngine');
		$tabArgRecherche = apply_filters( 'filterMetaQuerySearchEngine', $tabArgRecherche );
		$tabArgRecherche = apply_filters( 'filterQuerySearchEngine', $tabArgRecherche );

		//n_print( $tabArgRecherche, 'tabArgRecherche');

		if ( $typeRecherche == 'postType' )
		{
		    // Recherche sur un custom post type
		    $queryPost = new WP_Query($tabArgRecherche); 
/*		    
$ret = '';
$glue = ' , ';

foreach ($tabArgRecherche as $item) 
{
    if (is_array($item)) 
    {
        foreach ($item as $item2) 
        {
	        if (is_array($item2)) 
    		{
    			foreach ($item2 as $item3) 
        		{
					if (is_array($item3)) 
    				{
    					$ret .= implode($item3, $glue) . $glue;
    				}
    				else $ret .= $item3 . $glue;
    			}
    		}
    		else $ret .= $item2 . $glue;
    	}
    } 
    else 
    {
        $ret .= $item . $glue;
    }
}

$ret = substr($ret, 0, 0-strlen($glue));
wp_mail("dev@6tem9.com","test",$tabArgRecherche['orderby']." Last SQL-Query: {$queryPost->request}"
		    	.'\n<br>'
		    	.$ret
		    );
*/
//wp_mail("dev@6tem9.com","test",$tabCritere['orderby_meta_key'].'\n'.$tabCritere['orderby'].'\n'.$tabArgRecherche['orderby'].'\n'." Last SQL-Query: {$queryPost->request}");

		    $tabRetour['queryPost'] = $queryPost;
		    $totalPage = $queryPost->max_num_pages;
		    
		    return $queryPost;
		}
		else if ( $typeRecherche == 'user' )
		{
		    // Calcul du debut de la plage d'utilisateur a recuperer
		    $offset = ($posts_per_page * ($paged - 1));

		    // Personnalisation de la requete : Ajout
		    add_action( 'pre_user_query', 'fModificationQueryUser' );

		    // Recherche dans les utilisateurs de WordPress
		    $objUsersQuery = new WP_User_Query( $tabArgRecherche );
		    $totalPage = ceil($objUsersQuery->total_users/$posts_per_page); // calcul du nombre de pages 
		    $objUsersQuery->totalPage = $totalPage;
		    
		    // Personnalisation de la requete : Suppression
		    remove_action( 'pre_user_query', 'fModificationQueryUser' );
		    return $objUsersQuery;
		}
	}
}

require_once  get_template_directory() . '/inc/searchEngine/class/searchEngineMap.class.php';
// require_once  get_template_directory() . '/inc/searchEngine/class/searchEngineList.class.php';
?>