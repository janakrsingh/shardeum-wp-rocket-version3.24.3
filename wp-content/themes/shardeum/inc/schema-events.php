<?php 
add_action( 'wp_head', 'schema_script_event' );
function schema_script_event(){
    if (is_post_type_archive('event_listing') ) {
        $args = array(
            'post_type' => 'event_listing',
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'meta_query'     => array(
                array(
                    'key'     => 'event_meta',
                    'compare' => 'EXISTS',
                ),
            ),
            'meta_key' => 'event_start_date_time',
            'orderby' => 'meta_value',
            'order' => 'DESC',
        );

        $event_query = new WP_Query($args);

        if ($event_query->have_posts()) {

            $taxonomy = "event_listing_category";

            $events = [];
            while ($event_query->have_posts()) {
                $event_query->the_post();

                $event_meta = get_post_meta(get_the_ID(), 'event_meta', true);
                if (!empty($event_meta)) {
                    $sahdev_is_set_date_event = sep_get_the_event_start_date();
                }

                $get_terms = get_the_terms(get_the_ID(), $taxonomy);
                $event_data = [
                       "ID" => get_the_ID(),
                    "permalink" => get_permalink(),
                       "name" => get_the_title(),
                    "type" => [],
                    "date" => $sahdev_is_set_date_event,
                    "location" => get_field('location'),
                    "country" => get_field('country'),
                    "outside_event" => get_field('outside_event'),
                ];

                foreach ($get_terms as $term) {
                    $event_data['type'][] = $term->name;
                    $data[$term->slug][] = $event_data;
                }
                $events[] = $event_data;
            }


            $schema = '<script type="application/ld+json">
            {
            "@context": "https://schema.org",
            "@type": "ItemList",
            "itemListElement": [';
            
            for ($i=0; $i < count($events) ; $i++) { 

                $post_title =   '"'.$events[$i]['name'].'"';
                $start_date = date('Y-m-d', strtotime($events[$i]['date']));
                $start_date = '"'.$start_date.'"';
                $place_name = '"'.$events[$i]['location'].'"';
                $addressCountry = '"'.$events[$i]['country'].'"';
                
                $schema.=  '{
                    "@type": "ListItem",
                    "position": '. ( $i + 1 ) .',
                        "item": {
                        "@type": "Event",
                        "name": '.$post_title.',
                        "startDate": '.$start_date.',
                        "location": {
                            "@type": "Place",
                            "name": '.$place_name.',
                            "address": {
                                "@type": "PostalAddress",
                                "addressLocality": '.$place_name.',
                                "addressCountry": '.$addressCountry.'
                            }
                        }        
                    }
                }';

                if ($i !== count($events) - 1) {
                    $schema.=',';
                }
            }

            $schema.=  '
              ] 
            }';

            $schema.= '</script>';
            wp_reset_postdata();
            echo $schema;
        }    
    }
}
?>
