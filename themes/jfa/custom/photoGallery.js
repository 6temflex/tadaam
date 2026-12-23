$(document).ready(function(){

    if ( $("#mdb-lightbox-ui").length )
    {
        // Load the lightbox on the page
        $("#mdb-lightbox-ui").load( document.location.origin + "/wp-content/themes/conciergerie/mdb-addons/mdb-lightbox-ui.html");

        // Initialize photoswipe
        var openPhotoSwipe = function(e) {
            var pswpElement = document.querySelectorAll('.pswp')[0];

            // Build items array
            var items = new Array();
            $(".galleryImage").each(function() {
                items.push({
                    src: $(this).val(), 
                    w: $(this).attr('data-width'),
                    h: $(this).attr('data-height')
                });
            });
            
            if ( $(".openGallery").hasClass('carousel-item') )
                var position = $(".openGallery.active").find('.galleryImage').attr('data-position');
            else
            {
                var position = $(e.currentTarget).data('position');
            }

            // define options (if needed)
            var options = {
                     // history & focus options are disabled on CodePen        
                history: false,
                focus: false,
                index: parseInt(position),
                showAnimationDuration: 0,
                hideAnimationDuration: 0
                
            };
            
            var gallery = new PhotoSwipe( pswpElement, PhotoSwipeUI_Default, items, options);
            $('#header > .navbar').hide();
            
            gallery.init();

            gallery.listen('destroy', function() { $('#header > .navbar').show(); });

        };

        // Open photoswipe on button click
        $('.openGallery').on('click', function(e) {
            openPhotoSwipe(e);
        });
        // console.dir(document.getElementsByClassName('openGallery.active'));
        // document.getElementsByClassName('openGallery.active').onclick = openPhotoSwipe;
    }
});