<?php
/**
 * @see https://github.com/WordPress/gutenberg/blob/trunk/docs/reference-guides/block-api/block-metadata.md#render
 */

$post_type = "";
$limit = "10";

if( isset( $attributes['post_type'] ) && !empty( $attributes['post_type'] ) ) { 
	$post_type = $attributes['post_type'];
} else {
	$post_type = "business_directory";
}

if( isset( $attributes['limit'] ) && !empty( $attributes['limit'] ) ) { 
	$limit = $attributes['limit'];
}


$args = array(
		
	);
echo '<div class="coastalynk-latest-post-wrapper">';
$paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
$args = array(
	'post_type'      => $post_type,
	'posts_per_page' => $limit, // Number of posts per page
	'paged'          => $paged,
	'post_status'    => 'publish',
	'orderby'        => 'date',
	'order'          => 'DESC'
);

$latest_posts = new WP_Query( $args );

?>
<div class="coastalynk-business-directory-wrapper">
	<div class="coastalynk-business-directory-sidebar">
		<div class="coastalynk-business-directory-sidebar-content-top" style="display: none;">
			<div class="coastalynk-business-directory-sidebar-top-label">
				<?php echo __( 'More Filter', 'coastalynk-blocks' );?>
			</div>
			<div class="coastalynk-business-directory-sidebar-top-close">
				<a href="javascript:;" class="coastalynk-business-directory-sidebar-top-close-link"><i class="fa fa-times" aria-hidden="true"></i></a>
			</div>
		</div>
		<div class="coastalynk-business-directory-sidebar-content" id="coastalynk-business-directory-sidebar-content">
			<div class="coastalynk-business-directory-sidebar-content-item	expandable-box">
				<div class="coastalynk-business-directory-sidebar-content-item-title">
					<?php echo __( 'Search by Name', 'coastalynk-blocks' );?>
					<span class="coastalynk-business-directory-dropdown-arrow">&#9660;</span> <!-- Down arrow unicode -->
				</div>
				<div class="coastalynk-business-directory-sidebar-content-item-data box-content">
					<div class="coastalynk-business-directory-sidebar-content-item-data-search">
						<i class="fa fa-search coastalynk-business-directory-sidebar-content-item-data-search-icon" aria-hidden="true"></i>
						<input type="text" class="coastalynk-business-directory-sidebar-content-item-data-search-input" placeholder="Search...">
					</div>	
				</div>
			</div>
			<div class="coastalynk-business-directory-sidebar-content-item expandable-box">
				<div class="coastalynk-business-directory-sidebar-content-item-title">
					<?php echo __( 'By Service', 'coastalynk-blocks' );?>
					<span class="coastalynk-business-directory-dropdown-arrow">&#9660;</span> <!-- Down arrow unicode -->
				</div>
				<div class="coastalynk-business-directory-sidebar-content-item-data box-content">
					<ul>
						<li><input type="checkbox" name="service" id="service" value="1"><?php echo __( 'Shipping', 'coastalynk-blocks' );?></li>
						<li><input type="checkbox" name="service" id="service" value="2"><?php echo __( 'Customs', 'coastalynk-blocks' );?></li>
						<li><input type="checkbox" name="service" id="service" value="3"><?php echo __( 'Stevedores', 'coastalynk-blocks' );?></li>
						<li><input type="checkbox" name="service" id="service" value="3"><?php echo __( 'Marine Engineers', 'coastalynk-blocks' );?></li>
					</ul>
				</div>
			</div>
			<div class="coastalynk-business-directory-sidebar-content-item expandable-box">
				<div class="coastalynk-business-directory-sidebar-content-item-title">
					<?php echo __( 'Location', 'coastalynk-blocks' );?>
					<span class="coastalynk-business-directory-dropdown-arrow">&#9660;</span> <!-- Down arrow unicode -->
				</div>
				<div class="coastalynk-business-directory-sidebar-content-item-data box-content">
					<ul>
						<li><input type="checkbox" name="service" id="service" value="1"><?php echo __( 'Shipping', 'coastalynk-blocks' );?></li>
						<li><input type="checkbox" name="service" id="service" value="2"><?php echo __( 'Customs', 'coastalynk-blocks' );?></li>
						<li><input type="checkbox" name="service" id="service" value="3"><?php echo __( 'Stevedores', 'coastalynk-blocks' );?></li>
						<li><input type="checkbox" name="service" id="service" value="3"><?php echo __( 'Marine Engineers', 'coastalynk-blocks' );?></li>
					</ul>
				</div>
			</div>
			<div class="coastalynk-business-directory-sidebar-content-item expandable-box">
				<div class="coastalynk-business-directory-sidebar-content-item-title">
					<?php echo __( 'Rating', 'coastalynk-blocks' );?>
					<span class="coastalynk-business-directory-dropdown-arrow">&#9660;</span> <!-- Down arrow unicode -->
				</div>
				<div class="coastalynk-business-directory-sidebar-content-item-data box-content">
					<ul>
						<li><input type="checkbox" name="service" id="service" value="1"><?php echo __( 'Shipping', 'coastalynk-blocks' );?></li>
						<li><input type="checkbox" name="service" id="service" value="2"><?php echo __( 'Customs', 'coastalynk-blocks' );?></li>
						<li><input type="checkbox" name="service" id="service" value="3"><?php echo __( 'Stevedores', 'coastalynk-blocks' );?></li>
						<li><input type="checkbox" name="service" id="service" value="3"><?php echo __( 'Marine Engineers', 'coastalynk-blocks' );?></li>
					</ul>
				</div>
			</div>
		</div>
		<div class="coastalynk-business-directory-sidebar-content-buttons">
			<div class="coastalynk-business-directory-sidebar-content-buttons-reset">
				<a href="<?php echo esc_url( home_url( '/' ) );?>"><?php echo __( 'Reset Filter', 'coastalynk-blocks' );?></a>
			</div>
			<div class="coastalynk-business-directory-sidebar-content-buttons-filter">
				<button class="coastalynk-business-directory-sidebar-content-filter-button" type="submit"><?php echo __( 'Filter', 'coastalynk-blocks' );?></button>
			</div>
		</div>
	</div>
	<div class="coastalynk-business-directory-content"> 
		<div id="coastalynk-business-directory-content-sort-bar" class="coastalynk-business-directory-content-sort-bar">
			<!-- <a href="javascript:;" class="coastalynk-business-directory-content-sort-bar-item"><i class="fa fa-map-marker" aria-hidden="true"></i></a>	 -->
			<div class="coastalynk-business-directory-content-sort-bar-left">
				<div id="coastalynk-business-directory-content-sort-bar-showing-profiles" style="display: none;">
					<button id="coastalynk-business-directory-content-sort-bar-filter-button" class="coastalynk-business-directory-content-sort-bar-filter-button"><i class="fa fa-filter" aria-hidden="true"></i>&nbsp;<?php echo __( 'Filter', 'coastalynk-blocks' );?></button>
					<?php echo __( 'Showing ', 'coastalynk-blocks' );?> <?php echo $latest_posts->post_count;?> <?php echo __( ' of ', 'coastalynk-blocks' );?> <?php echo $latest_posts->found_posts;?><?php echo __( ' profiles', 'coastalynk-blocks' );?>
				</div>
			</div>
			<div class="coastalynk-business-directory-content-sort-bar-right">
				<a href="javascript:;" id="coastalynk-business-directory-content-sort-bar-grid" class="coastalynk-business-directory-content-sort-bar-item"><i class="fa fa-th" aria-hidden="true"></i></a>
				<a href="javascript:;" id="coastalynk-business-directory-content-sort-bar-list" class="coastalynk-business-directory-content-sort-bar-item coastalynk-business-directory-active"><i class="fa fa-list" aria-hidden="true"></i></a>
				<select name="sort" id="sort" class="coastalynk-business-directory-content-sort-bar-select">
					<option value="1"><?php echo __( 'Sort by', 'coastalynk-blocks' );?></option>
					<option value="1"><?php echo __( 'Name', 'coastalynk-blocks' );?></option>
					<option value="2"><?php echo __( 'Rating', 'coastalynk-blocks' );?></option>
					<option value="3"><?php echo __( 'Location', 'coastalynk-blocks' );?></option>
				</select>
			</div>
		</div>
	
<?php
if ( $latest_posts->have_posts() ) {
	echo '<div id="coastlynk-directory-items-wrapper">';
	while ( $latest_posts->have_posts() ) : $latest_posts->the_post();
		?>
			<div class="coastalynk-latest-business-directory-item coastalynk-latest-business-directory-item-list">
				<div class="coastalynk-business-directory-featured-image alignleft">
					<div class="coastalynk-business-directory-top-left-column">
						<div class="coastalynk-business-directory-image-ship-type">
							<?php 
								if (wp_is_mobile()) {
									echo '<img class="coastalynk-business-directory-list-thumbnail" src="'.get_the_post_thumbnail_url(get_the_ID(), 'coastalynk-business-directory-sidebar-thumbnail', array( 'class' => 'alignleft' )).'" alt="'.get_the_title().'" />';
								} else {
									echo '<img class="coastalynk-business-directory-list-thumbnail" src="'.get_the_post_thumbnail_url(get_the_ID(), 'coastalynk-business-directory-list-thumbnail', array( 'class' => 'alignleft' )).'" alt="'.get_the_title().'" />';
								}
							?>
						</div>
						<!-- <div class="coastalynk-business-directory-grid-ship-type">
							<?php echo __( 'Type: Bulk Carrier', 'coastalynk-blocks' );?>
						</div> -->
					</div>
					<div class="coastalynk-business-directory-top-right-column">
						<div class="coastalynk-business-directory-type-of-company">
							<?php echo __( 'Marrine Enginner', 'coastalynk-blocks' );?>
						</div>
						<div class="coastalynk-business-directory-company-title">
							<?php echo get_the_title();?>&nbsp;
						</div>
						<!-- <div class="coastalynk-business-directory-company-rating">
							<img src="<?php echo get_template_directory_uri();?>/assets/images/rating.png" alt="Nigeria" />
						</div> -->
					</div>
				</div>
				<div class="coastalynk-business-directory-bottom-featured-image alignleft">
					<div class="coastalynk-business-directory-top-left-column">
						<div class="coastalynk-business-directory-grid-ship-type">
							<?php echo __( 'Type: Bulk Carrier', 'coastalynk-blocks' );?>
						</div>
					</div>
					<div class="coastalynk-business-directory-top-right-column">
						<div class="coastalynk-business-directory-company-rating">
							<img src="<?php echo get_template_directory_uri();?>/assets/images/rating.png" alt="Nigeria" />
						</div>
					</div>
				</div>
				<div class="coastalynk-business-directory-content">
					<div class="coastalynk-business-directory-list-content-row coastalynk-business-directory-list-types-general">
						<div class="coastalynk-business-directory-list-content-left">
							<div class="coastalynk-business-directory-list-types">
								<input type="button" name="search" id="search" class="coastalynk-business-directory-list-types-button" value="<?php echo __( 'Shipping', 'coastalynk-blocks' );?>" />
							</div>
							<div class="coastalynk-business-directory-list-flag">
								<img src="http://localhost:8089/wp-content/plugins/coastalynk-datalastic-api/images/flags/ng.jpg" width="24px" alt="Nigeria" />
								<span>Nigeria</span>
							</div>
						</div>
						<div class="coastalynk-business-directory-list-content-right">
							<a href="<?php echo get_permalink();?>" class="coastalynk-business-directory-sidebar-content-filter-button" type="submit"><?php echo __( 'View Profile', 'coastalynk-blocks' );?></a>
							<input type="image" src="<?php echo get_template_directory_uri();?>/assets/images/cta-email.png" alt="<?php echo __( 'email', 'coastalynk-blocks' );?>" />
						</div> 
						
					</div>
					<div class="coastalynk-business-directory-list-content-row coastalynk-business-directory-grid-excrypt">
						<?php echo wp_trim_words( get_the_excerpt(), 15, '...' ); ?>
					</div>
					<div class="coastalynk-business-directory-list-content-row   coastalynk-business-directory-listing-title">
						<div class="coastalynk-business-directory-list-content-middle">
							<div class="coastalynk-business-directory-marrine-sentinel">
								<?php echo get_the_title();?>&nbsp;
								<img src="<?php echo get_template_directory_uri();?>/assets/images/sentinal-marrine-verified.png" alt="<?php echo __( 'Sentinel Marine', 'coastalynk-blocks' );?>" />
							</div>
							<div class="coastalynk-business-directory-marrine-broker">
								<?php echo __( 'Ship Broker', 'coastalynk-blocks' );?>
							</div>
						</div>
					</div>
					<div class="coastalynk-business-directory-list-content-row  coastalynk-business-directory-listing-rating">
						<div class="coastalynk-business-directory-list-content-left">
							<img src="<?php echo get_template_directory_uri();?>/assets/images/rating.png" alt="Nigeria" />
						</div>
						<div class="coastalynk-business-directory-list-content-right">
							<img src="<?php echo get_template_directory_uri();?>/assets/images/national-documentation-e-portal.png" width="42px" alt="national documentation e-portal" />
							<img src="<?php echo get_template_directory_uri();?>/assets/images/fedrel-ministry-of-marine.png" width="42px" alt="fedrel ministry of marine" />
							<img src="<?php echo get_template_directory_uri();?>/assets/images/niwa.png" width="42px" alt="niwa" />
						</div> 
					</div>
					<div class="coastalynk-business-directory-ports-wrapper">
						<div class="coastalynk-business-directory-ports-title">
							<?php echo __( 'Services Area:', 'coastalynk-blocks' );?>
						</div>
						<div class="coastalynk-business-directory-ports">
							<div><a href="javascript:;"><img src="http://localhost:8089/wp-content/plugins/coastalynk-datalastic-api/images/flags/ng.jpg" width="24px" alt="Apapa Port" />&nbsp;&nbsp;Apapa Port</a></div>
							<div><a href="javascript:;"><img src="http://localhost:8089/wp-content/plugins/coastalynk-datalastic-api/images/flags/ng.jpg" width="24px" alt="Onne" />&nbsp;&nbsp;Onne</a></div>
							<div><a href="javascript:;"><img src="http://localhost:8089/wp-content/plugins/coastalynk-datalastic-api/images/flags/ng.jpg" width="24px" alt="Tin Can Island" />&nbsp;&nbsp;Tin Can Island</a></div>
							<div><a href="javascript:;"><img src="http://localhost:8089/wp-content/plugins/coastalynk-datalastic-api/images/flags/ng.jpg" width="24px" alt="Calabar" />&nbsp;&nbsp;Calabar</a></div>
							<div><a href="javascript:;"><img src="http://localhost:8089/wp-content/plugins/coastalynk-datalastic-api/images/flags/ng.jpg" width="24px" alt="Nigeria" />&nbsp;&nbsp;LoméLomé</a></div>
							<div><a href="javascript:;"><img src="http://localhost:8089/wp-content/plugins/coastalynk-datalastic-api/images/flags/ng.jpg" width="24px" alt="Tin Can Island" />&nbsp;&nbsp;Tin Can Island</a></div>
							<div><a href="javascript:;"><img src="http://localhost:8089/wp-content/plugins/coastalynk-datalastic-api/images/flags/ng.jpg" width="24px" alt="Calabar" />&nbsp;&nbsp;Calabar</a></div>
							<div><a href="javascript:;"><img src="http://localhost:8089/wp-content/plugins/coastalynk-datalastic-api/images/flags/ng.jpg" width="24px" alt="Nigeria" />&nbsp;&nbsp;LoméLomé</a></div>
							<?php 
								// $categories = get_the_category(get_the_ID());
								// if ( ! empty( $categories ) ) {
								// 	echo '<a href="' . esc_url( get_category_link( $categories[0]->term_id ) ) . '"><img src="http://localhost:8089/wp-content/plugins/coastalynk-datalastic-api/images/flags/ng.jpg" width="24px" alt="Nigeria" />&nbsp;' . esc_html( $categories[0]->name ) . '</a>';
								// };
							?>
						</div>
						
					</div>
					
				</div>
				<div class="coastalynk-business-directory-grid-bottom">
					<a href="<?php echo get_permalink();?>" class="coastalynk-business-directory-sidebar-content-filter-button" type="submit"><?php echo __( 'View Profile', 'coastalynk-blocks' );?></a>
					<input type="image" src="<?php echo get_template_directory_uri();?>/assets/images/cta-email.png" alt="<?php echo __( 'email', 'coastalynk-blocks' );?>" />
				</div>
			</div>


		<?php
	endwhile;
	echo '</div>';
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
echo '</div><div class="coastalynk-business-directory-popup-overlay"></div>';
wp_reset_postdata();
