<?php
/**
 * Page introuvable.
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="page wrap-text" aria-labelledby="titre-404">
	<header class="page-head">
		<p class="label">Page introuvable</p>
		<h1 id="titre-404" class="page-title">Cette page a pris un raccourci<span class="accent" aria-hidden="true">.</span></h1>
		<p class="page-lead">Poursuivez votre visite sereinement en accédant directement à nos espaces essentiels ou à votre bilan personnalisé offert :</p>
	</header>
	<nav class="related" aria-label="Pages principales">
		<ul>
			<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Retour à l'accueil <?php echo mib_icon( 'arrow' ); // phpcs:ignore ?></a></li>
			<li><a href="<?php echo esc_url( home_url( '/diagnostic/' ) ); ?>"><strong>Estimer mes gains de temps (Diagnostic offert)</strong> <?php echo mib_icon( 'arrow' ); // phpcs:ignore ?></a></li>
			<?php foreach ( mib_cfg( 'expertises' ) as $mib_slug => $mib_e ) : ?>
				<li><a href="<?php echo esc_url( mib_expertise_url( $mib_slug ) ); ?>"><?php echo esc_html( $mib_e['title'] ); ?> <?php echo mib_icon( 'arrow' ); // phpcs:ignore ?></a></li>
			<?php endforeach; ?>
		</ul>
	</nav>
</section>
<?php
get_footer();
