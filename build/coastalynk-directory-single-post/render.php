<?php
/**
 * @see https://github.com/WordPress/gutenberg/blob/trunk/docs/reference-guides/block-api/block-metadata.md#render
 */

global $post;
if( isset(  $post ) && isset( $post->ID ) ) {
	$ID =  $post->ID;
	$post_title = $post->post_title;
	$post_date = $post->post_date;
	$post_content = $post->post_content;
	$post_excerpt = $post->post_excerpt;
	?>
		<div class="coastalynk-directory-single-post-wrapper">
			<div class="coastalynk-directory-single-post-breadcrum">
				<a href="<?php echo site_url();?>"><img src="<?php echo get_template_directory_uri() . '/assets/images/bredcrumb-home-icon.png'; ?>" /></a> &gt; 
				<a href="<?php echo site_url();?>/business_directory"><?php echo __( 'Directory', 'coastalynk-blocks' );?></a> &gt; <?php echo $post_title;?>

			</div>
			<div class="coastalynk-directory-single-post-content">
				<div class="coastalynk-directory-single-post-left-content">
					<div class="coastalynk-directory-single-post-title-box">
						
						<div class="coastalynk-directory-single-post-title-row">
							<h1><?php echo $post_title;?></h1> 
							<img height="30px" src="<?php echo get_template_directory_uri() . '/assets/images/verified-directory-icon.png'; ?>" />
							<img height="30px" src="<?php echo get_template_directory_uri() . '/assets/images/stevedores-icon.png'; ?>" />
							
						</div>
						<div class="coastalynk-directory-single-post-title-row">
							<div class="coastalynk-directory-single-post-address-row">
								<i class="fa fa-map-marker" aria-hidden="true"></i>
								<span><?php echo __( 'Ostuferhafen 15 Kiel, Schleswig-Holstein 24149 Germany', 'coastalynk-blocks' );?></span>
							</div>
						</div>
						<div class="coastalynk-directory-single-post-title-row">
							<div class="coastalynk-directory-single-post-rating-row">
								<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star.png'; ?>" />
								<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star.png'; ?>" />
								<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star.png'; ?>" />
								<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star.png'; ?>" />
								<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star-half.png'; ?>" />
							</div>
							<div class="coastalynk-directory-single-post-rating-row">
								<a href=""><?php echo __( '73 rating', 'coastalynk-blocks' );?></a>
							</div>
						</div>

					</div>	
					<div class="coastalynk-directory-single-post-overview-box">
						<h2><?php echo __( 'Overview', 'coastalynk-blocks' );?></h2>
						<div class="coastalynk-directory-single-post-overview-box-content">
							<p>
								<?php echo $post_content;?>
							</p>
							<div class="coastalynk-directory-single-post-overview-box-content-facilities">
								<div class="coastalynk-directory-single-post-overview-box-content-facility">
									<i class="fa fa-arrow-circle-o-right" aria-hidden="true"></i>&nbsp;
									<?php echo __( 'Mooring', 'coastalynk-blocks' );?>
								</div>
								<div class="coastalynk-directory-single-post-overview-box-content-facility">
									<i class="fa fa-arrow-circle-o-right" aria-hidden="true"></i>&nbsp;
									<?php echo __( 'Stevedoring', 'coastalynk-blocks' );?>
								</div>
								<div class="coastalynk-directory-single-post-overview-box-content-facility">
									<i class="fa fa-arrow-circle-o-right" aria-hidden="true"></i>&nbsp;
									<?php echo __( 'Loading', 'coastalynk-blocks' );?>
								</div>
								<div class="coastalynk-directory-single-post-overview-box-content-facility">
									<i class="fa fa-arrow-circle-o-right" aria-hidden="true"></i>&nbsp;
									<?php echo __( 'Transportation', 'coastalynk-blocks' );?>
								</div>
								<div class="coastalynk-directory-single-post-overview-box-content-facility">
									<i class="fa fa-arrow-circle-o-right" aria-hidden="true"></i>&nbsp;
									<?php echo __( 'Handling', 'coastalynk-blocks' );?>
								</div>
								<div class="coastalynk-directory-single-post-overview-box-content-facility">
									<i class="fa fa-arrow-circle-o-right" aria-hidden="true"></i>&nbsp;
									<?php echo __( 'Stowage', 'coastalynk-blocks' );?>
								</div>
							</div>
							<p>
								<?php echo __( 'Trusted & verified partner for smooth and reliable port operations', 'coastalynk-blocks' );?>
							</p>
							<div class="coastalynk-business-directory-single-post-overview-verified">
								<img src="<?php echo get_template_directory_uri();?>/assets/images/national-documentation-e-portal.png" width="80px" alt="national documentation e-portal" />
								<img src="<?php echo get_template_directory_uri();?>/assets/images/fedrel-ministry-of-marine.png" width="80px" alt="fedrel ministry of marine" />
								<img src="<?php echo get_template_directory_uri();?>/assets/images/niwa.png" width="80px" alt="niwa" />
							</div> 
						</div>
					</div>
					<div class="coastalynk-directory-single-post-contact-box">
						<h2><?php echo __( 'Contact Information', 'coastalynk-blocks' );?></h2>
						<div class="coastalynk-directory-single-post-contact-content">
							<div>
								<i class="fa fa-reply" aria-hidden="true"></i>&nbsp;
								<?php echo __( 'Email:', 'coastalynk-blocks' );?> <?php echo __( 'auftrag@ksk-kiel.de', 'coastalynk-blocks' );?>
							</div>
							<div>
								<i class="fa fa-eur" aria-hidden="true"></i>&nbsp;
								<?php echo __( 'Accepted Currency:', 'coastalynk-blocks' );?> <?php echo __( 'Euro', 'coastalynk-blocks' );?>
							</div>
						</div>
						<div class="coastalynk-directory-single-post-contact-content">
							<div>
								<i class="fa fa-phone" aria-hidden="true"></i>&nbsp;
								<?php echo __( 'Phone:', 'coastalynk-blocks' );?> <?php echo __( '1234-5667-856', 'coastalynk-blocks' );?>
							</div>
							<div>
								<i class="fa fa-internet-explorer" aria-hidden="true"></i>&nbsp;
								<?php echo __( 'Website:', 'coastalynk-blocks' );?> <?php echo __( 'ksk-kiel.de', 'coastalynk-blocks' );?>
							</div>
						</div>
					</div>
					<div class="coastalynk-directory-single-post-review-box">
						<h2><?php echo __( 'Review', 'coastalynk-blocks' );?></h2>
						<div class="coastalynk-directory-single-post-contact-content">

						</div>
					</div>
				</div>
				<div class="coastalynk-directory-single-post-right-content">
					<div class="coastalynk-business-directory-image-single-post">
						<?php 
							if (wp_is_mobile()) {
								echo '<img class="coastalynk-business-directory-list-thumbnail" src="'.get_the_post_thumbnail_url(get_the_ID(), 'coastalynk-business-directory-sidebar-thumbnail', array( 'class' => 'alignleft' )).'" alt="'.get_the_title().'" />';
							} else {
								echo '<img class="coastalynk-business-directory-list-thumbnail" src="'.get_the_post_thumbnail_url(get_the_ID(), 'coastalynk-business-directory-list-thumbnail', array( 'class' => 'alignleft' )).'" alt="'.get_the_title().'" />';
							}
						?>
					</div>
					<div class="coastalynk-business-directory-openning-hour-single-post">
						<h2><?php echo __( 'Opening Hours', 'coastalynk-blocks' );?></h2>
						<ul class="coastalynk-business-directory-openning-hour-single-post-list">
							<li>
								<div><?php echo __( 'Monday', 'coastalynk-blocks' );?></div>
								<div><?php echo __( '08:00 - 17:00', 'coastalynk-blocks' );?></div>
							</li>
							<li>
								<div><?php echo __( 'Tuesday', 'coastalynk-blocks' );?></div>
								<div><?php echo __( '08:00 - 17:00', 'coastalynk-blocks' );?></div>
							</li>
							<li>
								<div><?php echo __( 'Wednessday', 'coastalynk-blocks' );?></div>
								<div><?php echo __( '08:00 - 17:00', 'coastalynk-blocks' );?></div>
							</li>
							<li>
								<div><?php echo __( 'Thursday', 'coastalynk-blocks' );?></div>
								<div><?php echo __( '08:00 - 17:00', 'coastalynk-blocks' );?></div>
							</li>
							<li>
								<div><?php echo __( 'Friday', 'coastalynk-blocks' );?></div>
								<div><?php echo __( '08:00 - 17:00', 'coastalynk-blocks' );?></div>
							</li>
							<li>
								<div><?php echo __( 'Saturday', 'coastalynk-blocks' );?></div>
								<div><?php echo __( 'Closed', 'coastalynk-blocks' );?></div>
							</li>
							<li>
								<div><?php echo __( 'Sunday', 'coastalynk-blocks' );?></div>
								<div><?php echo __( 'Closed', 'coastalynk-blocks' );?></div>
							</li>
						</ul>
					</div>
					<div class="coastalynk-business-directory-location-map-single-post">
						<h2><?php echo __( 'Location', 'coastalynk-blocks' );?></h2>
						<img src="<?php echo get_template_directory_uri() . '/assets/images/directory-company-map.png'; ?>" />
					</div>
					<div class="coastalynk-business-directory-ports-served-single-post">
						<h2><?php echo __( 'Ports Served', 'coastalynk-blocks' );?></h2>
						<div class="coastalynk-business-directory-ports-served">
							<a href="javascript:;" class="coastalynk-business-directory-ports-served-item"><?php echo __( 'Buenos Aires, AR', 'coastalynk-blocks' );?></a>
							<a href="javascript:;" class="coastalynk-business-directory-ports-served-item"><?php echo __( 'Sydney, AU', 'coastalynk-blocks' );?></a>
							<a href="javascript:;" class="coastalynk-business-directory-ports-served-item"><?php echo __( 'Recife, BR', 'coastalynk-blocks' );?></a>
							<a href="javascript:;" class="coastalynk-business-directory-ports-served-item"><?php echo __( 'Rio de Janeiro, BR', 'coastalynk-blocks' );?></a>
							<a href="javascript:;" class="coastalynk-business-directory-ports-served-item"><?php echo __( 'Freeport Grand Bahama, BS', 'coastalynk-blocks' );?></a>
							<a href="javascript:;" class="coastalynk-business-directory-ports-served-item"><?php echo __( 'Nassau, BS', 'coastalynk-blocks' );?></a>
							<a href="javascript:;" class="coastalynk-business-directory-ports-served-item"><?php echo __( 'Halifax, CA', 'coastalynk-blocks' );?></a>
							<a href="javascript:;" class="coastalynk-business-directory-ports-served-item"><?php echo __( 'Montreal, CA', 'coastalynk-blocks' );?></a>
							<a href="javascript:;" class="coastalynk-business-directory-ports-served-item"><?php echo __( 'Quebec, CA', 'coastalynk-blocks' );?></a>
						</div>
					</div>
				</div>
			</div>
		</div>
	<?php
}
