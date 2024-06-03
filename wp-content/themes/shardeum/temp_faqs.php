<?php 

add_action('wp_ajax_shardeum_faqs_question', 'shardeum_faqs_question');
add_action('wp_ajax_nopriv_shardeum_faqs_question', 'shardeum_faqs_question');

function shardeum_faqs_question(){
    $searchtext =isset($_POST['searchtext'])?$_POST['searchtext']:"";
    $searchPageId = isset($_POST['searchPageId'])?$_POST['searchPageId']:"";
    $args = array(
        'post_type' => 'faq', // Custom post type
        's' => $searchtext, // Search query
        'posts_per_page' => -1, // Number of posts to display
        'orderby' => 'date', // Order by date
        'order' => 'ASC', // Ascending order
    );
    // Create a new instance of WP_Query
    $query = new WP_Query($args);
    $titles =array();

    if ($query->have_posts()) :
        while ($query->have_posts()) : $query->the_post();
            // Get the post title and ID
            $post_title = get_the_title();
            $post_id = get_the_ID();
            $categories = get_the_terms($post_id, 'faq_category');
            $category_slug = "";
           if( !empty($categories)){
                $category_slug = $categories[0]->slug;
           }

           if( !empty($category_slug)){
                $link =site_url('/blog/faq-category/'.$category_slug."#post-id-" . $post_id);

           }else{
                $link ="#post-id-" . $post_id;
           }
           
            // Add the title and ID to the array
            $titles[] = array(
                'name' => $post_title,
                'id'   => $link,
            );
        endwhile;
    endif;
    ?>

    <?php
    // Reset post data
    wp_reset_postdata();
   
    if( !empty($titles)){
        wp_send_json(array(
            'result' => true,
            'data' => $titles
        ));
    }else{
        wp_send_json(array(
            'result' => false,
            'data' => $titles
        ));
    }  




}
function shardeum_faqs_question_old()
{
    $heading_tag = 'h2';

    $searchtext =isset($_POST['searchtext'])?$_POST['searchtext']:"";
    $searchPageId = isset($_POST['searchPageId'])?$_POST['searchPageId']:"";

    $page = get_post($searchPageId);

    // Check if the page exists
    if (!$page) {
        return 'Page not found.';
    }

    // Get the content of the page
    $content = $page->post_content;

    // Load the content into a DOMDocument
    $dom = new DOMDocument;
    libxml_use_internal_errors(true); // Suppress warnings for invalid HTML
    $dom->loadHTML($content);
    libxml_clear_errors();

    // Find the heading tags
    $headings = $dom->getElementsByTagName($heading_tag);

    // Initialize an array to store found headings
    $found_headings = [];
    $titles =array();

    // Loop through the headings and search for the text
    foreach ($headings as $heading) {
        if (stripos($heading->textContent, $searchtext) !== false) {
            $heading->textContent  =trim($heading->textContent);
           
            $search_last_txt = substr(rtrim($heading->textContent),strlen($search_link_text)-1,1);
            $heading->textContent = utf8_decode($heading->textContent);


            $search_link_text =str_replace(" +","",$heading->textContent);
            $search_link_text =str_replace(" &","",$search_link_text);
            $search_link_text =str_replace("? #","",$search_link_text);
            $search_link_text =str_replace(" ","_",$search_link_text);
            
            

            $search_link_text= preg_replace('/[^a-zA-Z0-9_-_“_”]/', '',$search_link_text);
            
            //$search_link_text = preg_replace('/[^a-zA-Z0-9_]+/', '_', $search_link_text);

           // $search_link_text = preg_replace('/[^a-zA-Z0-9_-]/', '-', $search_link_text);

            $search_link_text =str_replace(" ","_",$search_link_text);
            $titles[] = array(
                    'name' => $heading->textContent,
                    'id'   => "#".$search_link_text,
            );
        }
    }
    if( !empty($titles)){
        wp_send_json(array(
            'result' => true,
            'data' => $titles
        ));
    }else{
        wp_send_json(array(
            'result' => false,
            'data' => $titles
        ));
    }
    
    die();
}

?>