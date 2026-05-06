<?php
/**
 * Pattern content.
 */
return array(
	'title'      => __( 'Core 404', 'travey' ),
	'categories' => array( 'travey-core' ),
	'content'    => '<!-- wp:group {"style":{"spacing":{"blockGap":"0px","margin":{"top":"0px","bottom":"0px"}}},"layout":{"wideSize":"","contentSize":""}} -->
<div class="wp-block-group" style="margin-top:0px;margin-bottom:0px"><!-- wp:cover {"url":"' . esc_url( trailingslashit( get_template_directory_uri() ) ) . 'assets/img/landscape-coast-sky-sunrise-sunset-hill-105304-pxhere.com_.jpg","id":4,"dimRatio":40,"overlayColor":"black","isUserOverlayColor":true,"contentPosition":"center center","sizeSlug":"large","className":"travey-margin-top-n80 travey"} -->
<div class="wp-block-cover travey-margin-top-n80 travey"><img class="wp-block-cover__image-background wp-image-4 size-large" alt="" src="' . esc_url( trailingslashit( get_template_directory_uri() ) ) . 'assets/img/landscape-coast-sky-sunrise-sunset-hill-105304-pxhere.com_.jpg" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-black-background-color has-background-dim-40 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"tagName":"main","style":{"spacing":{"padding":{"top":"260px","bottom":"260px","left":"20px","right":"20px"}}},"layout":{"wideSize":"1140px"}} -->
<main class="wp-block-group" style="padding-top:260px;padding-right:20px;padding-bottom:260px;padding-left:20px"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"textAlign":"center","level":1,"style":{"spacing":{"margin":{"bottom":"13px"}},"typography":{"fontSize":"40px","fontStyle":"normal","fontWeight":"600"}},"textColor":"white","fontFamily":"lato"} -->
<h1 class="wp-block-heading has-text-align-center has-white-color has-text-color has-lato-font-family" style="margin-bottom:13px;font-size:40px;font-style:normal;font-weight:600">Page Not Found</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"16px"}},"textColor":"white","fontFamily":"heebo"} -->
<p class="has-text-align-center has-white-color has-text-color has-heebo-font-family" style="font-size:16px">It looks like nothing was found at this location. Maybe try a search?</p>
<!-- /wp:paragraph -->

<!-- wp:spacer {"height":"40px"} -->
<div style="height:40px" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->

<!-- wp:group {"layout":{"type":"constrained","contentSize":"720px"}} -->
<div class="wp-block-group"><!-- wp:search {"label":"Search...","showLabel":false,"width":100,"widthUnit":"%","buttonText":"Search","buttonUseIcon":true,"align":"center","style":{"border":{"radius":"5px","width":"0px","style":"none"}},"backgroundColor":"gv-color-primary","textColor":"white"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></main>
<!-- /wp:group --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group -->',
	'is_sync' => false,
);
