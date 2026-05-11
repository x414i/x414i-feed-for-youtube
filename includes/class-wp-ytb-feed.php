<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class X414IYF_Feed {

    /**
     * Get or resolve channel ID from URL or handle.
     *
     * @param string $input Channel URL, handle, or ID.
     * @return string|false
     */
    public static function get_channel_id( $input ) {
        if ( empty( $input ) ) {
            return false;
        }

        $input = trim( $input );

        if ( preg_match( '/^UC[-a-zA-Z0-9_]{22}$/', $input ) ) {
            return $input;
        }

        $url = '';

        if ( filter_var( $input, FILTER_VALIDATE_URL ) ) {
            $url = $input;
        } elseif ( 0 === strpos( $input, '@' ) ) {
            $url = 'https://www.youtube.com/' . $input;
        }

        if ( empty( $url ) ) {
            return false;
        }

        $cache_key = 'x414iyf_cid_' . md5( $url );
        $cached_id = get_transient( $cache_key );

        if ( false === $cached_id ) {
            $legacy_cache_key = 'wp_ytb_cid_' . md5( $url );
            $cached_id        = get_transient( $legacy_cache_key );

            if ( false !== $cached_id ) {
                self::register_cache_key( $legacy_cache_key );
            }
        }

        if ( false !== $cached_id ) {
            self::register_cache_key( $cache_key );
            return $cached_id;
        }

        $response = wp_remote_get(
            $url,
            array(
                'timeout'    => 15,
                'user-agent' => 'Mozilla/5.0 (compatible; X414IYF/1.0; +https://github.com/x414i)',
            )
        );

        if ( is_wp_error( $response ) ) {
            return false;
        }

        $body = wp_remote_retrieve_body( $response );

        if ( empty( $body ) ) {
            return false;
        }

        $channel_id = false;

        if ( preg_match( '/"externalId":"(UC[-a-zA-Z0-9_]{22})"/', $body, $matches ) ) {
            $channel_id = $matches[1];
        } elseif ( preg_match( '/<meta itemprop="channelId" content="(UC[-a-zA-Z0-9_]{22})">/', $body, $matches ) ) {
            $channel_id = $matches[1];
        } elseif ( preg_match( '/<meta itemprop="identifier" content="(UC[-a-zA-Z0-9_]{22})">/', $body, $matches ) ) {
            $channel_id = $matches[1];
        }

        if ( $channel_id ) {
            set_transient( $cache_key, $channel_id, YEAR_IN_SECONDS );
            self::register_cache_key( $cache_key );
            return $channel_id;
        }

        return false;
    }

    /**
     * Get videos from RSS feed using channel ID.
     *
     * @param string $channel_id YouTube channel ID.
     * @param int    $limit      Number of videos.
     * @return array
     */
    public static function get_videos( $channel_id, $limit = 6 ) {
        $limit = absint( $limit );
        $cache_hours = absint( x414iyf_get_option( 'x414iyf_cache_hours', 12 ) );

        if ( 0 === $limit ) {
            $limit = 6;
        }

        if ( 0 === $cache_hours ) {
            $cache_hours = 12;
        }

        $cache_key = 'x414iyf_videos_' . $channel_id . '_' . $limit;
        $cached_videos = get_transient( $cache_key );

        if ( false === $cached_videos ) {
            $legacy_cache_key = 'wp_ytb_videos_' . $channel_id . '_' . $limit;
            $cached_videos    = get_transient( $legacy_cache_key );

            if ( false !== $cached_videos ) {
                self::register_cache_key( $legacy_cache_key );
            }
        }

        if ( false !== $cached_videos ) {
            self::register_cache_key( $cache_key );
            return $cached_videos;
        }

        $rss_url = 'https://www.youtube.com/feeds/videos.xml?channel_id=' . rawurlencode( $channel_id );

        $response = wp_remote_get(
            $rss_url,
            array(
                'timeout' => 15,
            )
        );

        if ( is_wp_error( $response ) ) {
            return array();
        }

        $body = wp_remote_retrieve_body( $response );

        if ( empty( $body ) ) {
            return array();
        }

        libxml_use_internal_errors( true );
        $xml = simplexml_load_string( $body );
        libxml_clear_errors();

        if ( ! $xml || ! isset( $xml->entry ) ) {
            return array();
        }

        $videos = array();
        $count = 0;

        foreach ( $xml->entry as $entry ) {
            if ( $count >= $limit ) {
                break;
            }

            $media = $entry->children( 'http://search.yahoo.com/mrss/' );
            $video_link = (string) $entry->link['href'];
            $video_id = '';
            $yt = $entry->children( 'http://www.youtube.com/xml/schemas/2015' );

            if ( isset( $yt->videoId ) ) {
                $video_id = (string) $yt->videoId;
            } elseif ( preg_match( '/v=([^&]+)/', $video_link, $v_matches ) ) {
                $video_id = $v_matches[1];
            }

            $videos[] = array(
                'title'     => (string) $entry->title,
                'link'      => $video_link,
                'videoId'   => $video_id,
                'published' => date_i18n( get_option( 'date_format', 'F j, Y' ), strtotime( (string) $entry->published ) ),
                'thumbnail' => isset( $media->group->thumbnail[0] ) ? (string) $media->group->thumbnail[0]['url'] : '',
            );

            $count++;
        }

        set_transient( $cache_key, $videos, $cache_hours * HOUR_IN_SECONDS );
        self::register_cache_key( $cache_key );

        return $videos;
    }

    /**
     * Track plugin transient keys so they can be cleared without direct SQL.
     *
     * @param string $cache_key Transient key.
     */
    private static function register_cache_key( $cache_key ) {
        $cache_keys = get_option( 'x414iyf_cache_keys', array() );

        if ( ! is_array( $cache_keys ) ) {
            $cache_keys = array();
        }

        $cache_keys[] = $cache_key;
        $cache_keys   = array_values( array_unique( $cache_keys ) );

        update_option( 'x414iyf_cache_keys', $cache_keys, false );
    }
}
