<?php
/**
 * The main template file
 *
 * @package WordPress
 * @subpackage shardeum
 */

get_header(); 
?>

<!--! - SECTION: 0 HERO -->

<section id="article-hero" class="generic test-file">
	<div class="contentContainer">			
		<header>	
			<h1><?php the_title(); ?></h1>
		</header>
	</div>
</section>

<!-- END SECTION 0 -->

<!--! - SECTION: 1 MAIN -->

<section id="article-body" class="generic">
	<div class="bodycopy">
		<div class="contentContainer">	
			<?php echo apply_filters('the_content',$post->post_content); ?>
		</div>
	</div>
</section>
	    
<!-- END SECTION 1 -->

<?php get_footer(); ?>