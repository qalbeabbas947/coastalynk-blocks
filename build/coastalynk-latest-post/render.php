<?php
/**
 * @see https://github.com/WordPress/gutenberg/blob/trunk/docs/reference-guides/block-api/block-metadata.md#render
 */

$display_type = "listing";
$post_type = "";
$category = "";
$limit = "10";
$featured_posts = "";

if( isset( $attributes['listing_type'] ) && !empty( $attributes['listing_type'] ) ) { 
	$display_type = $attributes['listing_type'];
}

if( isset( $attributes['post_type'] ) && !empty( $attributes['post_type'] ) ) { 
	$post_type = $attributes['post_type'];
} else {
	$post_type = "post";
}

if( isset( $attributes['limit'] ) && !empty( $attributes['limit'] ) ) { 
	$limit = $attributes['limit'];
}

if( isset( $attributes['category'] ) && !empty( $attributes['category'] ) ) { 
	$category = $attributes['category'];
}

if( isset( $attributes['featured_posts'] ) && !empty( $attributes['featured_posts'] ) ) { 
	$featured_posts = $attributes['featured_posts'];
}
$post_ids = explode( ',', $featured_posts );
if( $display_type=='listing' ) {
	
	$args = array(
		'post__in' => $post_ids
	);
	echo '<div class="coastalynk-latest-post-wrapper">';
	$feature_posts_obj = get_posts($args);
	foreach( $feature_posts_obj as $featured ) {
		?>
			<div class="coastalynk-featured-post-item">
				<div class="coastalynk-featured-featured-image">
					<?php echo get_the_post_thumbnail( $featured->ID, 'medium_large', array( ) );?>
				</div>
				<div class="coastalynk-featured-featured-content">
					<div class="coastalynk-featured-category">
						<?php 
							$categories = get_the_category($featured->ID);
							if ( ! empty( $categories ) ) {
								echo '<a href="' . esc_url( get_category_link( $categories[0]->term_id ) ) . '">' . esc_html( $categories[0]->name ) . '</a>';
							};
						?>
					</div>
					<time datetime="2025-08-26T11:24:57+00:00" class="coastalynk-featured-date"><?php echo date('j F Y', strtotime( $featured->post_date));?></time>
					<a class="coastalynk-featured-post-title" href="<?php echo get_permalink($featured->ID);?>"><?php echo $featured->post_title;?></a>
					<div class="coastalynk-featured-post-excerpt">
						<?php echo $featured->post_excerpt;?>
					</div>
				</div>
				<!-- <div class="coastalynk-featured-post-item-bottom">
					<div>asdadas</div>
					<div><?php echo do_blocks('<!-- wp:socialsnap/social-share {"networks":"twitter\nfacebook\nlinkedin\nInstagram","shape":"circle","size":"regular","labels":"none"} /-->');?></div>
				</div> -->
			</div>
		<?php
	}

	$paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
	$args = array(
		'post_type'      => $post_type,
		'posts_per_page' => $limit, // Number of posts per page
		'post__not_in'   => $post_ids,
		'paged'          => $paged,
		'post_status'    => 'publish',
		'orderby'        => 'date',
		'order'          => 'DESC'
	);

	$latest_posts = new WP_Query( $args );
	echo '<div class="coastalynk-blog-latest-posts-wrapper">';
	if ( $latest_posts->have_posts() ) {
		while ( $latest_posts->have_posts() ) : $latest_posts->the_post();
			?>
				<div class="coastalynk-latest-post-item">
					<div class="coastalynk-latest-post-featured-image alignleft">
						<?php 
						if (wp_is_mobile()) {
							echo get_the_post_thumbnail(get_the_ID(), 'blog-sidebar-thumbnail', array( 'class' => 'alignleft' ));
						} else {
							echo get_the_post_thumbnail( get_the_ID(), 'blog-list-thumbnail', array( 'class' => 'alignleft' ) );
						}
						
						?>
					</div>
					<div class="coastalynk-latest-post-content">
						<div class="coastalynk-latest-post-category">
							<?php 
								$categories = get_the_category($featured->ID);
								if ( ! empty( $categories ) ) {
									echo '<a href="' . esc_url( get_category_link( $categories[0]->term_id ) ) . '">' . esc_html( $categories[0]->name ) . '</a>';
								};
							?>
						</div>
						<a class="coastalynk-latest-posts__post-title" href="<?php echo get_permalink();?>"><?php echo get_the_title();?></a>
						<div class="wp-block-latest-posts__post-excerpt">
							<?php echo get_the_excerpt();?>
						</div>
						<time datetime="2025-08-26T11:24:57+00:00" class="wp-block-latest-posts__post-date"><?php echo get_the_date('j F Y');?></time>
						
					</div>
				</div>
			<?php
		endwhile;

		// Pagination
		$total_pages = $latest_posts->max_num_pages;
		if ( $total_pages > 1 ) {
			echo '<div class="coastalynk-blog-pagination">';
			$current_page = max( 1, get_query_var( 'paged' ) );
			echo paginate_links( array(
				'base'      => get_pagenum_link(1) . '%_%',
				'format'    => 'page/%#%',
				'current'   => $current_page,
				'total'     => $total_pages,
				'prev_text' => __( '« Previous' ),
				'next_text' => __( 'Next »' ),
			) );
			echo '</div>';
		}
	} else {
		echo '<p>No posts found.</p>';
	}
	echo '</div>';
	echo '</div>';
	wp_reset_postdata();

} else {
	$args = array(
		'post_type'      => $post_type,
		'posts_per_page' => $limit, // Number of posts per page
		'post__not_in'   => $post_ids,
		'post_status'    => 'publish',
		'orderby'        => 'date',
		'order'          => 'DESC'
	);

	$latest_posts = new WP_Query( $args );
	echo '<div class="coastalynk-blog-latest-posts-sidebar-wrapper">';
	echo '<h2>'.__( 'Latest Update', 'coastalynk-blocks' ).'</h2>';
	if ( $latest_posts->have_posts() ) {
		while ( $latest_posts->have_posts() ) : $latest_posts->the_post();
			?>
				<div class="coastalynk-latest-post-sidebar-item">
					<div class="coastalynk-latest-sidebar-image alignleft"  style="flex-basis: 50%">
						<?php echo get_the_post_thumbnail( get_the_ID(), 'blog-sidebar-thumbnail', array( 'class' => 'alignleft' ) );?>
					</div>
					<div class="coastalynk-latest-sidebar-right" style="flex-basis: 50%">
						<a class="coastalynk-latest-post-sidebar-title" href="<?php echo get_permalink();?>"><?php echo get_the_title();?></a>
						<time datetime="<?php echo get_the_date();?>" class="coastalynk-post-sidebar-date"><?php echo get_the_date();?></time>
					</div>
				</div>
			<?php
		endwhile;

	} else {
		echo '<p>No posts found.</p>';
	}
	echo '</div>';
	wp_reset_postdata();
}