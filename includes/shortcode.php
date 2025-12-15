<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * [simple_portfolio] shortcode
 * attributes: items_per_page (int), category (slug or id), show_filter (true|false)
 */
function spm_portfolio_shortcode( $atts ) {
    $opts = get_option( 'spm_settings', array( 'items_per_page' => 6, 'enable_category_filter' => 0 ) );

    $atts = shortcode_atts( array(
        'items_per_page' => ! empty( $opts['items_per_page'] ) ? absint( $opts['items_per_page'] ) : 6,
        'category'       => '',
        'show_filter'    => ! empty( $opts['enable_category_filter'] ) ? 'true' : 'false',
    ), $atts, 'simple_portfolio' );

    $paged = max( 1, get_query_var( 'paged', 1 ) );
    if ( get_query_var( 'paged' ) ) {
        $paged = get_query_var( 'paged' );
    } elseif ( get_query_var( 'page' ) ) {
        $paged = get_query_var( 'page' );
    }

    $query_args = array(
        'post_type'      => 'portfolio',
        'posts_per_page' => absint( $atts['items_per_page'] ),
        'paged'          => $paged,
    );

    if ( ! empty( $atts['category'] ) ) {
        if ( is_numeric( $atts['category'] ) ) {
            $query_args['tax_query'] = array(
                array(
                    'taxonomy' => 'portfolio_category',
                    'field'    => 'term_id',
                    'terms'    => absint( $atts['category'] ),
                ),
            );
        } else {
            $query_args['tax_query'] = array(
                array(
                    'taxonomy' => 'portfolio_category',
                    'field'    => 'slug',
                    'terms'    => sanitize_text_field( $atts['category'] ),
                ),
            );
        }
    }

    $wp_query = new WP_Query( $query_args );

    ob_start();
    // optional category filter UI
    if ( 'true' === $atts['show_filter'] ) {
        $terms = get_terms( array( 'taxonomy' => 'portfolio_category', 'hide_empty' => true ) );
        if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
            echo '<div class="spm-filter">';
            echo '<button class="spm-filter-btn" data-term="">All</button>';
            foreach ( $terms as $term ) {
                echo '<button class="spm-filter-btn" data-term="' . esc_attr( $term->slug ) . '">' . esc_html( $term->name ) . '</button>';
            }
            echo '</div>';
            // small JS to handle filter client-side (progressive enhancement)
            ?>
            <script>
            (function(){
                document.addEventListener('click', function(e){
                    if(!e.target.matches('.spm-filter-btn')) return;
                    var term = e.target.getAttribute('data-term');
                    var base = window.location.href.split('#')[0];
                    var url = new URL(base);
                    if(term) url.searchParams.set('spm_term', term);
                    else url.searchParams.delete('spm_term');
                    window.location = url.href;
                }, false);
            })();
            </script>
            <?php
        }
    }

    // If a filter param present, adjust query (server-side)
    if ( empty( $atts['category'] ) && isset( $_GET['spm_term'] ) && ! empty( $_GET['spm_term'] ) ) {
        $term = sanitize_text_field( wp_unslash( $_GET['spm_term'] ) );
        $wp_query->set( 'tax_query', array(
            array(
                'taxonomy' => 'portfolio_category',
                'field'    => 'slug',
                'terms'    => $term,
            ),
        ) );
        $wp_query = new WP_Query( $wp_query->query_vars );
    }

    if ( $wp_query->have_posts() ) {
        echo '<div class="spm-grid">';
        while ( $wp_query->have_posts() ) {
            $wp_query->the_post();
            $id = get_the_ID();

            $project_client = get_post_meta( $id, '_project_client', true );
            $project_url = get_post_meta( $id, '_project_url', true );
            $project_date = get_post_meta( $id, '_project_date', true );
            $short_desc   = get_post_meta( $id, '_spm_short_description', true );

            echo '<article id="portfolio-' . esc_attr( $id ) . '" class="spm-card">';
            if ( has_post_thumbnail( $id ) ) {
                $thumb = get_the_post_thumbnail_url( $id, 'full' );
                echo '<a class="spm-thumb" href="' . esc_url( $project_url ? $project_url : get_permalink() ) . '" target="_blank" rel="noopener noreferrer">';
                echo '<div class="spm-preview" style="background-image:url('.$thumb.');">';
                echo '<div class="view-demo-wrap"></div>';
                echo '</div>';
                echo '</a>';
            }
            // $echo = get_the_post_thumbnail_url( $id, 'full' );
            echo '<div class="spm-card-body">';
            // echo '<pre>'.print_r( $echo ).'</pre>';
            echo '<h5 class="spm-title"><a href="' . esc_url( $project_url ? $project_url : get_permalink() ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( get_the_title() ) . '</a></h5>';
            if ( $short_desc ) {
                echo '<div class="spm-excerpt">' . esc_html( wp_trim_words( $short_desc, 20, '...' ) ) . '</div>';
            } else {
                echo '<div class="spm-excerpt">' . wp_kses_post( wp_trim_words( get_the_excerpt(), 20, '...' ) ) . '</div>';
            }
            echo '<div class="spm-meta">';
            if ( $project_client ) {
                echo '<span class="spm-client">' . esc_html( $project_client ) . '</span>';
            }
            if ( $project_date ) {
                echo '<span class="spm-date">' . esc_html( $project_date ) . '</span>';
            }
            echo '</div>'; // meta
            echo '</div>'; // body
            echo '</article>';
        }
        echo '</div>'; // grid

        // pagination
        $big = 999999999; // need an unlikely integer
        $pagination = paginate_links( array(
            'base'      => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
            'format'    => '?paged=%#%',
            'current'   => max( 1, get_query_var( 'paged' ) ),
            'total'     => $wp_query->max_num_pages,
            'type'      => 'list',
            'mid_size'  => 2,
        ) );

        if ( $pagination ) {
            echo '<nav class="spm-pagination" aria-label="' . esc_attr__( 'Portfolio Pagination', 'simple-portfolio-manager' ) . '">';
            echo $pagination;
            echo '</nav>';
        }

    } else {
        echo '<p class="spm-no-items">' . esc_html__( 'No portfolio items found.', 'simple-portfolio-manager' ) . '</p>';
    }

    wp_reset_postdata();
    return ob_get_clean();
}
add_shortcode( 'simple_portfolio', 'spm_portfolio_shortcode' );