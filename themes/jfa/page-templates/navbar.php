<nav id="menuPublic"	class="navbar sticky-top  navbar-expand-lg  shadow-0" 
		 >
	<?php get_template_part( 'page-templates/menu' ); ?>
</nav>


<script>
    let menu = document.getElementById('menuPublic');
    let offset = menu.offsetHeight;
    window.onscroll = function() {
        if (window.scrollY > offset-15) 
        {
            menu.classList.add("sticky");
            $("#menuPublic").addClass("scrolled");

        } 
        else if(window.scrollY < offset-20) {
            menu.classList.remove("sticky");
            $("#menuPublic").removeClass("scrolled");
        }
    }
</script>
