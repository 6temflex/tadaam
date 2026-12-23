<?php
/*
Template Name: Espace Client / Modifier mot de passe
*/# ---------
# Protection 
# ---------
include( 'redirection.php' );
include( 'header-admin.php' ); 
add_action( 'wp_enqueue_scripts', 'fRegisterAdminFront' );
global $monClientID ,  $moiClient;
global $post;

// _---------------------------------------_
// - PROTECTION
// _---------------------------------------_
// if (!$menu_client|| $monClientID == "" || $monClientID <1 ) 
// {
//     die("Page indisponible");
// }

# ---------------------------------------------------------------
# Scripts
# ---------------------------------------------------------------
setlocale(LC_TIME, "fr_FR");
date_default_timezone_set('Europe/Paris');

?>

<?php

$titlePage = $post->post_title;

/*
    <div class="container-flex">

    <div class="main-back pt-6 pb-3 bb-1">
        <div class="container  container-page">

                <div class="row">

                    <div class="col-12 col-lg-3">
                        <?php include( 'admin/menu.php' ); ?> 
                    </div>
                    <div class="col-12 col-lg-9">
*/
?>                    
                        <div class="row zoneTitreClient ">
                            <div class="col-12">                              
                                <h3 class="float-center bold"><?php echo "Modification de mes accès";//$titlePage; ?>
                                </h3>
                            </div>
                        </div>
<?php
                        // ----------------------------
                        // CONTENU
                        // ----------------------------
?>
                    <form  id="formModifyPassword" 
                        name="formModifyPassword" 
                        class="needs-validation" 
                        method="post" 
                        action="<?php echo plugins_url()."/6tem9pcn/ajax/utilisateurs/modifyPassword.php"; ?>"  autocomplete="off">

                        <div class="row ">
<?php
                            // ----------------------------
                            // COLONNE DE GAUCHE
                            // ----------------------------
?>
                            <div class="col-md-7 col-12 bg-white rounded ">
                                <div class="content bg-white rounded p-2">                                    
                                    <div class="card-body">
                                        <h5 class="card-title mb-1">Mes données de connexion</h5>
                                        <p class="muted-text text-black-50">Veuillez saisir votre nouveau mot de passe, pour des raisons de sécurité de vos données personnelles il doit être assez complexe en contant des lettres, des chiffres et au moins un caractère spécial.</p>
                                                                                                   
                                        <input  type="hidden" 
                                                id="clientMajID"           
                                                name="clientMajID"              
                                                value="<?php echo $monClientID; ?>">
                                        <input  type="hidden" id="idUser" name="idUser" value="<?php echo $current_user->ID; ?>" />
                                        <input  type="hidden" id="redirectTo" name="redirectTo" value="<?php echo get_page_link( get_page_by_path('modifier-le-mot-de-passe', OBJECT, 'page')->ID  ); ?>" />
                                        <input  type="hidden" 
                                                id="modifyPasswordUserID"           
                                                name="modifyPasswordUserID"              
                                                value="<?php echo $current_user->ID; ?>">
                                             
                                        <div class="row mb-1">
                                            <div class="col">
                                                <div data-mdb-input-init class="form-outline">
                                                    <input  type  = "password" 
                                                            id    = "modifyPassword1"
                                                            name  = "modifyPassword1"
                                                            class = "form-control modifyPassword" 
                                                            value = ""
                                                            required
                                                            />
                                                    <label class="form-label" for="modifyPassword1">Nouveau mot de passe *</label>
                                                </div>        
                                            </div>
                                            <div class="col">
                                                <div data-mdb-input-init class="form-outline">
                                                    <input  type="password" 
                                                            id="modifyPassword2" 
                                                            name="modifyPassword2" 
                                                            class="form-control modifyPassword"  
                                                            value=""
                                                            required
                                                        />
                                                    <label class="form-label" for="modifyPassword2">Confirmer le mot de passe *</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="zonePasswordSame"></div>
<?php
                                    // ----------------------------
                                    // VALIDER
                                    // ----------------------------
?>
                                    <div class=" text-xs-center text-end py-1"  id="reservation-choixBox-zoneSubmit">
                                        <button id      ="modifyPassword-submit" 
                                                disabled 
                                                name    ="modifyPassword-submit" 
                                                class   ="btn btn-amber ml-0 mr-1 toggle-disabled" 
                                                data-mdb-ripple-init
                                                ><?php _e("Valider le changement","conciergerie"); ?></button>
                                    </div>  
                                </div>   
                            </div>
<?php
                            // ----------------------------
                            // COLONNE DE DROITE
                            // ----------------------------
?>
                            <div class="col-md-5 col-12  ">
                                
                                    
                            </div>
                        </div>
                    </form>
  
                    </div> 
                </div>

            </div>
            
        </div>       




                            
    <?php get_footer(); ?>
</div>

<script>

    $('.modifyPassword').on("blur",function()
    {
        p1 = $('#modifyPassword1').val().trim(); 
        p2 = $('#modifyPassword2').val().trim(); 
        // console.log(p1);
        // console.log(p2);
        if (p1 != p2)
        {
            $('#zonePasswordSame').html('<div data-mdb-alert-init class="alert alert-warning" role="alert" data-mdb-color="warning">Les mots de passe sont différents</div>');
            $('#modifyPassword-submit').enable(false);
        }
        else
        {
            if (p1.length < 8)
            {
                $('#zonePasswordSame').html('<div data-mdb-alert-init class="alert alert-warning" role="alert" data-mdb-color="warning">Le mot de passe saisi est trop court (minimum 8 caractères)</div>');
                $('#modifyPassword-submit').enable(false);
            }
            else
            {
                var number = /([0-9])/;
                var alphabets = /([a-zA-Z])/;
                var special_characters = /([~,!,@,#,$,%,^,&,*,-,_,+,=,?,>,<])/;
                if (p1.match(number) && p1.match(alphabets) && p1.match(special_characters)) 
                {
                    $('#zonePasswordSame').html('<div data-mdb-alert-init class="alert alert-success" role="alert" data-mdb-color="success">Votre mot de passe est assez fort</div>');
                    $('#modifyPassword-submit').enable(true);
                }
                else 
                {
                    $('#zonePasswordSame').html('<div data-mdb-alert-init class="alert alert-warning" role="alert" data-mdb-color="warning">Attention, le mot de passe doit contenir des lettres, des chiffres et au moins un caratère spécial</div>');
                    $('#modifyPassword-submit').enable(false);
                }
            }
        }
    });
/*********************************************************
     * MODIFIER UN CLIENT
     *
     * @since    1.0.0
     **********************************************************/  
    if ( $('#formModifyPassword').length )
    {
         
        // Application de $.validate sur les formulaires
        form = $('#formModifyPassword').validate({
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
               // alert('oui');
                $.ajax({
                    url: form.action,
                    type: form.method,
                    data: $(form).serialize(),
                    beforeSend: function() {
                       
                    },
                    error: function(resultError) {
                       

                    },
                    success: function(data) {
                        $('#formModifyPassword-submit').html('En cours de traitement, veuillez patienter');
                        $('#formModifyPassword-submit').removeAttr('disabled');
                        console.log(data);
                        if (data.success )
                        {
                            var theAlert = $('#zonePasswordSame').html('<div class="alert alert-info mb-2">Le mot de passe a bien été modifié. Redirection dans 2 secondes</div>');
                            window.location.href = data.redirectTo;                            
                        }
                        else
                            var theAlert = $('#modal-modify-client-header-principal').prepend('<div class="alert alert-danger mb-2">Il y a une erreur de saisie, veuillez recommencer.</div>'); 
                    }      
                });
            }
        });
    }

</script>


