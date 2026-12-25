<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    COMPOSANT : MES COMMANDES MEMBRE (/mes-commandes/)
// =    (Shortcode [mes_commandes_membre])
// =
// ==========================================================

class cViewCommandesMembre
{
    public function __construct()
    {
        add_shortcode( 'mes_commandes_membre', [ $this, 'renderPage' ] );
    }

    public function renderPage() : string
    {
        if ( ! is_user_logged_in() ) {
            return '<div class="td-notice is-error">Veuillez vous connecter pour consulter vos commandes.</div>';
        }

        $commandes    = cCommande::getCommandesMembre( get_current_user_id() );
        $showConfirm  = ( ( $_GET['confirmation'] ?? '' ) === '1' );

        ob_start();
        ?>
        <div class="d-flex flex-column gap-4">
            <header class="td-page-banner td-page-banner-mint">
                <div>
                    <h1 class="td-headline-lg mb-1">Mes Commandes</h1>
                    <p class="td-body-md td-text-muted mb-0">Suivez vos achats directs effectués sur Giftoom et leurs numéros de suivi.</p>
                </div>
                <a href="<?php echo esc_url( home_url( '/mes-proches/' ) ); ?>" class="td-btn td-btn-tadaam flex-shrink-0">
                    <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">redeem</span>
                    <span>Trouver un cadeau</span>
                </a>
            </header>

            <?php if ( $showConfirm ) : ?>
                <div class="td-notice is-success mb-0">
                    Merci ! Votre commande a bien été enregistrée. L'artisan partenaire va préparer votre colis.
                </div>
            <?php endif; ?>

            <?php if ( empty( $commandes ) ) : ?>
                <div class="td-empty-card">
                    <span class="material-symbols-outlined td-text-muted" style="font-size: 44px;" aria-hidden="true">shopping_bag</span>
                    <h2 class="td-title-lg mb-0">Aucune commande pour le moment</h2>
                    <p class="td-body-md td-text-muted mb-2">Lorsque vous achetez un cadeau en vente directe sur Giftoom, vous pourrez suivre son expédition ici.</p>
                    <a href="<?php echo esc_url( home_url( '/mes-proches/' ) ); ?>" class="td-btn td-btn-mint">Découvrir mes recommandations</a>
                </div>
            <?php else : ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach ( $commandes as $cmd ) :
                        $oProd = new cProduit( [ 'ID' => $cmd->getProduitId() ] );
                        $oPro  = new cPartenairePro( [ 'ID' => $cmd->getVendeurId() ] );
                        $thumb = get_the_post_thumbnail_url( $cmd->getProduitId(), 'thumbnail' );
                        $shop  = $oPro->getCompanyName() !== '' ? $oPro->getCompanyName() : 'Boutique partenaire';
                        $badge = match ( $cmd->getStatut() ) {
                            'paid'      => 'td-badge-gold-solid',
                            'shipped'   => 'td-badge-primary',
                            'delivered' => 'td-badge-mint',
                            'refunded'  => 'td-badge-coral',
                            default     => 'td-badge-neutral',
                        };
                    ?>
                        <article class="td-card p-4">
                            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                                <div class="d-flex align-items-center gap-3 min-w-0">
                                    <?php if ( $thumb ) : ?>
                                        <img src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( $oProd->getTitre() ); ?>" class="td-thumb-pro">
                                    <?php else : ?>
                                        <div class="td-thumb-pro d-flex align-items-center justify-content-center td-text-muted">
                                            <span class="material-symbols-outlined" aria-hidden="true">redeem</span>
                                        </div>
                                    <?php endif; ?>
                                    <div class="min-w-0">
                                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                            <span class="td-label-sm td-text-muted" style="font-family: var(--td-font-mono);">#<?php echo esc_html( $cmd->getReference() ); ?></span>
                                            <span class="td-body-sm td-text-muted"><?php echo esc_html( $cmd->getDateCreated() ); ?></span>
                                            <?php if ( $cmd->isModeDemo() ) : ?>
                                                <span class="td-badge td-badge-neutral" style="font-size: 10px; padding: 2px 6px;">Démo</span>
                                            <?php endif; ?>
                                        </div>
                                        <h2 class="td-title-md mb-0 text-truncate"><?php echo esc_html( $oProd->getTitre() ?: 'Cadeau Giftoom' ); ?></h2>
                                        <p class="td-body-sm td-text-muted mb-0"><?php echo esc_html( $shop ); ?></p>
                                    </div>
                                </div>

                                <div class="d-flex flex-wrap align-items-center gap-3">
                                    <span class="td-badge <?php echo esc_attr( $badge ); ?>"><?php echo esc_html( $cmd->getStatutLabel() ); ?></span>
                                    <span class="td-title-lg td-text-secondary td-tabular"><?php echo esc_html( number_format( $cmd->getMontantTtc(), 2, ',', ' ' ) ); ?> €</span>
                                    <?php if ( $cmd->getNumeroSuivi() !== '' ) : ?>
                                        <span class="td-badge td-badge-neutral" style="font-family: var(--td-font-mono);">Suivi : <?php echo esc_html( $cmd->getNumeroSuivi() ); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        <?php
        return (string) ob_get_clean();
    }
}

new cViewCommandesMembre();
