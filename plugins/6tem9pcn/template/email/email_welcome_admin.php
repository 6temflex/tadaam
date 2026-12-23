<?php 

if ( in_array('pro', $tabRole) )
{
?>	
	<b>Nouveau Professionnel</b>
<?php	
}
else
{
?>
	<b>Nouveau membre</b>
<?php
}
?>
<br /><br />
<p>
	<ul>
		<li>Prénom : <?php echo stripslashes( $user->first_name ); ?></li>
		<li>Nom : <?php echo stripslashes( $user->last_name ); ?></li>
		<li>E-mail : <?php echo $userEmail; ?></li>
	</ul>
</p>
<p>
	<a href="<?php echo get_author_posts_url( $user_id ); ?>">Voir son profil public</a><br />
	<a href="<?php echo get_edit_profile_url( $user_id ); ?>">Gérer son profil</a>
</p>