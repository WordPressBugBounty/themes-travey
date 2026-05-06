<?php
/**
 * Pattern content.
 */
return array(
	'title'      => __( 'Core Single Hero', 'travey' ),
	'categories' => array( 'travey-core' ),
	'content'    => '<!-- wp:columns {"style":{"spacing":{"margin":{"top":"0px","bottom":"0px"},"blockGap":{"top":"0px"}}}} -->
<div class="wp-block-columns" style="margin-top:0px;margin-bottom:0px"><!-- wp:column {"className":"travey-margin-top-n80 travey-z-index-0"} -->
<div class="wp-block-column travey-margin-top-n80 travey-z-index-0"><!-- wp:cover {"url":"' . esc_url( trailingslashit( get_template_directory_uri() ) ) . 'assets/img/beach-sea-palm-tropical-island-tree-1634361-pxhere.com_.jpg","id":35,"dimRatio":50,"overlayColor":"black","isUserOverlayColor":true,"minHeight":571,"minHeightUnit":"px","sizeSlug":"large","style":{"spacing":{"padding":{"top":"10rem","bottom":"10rem","right":"20px","left":"20px"}}}} -->
<div class="wp-block-cover" style="padding-top:10rem;padding-right:20px;padding-bottom:10rem;padding-left:20px;min-height:571px"><img class="wp-block-cover__image-background wp-image-35 size-large" alt="" src="' . esc_url( trailingslashit( get_template_directory_uri() ) ) . 'assets/img/beach-sea-palm-tropical-island-tree-1634361-pxhere.com_.jpg" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-black-background-color has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:post-title {"textAlign":"center","level":1,"style":{"typography":{"fontSize":"48px","textTransform":"uppercase","fontStyle":"normal","fontWeight":"600","letterSpacing":"3px"}},"textColor":"white","fontFamily":"lato"} /--></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->',
	'is_sync' => false,
);
