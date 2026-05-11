<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class X414IYF_Shortcode {

    public function __construct() {
        add_shortcode( 'x414iyf_youtube_latest', array( $this, 'render_shortcode' ) );
        add_shortcode( 'youtube_latest', array( $this, 'render_shortcode' ) );
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_styles' ) );
    }

    /**
     * Enqueue frontend styles when shortcode is present.
     */
    public function enqueue_styles() {
        global $post;

        if ( ! is_a( $post, 'WP_Post' ) ) {
            return;
        }

        if ( has_shortcode( $post->post_content, 'x414iyf_youtube_latest' ) || has_shortcode( $post->post_content, 'youtube_latest' ) ) {
            wp_enqueue_style( 'x414iyf-style', X414IYF_URL . 'assets/css/wp-ytb-style.css', array(), X414IYF_VERSION );

            $custom_css = x414iyf_get_option( 'x414iyf_custom_css', '' );
            if ( ! empty( $custom_css ) ) {
                wp_add_inline_style( 'x414iyf-style', wp_strip_all_tags( $custom_css ) );
            }
        }
    }

    /**
     * Render shortcode output.
     *
     * @param array $atts Shortcode attributes.
     * @return string
     */
    public function render_shortcode( $atts ) {
        $atts = shortcode_atts(
            array(
                'channel'  => x414iyf_get_option( 'x414iyf_channel_input', '' ),
                'limit'    => x414iyf_get_option( 'x414iyf_default_limit', 6 ),
                'template' => x414iyf_get_option( 'x414iyf_template', 'card' ),
            ),
            $atts,
            'x414iyf_youtube_latest'
        );

        $channel_input = sanitize_text_field( $atts['channel'] );
        $limit         = absint( $atts['limit'] );

        if ( 0 === $limit ) {
            $limit = absint( x414iyf_get_option( 'x414iyf_default_limit', 6 ) );
        }

        if ( empty( $channel_input ) ) {
            return '<div class="x414iyf-error">' . esc_html__( 'الرجاء توفير رابط القناة أو اليوزر الخاص بها.', 'x414i-youtube-feed' ) . '</div>';
        }

        $channel_id = X414IYF_Feed::get_channel_id( $channel_input );

        if ( ! $channel_id ) {
            return '<div class="x414iyf-error">' . esc_html__( 'لم يتم العثور على القناة. تأكد من صحة الرابط أو الاسم.', 'x414i-youtube-feed' ) . '</div>';
        }

        $videos = X414IYF_Feed::get_videos( $channel_id, $limit );

        if ( empty( $videos ) ) {
            return '<div class="x414iyf-error">' . esc_html__( 'لا توجد فيديوهات أو تعذر جلبها.', 'x414i-youtube-feed' ) . '</div>';
        }

        $gap_desk     = absint( x414iyf_get_option( 'x414iyf_gap_desktop', 24 ) );
        $gap_tab      = absint( x414iyf_get_option( 'x414iyf_gap_tablet', 20 ) );
        $gap_mob      = absint( x414iyf_get_option( 'x414iyf_gap_mobile', 15 ) );
        $radius       = absint( x414iyf_get_option( 'x414iyf_border_radius', 12 ) );
        $title_size   = absint( x414iyf_get_option( 'x414iyf_title_size', 16 ) );
        $title_weight = sanitize_text_field( x414iyf_get_option( 'x414iyf_title_weight', '600' ) );
        $title_color  = sanitize_text_field( x414iyf_get_option( 'x414iyf_title_color', '#202124' ) );
        $date_color   = sanitize_text_field( x414iyf_get_option( 'x414iyf_date_color', '#5f6368' ) );
        $card_bg      = sanitize_text_field( x414iyf_get_option( 'x414iyf_card_bg', '#ffffff' ) );
        $content_bg   = sanitize_text_field( x414iyf_get_option( 'x414iyf_content_bg', 'transparent' ) );
        $icon_bg      = sanitize_text_field( x414iyf_get_option( 'x414iyf_icon_bg', 'rgba(0,0,0,0.6)' ) );
        $icon_color   = sanitize_text_field( x414iyf_get_option( 'x414iyf_icon_color', '#ffffff' ) );

        $col_desk   = absint( x414iyf_get_option( 'x414iyf_col_desktop', 3 ) );
        $col_tab    = absint( x414iyf_get_option( 'x414iyf_col_tablet', 2 ) );
        $col_mob    = absint( x414iyf_get_option( 'x414iyf_col_mobile', 1 ) );
        $template   = sanitize_text_field( $atts['template'] );
        $font_family = sanitize_text_field( x414iyf_get_option( 'x414iyf_font_family', 'inherit' ) );
        $padding    = sanitize_text_field( x414iyf_get_option( 'x414iyf_padding', '0' ) );
        $margin     = sanitize_text_field( x414iyf_get_option( 'x414iyf_margin', '20px 0' ) );
        $max_width  = sanitize_text_field( x414iyf_get_option( 'x414iyf_max_width', '100%' ) );

        $show_title   = absint( x414iyf_get_option( 'x414iyf_show_title', 1 ) );
        $show_date    = absint( x414iyf_get_option( 'x414iyf_show_date', 1 ) );
        $show_icon    = absint( x414iyf_get_option( 'x414iyf_show_icon', 1 ) );
        $enable_hover = absint( x414iyf_get_option( 'x414iyf_enable_hover', 1 ) );
        $custom_class = sanitize_text_field( x414iyf_get_option( 'x414iyf_custom_class', '' ) );

        $container_classes = 'x414iyf-container x414iyf-rtl x414iyf-template-' . $template;

        if ( $enable_hover ) {
            $container_classes .= ' x414iyf-hover-enabled';
        }

        $grid_classes = 'x414iyf-grid';

        if ( ! empty( $custom_class ) ) {
            $grid_classes .= ' ' . $custom_class;
        }

        ob_start();
        ?>
        <div class="<?php echo esc_attr( $container_classes ); ?>" style="
            --ytb-gap-desk: <?php echo esc_attr( $gap_desk ); ?>px;
            --ytb-gap-tab: <?php echo esc_attr( $gap_tab ); ?>px;
            --ytb-gap-mob: <?php echo esc_attr( $gap_mob ); ?>px;
            --ytb-radius: <?php echo esc_attr( $radius ); ?>px;
            --ytb-title-size: <?php echo esc_attr( $title_size ); ?>px;
            --ytb-title-weight: <?php echo esc_attr( $title_weight ); ?>;
            --ytb-title-color: <?php echo esc_attr( $title_color ); ?>;
            --ytb-date-color: <?php echo esc_attr( $date_color ); ?>;
            --ytb-card-bg: <?php echo esc_attr( $card_bg ); ?>;
            --ytb-content-bg: <?php echo esc_attr( $content_bg ); ?>;
            --ytb-icon-bg: <?php echo esc_attr( $icon_bg ); ?>;
            --ytb-icon-color: <?php echo esc_attr( $icon_color ); ?>;
            --ytb-font-family: <?php echo esc_attr( $font_family ); ?>;
            --ytb-padding: <?php echo esc_attr( $padding ); ?>;
            --ytb-margin: <?php echo esc_attr( $margin ); ?>;
            --ytb-max-width: <?php echo esc_attr( $max_width ); ?>;
            --ytb-col-desk: <?php echo esc_attr( $col_desk ); ?>;
            --ytb-col-tab: <?php echo esc_attr( $col_tab ); ?>;
            --ytb-col-mob: <?php echo esc_attr( $col_mob ); ?>;
        ">
            <div class="<?php echo esc_attr( $grid_classes ); ?>">
                <?php foreach ( $videos as $video ) : ?>
                    <a href="<?php echo esc_url( $video['link'] ); ?>" target="_blank" rel="noopener noreferrer" class="x414iyf-item">
                        <div class="x414iyf-thumb">
                            <?php if ( ! empty( $video['thumbnail'] ) ) : ?>
                                <img src="<?php echo esc_url( $video['thumbnail'] ); ?>" alt="<?php echo esc_attr( $video['title'] ); ?>" loading="lazy" />
                            <?php endif; ?>

                            <?php if ( $show_icon ) : ?>
                                <div class="x414iyf-play-icon">
                                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <path d="M8 5v14l11-7z" />
                                    </svg>
                                </div>
                            <?php endif; ?>
                        </div>

                        <?php if ( $show_title || $show_date ) : ?>
                            <div class="x414iyf-content">
                                <?php if ( $show_title ) : ?>
                                    <h3 class="x414iyf-title" title="<?php echo esc_attr( $video['title'] ); ?>"><?php echo esc_html( $video['title'] ); ?></h3>
                                <?php endif; ?>

                                <?php if ( $show_date ) : ?>
                                    <span class="x414iyf-date"><?php echo esc_html( $video['published'] ); ?></span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
}

new X414IYF_Shortcode();
