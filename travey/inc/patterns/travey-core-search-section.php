<?php
/**
 * Pattern content.
 */
return array(
	'title'      => __( 'Core Search Hero', 'travey' ),
	'categories' => array( 'travey-core' ),
	'content'    => '<!-- wp:columns {"style":{"spacing":{"margin":{"top":"0px","bottom":"0px"},"blockGap":{"top":"0px"}}}} -->
<div class="wp-block-columns" style="margin-top:0px;margin-bottom:0px"><!-- wp:column {"className":"travey-margin-top-n70"} -->
<div class="wp-block-column travey-margin-top-n70"><!-- wp:cover {"url":"' . esc_url( trailingslashit( get_template_directory_uri() ) ) . 'assets/img/beach-sea-coast-water-sand-ocean-1200073-pxhere.com_.jpg","id":6,"dimRatio":50,"overlayColor":"black","isUserOverlayColor":true,"minHeight":500,"minHeightUnit":"px","sizeSlug":"large","style":{"spacing":{"padding":{"top":"100px","bottom":"100px","right":"20px","left":"20px"}}}} -->
<div class="wp-block-cover" style="padding-top:100px;padding-right:20px;padding-bottom:100px;padding-left:20px;min-height:500px"><img class="wp-block-cover__image-background wp-image-6 size-large" alt="" src="' . esc_url( trailingslashit( get_template_directory_uri() ) ) . 'assets/img/beach-sea-coast-water-sand-ocean-1200073-pxhere.com_.jpg" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-black-background-color has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:query-title {"type":"search","textAlign":"center","style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}},"typography":{"fontSize":"48px","textTransform":"uppercase","fontStyle":"normal","fontWeight":"600","letterSpacing":"3px"}},"textColor":"white","fontFamily":"lato"} /--></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->',
	'is_sync' => false,
);
