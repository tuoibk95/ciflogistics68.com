<?php

function farm_grid_render()
{
    $posts = get_posts([
        'post_type' => 'farm',
        'numberposts' => 8,
        'orderby' => 'ID',
    ]);

    $shortcode = '<div class="row large-columns-3 medium-columns-1 small-columns-1 row-large slider row-slider slider-nav-reveal slider-nav-push"  data-flickity-options=\'{"imagesLoaded": true, "groupCells": "100%", "dragThreshold" : 5, "cellAlign": "left","wrapAround": true,"prevNextButtons": true,"percentPosition": true,"pageDots": false, "rightToLeft": false, "autoPlay" : false}\'>';
   
    foreach ($posts as $post) {
        $shortcode .= ' <div class="col post-item" >
			<div class="col-inner">
			<a href="'. get_permalink($post) .'" class="plain">
				<div class="box box-default box-text-bottom box-blog-post has-hover">
            					<div class="box-image" >
  						<div class="image-zoom image-cover" style="padding-top:100%;">
  							<img width="300" height="300" src="'. get_the_post_thumbnail_url($post, 'large') .'" class="attachment-medium size-medium wp-post-image" alt="" decoding="async" loading="lazy" srcset="'. get_the_post_thumbnail_url($post, 'large') .' 300w, '. get_the_post_thumbnail_url($post, 'large') .' 100w, '. get_the_post_thumbnail_url($post, 'large') .' 600w" sizes="(max-width: 300px) 100vw, 300px" />  							  							  						</div>
  						  					</div>
          					<div class="box-text text-center" >
					<div class="box-text-inner blog-post-inner">

					
										<h5 class="post-title is-larger ">'. $post->post_title .'</h5>
										<div class="is-divider"></div>
					</div>
					</div>
															
					</div>
				</a>
			</div>
			</div>';

    }

    $shortcode .= '</div>';

    return $shortcode;
}

add_shortcode('farm_grid', 'farm_grid_render');