(function( $ ){
    $(document).ready(function(){ 

        // ==================================================================================================================================
        // Definition des evenements d'ajout et de suppression 
        
        var uploader ;
            
        $('.lienAjoutFichier').on('click', function(event) {
            event.preventDefault();
            nomVariable = $(this).data('nomvariable');
            titreFenetre = $(this).data('titrefenetre');
            texteBouton = $(this).data('textebouton');
            idPost = $(this).data('idpost');
            
            // Si l'uploader a déjà été créé, on le ré-ouvre
            if (uploader) {
                uploader.open();
                return;
            }
     
            // On hérite de wp.media object
            uploader = wp.media.frames.file_frame = wp.media({
                title: titreFenetre,
                button: {
                    text: texteBouton
                },
                multiple: false
            });
     
            // Le choix d'un fichier entraine la mise a jour des postmeta contenant l'URl et l'ID du fichier
            uploader.on('select', function() {
                fichierSelectionne = uploader.state().get('selection').first().toJSON();
                
                $.ajax({
                    type: "POST",
                    url: objectCustomJsAdmin.absoluteUrl + 'ajax/attacherFichier.php',
                    data: "urlFichierSelectionne=" + fichierSelectionne.url + "&nomVariable=" + nomVariable+ "&idFichierSelectionne=" + fichierSelectionne.id+ "&idPost=" + idPost,
                    dataType: 'json',
                    async: false,
                    success: function(data){
                        
                        $('#' + nomVariable + "UrlFichierAttache").val(data['urlFichierSelectionne']);
                        $('#' + nomVariable + "NonAttache").fadeOut('200', function(){
                        $('#' + nomVariable + "Lien").empty().append(data['titreFichier']);
                        $('#' + nomVariable + "Url").empty().append( '<a href="' + data['urlFichierSelectionne'] + '" target="_blank"><i class="fa fa-external-link"></i></a>&nbsp;&nbsp;' + data['urlFichierSelectionne'] ) ;
                        $('#' + nomVariable + "Attache").fadeIn('200');
                }); 
                    }
                });         

                // $('#'+nomVariable+"NonAttache").fadeOut('200', function(){
                //     $('#'+nomVariable+"Lien").empty().append(fichierSelectionne.url);
                //     $('#'+nomVariable+"Attache").fadeIn('200');
                // });            
            });
     
            // On ouvre l'uploader dans une dialog
            uploader.open();
        });
        
        // Evenement sur la suppression du fichier
        // jQuery('.lienSuppressionFichier').click(function(event){
        $('.lienSuppressionFichier').on('click', function(event) {
            event.preventDefault();

            nomVariable = $(this).data('nomvariable');
            idPost = $(this).data('idpost');
               
            $.ajax({
                    type: "POST",
                    url: objectCustomJsAdmin.absoluteUrl + 'ajax/detacherFichier.php',
                    data: "nomVariable=" + nomVariable + "&idPost=" + idPost,
                    dataType: 'json',
                    async: true
            });     
                
            $('#' + nomVariable + "UrlFichierAttache").val('');
            $('#' + nomVariable + "Attache").fadeOut('200', function(){
                $('#' + nomVariable + 'NonAttache').fadeIn('200');
            });
        });

    });
})(jQuery);