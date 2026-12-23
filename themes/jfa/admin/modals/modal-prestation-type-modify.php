<?php
    global $post, $wpdb;

    $initialPost = $post;

    $current_user           = wp_get_current_user();
    $author_id              = $current_user->ID;
    //$custom_author                 = get_user_meta($author_id );

    setlocale(LC_TIME, "fr_FR");
    date_default_timezone_set('Europe/Paris');

    //$timestamp  = time() + 3600*(1+date("I"));
    $now_date   = date("Y-m-d");
    $now_time   = date("H:i:s");


    //$tablePays = $wpdb->prefix.'pays';

    //$pays = $wpdb->get_results("SELECT * FROM $tablePays ORDER BY nomPays" );   
?>
    <div class="modal fade modal-ext" id="modal-prestation-type-modify" tabindex="-1" role="dialog" aria-labelledby="modal-prestation-type-modify" aria-hidden="true">
        <div class="modal-dialog  modal-notify" role="document">
            <div class="modal-content">
                <div class="modal-header elegant-color white-text pb-1" id="modal-prestation-type-modify-header-principal" >
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h3>MODIFIER LE TYPE & SOUS-TYPE PRESTATION</h3>
                </div>
                <form   id="formPrestationTypeModify" 
                        name="formPrestationTypeModify" 
                        method="post" 
                        action="<?php echo plugins_url()."/6tem9pcn/ajax/prestations/formPrestationTypeModify.php"; ?>"  autocomplete="off">
                    <div class="modal-body">
                        <input type="hidden" id="prestationID"  name="prestationID"     value="">
                        <input type="hidden" id="author_id"  name="author_id"     value="<?php echo $author_id; ?>">
                        <input type="hidden" id="redirectTo"    name="redirectTo"       value="<?php echo get_home_url()."/".CPT_Prestataire::fGetSlug(); ?>">


                        <div class="alert alert-danger" role="alert">
                          <h4 class="alert-heading">Vous allez modifier le type et le sous-type de cette prestation</h4>
                          <p>Attention : cela remettra à zéro le choix du prestataire ainsi que tous les montants et commissions </p>
                        </div>




<?php 
                        // ------------------------------------
                        // type presta
                        // ------------------------------------       
                        $taxCategories = 'type-prestataire';
                        $tabAllTerms = get_terms(array('taxonomy' => $taxCategories, 'hide_empty' => true , "parent" => 0));
?>                                          <div class="row">   
                            <div class="form-group mt-0 col-md-6 col-12">   
                            <label for="demandeTypePrestation" class=""><?php _e("Type de prestation","6tem9conciergerie");?></label>             
                                <select name="demandeTypePrestation" id="demandeTypePrestation" class="custom-select custom-select-sm">
                                    <option value="0"><?php _e("Choisir un type de prestation","6tem9conciergerie"); ?></option>
<?php

                                    # --------------------------------------------------------------------
                                    if ( !empty($tabAllTerms) && ! is_wp_error( $tabAllTerms ) ) 
                                    {
                                        $tabIdTerms = array();
                                        if ( sizeof($tabAllTerms) > 0 )
                                        {

                                            foreach( $tabAllTerms as $category )
                                            {
                                                if (!$category->isOccupe)
                                                {
?> 
                                                    <option value="<?php echo $category->term_id; ?>">
                                                        <?php 
                                                            echo ucfirst(strtolower( $category->name) ); 
                                                        ?>
                                                    </option>
<?php                                                    
                                                }    
                                            }
                                        }
                                    }
?> 
                                    <option value="0"><?php _e("Autre","6tem9conciergerie"); ?></option>
                                </select>
                            </div>

                             <div id="formDemandeTypeSecondaire" class="form-group mt-0 col-md-6 col-12 "> 
                                <div id="formDemandeTypeSecondaireValue"></div>
                             </div>
                         </div>



                    </div>

                    <div class="modal-footer text-xs-center">
                        <input type="hidden" name="idUser" value="<?php echo $current_user->ID; ?>" /> 
                        <button id="submitFormPrestationTypeModify" type="submit" class="btn btn-yellow ml-0 mr-1 toggle-disabled" >Valider</button>
                        <button class="btn btn-white m-0 noshadow" data-dismiss="modal">Annuler</button>
                    </div>  
                </form>
            </div>

        </div>
    </div>


<?php
$post = $initialPost;
?>    