<?php

// Sécurité : Empêche l'accès direct au fichier depuis l'URL
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ==========================================================
// =
// =    SERVICE : RAPPELS D'ANNIVERSAIRES & ÉVÉNEMENTS (Phase 3)
// =    Commande WP-CLI : wp tadaam rappels [--dry-run]
// =
// ==========================================================

class cRappelsService
{
    /**
     * Parcourt tous les membres B2C, détecte les événements à J-15 ou J-7
     * selon _rappelsPreferences, et envoie les emails (sauf en --dry-run).
     *
     * @return array<string, mixed>
     */
    public static function run( bool $dryRun = false ) : array
    {
        $report = [
            'dry_run'              => $dryRun,
            'checked_members'      => 0,
            'checked_proches'      => 0,
            'matched_events'       => 0,
            'sent'                 => 0,
            'skipped_already_sent' => 0,
            'items'                => [],
        ];

        $members = get_users( [ 'role' => 'membre_b2c' ] );
        $today   = wp_date( 'Y-m-d' );

        foreach ( $members as $user ) {
            $report['checked_members']++;
            $oMembre = new cMembre( [ 'ID' => (int) $user->ID ] );
            $prefs   = $oMembre->getRappelsPreferences();

            if ( empty( $prefs['j15'] ) && empty( $prefs['j7'] ) ) {
                continue;
            }

            $sentLog = get_user_meta( (int) $user->ID, '_rappels_envoyes', true );
            $sentLog = is_array( $sentLog ) ? $sentLog : [];

            $proches = $oMembre->getMesProches();
            foreach ( $proches as $oProche ) {
                $report['checked_proches']++;

                // Rassembler l'anniversaire principal et les événements secondaires
                $eventsToCheck = [];
                if ( $oProche->getDateAnniversaire() > 0 ) {
                    $eventsToCheck[] = [
                        'key'   => 'anniv_' . $oProche->getID(),
                        'label' => 'Anniversaire de ' . $oProche->getPrenom(),
                        'ts'    => $oProche->getDateAnniversaire(),
                    ];
                }
                foreach ( $oProche->getAutresEvenements() as $idx => $evt ) {
                    $ts = (int) ( $evt['date'] ?? 0 );
                    if ( $ts > 0 ) {
                        $eventsToCheck[] = [
                            'key'   => 'evt_' . $oProche->getID() . '_' . $idx,
                            'label' => (string) ( $evt['label'] ?? 'Événement' ) . ' — ' . $oProche->getPrenom(),
                            'ts'    => $ts,
                        ];
                    }
                }

                foreach ( $eventsToCheck as $ev ) {
                    $days = cProche::getDaysUntilNextOccurrence( $ev['ts'] );
                    if ( $days !== 15 && $days !== 7 ) {
                        continue;
                    }
                    if ( $days === 15 && empty( $prefs['j15'] ) ) {
                        continue;
                    }
                    if ( $days === 7 && empty( $prefs['j7'] ) ) {
                        continue;
                    }

                    $report['matched_events']++;
                    $sendKey = $today . '_' . $ev['key'] . '_J' . $days;

                    if ( in_array( $sendKey, $sentLog, true ) ) {
                        $report['skipped_already_sent']++;
                        continue;
                    }

                    // Récupération jusqu'à 3 idées personnalisées
                    $recos    = cMatchingEngine::generer_recommandations( $oProche, 3 );
                    $resultUrl = home_url( '/tadaam-resultats/?proche_id=' . $oProche->getID() );

                    $item = [
                        'email'     => $user->user_email,
                        'proche'    => $oProche->getPrenom(),
                        'event'     => $ev['label'],
                        'days_left' => $days,
                        'recos'     => count( $recos ),
                        'sent'      => false,
                    ];

                    if ( ! $dryRun && is_email( $user->user_email ) ) {
                        $subject = '🎁 ' . $ev['label'] . ' dans ' . $days . ' jours !';
                        $html    = '<div style="font-family:Inter,Arial,sans-serif;max-width:600px;margin:0 auto;color:#192F56;">';
                        $html   .= '<h2 style="margin-bottom:8px;">' . esc_html( $ev['label'] ) . ' approche !</h2>';
                        $html   .= '<p>Plus que <strong>' . (int) $days . ' jours</strong> pour trouver le cadeau parfait pour ' . esc_html( $oProche->getPrenom() ) . '.</p>';

                        if ( ! empty( $recos ) ) {
                            $html .= '<ul>';
                            foreach ( $recos as $r ) {
                                $p = new cProduit( [ 'ID' => (int) $r['produit_id'] ] );
                                $html .= '<li><strong>' . esc_html( $p->getTitre() ) . '</strong> — ' . esc_html( number_format( $p->getPrix(), 0, ',', ' ' ) ) . ' €</li>';
                            }
                            $html .= '</ul>';
                        }

                        $html .= '<p style="margin-top:20px;"><a href="' . esc_url( $resultUrl ) . '" style="background:#FF6B6B;color:#fff;padding:12px 24px;border-radius:999px;text-decoration:none;font-weight:bold;">Découvrir les idées Giftoom !</a></p>';
                        $html .= '</div>';

                        $sent = wp_mail(
                            $user->user_email,
                            $subject,
                            $html,
                            [ 'Content-Type: text/html; charset=UTF-8' ]
                        );

                        if ( $sent ) {
                            $sentLog[] = $sendKey;
                            if ( count( $sentLog ) > 100 ) {
                                $sentLog = array_slice( $sentLog, -100 );
                            }
                            update_user_meta( (int) $user->ID, '_rappels_envoyes', $sentLog );
                            $report['sent']++;
                            $item['sent'] = true;
                        }
                    }

                    $report['items'][] = $item;
                }
            }
        }

        return $report;
    }
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {
    WP_CLI::add_command( 'tadaam rappels', function ( $args, $assoc_args ) {
        $dryRun = isset( $assoc_args['dry-run'] );
        $report = cRappelsService::run( $dryRun );

        WP_CLI::log( '=== TADAAM RAPPELS (' . ( $dryRun ? 'DRY-RUN' : 'ENVOI RÉEL' ) . ') ===' );
        WP_CLI::log( 'Membres vérifiés : ' . $report['checked_members'] );
        WP_CLI::log( 'Proches vérifiés : ' . $report['checked_proches'] );
        WP_CLI::log( 'Événements J-15 / J-7 détectés : ' . $report['matched_events'] );
        WP_CLI::log( 'Déjà envoyés (ignorés) : ' . $report['skipped_already_sent'] );
        WP_CLI::log( 'Emails envoyés : ' . $report['sent'] );

        foreach ( $report['items'] as $it ) {
            WP_CLI::log( ' - ' . $it['email'] . ' | ' . $it['event'] . ' (J-' . $it['days_left'] . ', ' . $it['recos'] . ' idées)' );
        }

        WP_CLI::success( 'Traitement terminé.' );
    } );
}
