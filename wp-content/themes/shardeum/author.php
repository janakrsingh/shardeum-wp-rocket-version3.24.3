<?php
get_header();  
$author_id = get_queried_object_id();
if(!empty($author_id)){ 
    echo '<input type="hidden" name="author_id" value="'.$author_id.'" id="shardeum-author-id">';
}
?>

<?php 

require_once 'page-templates/author-blog.php';

get_footer(); 
?>