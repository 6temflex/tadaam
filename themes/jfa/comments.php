<?php
// VU MODELE
global $user_identity;



$nbCommentAuteurAttente = $wpdb->get_var( 'SELECT COUNT(comment_ID) FROM '.$wpdb->comments.' WHERE comment_author_email = "'.$commenter['comment_author_email'].'" and  comment_approved = "0" and comment_post_ID = '.get_the_ID().'');
$nbCommentValide = get_comments_number (get_the_ID());
$nbTotalComment = $nbCommentAuteurAttente + $nbCommentValide;

if ( comments_open() )
{
?>
    <div class="row m-">
        <div class="col-md-12">
            <div class="collapse clear mb-2<?php echo isset($_GET['replytocom']) && $_GET['replytocom'] != '' ? ' show' : ''; ?>" id="collapseAvis">
                <div id="respond" class="card card-block noshadow b-1 grey lighten-5 p-2">

                    <a class="btn-close m-0 noshadow" data-toggle="collapse" href="#collapseAvis" aria-expanded="false" aria-controls="collapseAvis"><i class="close fa fa-times"></i></a>

                    <ul id="notificationErrorComment" class="notification-error hidden"></ul>

                    <form id="sendComment" method="post" action="<?php echo get_template_directory_uri() . '/inc/ajaxForm/writeComment.php'; ?>">
    <?php                        
                        if ( is_user_logged_in() )
                        {
    ?>
                            <p class="logged-in-as">
    <?php
                                # -------------------------------------------------
                                # Logged as
                                # -------------------------------------------------
                                echo sprintf('Connect&eacute; en tant que <a href="%1$s">%2$s</a> | <a href="%3$s" title="Log out of this account">Se d&eacute;connecter</a>',
                                    get_home_url() . '/fiche-utilisateur/', $user_identity, wp_logout_url( apply_filters( 'the_permalink', get_permalink() )) );
    ?>
                            </p>
    <?php                                                         
                        }
    ?>                        
                        <p class="small text-muted">Votre adresse e-mail ne sera pas publi&eacute;e sur le site.</p>
                        <p class="comment-reply-title bloc-title mb-0"><?php comment_form_title( 'Votre avis', 'Répondre à %s' ); ?><small><?php cancel_comment_reply_link( ' | Annuler la réponse' ); ?></small></p>
    <?php
    //                    if ( $post->post_type == CPT_Professionnel::fGetSlug() /*'professionnel-jardin'*/ )
    //                    {
    ?>                    

                            
                    <div class="row">                                      
                        <div class="col-md-6">
                            
    <?php
    //                    }

                        if ( !is_user_logged_in() )
                        {
    ?>                                                  
                            <div class="row ">                                      
                                <div class="col-md-12">
                                    <div class="md-form">
                                        <input type="text" id="prenom" name="prenom" required="required" class="form-control">
                                        <label for="prenom">Votre pr&eacute;nom / pseudonyme <span class="red-text">*</span></label>
                                    </div>
                                </div>
                            </div>                  
    <?php
                        }

                        if ( !is_user_logged_in() )
                        {
    ?>                                       
                            <div class="row mb-1">                                      
                                <div class="col-md-12">
                                    <div class="md-form">
                                        <input type="text" id="email" name="email" required="required" class="form-control">
                                        <label for="email">Votre adresse e-mail <span class="red-text">*</span></label>
                                    </div>  
                                </div>   
                            </div>  
    <?php
                        }
    ?>  
                            <div class="row mb-1">                                      
                                <div class="col-md-12">
                                    <div class="md-form">
                                        <input type="text" id="city" name="city" required="required" class="form-control">
                                        <label for="city">Votre ville <span class="red-text">*</span></label>
                                    </div>
                                </div>
                            </div>
                        </div>
                                                  
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-12">                                 
                                    <div class="md-form">
                                        <label for="message">Votre message <span class="red-text">*</span></label>
                                        <textarea type="text" id="message" name="message" required="required" class="form-control" rows="7"></textarea>

                                    </div>
                                </div>
                            </div>
                            <div class="row">                                      
                               <div class="col-md-3">
                                    <input id="rateValue" name="rateValue" required="required" type="hidden" class="form-control" value="" />
                                    <label for="rateValue">Note <span class="red-text">*</span></label>
                                </div>
                               <div class="col-md-9">
                                    <div id="sendRating" class="rating mb-2 inline-block">
                                        <span class="star"></span>
                                        <span class="star"></span>
                                        <span class="star"></span>
                                        <span class="star"></span>
                                        <span class="star"></span>
                                    </div>
                                </div>
                            </div>   
                                           
                            
                        
                            <div class="row">
                                <div class="col-md-12">
<?php
                                if ( isset($_GET['replytocom']) && $_GET['replytocom'] != '' )
                                {
?>
                                    <input type="hidden" name="replyto" value="<?php echo $_GET['replytocom']; ?>" />
<?php                                
                                }                                
?>                        
                                <input id="postID" name="postID" type="hidden" value="<?php echo $post->ID; ?>" />
                                <button id="submitComment" type="submit" class="btn btn-frp2i ml-0">Valider votre commentaire</button>
                                </div>
                            </div>
                        </div> 
                    </div>                       
                    </form>
                </div>  
            </div>  
        </div>
    </div>
<?php
}

?>
<?php
$tabComments = get_comments( array('status' => 'approve','comment_approved' => '1', 'post_id' => $post->ID ) );
$nbTotalComment = count($tabComments);

if( $nbTotalComment > 0)
{
?> 
    <div id="containerComments">
<?php     
       // $tabComments = get_comments(array('post_id' => $post->ID, 'status' => 'approve', 'orderby' => 'comment_date_gmt', 'order' => 'DESC', 'number' => 10));
        wp_list_comments( 'type=comment&callback=fCommentList&per_page=10&page=1', $tabComments );
?>
    </div>
<?php
    if ( $nbTotalComment > 10 )
    {
?>        
        <div id="containerMoreComments" class="row wow fadeIn mb-2" data-wow-delay="0.2s">
            <div class="offset-3 offset-md-2 col-9 col-md-10 text-center">
                <button id="moreComments" class="btn btn-sm btn-block btn-white m-0 noshadow waves-effect waves-light" data-postid="<?php echo $post->ID; ?>" data-page="1" data-postperpage="10"><i class="fa fa-plus left" aria-hidden="true"></i>Afficher plus de commentaires</button>
            </div>
        </div>
<?php            
    }
}
?>
