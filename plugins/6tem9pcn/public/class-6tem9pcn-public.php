<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @link       http://www.6tem9.com
 * @since      1.0.0
 *
 * @package    6tem9pcn
 * @subpackage 6tem9pcn/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    6tem9pcn
 * @subpackage 6tem9pcn/public
 * @author     6tem9 <contact@6tem9.com>
 */
class PCN6tem9_Public {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of the plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name = "6tem9pcn", $version = "1" ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;

	}

	/**
	 * Register the stylesheets for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in 6tem9pcn_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The 6tem9pcn_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/6tem9pcn-public.css', array(), $this->version, 'all' );
		wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/6tem9reservation.js', array( 'jquery' ), $this->version, false );

	}

	/**
	 * Register the JavaScript for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in 6tem9pcn_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The 6tem9pcn_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/6tem9pcn-public.js', array( 'jquery' ), $this->version, false );
		
		//wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/6tem9reservation.js', array( 'jquery' ), $this->version, false );
		
		//wp_register_script( 'custom-front-js', get_template_directory_uri() . '/custom/reservation.6tem9.js', array( 'jquery', 'mdb', 'bootstrap' ), rand(1, 15000), true );

	}

	/**
	 * Charge un template différent de liste de contenus après un infinite scroll
	 * 
	 * @since   1.0.0
	 * @param 	int $userID Identifiant user
	 */
	public function fInfiniteScrollContent( $query, $postType, $displayType='gallery' )
	{
		global $post;
		$html = '';

		# Update the list of messages
		if ( $query->have_posts() )
		{										    	
			$i = 0;

			while ($query->have_posts()) : $query->the_post();
				
				# ----------------
				# Actualités professionnelles

				if ( $displayType == 'gallery' )
				{
					# Hide some posts for responsive
					if ( $i == 1 )
						$hiddenClass = 'hidden-sm-down ';
					else if ( $i > 1 )
						$hiddenClass = 'hidden-md-down ';
					else
						$hiddenClass = '';

					if ( $i < ($query->post_count - 1) )
						$margin = ' mb-r';
					else
						$margin = '';

					if ( $postType == 'actualite-pro' )
					{
						$html .= '<div class="' . $hiddenClass . 'col-md-5' . $margin . '">';
						$html .=		'<div class="view overlay hm-white-slight noshadow">';

			        	if ( has_post_thumbnail( $post->ID ) )
			                $html .= get_the_post_thumbnail($post->ID, 'medium_landscape', array('class' => 'img-fluid img-thumbnail noshadow', 'title'=> trim(strip_tags($post->post_title)), 'alt'=> trim(strip_tags($post->post_title)))); 
			            else
			            	$html .= '<img class="img-fluid img-thumbnail noshadow" src="' . get_template_directory_uri().'/img/noImage.png' . '" alt="' . get_the_title() . '">';
						
						$html .= '<a href="' . get_the_permalink() . '" title="' . get_the_title() . '">';
		                $html .= 	'<div class="mask waves-effect waves-light"></div>';
		                $html .= '</a>';

						$html .= '</div>';
						$html .= '</div>';

			            $html .= '<div class="' . $hiddenClass . 'col-md-7">';
			            $html .= '<h2 class="card-title mt-0"><a href="' . get_the_permalink() . '" title="' . get_the_title() . '">' . get_the_title() . '</a></h2>';
			            $html .=    '<p class="small text-muted text-uppercase">';
			            $html .=    fAfficherInfosPost(
											array(
												'date' => true, 
												'dateFormat' => 'd/m/Y', 
												'idPost' => $post->id,
												'before' => '', 
												'after' => ''
											)
										); 

			            $html .=    '</p>';

			            $html .= '<p class="card-text">';
			            	
			            if ( $post->post_excerpt != '' )
			            	$html .= $post->post_excerpt;
			            else
							$html .= fDebutTexte(20, $post->post_content);

			            $html .= '</p>';

			            $html .= '</div>';
			        }

			        # ----------------
					# Produits
					
			        else if ( $postType == 'product' )
			        {
			        	ob_start();
			        	wc_get_template_part( 'content', 'product' );
			        	$html .= ob_get_contents();
						ob_end_clean();
			        }

			        # ----------------
					# Evenements
					
			        else if ( $postType == 'evenements-jardin' )
			        {			        	
			        	ob_start();
			        	wc_get_template_part( 'page-templates/content-evenements-jardin' );
			        	$html .= ob_get_contents();

						ob_end_clean();
			        }

			        # ----------------
					# Evenements
					
			        else if ( $postType == 'fiches-pratiques' )
			        {			        	
			        	ob_start();
			        	wc_get_template_part( 'page-templates/content-fiches-pratiques' );
			        	$html .= ob_get_contents();

						ob_end_clean();
			        }

			        # ----------------
					# Annonces
					
			        else if ( $postType == 'pret-jardin' )
		        	{
		        		ob_start();
			        	get_template_part( 'page-templates/content-pret-jardin' );
			        	$html .= ob_get_contents();
						ob_end_clean();
					}
					else if ( $postType == 'echange-graines' )
					{
						ob_start();
				    	get_template_part( 'page-templates/content-echange-graines' );
				    	$html .= ob_get_contents();
						ob_end_clean();
					}	
					else if ( $postType == 'annonce-jardinier' )
					{
						ob_start();
				    	get_template_part( 'page-templates/content-annonce-jardinier' );
				    	$html .= ob_get_contents();
						ob_end_clean();
					}
					else if ( $postType == CPT_SortieVelo::fGetSlug() )
					{
						ob_start();
				    	get_template_part( 'page-templates/content-sortie-velo' );
				    	$html .= ob_get_contents();
						ob_end_clean();
					}
					else if ( $postType == 'accessoire-velo' )
					{
						ob_start();
				    	get_template_part( 'page-templates/content-accessoire-velo' );
				    	$html .= ob_get_contents();
						ob_end_clean();
					}
					else if ( $postType == CPT_AnnonceEquipement::fGetSlug() )
		        	{
		        		ob_start();
			        	get_template_part( 'page-templates/content-'.CPT_AnnonceEquipement::fGetSlug() );
			        	$html .= ob_get_contents();
						ob_end_clean();
					}
					else if ( $postType == CPT_AnnonceEmploi::fGetSlug() )
		        	{
		        		ob_start();
			        	get_template_part( 'page-templates/content-'.CPT_AnnonceEmploi::fGetSlug() );
			        	$html .= ob_get_contents();
						ob_end_clean();
					}
					else if ( $postType == CPT_POI::fGetSlug() )
		        	{
		        		ob_start();
			        	get_template_part( 'page-templates/content-'.CPT_POI::fGetSlug() );
			        	$html .= ob_get_contents();
						ob_end_clean();
					}
					else if ( $postType == CPT_Revendeur::fGetSlug() )
		        	{
		        		ob_start();
			        	get_template_part( 'page-templates/content-'.CPT_Revendeur::fGetSlug() );
			        	$html .= ob_get_contents();
						ob_end_clean();
					}
					else if ( $postType == CPT_Chemin::fGetSlug() )
		        	{
		        		ob_start();
			        	get_template_part( 'page-templates/content-'.CPT_Chemin::fGetSlug() );
			        	$html .= ob_get_contents();
						ob_end_clean();
					}
					else if ( $postType == CPT_Annonce::fGetSlug() )
		        	{
		        		ob_start();
			        	get_template_part( 'page-templates/content-'.CPT_Annonce::fGetSlug() );
			        	$html .= ob_get_contents();
						ob_end_clean();
					}
					else if ( $postType == CPT_Mairie::fGetSlug() )
		        	{
		        		ob_start();
			        	get_template_part( 'page-templates/content-'.CPT_Mairie::fGetSlug() );
			        	$html .= ob_get_contents();
						ob_end_clean();
					}
					else if ( $postType == CPT_Centre::fGetSlug() )
		        	{
		        		ob_start();
			        	get_template_part( 'page-templates/content-'.CPT_Centre::fGetSlug() );
			        	$html .= ob_get_contents();
						ob_end_clean();
					}
					else if ( $postType == CPT_Centre::fGetSlug() )
		        	{
		        		ob_start();
			        	get_template_part( 'page-templates/content-'.CPT_Client::fGetSlug() );
			        	$html .= ob_get_contents();
						ob_end_clean();
					}
					else if ( $postType == CPT_RDV::fGetSlug() )
		        	{
		        		ob_start();
			        	get_template_part( 'page-templates/content-'.CPT_RDV::fGetSlug() );
			        	$html .= ob_get_contents();
						ob_end_clean();
					}
					else if ( $postType == CPT_PlanDiet::fGetSlug() )
		        	{
		        		ob_start();
			        	get_template_part( 'page-templates/content-'.CPT_PlanDiet::fGetSlug() );
			        	$html .= ob_get_contents();
						ob_end_clean();
					}
					
					else if ( $postType == CPT_Itineraire::fGetSlug() )
		        	{
		        		ob_start();
			        	get_template_part( 'page-templates/content-'.CPT_Itineraire::fGetSlug() );
			        	$html .= ob_get_contents();
						ob_end_clean();
					}
					else if ( $postType == CPT_GrandItineraire::fGetSlug() )
		        	{
		        		ob_start();
			        	get_template_part( 'page-templates/content-'.CPT_GrandItineraire::fGetSlug() );
			        	$html .= ob_get_contents();
						ob_end_clean();
					}
					else if ( $postType == CPT_BOX::fGetSlug() )
		        	{
		        		ob_start();
			        	get_template_part( 'page-templates/content-'.CPT_BOX::fGetSlug() );
			        	$html .= ob_get_contents();
						ob_end_clean();
					}

					else if ( $postType == CPT_Centre::fGetSlug() )
		        	{
		        		ob_start();
			        	get_template_part( 'page-templates/content-'.CPT_Centre::fGetSlug() );
			        	$html .= ob_get_contents();
						ob_end_clean();
					}
		        	$i++;
		        }
		        else if ( $displayType == 'table' )
		        {
		        	if ( $postType == 'pret-jardin' )
		        	{
		        		ob_start();
			        	get_template_part( 'page-templates/content-pret-jardin-table' );
			        	$html .= ob_get_contents();
						ob_end_clean();
					}	
					else if ( $postType == 'annonce-jardinier' )
					{
						ob_start();
				    	get_template_part( 'page-templates/content-annonce-jardinier-table' );
				    	$html .= ob_get_contents();
						ob_end_clean();
					}
					else if ( $postType == 'echange-graines' )
					{
						ob_start();
				    	get_template_part( 'page-templates/content-echange-graines-table' );
				    	$html .= ob_get_contents();
						ob_end_clean();
					}
					else if ( $postType == CPT_SortieVelo::fGetSlug() )
					{
						ob_start();
				    	get_template_part( 'page-templates/content-sortie-velo-table' );
				    	$html .= ob_get_contents();
						ob_end_clean();
					}
					else if ( $postType == 'accessoire-velo' )
					{
						ob_start();
				    	get_template_part( 'page-templates/content-accessoire-velo-table' );
				    	$html .= ob_get_contents();
						ob_end_clean();
					}
					else if ( $postType == CPT_AnnonceEquipement::fGetSlug() )
		        	{
		        		ob_start();
			        	get_template_part( 'page-templates/content-'.CPT_AnnonceEquipement::fGetSlug()-table );
			        	$html .= ob_get_contents();
						ob_end_clean();
					}
					else if ( $postType == CPT_AnnonceEmploi::fGetSlug() )
		        	{
		        		ob_start();
			        	get_template_part( 'page-templates/content-'.CPT_AnnonceEmploi::fGetSlug()-table );
			        	$html .= ob_get_contents();
						ob_end_clean();
					}
					else if ( $postType == CPT_POI::fGetSlug() )
		        	{
		        		ob_start();
			        	get_template_part( 'page-templates/content-'.CPT_POI::fGetSlug()-table );
			        	$html .= ob_get_contents();
						ob_end_clean();
					}
					else if ( $postType == CPT_Revendeur::fGetSlug() )
		        	{
		        		ob_start();
			        	get_template_part( 'page-templates/content-'.CPT_Revendeur::fGetSlug()-table );
			        	$html .= ob_get_contents();
						ob_end_clean();
					}
					if ( $postType == CPT_Chemin::fGetSlug() )
		        	{
		        		ob_start();
			        	get_template_part( 'page-templates/content-'.CPT_Chemin::fGetSlug()-table );
			        	$html .= ob_get_contents();
						ob_end_clean();
					}
					else if ( $postType == CPT_Annonce::fGetSlug() )
		        	{
		        		ob_start();
			        	get_template_part( 'page-templates/content-'.CPT_Annonce::fGetSlug()-table );
			        	$html .= ob_get_contents();
						ob_end_clean();
					}
					else if ( $postType == CPT_Mairie::fGetSlug() )
		        	{
		        		ob_start();
			        	get_template_part( 'page-templates/content-'.CPT_Mairie::fGetSlug()-table );
			        	$html .= ob_get_contents();
						ob_end_clean();
					}
					else if ( $postType == CPT_Centre::fGetSlug() )
		        	{
		        		ob_start();
			        	get_template_part( 'page-templates/content-'.CPT_Centre::fGetSlug()-table );
			        	$html .= ob_get_contents();
						ob_end_clean();
					}
					else if ( $postType == CPT_Client::fGetSlug() )
		        	{
		        		ob_start();
			        	get_template_part( 'page-templates/content-'.CPT_Client::fGetSlug()-table );
			        	$html .= ob_get_contents();
						ob_end_clean();
					}
					else if ( $postType == CPT_RDV::fGetSlug() )
		        	{
		        		ob_start();
			        	get_template_part( 'page-templates/content-'.CPT_RDV::fGetSlug()-table );
			        	$html .= ob_get_contents();
						ob_end_clean();
					}
					else if ( $postType == CPT_PlanDiet::fGetSlug() )
		        	{
		        		ob_start();
			        	get_template_part( 'page-templates/content-'.CPT_PlanDiet::fGetSlug()-table );
			        	$html .= ob_get_contents();
						ob_end_clean();
					}
					else if ( $postType == CPT_Itineraire::fGetSlug() )
		        	{
		        		ob_start();
			        	get_template_part( 'page-templates/content-'.CPT_Itineraire::fGetSlug()-table );
			        	$html .= ob_get_contents();
						ob_end_clean();
					}
					else if ( $postType == CPT_GrandItineraire::fGetSlug() )
		        	{
		        		ob_start();
			        	get_template_part( 'page-templates/content-'.CPT_GrandItineraire::fGetSlug()-table );
			        	$html .= ob_get_contents();
						ob_end_clean();
					}
					else if ( $postType == CPT_BOX::fGetSlug() )
		        	{
		        		ob_start();
			        	get_template_part( 'page-templates/content-'.CPT_BOX::fGetSlug()-table );
			        	$html .= ob_get_contents();
						ob_end_clean();
					}
					else if ( $postType == CPT_Centre::fGetSlug() )
		        	{
		        		ob_start();
			        	get_template_part( 'page-templates/content-'.CPT_Centre::fGetSlug()-table );
			        	$html .= ob_get_contents();
						ob_end_clean();
					}
		        }

			endwhile;												            
		}

		return $html;
	}

}
