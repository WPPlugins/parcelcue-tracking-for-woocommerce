<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Resolve a customer-facing, official carrier tracking URL without making
 * network requests. Shared with optional ParcelCue add-ons.
 */
final class ParcelCue_PTS_Tracking_URL {
    /**
     * @param string $tracking_number Saved tracking number.
     * @param string $carrier_code    Saved carrier code, when available.
     * @param string $carrier_label   Display name or custom Other carrier name.
     * @return string HTTPS tracking URL, or an empty string if not recognized.
     */
    public static function resolve( $tracking_number, $carrier_code = '', $carrier_label = '' ) {
        $tracking_number = trim( (string) $tracking_number );
        if ( '' === $tracking_number ) {
            return '';
        }

        // Prefer a recognized code over the (potentially localized) label.
        $carrier = self::identify( $carrier_code );
        if ( '' === $carrier ) {
            $carrier = self::identify( $carrier_label );
        }

        // Existing official-link templates and verified official tracking pages.
        // A page-only link is intentional when a direct URL is not established.
        $templates = array(
            'usps'           => 'https://tools.usps.com/go/TrackConfirmAction?tLabels={number}',
            'ups'            => 'https://www.ups.com/track?loc=en_US&tracknum={number}&requester=WT/',
            'fedex'          => 'https://www.fedex.com/fedextrack/?trknbr={number}',
            'dhl'            => 'https://www.dhl.com/global-en/home/tracking.html?submit=1&tracking-id={number}',
            'royal-mail'     => 'https://www.royalmail.com/track-your-item#/tracking-results/{number}',
            'canada-post'    => 'https://www.canadapost-postescanada.ca/track-reperage/en#/search?searchFor={number}',
            'australia-post' => 'https://auspost.com.au/mypost/track/#/details/{number}',
            'evri'           => 'https://www.evri.com/track/parcel/{number}',
            'yodel'          => 'https://inpost.co.uk/tracking',
            'dpd-uk'         => 'https://tracking.dpd.co.uk/',
            'amazon-us'      => 'https://track.amazon.com/',
            'amazon-uk'      => 'https://track.amazon.co.uk/',
            'amazon-de'      => 'https://track.amazon.de/',
            'amazon-it'      => 'https://track.amazon.it/',
            'amazon-fr'      => 'https://track.amazon.fr/',
            'amazon-es'      => 'https://track.amazon.es/',
            'amazon-jp'      => 'https://track.amazon.co.jp/',
            'swiship-jp'     => 'https://www.swiship.jp/track',
            // Yamato's official URL-change notice (2023-09-28) specifies pno.
            'yamato-jp'      => 'https://member.kms.kuronekoyamato.co.jp/parcel/detail?pno={number}',
            // Use Sagawa's official inquiry page instead of an unverified deep link.
            'sagawa-jp'      => 'https://www.sagawa-exp.co.jp/howto-search/',
            'japan-post'     => 'https://trackings.post.japanpost.jp/services/srv/search/direct?locale=ja&reqCodeNo1={number}',
        );

        if ( ! isset( $templates[ $carrier ] ) ) {
            return '';
        }

        return str_replace( '{number}', rawurlencode( $tracking_number ), $templates[ $carrier ] );
    }

    private static function identify( $value ) {
        // Match complete known aliases, not substrings or guessed carrier names.
        // Japanese names are retained; only ASCII case and separators are folded.
        $value = strtolower( trim( (string) $value ) );
        $value = preg_replace( '/[\s_()\-]+/u', ' ', $value );
        if ( ! is_string( $value ) ) {
            return '';
        }
        $value = trim( $value );

        $aliases = array(
            'usps'           => array( 'usps', 'united states postal service', 'usps united states postal service' ),
            'ups'            => array( 'ups', 'united parcel service', 'ups united parcel service' ),
            'fedex'          => array( 'fedex', 'fed ex', 'federal express', 'fedex express' ),
            'dhl'            => array( 'dhl', 'dhl express', 'dhl ecommerce', 'dhl e commerce' ),
            'royal-mail'     => array( 'royal mail', 'royalmail' ),
            'canada-post'    => array( 'canada post', 'canadapost', 'canada post corporation' ),
            'australia-post' => array( 'australia post', 'australiapost', 'auspost' ),
            'evri'           => array( 'evri', 'hermes', 'hermes uk', 'evri uk', 'hermesworld' ),
            'yodel'          => array( 'yodel', 'yodel uk', 'yodel by inpost', 'inpost uk', 'inpost united kingdom' ),
            'dpd-uk'         => array( 'dpd', 'dpd uk', 'dpd local', 'dpd united kingdom' ),
            'amazon-us'      => array( 'amazon', 'amazon us', 'amazon usa', 'amazon shipping', 'amazon shipping us', 'amazon logistics', 'amazon logistics us', 'amazon mcf', 'amazon mcf us', 'amazon united states' ),
            'amazon-uk'      => array( 'amazon uk', 'amazon gb', 'amazon shipping uk', 'amazon logistics uk', 'amazon mcf uk', 'amazon united kingdom', 'amazon great britain', 'amazon.co.uk', 'amazon co uk' ),
            'amazon-de'      => array( 'amazon de', 'amazon shipping de', 'amazon logistics de', 'amazon germany', 'amazon deutschland', 'amazon.de' ),
            'amazon-it'      => array( 'amazon it', 'amazon shipping it', 'amazon logistics it', 'amazon italy', 'amazon.it' ),
            'amazon-fr'      => array( 'amazon fr', 'amazon shipping fr', 'amazon logistics fr', 'amazon france', 'amazon.fr' ),
            'amazon-es'      => array( 'amazon es', 'amazon shipping es', 'amazon logistics es', 'amazon spain', 'amazon.es' ),
            'amazon-jp'      => array( 'amazon jp', 'amazon shipping jp', 'amazon logistics jp', 'amazon japan', 'amazon.co.jp', 'amazon co jp', 'amazon shipping japan', 'amazon logistics japan' ),
            'swiship-jp'     => array( 'swiship jp', 'swiship japan', 'swiship.jp', 'amazon mcf jp', 'amazon mcf japan' ),
            'yamato-jp'      => array( 'yamato', 'yamato jp', 'yamato japan', 'yamato transport', 'yamato transport jp', 'yamato transport japan', 'kuroneko', 'kuroneko yamato', 'yamato transport co., ltd.', 'ヤマト運輸', 'クロネコヤマト', 'ヤマト' ),
            'sagawa-jp'      => array( 'sagawa', 'sagawa jp', 'sagawa japan', 'sagawa express', 'sagawa express jp', 'sagawa express japan', 'sagawa express co., ltd.', '佐川急便', '佐川' ),
            'japan-post'     => array( 'japan post', 'japanpost', 'japan post jp', 'japan post japan', 'japan post co., ltd.', 'jp post', 'japan post ems', 'japan post international', 'yu pack', 'yupack', '日本郵便', '郵便局', 'ゆうパック', 'レターパック' ),
        );

        foreach ( $aliases as $carrier => $names ) {
            if ( in_array( $value, $names, true ) ) {
                return $carrier;
            }
        }

        return '';
    }
}
