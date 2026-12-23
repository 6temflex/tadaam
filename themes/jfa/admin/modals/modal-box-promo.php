<?php
    global $post, $wpdb,$tabMesCentres;

    $current_user           = wp_get_current_user();
    $author_id              = $current_user->ID;
    $custom_author          = get_user_meta($author_id );

    setlocale(LC_TIME, "fr_FR");
    date_default_timezone_set('Europe/Paris');

?>
     <div class="modal fade modal-ext" id="modal-box-promo" tabindex="-1" role="dialog" aria-labelledby="modal-box-promo" aria-hidden="true">
        <div class="modal-dialog  modal-notify" role="document">
            <div class="modal-content  p-2">
                <div class="row">
                    <div class="col-12 ml-0 pl-0 b-0">
                        <form id="formAddAbo" method="post" action="<?php echo plugins_url()."/6tem9pcn/ajax/box/updatePromo.php"; ?>"  autocomplete="off">
                            <div class="modal-body ">
                                <!-- <input type="hidden" id="clientID"      name="clientID"         value="<?php //echo $post->ID; ?>"> -->
                                <input type="hidden" id="leBoxID"       name="leBoxID"          value="<?php //echo $author_id; ?>">
                                <input type="hidden" id="redirectTo"    name="redirectTo"       value="<?php echo get_permalink($post->ID);  ?>">
                                <h2 class="">Choisir la promotion pour le Box <span id="lename"></span></h2><hr>
                                <p>Le tarif normal est <span id="lettc"></span>€</p>

                                <div class="md-form row p-0 m-0 my-3">
                                    <div class="col-12 p-0 pr-1 m-0">
                                        <label for="promoPourcent">Promo en % (0 si rien) <span class="deep-orange-text">*</span></label>
                                        <input  placeholder="Promo en % (0 si rien)" 
                                                type    = "text" 
                                                name    = "promoPourcent" 
                                                id      = "promoPourcent" 
                                                class   = "form-control mt-0" 
                                                value   = "" 
                                                >
                                    </div>
                                    <div class="col-12 p-0 pr-1 m-0">
                                        <label for="promoMontant">Promo en Montant (0 si rien) <span class="deep-orange-text">*</span></label>
                                        <input  placeholder="Choisir la date" 
                                                type    = "text" 
                                                name    = "promoMontant" 
                                                id      = "promoMontant" 
                                                class   = "form-control mt-0 " 
                                                value   = "" 
                                                >
                                    </div>
                                </div>
                            </div>

                            <div class="modal-footer text-xs-center py-2 ">
                                <input type="hidden" name="idUser" value="<?php echo $current_user->ID; ?>" /> 
                                <button class="btn btn-white m-0 noshadow" data-dismiss="modal">Annuler</button>
                                <button id="submitAddAbo" type="submit" class="btn btn-yellow ml-1  toggle-disabled" >Valider la promo</button>
                            </div>  
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>

<script >
    if ( $('#formAddAbo').length )
    {       

        // Application de $.validate sur les formulaires
        form = $('#formAddAbo').validate({
            ignore: '', // For hidden fields to be controlled                
            onfocusout:
                function(element){
                    if ( !this.checkable(element) ) 
                    {
                        this.element(element);
                    }
                },
            rules: {
                
            },
            messages: {
                
            },
            errorPlacement: function(error, element){
            },
            highlight: function(element){
            },
            success: function(element){
            },
            invalidHandler: function(form, validator) {
            },
            submitHandler: function(form) {     
                
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    beforeSend: function() {
                       
                    },
                    error: function(resultError) {
                       
                    },
                    success: function(data) {
                        //console.log(data);
                        var theAlert = $('#formResult').prepend(data.message);
                        if (data.success )
                        {
                            window.location.href = data.redirectTo;
                        }
                       
                        return false;
                    }    

                });                 
            }
        });

        $('form#formAddAbo').submit(function(e){
           e.preventDefault();
           //alert('prevent submit');             
        });
    }
</script>