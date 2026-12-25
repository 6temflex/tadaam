<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    COMPOSANT : TABLEAU DE BORD MEMBRE B2C
// =    (Shortcode [dashboard_membre] — fidèle à TableauDeBordMembre
// =    Desktop et Mobile dans Stitch)
// =
// ==========================================================

class cViewDashboardMembre
{
    public function __construct()
    {
        add_shortcode( 'dashboard_membre', [ $this, 'renderDashboard' ] );
    }

    /**
     * Calcule le nombre de jours avant la prochaine occurrence annuelle d'une date.
     * Retourne null si le timestamp est invalide.
     */
    private static function getDaysUntilNextOccurrence( int $timestamp ) : ?int
    {
        if ( $timestamp <= 0 ) {
            return null;
        }

        $tz         = wp_timezone();
        $today      = new DateTimeImmutable( 'today', $tz );
        $sourceDate = ( new DateTimeImmutable( '@' . $timestamp ) )->setTimezone( $tz );

        $month = (int) $sourceDate->format( 'n' );
        $day   = (int) $sourceDate->format( 'j' );
        $year  = (int) $today->format( 'Y' );

        // Gère le 29 février pour les années non bissextiles
        if ( $month === 2 && $day === 29 && ! checkdate( 2, 29, $year ) ) {
            $day = 28;
        }

        $candidate = $today->setDate( $year, $month, $day );
        if ( $candidate < $today ) {
            $nextYear = $year + 1;
            $nextDay  = ( $month === 2 && (int) $sourceDate->format( 'j' ) === 29 && ! checkdate( 2, 29, $nextYear ) ) ? 28 : (int) $sourceDate->format( 'j' );
            $candidate = $today->setDate( $nextYear, $month, $nextDay );
        }

        return (int) $today->diff( $candidate )->days;
    }

    /**
     * Retourne la liste triée des événements à venir pour un membre.
     *
     * @param cMembre $oMembre    Instance du membre connecté.
     * @param int     $windowDays Horizon en jours (0 = tous les événements triés).
     * @return array<int, array<string, mixed>>
     */
    public static function getUpcomingEvents( cMembre $oMembre, int $windowDays = 0 ) : array
    {
        $events = [];
        $proches = $oMembre->getMesProches();

        foreach ( $proches as $oProche ) {
            $prenom = $oProche->getPrenom();
            $nom    = $oProche->getNom();
            $full   = trim( $prenom . ' ' . $nom );
            $init   = mb_strtoupper( mb_substr( $prenom, 0, 1, 'UTF-8' ) . mb_substr( $nom, 0, 1, 'UTF-8' ), 'UTF-8' );
            if ( $init === '' ) {
                $init = 'P';
            }

            $shortlistCount = count( $oProche->getIdeesSauvegardees() );
            $age            = $oProche->getAge();

            // 1. Anniversaire principal
            $annivTs = $oProche->getDateAnniversaire();
            $days    = self::getDaysUntilNextOccurrence( $annivTs );
            if ( $days !== null && ( $windowDays <= 0 || $days <= $windowDays ) ) {
                $nextAge = ( $age !== null ) ? ( $age + ( $days > 0 ? 1 : 0 ) ) : null;
                $events[] = [
                    'proche_id'       => $oProche->getID(),
                    'prenom'          => $prenom,
                    'full_name'       => $full,
                    'initials'        => $init,
                    'title'           => 'Anniversaire de ' . $prenom . ( $nextAge !== null && $nextAge > 0 ? ', ' . $nextAge . ' ans' : '' ),
                    'days_left'       => $days,
                    'shortlist_count' => $shortlistCount,
                ];
            }

            // 2. Événements secondaires
            foreach ( $oProche->getAutresEvenements() as $evt ) {
                $evtTs    = isset( $evt['date'] ) ? (int) $evt['date'] : 0;
                $evtLabel = isset( $evt['label'] ) ? sanitize_text_field( (string) $evt['label'] ) : 'Événement';
                $evtDays  = self::getDaysUntilNextOccurrence( $evtTs );

                if ( $evtDays !== null && ( $windowDays <= 0 || $evtDays <= $windowDays ) ) {
                    $events[] = [
                        'proche_id'       => $oProche->getID(),
                        'prenom'          => $prenom,
                        'full_name'       => $full,
                        'initials'        => $init,
                        'title'           => $evtLabel . ' — ' . $prenom,
                        'days_left'       => $evtDays,
                        'shortlist_count' => $shortlistCount,
                    ];
                }
            }
        }

        usort( $events, function ( array $a, array $b ) : int {
            return $a['days_left'] <=> $b['days_left'];
        } );

        return $events;
    }

    /**
     * Génère l'affichage complet du Tableau de bord Membre (Desktop + Mobile).
     */
    public function renderDashboard() : string
    {
        if ( ! is_user_logged_in() ) {
            return '<div class="td-notice is-error">Veuillez vous connecter pour accéder à votre tableau de bord.</div>';
        }

        $user_id = get_current_user_id();
        $oMembre = new cMembre( [ 'ID' => $user_id ] );
        $budget  = $oMembre->getBudgetPreference();
        $prenom  = $oMembre->getFirstName() !== '' ? $oMembre->getFirstName() : wp_get_current_user()->display_name;

        $proches      = $oMembre->getMesProches();
        $totalProches = count( $proches );
        $allEvents    = self::getUpcomingEvents( $oMembre, 0 );
        $monthEvents  = array_filter( $allEvents, fn( array $e ) : bool => (int) $e['days_left'] <= 30 );
        $topEvents    = array_slice( $allEvents, 0, 2 );
        $nbMonth      = count( $monthEvents );

        // Collecte des dernières idées sauvegardées dans la Boîte à idées
        $savedIdeas = [];
        foreach ( $proches as $oProche ) {
            foreach ( array_reverse( $oProche->getIdeesSauvegardees() ) as $pid ) {
                if ( get_post_status( $pid ) !== 'publish' ) {
                    continue;
                }
                $savedIdeas[] = [
                    'produit'   => new cProduit( [ 'ID' => $pid ] ),
                    'proche_id' => $oProche->getID(),
                    'prenom'    => $oProche->getPrenom(),
                ];
                if ( count( $savedIdeas ) >= 4 ) {
                    break 2;
                }
            }
        }

        $budgetText = 'Budget ' . (int) $budget['min'] . ' € – ' . (int) $budget['max'] . ' €';
        $avatarPalette = [ 'td-initials-coral', 'td-initials-mint', 'td-initials-primary' ];

        ob_start();
        ?>
        <div class="d-flex flex-column gap-4">

            <!-- En-tête de bienvenue (Desktop >= 992px) -->
            <header class="td-welcome-banner d-none d-lg-flex">
                <div>
                    <h1 class="td-headline-lg mb-1">Bonjour <?php echo esc_html( $prenom ); ?></h1>
                    <p class="td-body-md td-text-muted mb-0">
                        <?php if ( $nbMonth > 0 ) : ?>
                            Vous avez <?php echo esc_html( $nbMonth ); ?> événement<?php echo $nbMonth > 1 ? 's' : ''; ?> à préparer ce mois-ci.
                        <?php elseif ( $totalProches === 0 ) : ?>
                            Ajoutez votre premier proche pour recevoir vos rappels et idées cadeaux sur-mesure.
                        <?php else : ?>
                            Tout est prêt ! Vos rappels automatiques veillent sur vos prochaines dates clés.
                        <?php endif; ?>
                    </p>
                </div>
                <a href="<?php echo esc_url( home_url( '/ajouter-un-proche/' ) ); ?>" class="td-btn td-btn-mint flex-shrink-0">
                    <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">person_add</span>
                    <span>+ Ajouter un proche</span>
                </a>
            </header>

            <!-- Carte d'accueil rapide (Mobile < 992px) -->
            <?php if ( ! empty( $topEvents ) ) : $firstEvt = $topEvents[0]; ?>
                <section class="d-lg-none">
                    <div class="td-welcome-banner p-3 flex-row align-items-center justify-content-between gap-2">
                        <div class="d-flex align-items-center gap-2 min-w-0">
                            <span class="td-step-icon td-step-icon-gold" style="width: 40px; height: 40px;">
                                <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">celebration</span>
                            </span>
                            <div class="text-truncate">
                                <h1 class="td-title-md mb-0 text-truncate"><?php echo esc_html( $firstEvt['title'] ); ?></h1>
                                <p class="td-body-sm td-text-muted mb-0 td-tabular">
                                    <?php echo $firstEvt['days_left'] === 0 ? "Aujourd'hui" : 'Dans ' . esc_html( $firstEvt['days_left'] ) . ' jour' . ( $firstEvt['days_left'] > 1 ? 's' : '' ); ?>
                                    &middot; <?php echo esc_html( $budgetText ); ?>
                                </p>
                            </div>
                        </div>
                        <a href="<?php echo esc_url( home_url( '/tadaam-resultats/?proche_id=' . $firstEvt['proche_id'] ) ); ?>" class="td-btn td-btn-tadaam td-btn-sm flex-shrink-0">
                            Giftoom !
                        </a>
                    </div>
                </section>
            <?php endif; ?>

            <!-- Bloc prioritaire : Prochains événements à ne pas manquer -->
            <section class="d-flex flex-column gap-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined" style="font-size: 22px; color: var(--td-warning);" aria-hidden="true">celebration</span>
                    <h2 class="td-headline-sm mb-0">Prochains événements à ne pas manquer</h2>
                </div>

                <?php if ( empty( $topEvents ) ) : ?>
                    <div class="td-card p-4 text-center d-flex flex-column align-items-center gap-2">
                        <span class="material-symbols-outlined td-text-muted" style="font-size: 36px;" aria-hidden="true">calendar_add_on</span>
                        <p class="td-body-md td-text-muted mb-1">Aucun événement programmé pour le moment.</p>
                        <a href="<?php echo esc_url( home_url( '/ajouter-un-proche/' ) ); ?>" class="td-btn td-btn-tadaam td-btn-sm">
                            <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">person_add</span>
                            <span>Ajouter mon premier proche</span>
                        </a>
                    </div>
                <?php else : ?>
                    <div class="row g-3">
                        <?php foreach ( $topEvents as $idx => $evt ) :
                            $isFirst   = ( $idx === 0 );
                            $cardClass = $isFirst ? 'td-event-card-gold' : 'td-event-card-mint';
                            $badgeCls  = $isFirst ? 'td-badge-gold-solid' : 'td-badge-primary';
                            $avtCls    = $isFirst ? 'td-initials-coral' : 'bg-white td-text-secondary border';
                            $daysText  = $evt['days_left'] === 0 ? "Aujourd'hui" : 'Dans ' . (int) $evt['days_left'] . ' jour' . ( $evt['days_left'] > 1 ? 's' : '' );
                            $subInfo   = $budgetText;
                            if ( $evt['shortlist_count'] > 0 ) {
                                $subInfo .= ' · ' . (int) $evt['shortlist_count'] . ' idée' . ( $evt['shortlist_count'] > 1 ? 's' : '' ) . ' en attente';
                            }
                        ?>
                            <div class="col-12 col-md-6">
                                <article class="<?php echo esc_attr( $cardClass ); ?> h-100 d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
                                    <div class="d-flex align-items-center gap-3 min-w-0">
                                        <div class="td-initials-avatar <?php echo esc_attr( $avtCls ); ?>"><?php echo esc_html( $evt['initials'] ); ?></div>
                                        <div class="min-w-0">
                                            <span class="td-badge <?php echo esc_attr( $badgeCls ); ?> td-tabular mb-1"><?php echo esc_html( $daysText ); ?></span>
                                            <h3 class="td-title-md mb-0 text-truncate"><?php echo esc_html( $evt['title'] ); ?></h3>
                                            <p class="td-body-sm td-text-muted mb-0"><?php echo esc_html( $subInfo ); ?></p>
                                        </div>
                                    </div>
                                    <a href="<?php echo esc_url( home_url( '/tadaam-resultats/?proche_id=' . $evt['proche_id'] ) ); ?>" class="td-btn td-btn-tadaam flex-shrink-0">
                                        <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">redeem</span>
                                        <span>Giftoom !</span>
                                    </a>
                                </article>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <!-- Grille inférieure : Mes proches récents + Dernières idées mises de côté -->
            <div class="td-dash-bottom-grid">

                <!-- Mes proches récents -->
                <section class="td-dash-proches d-flex flex-column gap-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <h2 class="td-headline-sm mb-0">Mes proches récents</h2>
                        <a href="<?php echo esc_url( home_url( '/mes-proches/' ) ); ?>" class="td-label-md td-text-secondary text-decoration-none">
                            Voir tout (<?php echo esc_html( $totalProches ); ?>)
                        </a>
                    </div>

                    <div class="td-card overflow-hidden">
                        <?php if ( empty( $proches ) ) : ?>
                            <div class="p-4 text-center td-body-md td-text-muted">
                                Vous n'avez pas encore ajouté de proche.
                            </div>
                        <?php else : ?>
                            <?php foreach ( array_slice( $proches, 0, 3 ) as $i => $oProche ) :
                                $pPrenom = $oProche->getPrenom();
                                $pNom    = $oProche->getNom();
                                $pInit   = mb_strtoupper( mb_substr( $pPrenom, 0, 1, 'UTF-8' ) . mb_substr( $pNom, 0, 1, 'UTF-8' ), 'UTF-8' );
                                $tags    = array_slice( $oProche->getTagsInteret(), 0, 2 );
                                $avt     = $avatarPalette[ $i % count( $avatarPalette ) ];
                            ?>
                                <a href="<?php echo esc_url( home_url( '/fiche-proche/?id=' . $oProche->getID() ) ); ?>" class="td-proche-row">
                                    <div class="d-flex align-items-center gap-3 min-w-0">
                                        <div class="td-initials-avatar <?php echo esc_attr( $avt ); ?>" style="width: 40px; height: 40px; font-size: 13px;"><?php echo esc_html( $pInit ?: 'P' ); ?></div>
                                        <div class="min-w-0">
                                            <p class="td-title-md mb-0 text-truncate"><?php echo esc_html( trim( $pPrenom . ' ' . $pNom ) ); ?></p>
                                            <?php if ( ! empty( $tags ) ) : ?>
                                                <div class="d-flex flex-wrap gap-1 mt-1">
                                                    <?php foreach ( $tags as $tag ) : ?>
                                                        <span class="td-badge td-badge-mint" style="padding: 2px 8px; font-size: 11px;"><?php echo esc_html( $tag->name ); ?></span>
                                                    <?php endforeach; ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <span class="material-symbols-outlined flex-shrink-0" style="color: var(--td-outline);" aria-hidden="true">chevron_right</span>
                                </a>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </section>

                <!-- Dernières idées mises de côté (Boîte à idées) -->
                <section class="td-dash-ideas d-flex flex-column gap-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <h2 class="td-headline-sm mb-0">Dernières idées mises de côté</h2>
                        <span class="td-body-sm td-text-muted">Boîte à idées</span>
                    </div>

                    <?php if ( empty( $savedIdeas ) ) : ?>
                        <div class="td-card p-4 text-center d-flex flex-column align-items-center gap-2">
                            <span class="material-symbols-outlined td-text-muted" style="font-size: 36px;" aria-hidden="true">favorite</span>
                            <p class="td-body-md td-text-muted mb-0">Votre Boîte à idées est encore vide. Cliquez sur &laquo; Giftoom ! &raquo; sur la fiche d'un proche pour sauvegarder vos coups de cœur.</p>
                        </div>
                    <?php else : ?>
                        <div class="row g-3">
                            <?php foreach ( array_slice( $savedIdeas, 0, 2 ) as $idea ) :
                                /** @var cProduit $prod */
                                $prod  = $idea['produit'];
                                $pid   = $prod->getID();
                                $thumb = get_the_post_thumbnail_url( $pid, 'medium' );
                                $url   = home_url( '/fiche-cadeau/?produit_id=' . $pid . '&proche_id=' . $idea['proche_id'] );
                            ?>
                                <div class="col-12 col-sm-6">
                                    <article class="td-card td-card-hover overflow-hidden d-flex flex-column h-100">
                                        <div class="td-gift-media td-gift-media-sm">
                                            <?php if ( $thumb ) : ?>
                                                <img src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( $prod->getTitre() ); ?>" loading="lazy">
                                            <?php else : ?>
                                                <div class="d-flex align-items-center justify-content-center" style="height: 160px; background: var(--td-surface-variant); color: var(--td-outline);">
                                                    <span class="material-symbols-outlined" style="font-size: 36px;" aria-hidden="true">redeem</span>
                                                </div>
                                            <?php endif; ?>
                                            <span class="td-gift-media-heart" aria-hidden="true">
                                                <span class="material-symbols-outlined td-icon-filled" style="font-size: 18px;">favorite</span>
                                            </span>
                                            <span class="td-badge td-badge-white td-gift-media-tag-bl">Pour <?php echo esc_html( $idea['prenom'] ); ?></span>
                                        </div>
                                        <div class="p-3 d-flex align-items-center justify-content-between gap-2 mt-auto">
                                            <div class="min-w-0">
                                                <h3 class="td-title-md mb-0 text-truncate"><?php echo esc_html( $prod->getTitre() ); ?></h3>
                                                <span class="td-label-lg td-text-secondary td-tabular"><?php echo esc_html( number_format( $prod->getPrix(), 0, ',', ' ' ) ); ?> €</span>
                                            </div>
                                            <a href="<?php echo esc_url( $url ); ?>" class="td-btn td-btn-sm flex-shrink-0" style="background: var(--td-primary-container); color: var(--td-on-primary-container);">Voir</a>
                                        </div>
                                    </article>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </section>

            </div>
        </div>
        <?php
        return (string) ob_get_clean();
    }
}

new cViewDashboardMembre();
