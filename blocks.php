<?php
 // Register a new block.
      $banner = array(
        'name'            => 'banner',
        'title'           => __( 'Banner', 'karmamoving' ),
        'description'     => __( 'A custom banner.', 'karmamoving.com' ),
        'render_callback' => 'my_acf_block_render_callback',
        'category'        => 'karmamoving-blocks',
        'icon'            => 'money',
        'keywords'        => array( 'banner' ),
      );
      $blog = array(
        'name'            => 'blog',
        'title'           => __( 'Blog', 'parkview' ),
        'description'     => __( 'Blog section.', 'Parkview Moving' ),
        'render_callback' => 'my_acf_block_render_callback',
        'category'        => 'parkview-blocks',
        'icon'            => 'welcome-write-blog',
        'keywords'        => array( 'map' ),
      );
      $counter = array(
        'name'            => 'counter',
        'title'           => __( 'Counter', 'karmamoving' ),
        'description'     => __( 'Basic Counter Section.', 'karmamoving.com' ),
        'render_callback' => 'my_acf_block_render_callback',
        'category'        => 'karmamoving-blocks',
        'icon'            => 'backup',
        'keywords'        => array( 'counter' ),
      );
      $cta = array(
        'name'            => 'cta',
        'title'           => __( 'Cta', 'karmamoving' ),
        'description'     => __( 'A custom call to action section.', 'karmamoving.com' ),
        'render_callback' => 'my_acf_block_render_callback',
        'category'        => 'karmamoving-blocks',
        'icon'            => 'table-row-before',
        'keywords'        => array( 'Cta' ),
      );
      $faq = array(
        'name'            => 'faq',
        'title'           => __( 'Faq', 'karmamoving' ),
        'description'     => __( 'A custom faq section.', 'karmamoving.com' ),
        'render_callback' => 'my_acf_block_render_callback',
        'category'        => 'karmamoving-blocks',
        'icon'            => 'editor-ul',
        'keywords'        => array( 'faq' ),
      );
      $html = array(
        'name'            => 'html',
        'title'           => __( 'Html', 'karmamoving' ),
        'description'     => __( 'Custom HTML section.', 'karmamoving.com' ),
        'render_callback' => 'my_acf_block_render_callback',
        'category'        => 'karmamoving-blocks',
        'icon'            => 'html',
        'keywords'        => array( 'html code' ),
      );
      $iconboxaside = array(
        'name'            => 'iconboxaside',
        'title'           => __( 'Icon Box Aside', 'karmamoving' ),
        'description'     => __( 'A grid section with icon boxes.', 'karmamoving.com' ),
        'render_callback' => 'my_acf_block_render_callback',
        'category'        => 'karmamoving-blocks',
        'icon'            => 'align-left',
        'keywords'        => array( 'icon box aside' ),
      );
      $iconbox = array(
        'name'            => 'iconbox',
        'title'           => __( 'Icon Box Grid', 'karmamoving' ),
        'description'     => __( 'A grid section with icon boxes.', 'karmamoving.com' ),
        'render_callback' => 'my_acf_block_render_callback',
        'category'        => 'karmamoving-blocks',
        'icon'            => 'grid-view',
        'keywords'        => array( 'icon box' ),
      );
      $iconlist = array(
        'name'            => 'iconlist',
        'title'           => __( 'Icon List', 'karmamoving' ),
        'description'     => __( 'Icon List section.', 'karmamoving.com' ),
        'render_callback' => 'my_acf_block_render_callback',
        'category'        => 'karmamoving-blocks',
        'icon'            => 'editor-ul',
        'keywords'        => array( 'icon list' ),
      );
      $imagebox = array(
        'name'            => 'imagebox',
        'title'           => __( 'Image Box Grid', 'karmamoving' ),
        'description'     => __( 'A grid section with icon boxes.', 'karmamoving.com' ),
        'render_callback' => 'my_acf_block_render_callback',
        'category'        => 'karmamoving-blocks',
        'icon'            => 'format-image',
        'keywords'        => array( 'image box' ),
      );
      $imagegridtext = array(
        'name'            => 'imagegridtext',
        'title'           => __( 'Image Grid Text', 'karmamoving' ),
        'description'     => __( 'An icon grid section with text.', 'karmamoving.com' ),
        'render_callback' => 'my_acf_block_render_callback',
        'category'        => 'karmamoving-blocks',
        'icon'            => 'editor-table',
        'keywords'        => array( 'image grid text' ),
      );
      $imageiconlist = array(
        'name'            => 'imageiconlist',
        'title'           => __( 'Image Icon List', 'karmamoving' ),
        'description'     => __( 'Icon List with Image section.', 'karmamoving.com' ),
        'render_callback' => 'my_acf_block_render_callback',
        'category'        => 'karmamoving-blocks',
        'icon'            => 'table-col-before',
        'keywords'        => array( 'icon list' ),
      );
      $imageprogress = array(
        'name'            => 'imageprogress',
        'title'           => __( 'Image Progress Steps', 'karmamoving' ),
        'description'     => __( 'Image Progress Steps Section.', 'karmamoving.com' ),
        'render_callback' => 'my_acf_block_render_callback',
        'category'        => 'karmamoving-blocks',
        'icon'            => 'backup',
        'keywords'        => array( 'progress' ),
      );
      $logos = array(
        'name'            => 'Logos',
        'title'           => __( 'Logos', 'karmamoving' ),
        'description'     => __( 'A custom logos section.', 'karmamoving.com' ),
        'render_callback' => 'my_acf_block_render_callback',
        'category'        => 'karmamoving-blocks',
        'icon'            => 'podio',
        'keywords'        => array( 'logos' ),
      );
      $logosaside = array(
        'name'            => 'logosaside',
        'title'           => __( 'Logos Aside', 'karmamoving' ),
        'description'     => __( 'Section with logos on side.', 'karmamoving.com' ),
        'render_callback' => 'my_acf_block_render_callback',
        'category'        => 'karmamoving-blocks',
        'icon'            => 'podio',
        'keywords'        => array( 'logos aside' ),
      );
      $mainform = array(
        'name'            => 'mainform',
        'title'           => __( 'Mainform', 'karmamoving' ),
        'description'     => __( 'Main form custom section.', 'karmamoving.com' ),
        'render_callback' => 'my_acf_block_render_callback',
        'category'        => 'karmamoving-blocks',
        'icon'            => 'email',
        'keywords'        => array( 'form' ),
      );
      $mapaside = array(
        'name'            => 'mapaside',
        'title'           => __( 'Map Aside', 'karmamoving' ),
        'description'     => __( 'Map with Content section.', 'karmamoving.com' ),
        'render_callback' => 'my_acf_block_render_callback',
        'category'        => 'karmamoving-blocks',
        'icon'            => 'location-alt',
        'keywords'        => array( 'map' ),
    );
    $map = array(
      'name'            => 'map',
      'title'           => __( 'Map', 'karmamoving' ),
      'description'     => __( 'Map section.', 'karmamoving.com' ),
      'render_callback' => 'my_acf_block_render_callback',
      'category'        => 'karmamoving-blocks',
      'icon'            => 'location',
      'keywords'        => array( 'map' ),
    );
    $progress = array(
      'name'            => 'progress',
      'title'           => __( 'Progress Steps', 'karmamoving' ),
      'description'     => __( 'Progress Steps Section.', 'karmamoving.com' ),
      'render_callback' => 'my_acf_block_render_callback',
      'category'        => 'karmamoving-blocks',
      'icon'            => 'clock',
      'keywords'        => array( 'progress' ),
    );
    $sidebaraside = array(
      'name'            => 'sidebaraside',
      'title'           => __( 'Sidebaraside', 'karmamoving' ),
      'description'     => __( 'A custom section with sidebar.', 'karmamoving.com' ),
      'render_callback' => 'my_acf_block_render_callback',
      'category'        => 'karmamoving-blocks',
      'icon'            => 'align-left',
      'keywords'        => array( 'sidebar aside' ),
    );
    $simplecontent = array(
      'name'            => 'simplecontent',
      'title'           => __( 'Simplecontent', 'karmamoving' ),
      'description'     => __( 'A custom simple content section.', 'karmamoving.com' ),
      'render_callback' => 'my_acf_block_render_callback',
      'category'        => 'karmamoving-blocks',
      'icon'            => 'editor-alignleft', 
      'keywords'        => array( 'Simple Content' ),
    );
    $simplecontentpost = array(
      'name'            => 'simplecontentpost',
      'title'           => __( 'Simplecontentpost', 'karmamoving' ),
      'description'     => __( 'A custom simple content section forp posts.', 'karmamoving.com' ),
      'render_callback' => 'my_acf_block_render_callback',
      'category'        => 'karmamoving-blocks',
      'icon'            => 'editor-alignleft', 
      'keywords'        => array( 'Simple Content' ),
    );
    $slider = array(
      'name'            => 'slider',
      'title'           => __( 'Slider', 'karmamoving' ),
      'description'     => __( 'A custom slider section.', 'karmamoving.com' ),
      'render_callback' => 'my_acf_block_render_callback',
      'category'        => 'karmamoving-blocks',
      'icon'            => 'leftright',
      'keywords'        => array( 'slider' ),
    );
    $testimonials = array(
      'name'            => 'testomonials',
      'title'           => __( 'Testimonials Slider', 'karmamoving' ),
      'description'     => __( 'A custom testimonial section.', 'karmamoving.com' ),
      'render_callback' => 'my_acf_block_render_callback',
      'category'        => 'karmamoving-blocks',
      'icon'            => 'list-view',
      'keywords'        => array( 'testimonials' ),
    );
    $textimage = array(
      'name'            => 'textimage',
      'title'           => __( 'Text with image', 'karmamoving' ),
      'description'     => __( 'A custom text with image.', 'karmamoving.com' ),
      'render_callback' => 'my_acf_block_render_callback',
      'category'        => 'karmamoving-blocks',
      'icon'            => 'table-col-before',
      'keywords'        => array( 'text image' ),
    );
    $texttwoimage = array(
      'name'            => 'texttwoimage',
      'title'           => __( 'Text with two image', 'karmamoving' ),
      'description'     => __( 'A custom text with two image.', 'karmamoving.com' ),
      'render_callback' => 'my_acf_block_render_callback',
      'category'        => 'karmamoving-blocks',
      'icon'            => 'table-col-before',
      'keywords'        => array( 'text image' ),
    );
    $services = array(
      'name'            => 'services',
      'title'           => __( 'Services', 'karmamoving' ),
      'description'     => __( 'A custom services.', 'karmamoving.com' ),
      'render_callback' => 'my_acf_block_render_callback',
      'category'        => 'karmamoving-blocks',
      'icon'            => 'table-col-before',
      'keywords'        => array( 'text image' ),
    );
    $service_block = array(
      'name'            => 'service block',
      'title'           => __( 'Service block', 'karmamoving' ),
      'description'     => __( 'A custom service block.', 'karmamoving.com' ),
      'render_callback' => 'my_acf_block_render_callback',
      'category'        => 'karmamoving-blocks',
      'icon'            => 'table-col-before',
      'keywords'        => array( 'text image' ),
    );
    $service_areas = array(
      'name'            => 'Service Areas',
      'title'           => __( 'Service Areas', 'karmamoving' ),
      'description'     => __( 'Service area section.', 'karmamoving.com' ),
      'render_callback' => 'my_acf_block_render_callback',
      'category'        => 'karmamoving-blocks',
      'icon'            => 'admin-site',
      'keywords'        => array( 'text image' ),
    );
    $people_with_image = array(
      'name'            => 'People with image',
      'title'           => __( 'People with image', 'karmamoving' ),
      'description'     => __( 'A custom People with image.', 'karmamoving.com' ),
      'render_callback' => 'my_acf_block_render_callback',
      'category'        => 'karmamoving-blocks',
      'icon'            => 'table-col-before',
      'keywords'        => array( 'People' ),
    );
    $free_estimate_form = array(
      'name'            => 'Free estimate form',
      'title'           => __( 'Free estimate form', 'karmamoving' ),
      'description'     => __( 'A custom Free estimate form.', 'karmamoving.com' ),
      'render_callback' => 'my_acf_block_render_callback',
      'category'        => 'karmamoving-blocks',
      'icon'            => 'table-col-before',
      'keywords'        => array( 'People' ),
    );
    $back_image_with_text = array(
      'name'            => 'Back image with Text',
      'title'           => __( 'Back image with Text', 'karmamoving' ),
      'description'     => __( 'A custom Back image with Text.', 'karmamoving.com' ),
      'render_callback' => 'my_acf_block_render_callback',
      'category'        => 'karmamoving-blocks',
      'icon'            => 'table-col-before',
      'keywords'        => array( 'how' ),
    );
    $two_column_with_text = array(
      'name'            => 'two column with text',
      'title'           => __( 'two column with text', 'karmamoving' ),
      'description'     => __( 'A custom two column with text.', 'karmamoving.com' ),
      'render_callback' => 'my_acf_block_render_callback',
      'category'        => 'karmamoving-blocks',
      'icon'            => 'table-col-before',
      'keywords'        => array( 'how' ),
    );
    $gallery_with_aside = array(
      'name'            => 'gallery with aside',
      'title'           => __( 'gallery with aside', 'karmamoving' ),
      'description'     => __( 'A custom gallery with aside.', 'karmamoving.com' ),
      'render_callback' => 'my_acf_block_render_callback',
      'category'        => 'karmamoving-blocks',
      'icon'            => 'table-col-before',
      'keywords'        => array( 'how' ),
    );
    $columntext = array(
      'name'            => 'columntext',
      'title'           => __( 'Two Column Text', 'karmamoving' ),
      'description'     => __( 'A text on two columns layouts.', 'karmamoving.com' ),
    'render_callback' => 'my_acf_block_render_callback',
      'category'        => 'karmamoving-blocks',
      'icon'            => 'columns',
      'keywords'        => array( 'Column text' ),
    );
    $video = array(
      'name'            => 'Video',
      'title'           => __( 'Video', 'karmamoving' ),
      'description'     => __( 'A custom video section.', 'karmamoving.com' ),
      'render_callback' => 'my_acf_block_render_callback',
      'category'        => 'karmamoving-blocks',
      'icon'            => 'video-alt',
      'keywords'        => array( 'video' ),
    );
    $steps = array(
      'name'            => 'Steps',
      'title'           => __( 'Steps', 'karmamoving' ),
      'description'     => __( 'Steps section.', 'karmamoving.com' ),
      'render_callback' => 'my_acf_block_render_callback',
      'category'        => 'karmamoving-blocks',
      'icon'            => 'table-col-before',
      'keywords'        => array( 'how' ),
    );
    $text_with_aside = array(
      'name'            => 'Text with aside',
      'title'           => __( 'Text with aside', 'karmamoving' ),
      'description'     => __( 'A custom Text with aside section.', 'karmamoving.com' ),
      'render_callback' => 'my_acf_block_render_callback',
      'category'        => 'karmamoving-blocks',
      'icon'            => 'video-alt',
      'keywords'        => array( 'video' ),
    );
  
  $blocks = [
    $banner,
    $blog,
    $counter,
    $cta,
    $faq,
    $html,
    $iconboxaside,
    $iconbox,
    $iconlist,
    $imagebox,
    $imagegridtext,
    $imageiconlist,
    $imageprogress,
    $logos,
    $logosaside,
    $mainform,
    $mapaside,
    $map,
    $progress,
    $sidebaraside,
    $simplecontent,
    $simplecontentpost,
    $slider,
    $testimonials,
    $textimage,
    $texttwoimage,
    $services,
    $service_areas,
    $columntext,
    $service_block,
    $steps,
    $video,
    $back_image_with_text,
    $people_with_image,
    $free_estimate_form,
    $text_with_aside,
    $two_column_with_text,
    $gallery_with_aside
  ];
  return $blocks;