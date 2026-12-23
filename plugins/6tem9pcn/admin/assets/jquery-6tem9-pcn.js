jQuery(document).ready(function($){





    $('.deletePost').unbind();
    $('.deletePost').on('click', function(event) {
        event.preventDefault();
        var txt = $(this).data('txtprompt') + '<input type="hidden" id="idpost" name="idpost" value="' + $(this).data('idpost') + '" />';
        var nonce = $(this).data('nonce');
        
        $.prompt(txt,{ 
            buttons:{Supprimer:true, Annuler:false},
            close: function(e,v,m,f){
                if(v)
                {
                    console.log(f.idpost)
                    console.log('lancement ajax suppresion post')
                    $.ajax({
                        url: '/wp-content/plugins/6tem9pcn/admin/ajax/deletePost.php',
                        data: "idpost=" + f.idpost + "&nonce=" + nonce,
                        method: "POST",
                        dataType: 'json',
                        error: function(){
                            var i = $("span[data-idpost='" + f.idpost + "']").find('i');
                            i.removeClass('fa-circle-o-notch fa-spin');
                            i.addClass('fa-trash');
                           // console.log('idpost'+f.nonce);
                            alert('Erreur lors de la suppression du post !')
                        },
                        beforeSend: function(jqXHR, settings){
                            var i = $("span[data-idpost='" + f.idpost + "']").find('i');
                            i.removeClass('fa-trash');
                            i.addClass('fa-circle-o-notch fa-spin');
                        },
                        success: function(data, textStatus, jqXHR){ 
                            var i = $("span[data-idpost='" + f.idpost + "']").find('i');
                            // console.log('success')
                            if ( data['code']=='success' )
                            {
                                $("span[data-idpost='" + f.idpost + "']").remove();
                                $('#site_' + f.idpost).css('background-color', '#d9534f').delay('500').fadeOut('slow', function() {
                                    $('#site_' + f.idpost).remove();
                                });
                            }
                            else
                            {
                                i.removeClass('fa-circle-o-notch fa-spin');
                                i.addClass('fa-trash');
                                alert('Erreur lors de la suppression du post !')
                            }
                        }
                    });                                    
                }                        
            }
        });            
    });

});