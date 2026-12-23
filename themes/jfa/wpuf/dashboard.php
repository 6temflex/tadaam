<!-- <h2 class="page-head">
    <span class="colour"><?php printf( __( "%s's Dashboard", 'wpuf' ), $userdata->user_login ); ?></span>
</h2> --><?php /**/ ?>

<?php //if ( wpuf_get_option( 'show_post_count', 'wpuf_dashboard', 'on' ) == 'on' ) { ?>
    <!-- <div class="post_count"> --><?php //printf( __( 'You have created <span>%d</span> %s', 'wpuf' ), $dashboard_query->found_posts, $post_type_obj->label ); ?><!-- </div> -->
<?php //} /**/ ?>

<?php //do_action( 'wpuf_dashboard_top', $userdata->ID, $post_type_obj ) ?>

<?php if ( $dashboard_query->have_posts() ) { ?>

<?php
    // n_print ( $dashboard_query);
    $featured_img = wpuf_get_option( 'show_ft_image', 'wpuf_dashboard' );
    $featured_img_size = wpuf_get_option( 'ft_img_size', 'wpuf_dashboard' );
    $charging_enabled = wpuf_get_option( 'charge_posting', 'wpuf_payment' );
?>
    <style>
        .table-admin > thead > tr > th.action{width:12%;}
        .table-admin .picture{width:10%;}
        .table-admin > tbody > tr > td {
          vertical-align: middle;
        }
    </style>

<?php
       //show delete success message
        if ( isset( $_GET['msg'] ) && $_GET['msg'] != '' ) 
        {
            $type = isset( $_GET['type'] ) && $_GET['type'] != '' ? $_GET['type'] : '';

            $texteInfo =  '';
   
            $tab_texteInfo['actualite-pro']['added'] 			= 'Votre actualité a été supprimée';
            $tab_texteInfo['actualite-pro']['deleted'] 			= 'Votre actualité a été ajoutée';
            $tab_texteInfo['actualite-pro']['updated'] 			= 'Votre actualité a été mise à jour.';

            // $tab_texteInfo[CPT_Professionnel::fGetSlug()]['added'] 	= 'La fiche professionnelle a été ajoutée.';
            // $tab_texteInfo[CPT_Professionnel::fGetSlug()]['deleted'] 	= 'La fiche professionnelle a été supprimée.';
            // $tab_texteInfo[CPT_Professionnel::fGetSlug()]['updated'] 	= 'La fiche professionnelle a été mise à jour';

            // $tab_texteInfo[CPT_Vitrine::fGetSlug()]['added'] 	= 'La fiche vitrine a été ajoutée.';
            // $tab_texteInfo[CPT_Vitrine::fGetSlug()]['deleted'] 	= 'La fiche vitrine a été supprimée.';
            // $tab_texteInfo[CPT_Vitrine::fGetSlug()]['updated'] 	= 'La fiche vitrine a été mise à jour';
            //$tab_texteInfo['pret-jardin']['added'] 				= 'Votre annonce de prêt de jardin a été ajoutée';
            //$tab_texteInfo['pret-jardin']['deleted'] 			= 'Votre annonce de prêt de jardin a été supprimée.';
            //$tab_texteInfo['pret-jardin']['updated'] 			= 'Votre annonce de prêt de jardin a été mise à jour';
            //$tab_texteInfo['annonce-jardinier']['added'] 		= 'Votre annonce de recherche de jardin a été ajoutée.';
            //$tab_texteInfo['annonce-jardinier']['deleted'] 		= 'Votre annonce de recherche de jardin a été supprimée';
            //$tab_texteInfo['annonce-jardinier']['updated'] 		= 'Votre annonce de recherche de jardin a été mise à jour';
            //$tab_texteInfo['echange-graines']['added'] 			= 'Votre annonce d\'échange de graines a été ajoutée.';
            //$tab_texteInfo['echange-graines']['deleted'] 		= 'Votre annonce d\'échange de graines a été supprimée.';
            //$tab_texteInfo['echange-graines']['updated'] 		= 'Votre annonce d\'échange de graines a été mise à jour';
            //$tab_texteInfo['accessoire-velo']['added'] 			= 'Votre annonce d\'accessoire a été ajoutée.';
            //$tab_texteInfo['accessoire-velo']['deleted'] 		= 'Votre annonce d\'accessoire a été supprimée.';
            //$tab_texteInfo['accessoire-velo']['updated'] 		= 'Votre annonce d\'accessoire a été mise à jour';
			// ---------------------------------------------------
			// SORTIE VELO
			// ---------------------------------------------------			
            // $tab_texteInfo[CPT_SortieVelo::fGetSlug()]['added'] 		= 'Votre annonce de sortie a été ajoutée.';
            // $tab_texteInfo[CPT_SortieVelo::fGetSlug()]['deleted'] 		= 'Votre annonce de sortie a été supprimée.';
            // $tab_texteInfo[CPT_SortieVelo::fGetSlug()]['updated'] 		= 'Votre annonce de sortie a été mise à jour';
			// ---------------------------------------------------
			// ANNONCE EQUIPEMENT VELO
			// ---------------------------------------------------			
            // $tab_texteInfo[CPT_AnnonceEquipement::fGetSlug()]['added'] 		= 'Votre annonce de sortie a été ajoutée.';
            // $tab_texteInfo[CPT_AnnonceEquipement::fGetSlug()]['deleted'] 		= 'Votre annonce de sortie a été supprimée.';
            // $tab_texteInfo[CPT_AnnonceEquipement::fGetSlug()]['updated'] 		= 'Votre annonce de sortie a été mise à jour';
            // ---------------------------------------------------
            // CONTACTS
            // ---------------------------------------------------          
            $tab_texteInfo[CPT_RevendeurContact::fGetSlug()]['added']           = 'Votre contact de sortie a été ajouté.';
            $tab_texteInfo[CPT_RevendeurContact::fGetSlug()]['deleted']        = 'Votre contact de sortie a été supprimé.';
            $tab_texteInfo[CPT_RevendeurContact::fGetSlug()]['updated']        = 'Votre contact de sortie a été mis à jour';

            $texteInfo = $tab_texteInfo[$post_type][$_GET['msg']];                        
            

            if ( $type != '' && $post_type == $type || $type == '' )  /**/
                echo '<div class="alert alert-success" role="alert">' . $texteInfo . '</div>';/**/
        }
?>
    <div class="table-responsive">
        <table class="table table-hover table-admin nm-bottom <?php echo $post_type; ?>">
        <thead>
            <!-- <tr class="thead-inverse"> -->
            <tr>
<?php
/**/
                # ----------
                # Image à la une
                if ( 'on' == $featured_img && $post_type != 'annonce-jardinier'  && $post_type != 'echange-graines' ) 
                    echo '<th class="text-center picture hidden-xs-down"><i class="fa fa-lg fa-picture-o"></i></th>';

                echo '<th>' . __( 'Title', 'wpuf' ) . '</th>'; # Titre

                if ( $post_type == 'actualite-pro' )
                {
                    echo '<th>' . __( 'Date', 'wpuf' ) . '</th>'; # Date
                    echo '<th>' . __( 'Statut', 'wpuf' ) . '</th>'; # Statut
                }
                else if ( $post_type == 'echange-graines' )
                {
                    // echo '<th>Recherche</th>';
                    // echo '<th>Donne ou échange</th>';
                    echo '<th>' . __( 'Date', 'wpuf' ) . '</th>'; # Date
                    echo '<th>' . __( 'Statut', 'wpuf' ) . '</th>'; # Statut
                }
                // else if ( $post_type == CPT_Professionnel::fGetSlug() /*'professionnel-jardin'*/)
                // {
                //     echo '<th class="text-center">Abonnement</th>';
                //     echo '<th class="text-center">Affichage public</th>';
                // }
                // else if ( $post_type == CPT_Professionnel::fGetSlug())
                // {
                //     echo '<th class="text-center">Abonnement</th>';
                //     echo '<th class="text-center">Affichage public</th>';
                // }
                
                
                
                // else if ( $post_type == 'pret-jardin' )
                // {
                //     echo '<th>Surface pr&ecirc;t&eacute;e</th>';                 
                //     echo '<th>' . __( 'Date', 'wpuf' ) . '</th>'; # Date
                //     echo '<th>' . __( 'Statut', 'wpuf' ) . '</th>'; # Statut
                // }
                // else if ( $post_type == 'annonce-jardinier' )
                // {
                //     echo '<th>Surface recherch&eacute;e</th>';                 
                //     echo '<th>' . __( 'Date', 'wpuf' ) . '</th>'; # Date
                //     echo '<th>' . __( 'Statut', 'wpuf' ) . '</th>'; # Statut
                // }

                do_action( 'wpuf_dashboard_head_col', $args );

                # ----------
                # Paiement
                if ( 'yes' == $charging_enabled ) 
                    echo '<th>' . __( 'Payment', 'wpuf' ) . '</th>';

                # ----------
                # Options
                echo '<th class="action text-center">' . __( 'Actions', 'wpuf' ) . '</th>';
?>                
            </tr>
        </thead>

        <tbody>
<?php
            global $post, $wpdb;
            $dateNow = new DateTime( 'now' );

            while ( $dashboard_query->have_posts() ) {
                $dashboard_query->the_post();
                $show_link = !in_array( $post->post_status, array('draft', 'future', 'pending') );
                $custom = get_post_custom( $post->ID );

                $disableEditPending = wpuf_get_option( 'disable_pending_edit', 'wpuf_dashboard', 'on' );
                $editPage = (int) wpuf_get_option( 'edit_page_id', 'wpuf_general' );
                $url = add_query_arg( array('pid' => $post->ID), get_permalink( $editPage ) );

                if ( $post->post_status == 'pending' && $disableEditPending == 'on' ) 
                {
                    $beginLinkEdit = '';
                    $endLinkEdit = '';
                }
                else
                {
                    $beginLinkEdit = '<a href="' . wp_nonce_url( $url, 'wpuf_edit' ) . '">';
                    $endLinkEdit = '</a>';
                }                  
?>
                <tr>
<?php 
                    if ( $post_type == 'pret-jardin' )
                    {
?>
                        <td class="text-center picture hidden-xs-down">
                            <!-- <a href="<?php echo get_edit_post_link( $postId, true); ?>"> -->
<?php                           
                            $shownImage = '';
                            $image1 = get_post_meta( $post->ID, 'image1', true );
                            $image2 = get_post_meta( $post->ID, 'image2', true );
                            $image3 = get_post_meta( $post->ID, 'image3', true );

                            if ( $image1 != '' )
                                $shownImage = $image1;
                            else if ( $image2 != '' )
                                $shownImage = $image2;
                            else if ( $image3 != '' )
                                $shownImage = $image3;                            

                            if ( $shownImage != '' )
                            {
                                $shownImageSrc = wp_get_attachment_image_src( $shownImage, array(120,90) );
                                printf( '%1$s<img src="%2$s" class="attachment-thumbnail wp-post-image img-thumbnail" />%3$s', $beginLinkEdit, $shownImageSrc[0], $endLinkEdit );
                            }
                            else
                            { 
                                printf( '%1$s<img src="%2$s" class="attachment-thumbnail wp-post-image img-thumbnail" alt="%3$s" title="%3$s" />%4$s', $beginLinkEdit, get_template_directory_uri() .'/img/no-image.png', __( 'No Image', 'wpuf' ), $endLinkEdit );
                            }
?>
                            <!-- </a> -->
                        </td>
<?php      
                    }
                    else if ( 'on' == $featured_img && $post_type != 'annonce-jardinier' && $post_type != 'echange-graines' ) 
                    { 
?>
                        <td class="text-center picture hidden-xs-down">
<?php

                            if ( has_post_thumbnail() ) 
                            {
                                $shownImageSrc = wp_get_attachment_image_src( get_post_thumbnail_id($post->ID), array(120,90) );
                                printf( '%1$s<img src="%2$s" class="attachment-thumbnail wp-post-image img-thumbnail" />%3$s', $beginLinkEdit, $shownImageSrc[0], $endLinkEdit );
                            }
                            else 
                            {
                                printf( '%1$s<img src="%2$s" class="attachment-thumbnail wp-post-image img-thumbnail" alt="%3$s" title="%3$s" />%4$s', $beginLinkEdit, get_template_directory_uri() .'/img/no-image.png' , __( 'No Image', 'wpuf' ), $endLinkEdit );
                            }
?>
                            <!-- </a> -->
                        </td>
<?php 
                    } 
?>
                    <td>
                        <?php echo $beginLinkEdit . get_the_title() . $endLinkEdit; ?>
                    </td>
<?php
                    # ---
                    # Show
                    
                    $buttonStatus = '';

                    if ( $post->post_status == 'publish' )
                    {
                        $attributeShowLink = 'href="' . get_permalink( $post->ID ) . '" target="_blank"';

                        $buttonStatus .= '&nbsp;<a type="button" ' . $attributeShowLink . ' class="btn btn-xxs btn-white noshadow">';
                        $buttonStatus .=     '<i class="fa fa-lg fa-eye" data-toggle="tooltip" data-placement="top" title="Voir sur le site"></i>';
                        $buttonStatus .= '</a>';
                    }

                    // if ( $post_type == 'actualite-pro' )
                    // {
                    //     // echo '<td>' . get_the_title( $custom['idFichePro'][0] ) . '</td>';
                    //     echo '<td>' . date_i18n( "d/m/Y", strtotime($post->post_date) ) . '</td>';
                    //     echo '<td>'; wpuf_show_post_status( $post->post_status ); echo $buttonStatus; echo '</td>';
                    // }
                    // else if ( $post_type == 'pret-jardin' || $post_type == 'annonce-jardinier' )
                    // {
                    //     $tabSurfacePartagee = wp_get_post_terms( $post->ID, 'surface-partagee' );
                    //     echo '<td>' . $tabSurfacePartagee[0]->name . '</td>';
                    //     echo '<td>' . date_i18n( "d/m/Y", strtotime($post->post_date) ) . '</td>';
                    //     echo '<td>'; wpuf_show_post_status( $post->post_status ); echo $buttonStatus; echo '</td>';
                    // }               
                    // else if ( $post_type == 'echange-graines' )
                    // {
                    //     // $termRecherche = wp_get_object_terms( $post->ID, 'type_graines_recherche' );
                    //     // $tabTermRecherche = '';
                    //     // if ( sizeof($termRecherche) > 0 )
                    //     // {
                    //     //     foreach ( $termRecherche as $term )
                    //     //         $tabTermRecherche[] = $term->name;
                    //     // }

                    //     // $termRecherche = wp_get_object_terms( $post->ID, 'type_graines_donne' );
                    //     // $tabTermDonne = '';
                    //     // if ( sizeof($termRecherche) > 0 )
                    //     // {
                    //     //     foreach ( $termRecherche as $term )
                    //     //         $tabTermDonne[] = $term->name;
                    //     // }

                    //     // echo '<td>' . implode(', ', $tabTermRecherche) . '</td>';
                    //     // echo '<td>' . implode(', ', $tabTermDonne) . '</td>';
                    //     echo '<td>' . date_i18n( "d/m/Y", strtotime($post->post_date) ) . '</td>';
                    //     echo '<td>'; wpuf_show_post_status( $post->post_status ); echo $buttonStatus; echo '</td>';
                    // }
                    
                    
                    do_action( 'wpuf_dashboard_row_col', $args, $post );

                    if ( $charging_enabled == 'yes' ) 
                    {
                        $order_id = get_post_meta( $post->ID, '_wpuf_order_id', true );
?>
                        <td>
<?php 
                            if ( $post->post_status == 'pending' && $order_id ) 
                            { 
?>
                                <a href="<?php echo trailingslashit( get_permalink( wpuf_get_option( 'payment_page', 'wpuf_payment' ) ) ); ?>?action=wpuf_pay&type=post&post_id=<?php echo $post->ID; ?>"><?php _e( 'Pay Now', 'wpuf' ); ?></a>
<?php 
                            } 
?>
                        </td>
<?php 
                    } 
?>
<?php
                        # ----------
                        # Options
?>
                        <td class="options text-center">
                            <ul>
<?php
                            if ( $post_type != CPT_RevendeurContact::fGetSlug()  )
                            {
?>      

                                <li>
                                        <a type="button" href="<?php echo get_permalink($post->ID); ?>" target="_blank" class="btn btn-xxs btn-white noshadow">
                                            <i class="fa fa-lg fa-eye" data-toggle="tooltip" data-placement="top" title="Visualiser"></i>
                                        </a>
                                    </li>
<?php
}
                            # ---
                            # Edit
                            if ( wpuf_get_option( 'enable_post_edit', 'wpuf_dashboard', 'yes' ) == 'yes' ) 
                            {
                                $disableEditPending = wpuf_get_option( 'disable_pending_edit', 'wpuf_dashboard', 'on' );
                                $editPage = (int) wpuf_get_option( 'edit_page_id', 'wpuf_general' );
                                $url = add_query_arg( array('pid' => $post->ID), get_permalink( $editPage ) );

                                if ( $post->post_status == 'pending' && $disableEditPending == 'on' ) 
                                {
                                    // don't show the edit link
                                }
                                else 
                                {
?>
                                    <li>
                                        <a type="button" href="<?php echo wp_nonce_url( $url, 'wpuf_edit' ); ?>" class="btn btn-xxs btn-white noshadow">
                                            <i class="fas fa-pencil-alt" data-toggle="tooltip" data-placement="top" title="Modifier"></i>
                                        </a>
                                    </li>
<?php
                                }
                            }

                            # ---
                            # Delete
                            if ( wpuf_get_option( 'enable_post_del', 'wpuf_dashboard', 'yes' ) == 'yes' /*&& $post_type!=CPT_Professionnel::fGetSlug()*/ /*'professionnel-jardin'*/ ) 
                            {
                                $deleteUrl = add_query_arg( array('action' => 'del', 'pid' => $post->ID) );
?>
                                <li>
                                    <a type="button" href="<?php echo get_home_url() . wp_nonce_url( $deleteUrl, 'wpuf_del' ) ?>" data-toggle="modal" data-target="#modalRemove-<?php echo $post_type; ?>" class="btn btn-xxs btn-white noshadow">
                                        <i class="fa fa-lg fa-times" data-toggle="tooltip" data-placement="top" title="Supprimer"></i>
                                    </a>
                                </li>
<?php 
                            } 
?>
                            </ul>
                        </td>
                </tr>
<?php
            }

            wp_reset_postdata();
?>

        </tbody>
    </table>
    </div>

    <div class="wpuf-pagination">
        <?php
        $pagination = paginate_links( array(
            'base'      => add_query_arg( 'pagenum', '%#%' ),
            'format'    => '',
            'prev_text' => __( '&laquo;', 'wpuf' ),
            'next_text' => __( '&raquo;', 'wpuf' ),
            'total'     => $dashboard_query->max_num_pages,
            'current'   => $pagenum,
            'add_args'  => false
        ) );

        if ( $pagination ) {
            echo $pagination;
        }
        ?>
    </div>

    <?php
} 
else 
{
    echo '<p class="m-0 text-muted small">';

    // if ( $post_type_obj->name == 'pret-jardin' || $post_type_obj->name == 'annonce-jardinier' || $post_type_obj->name == 'echange-graines' || $post_type_obj->name == CPT_SortieVelo::fGetSlug() || $post_type_obj->name == CPT_AnnonceEquipement::fGetSlug() )
    // {
    //     echo 'Vous n’avez pas encore publié d’annonce.'; 
    // }
    // else if ( $post_type_obj->name == CPT_Professionnel::fGetSlug() /*'professionnel-jardin'*/ )
    //     echo 'Vous n’avez pas encore de fiche professionnelle.'; 
    // else if ( $post_type_obj->name == CPT_Professionnel::fGetSlug()     )
    //     echo 'Vous n’avez pas encore de fiche professionnelle.'; 
    if ( $post_type_obj->name == CPT_RevendeurContact::fGetSlug()     )
        echo 'Vous n’avez pas encore renseigné de contact.'; 
    else if ( $post_type_obj->name == 'actualite-pro' )
        echo 'Vous n’avez pas encore d\'actualité professionnelle.'; 

    echo '</p>';

    do_action( 'wpuf_dashboard_nopost', $userdata->ID, $post_type_obj );
}

do_action( 'wpuf_dashboard_bottom', $userdata->ID, $post_type_obj );