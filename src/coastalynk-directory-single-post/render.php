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
						<div class="coastalynk-directory-single-post-contact-review">
							<form>
								<div class="coastalynk-directory-single-post-review-upload-row">
									<div class="coastalynk-directory-single-post-review-general">
										<?php echo __( 'Your rating for this listing', 'coastalynk-blocks' );?>
										<div class="coastalynk-directory-single-post-review-rating-row">
											<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star.png'; ?>" />
											<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star.png'; ?>" />
											<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star.png'; ?>" />
											<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star.png'; ?>" />
											<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star-half.png'; ?>" />
										</div>
									</div>
									<div class="coastalynk-directory-single-post-review-button">
										<button class="coastalynk-directory-single-post-review-button-upload"><?php echo __( 'Upload', 'coastalynk-blocks' );?></button>
									</div>
								</div>	
								<div class="coastalynk-directory-single-post-review-upload-row">
									<div class="coastalynk-directory-single-post-review-field-half">
										<?php echo __( 'Name', 'coastalynk-blocks' );?>
										<input type="text" name="review_name" id="review_name" placeholder="<?php echo __( 'Enter your name', 'coastalynk-blocks' );?>" />
									</div>
									<div class="coastalynk-directory-single-post-review-field-half">
										<?php echo __( 'Email', 'coastalynk-blocks' );?>
										<input type="email" name="review_name" id="review_name" placeholder="<?php echo __( 'Enter your email', 'coastalynk-blocks' );?>" />
									</div>
								</div>
								<div class="coastalynk-directory-single-post-review-upload-row">
									<div class="coastalynk-directory-single-post-review-field-full">
										<?php echo __( 'Write Review', 'coastalynk-blocks' );?>
										<textarea name="review_name" id="review_name" placeholder="<?php echo __( 'Review', 'coastalynk-blocks' );?>"></textarea>
									</div>
									
								</div>
								<div class="coastalynk-directory-single-post-review-upload-row">
									<button class="coastalynk-directory-single-post-review-button-upload"><?php echo __( 'Submit Review', 'coastalynk-blocks' );?></button>
								</div>
							</form>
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
		<!-- <div class="coastalynk-directory-single-post-content-related-companies">
			<h2><?php echo __( 'Related Companies', 'coastalynk-blocks' );?></h2>	
			<ul class="coastalynk-business-directory-related-companies-single-post-list">
				<li>
					<div class="coastalynk-related-companies-box">
						<div class="coastalynk-related-companies-box-upper-row">
							<div class="coastalynk-related-companies-box-upper-row-left">
								<img src="<?php echo get_template_directory_uri() . '/assets/images/test-logo.png'; ?>" />
							</div>
							<div class="coastalynk-related-companies-box-upper-row-right">
								<div class="coastalynk-related-companies-box-upper-row-right-flag-profile">
									<input type="button" name="search" id="search" class="coastalynk-related-companies-button" value="<?php echo __( 'Shipping', 'coastalynk-blocks' );?>" />
									<span><img src="http://localhost:8089/wp-content/plugins/coastalynk-datalastic-api/images/flags/ng.jpg" width="18px" alt="Nigeria" /></span>
								</div>
								<div class="coastalynk-related-companies-box-upper-row-right-title">
									Company Name
								</div>
								<div class="coastalynk-related-companies-box-upper-row-right-type">
									Oil and Gas
								</div>
								<div class="coastalynk-related-companies-box-upper-row-right-rating">
									<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star.png'; ?>" />
									<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star.png'; ?>" />
									<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star.png'; ?>" />
									<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star.png'; ?>" />
									<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star-half.png'; ?>" />
								</div>
							</div>
						</div>
						<div class="coastalynk-related-companies-box-bottom-row">
							<div class="coastalynk-related-companies-box-bottom-row-left">
								<a href="javascript:;" name="search" id="search" class="coastalynk-related-companies-button"><?php echo __( 'Visit Profile', 'coastalynk-blocks' );?></a>
							</div>
							<div class="coastalynk-related-companies-box-bottom-row-right">
								<img src="<?php echo get_template_directory_uri();?>/assets/images/national-documentation-e-portal.png" width="41px" alt="national documentation e-portal" />
								<img src="<?php echo get_template_directory_uri();?>/assets/images/fedrel-ministry-of-marine.png" width="41px" alt="fedrel ministry of marine" />
								<img src="<?php echo get_template_directory_uri();?>/assets/images/niwa.png" width="41px" alt="niwa" />
							</div>
						</div>
					</div>
				</li>
				<li>
					<div class="coastalynk-related-companies-box">
						Related Companies 2
					</div>
				</li>	
			</ul>
		</div> -->
<div class="coastalynk-directory-single-post-content-related-companies">
	<h2><?php echo __( 'Related Companies', 'coastalynk-blocks' );?></h2>
	<div class="coastalynk-business-directory-related-companies-single-post-list carousel-container">
        <div class="carousel">
            <div class="coastalynk-related-companies-box">
				<div class="coastalynk-related-companies-box-upper-row">
					<div class="coastalynk-related-companies-box-upper-row-left">
						<img src="<?php echo get_template_directory_uri() . '/assets/images/test-logo.png'; ?>" />
					</div>
					<div class="coastalynk-related-companies-box-upper-row-right">
						<div class="coastalynk-related-companies-box-upper-row-right-flag-profile">
							<input type="button" name="search" id="search" class="coastalynk-related-companies-button" value="<?php echo __( 'Shipping', 'coastalynk-blocks' );?>" />
							<span><img src="http://localhost:8089/wp-content/plugins/coastalynk-datalastic-api/images/flags/ng.jpg" width="18px" alt="Nigeria" /></span>
						</div>
						<div class="coastalynk-related-companies-box-upper-row-right-title">
							Company Name
						</div>
						<div class="coastalynk-related-companies-box-upper-row-right-type">
							Oil and Gas
						</div>
						<div class="coastalynk-related-companies-box-upper-row-right-rating">
							<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star.png'; ?>" />
							<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star.png'; ?>" />
							<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star.png'; ?>" />
							<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star.png'; ?>" />
							<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star-half.png'; ?>" />
						</div>
					</div>
				</div>
				<div class="coastalynk-related-companies-box-bottom-row">
					<div class="coastalynk-related-companies-box-bottom-row-left">
						<a href="javascript:;" name="search" id="search" class="coastalynk-related-companies-button"><?php echo __( 'Visit Profile', 'coastalynk-blocks' );?></a>
					</div>
					<div class="coastalynk-related-companies-box-bottom-row-right">
						<img src="<?php echo get_template_directory_uri();?>/assets/images/national-documentation-e-portal.png" width="41px" alt="national documentation e-portal" />
						<img src="<?php echo get_template_directory_uri();?>/assets/images/fedrel-ministry-of-marine.png" width="41px" alt="fedrel ministry of marine" />
						<img src="<?php echo get_template_directory_uri();?>/assets/images/niwa.png" width="41px" alt="niwa" />
					</div>
				</div>
			</div>
           <div class="coastalynk-related-companies-box">
				<div class="coastalynk-related-companies-box-upper-row">
					<div class="coastalynk-related-companies-box-upper-row-left">
						<img src="<?php echo get_template_directory_uri() . '/assets/images/test-logo.png'; ?>" />
					</div>
					<div class="coastalynk-related-companies-box-upper-row-right">
						<div class="coastalynk-related-companies-box-upper-row-right-flag-profile">
							<input type="button" name="search" id="search" class="coastalynk-related-companies-button" value="<?php echo __( 'Shipping', 'coastalynk-blocks' );?>" />
							<span><img src="http://localhost:8089/wp-content/plugins/coastalynk-datalastic-api/images/flags/ng.jpg" width="18px" alt="Nigeria" /></span>
						</div>
						<div class="coastalynk-related-companies-box-upper-row-right-title">
							Company Name
						</div>
						<div class="coastalynk-related-companies-box-upper-row-right-type">
							Oil and Gas
						</div>
						<div class="coastalynk-related-companies-box-upper-row-right-rating">
							<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star.png'; ?>" />
							<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star.png'; ?>" />
							<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star.png'; ?>" />
							<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star.png'; ?>" />
							<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star-half.png'; ?>" />
						</div>
					</div>
				</div>
				<div class="coastalynk-related-companies-box-bottom-row">
					<div class="coastalynk-related-companies-box-bottom-row-left">
						<a href="javascript:;" name="search" id="search" class="coastalynk-related-companies-button"><?php echo __( 'Visit Profile', 'coastalynk-blocks' );?></a>
					</div>
					<div class="coastalynk-related-companies-box-bottom-row-right">
						<img src="<?php echo get_template_directory_uri();?>/assets/images/national-documentation-e-portal.png" width="41px" alt="national documentation e-portal" />
						<img src="<?php echo get_template_directory_uri();?>/assets/images/fedrel-ministry-of-marine.png" width="41px" alt="fedrel ministry of marine" />
						<img src="<?php echo get_template_directory_uri();?>/assets/images/niwa.png" width="41px" alt="niwa" />
					</div>
				</div>
			</div>
           <div class="coastalynk-related-companies-box">
				<div class="coastalynk-related-companies-box-upper-row">
					<div class="coastalynk-related-companies-box-upper-row-left">
						<img src="<?php echo get_template_directory_uri() . '/assets/images/test-logo.png'; ?>" />
					</div>
					<div class="coastalynk-related-companies-box-upper-row-right">
						<div class="coastalynk-related-companies-box-upper-row-right-flag-profile">
							<input type="button" name="search" id="search" class="coastalynk-related-companies-button" value="<?php echo __( 'Shipping', 'coastalynk-blocks' );?>" />
							<span><img src="http://localhost:8089/wp-content/plugins/coastalynk-datalastic-api/images/flags/ng.jpg" width="18px" alt="Nigeria" /></span>
						</div>
						<div class="coastalynk-related-companies-box-upper-row-right-title">
							Company Name
						</div>
						<div class="coastalynk-related-companies-box-upper-row-right-type">
							Oil and Gas
						</div>
						<div class="coastalynk-related-companies-box-upper-row-right-rating">
							<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star.png'; ?>" />
							<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star.png'; ?>" />
							<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star.png'; ?>" />
							<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star.png'; ?>" />
							<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star-half.png'; ?>" />
						</div>
					</div>
				</div>
				<div class="coastalynk-related-companies-box-bottom-row">
					<div class="coastalynk-related-companies-box-bottom-row-left">
						<a href="javascript:;" name="search" id="search" class="coastalynk-related-companies-button"><?php echo __( 'Visit Profile', 'coastalynk-blocks' );?></a>
					</div>
					<div class="coastalynk-related-companies-box-bottom-row-right">
						<img src="<?php echo get_template_directory_uri();?>/assets/images/national-documentation-e-portal.png" width="41px" alt="national documentation e-portal" />
						<img src="<?php echo get_template_directory_uri();?>/assets/images/fedrel-ministry-of-marine.png" width="41px" alt="fedrel ministry of marine" />
						<img src="<?php echo get_template_directory_uri();?>/assets/images/niwa.png" width="41px" alt="niwa" />
					</div>
				</div>
			</div>
           <div class="coastalynk-related-companies-box">
				<div class="coastalynk-related-companies-box-upper-row">
					<div class="coastalynk-related-companies-box-upper-row-left">
						<img src="<?php echo get_template_directory_uri() . '/assets/images/test-logo.png'; ?>" />
					</div>
					<div class="coastalynk-related-companies-box-upper-row-right">
						<div class="coastalynk-related-companies-box-upper-row-right-flag-profile">
							<input type="button" name="search" id="search" class="coastalynk-related-companies-button" value="<?php echo __( 'Shipping', 'coastalynk-blocks' );?>" />
							<span><img src="http://localhost:8089/wp-content/plugins/coastalynk-datalastic-api/images/flags/ng.jpg" width="18px" alt="Nigeria" /></span>
						</div>
						<div class="coastalynk-related-companies-box-upper-row-right-title">
							Company Name
						</div>
						<div class="coastalynk-related-companies-box-upper-row-right-type">
							Oil and Gas
						</div>
						<div class="coastalynk-related-companies-box-upper-row-right-rating">
							<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star.png'; ?>" />
							<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star.png'; ?>" />
							<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star.png'; ?>" />
							<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star.png'; ?>" />
							<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star-half.png'; ?>" />
						</div>
					</div>
				</div>
				<div class="coastalynk-related-companies-box-bottom-row">
					<div class="coastalynk-related-companies-box-bottom-row-left">
						<a href="javascript:;" name="search" id="search" class="coastalynk-related-companies-button"><?php echo __( 'Visit Profile', 'coastalynk-blocks' );?></a>
					</div>
					<div class="coastalynk-related-companies-box-bottom-row-right">
						<img src="<?php echo get_template_directory_uri();?>/assets/images/national-documentation-e-portal.png" width="41px" alt="national documentation e-portal" />
						<img src="<?php echo get_template_directory_uri();?>/assets/images/fedrel-ministry-of-marine.png" width="41px" alt="fedrel ministry of marine" />
						<img src="<?php echo get_template_directory_uri();?>/assets/images/niwa.png" width="41px" alt="niwa" />
					</div>
				</div>
			</div>
            <div class="coastalynk-related-companies-box">
				<div class="coastalynk-related-companies-box-upper-row">
					<div class="coastalynk-related-companies-box-upper-row-left">
						<img src="<?php echo get_template_directory_uri() . '/assets/images/test-logo.png'; ?>" />
					</div>
					<div class="coastalynk-related-companies-box-upper-row-right">
						<div class="coastalynk-related-companies-box-upper-row-right-flag-profile">
							<input type="button" name="search" id="search" class="coastalynk-related-companies-button" value="<?php echo __( 'Shipping', 'coastalynk-blocks' );?>" />
							<span><img src="http://localhost:8089/wp-content/plugins/coastalynk-datalastic-api/images/flags/ng.jpg" width="18px" alt="Nigeria" /></span>
						</div>
						<div class="coastalynk-related-companies-box-upper-row-right-title">
							Company Name
						</div>
						<div class="coastalynk-related-companies-box-upper-row-right-type">
							Oil and Gas
						</div>
						<div class="coastalynk-related-companies-box-upper-row-right-rating">
							<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star.png'; ?>" />
							<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star.png'; ?>" />
							<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star.png'; ?>" />
							<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star.png'; ?>" />
							<img width="20px" src="<?php echo get_template_directory_uri() . '/assets/images/yellow-rate-star-half.png'; ?>" />
						</div>
					</div>
				</div>
				<div class="coastalynk-related-companies-box-bottom-row">
					<div class="coastalynk-related-companies-box-bottom-row-left">
						<a href="javascript:;" name="search" id="search" class="coastalynk-related-companies-button"><?php echo __( 'Visit Profile', 'coastalynk-blocks' );?></a>
					</div>
					<div class="coastalynk-related-companies-box-bottom-row-right">
						<img src="<?php echo get_template_directory_uri();?>/assets/images/national-documentation-e-portal.png" width="41px" alt="national documentation e-portal" />
						<img src="<?php echo get_template_directory_uri();?>/assets/images/fedrel-ministry-of-marine.png" width="41px" alt="fedrel ministry of marine" />
						<img src="<?php echo get_template_directory_uri();?>/assets/images/niwa.png" width="41px" alt="niwa" />
					</div>
				</div>
			</div>
        </div>
        
        <div class="carousel-nav">
            <button class="nav-button prev">&#10094;</button>
            <button class="nav-button next">&#10095;</button>
        </div>
        
        <div class="carousel-indicators">
            <div class="indicator active"></div>
            <div class="indicator"></div>
            <div class="indicator"></div>
        </div>
    </div>
</div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const carousel = document.querySelector('.carousel');
            const items = document.querySelectorAll('.coastalynk-related-companies-box');
            const prevButton = document.querySelector('.prev');
            const nextButton = document.querySelector('.next');
            const indicators = document.querySelectorAll('.indicator');
            
            let currentIndex = 0;
            const itemsPerView = getItemsPerView();
            const totalSlides = Math.ceil(items.length / itemsPerView);
            
            function getItemsPerView() {
                if (window.innerWidth < 480) return 1;
                if (window.innerWidth < 768) return 2;
                return 3;
            }
            
            function updateCarousel() {
                const itemWidth = 100 / itemsPerView;
                const translateX = -currentIndex * itemWidth;
                carousel.style.transform = `translateX(${translateX}%)`;
                
                // Update indicators
                indicators.forEach((indicator, index) => {
                    indicator.classList.toggle('active', index === currentIndex);
                });
            }
            
            function nextSlide() {
                if (currentIndex < totalSlides - 1) {
                    currentIndex++;
                } else {
                    currentIndex = 0;
                }
                updateCarousel();
            }
            
            function prevSlide() {
                if (currentIndex > 0) {
                    currentIndex--;
                } else {
                    currentIndex = totalSlides - 1;
                }
                updateCarousel();
            }
            
            // Event listeners
            prevButton.addEventListener('click', prevSlide);
            nextButton.addEventListener('click', nextSlide);
            
            // Indicator click events
            indicators.forEach((indicator, index) => {
                indicator.addEventListener('click', () => {
                    currentIndex = index;
                    updateCarousel();
                });
            });
            
            // Handle window resize
            window.addEventListener('resize', function() {
                const newItemsPerView = getItemsPerView();
                if (newItemsPerView !== itemsPerView) {
                    currentIndex = 0;
                    updateCarousel();
                }
            });
            
            // Initialize carousel
            updateCarousel();
        });


    </script>
	
	<?php
}
