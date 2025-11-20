<?php
// Basic Theme Setup
add_theme_support('custom-logo', ["height" => 300, "width" => 300]);
add_theme_support('post-thumbnails');
add_theme_support('title-tag');
add_theme_support('custom-background');
add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption']);

// Register navigation menus
function consta_register_menus() {
    register_nav_menus([
        'primary' => 'Primary Navigation',
        'footer' => 'Footer Navigation'
    ]);
}
add_action('after_setup_theme', 'consta_register_menus');
        [
            "label" => "Slider-image",
            "public" => true,
            "labels" => [
                    "name" => "Slider-images",
                    "singular_name" => "Slider-image",
                    "add_new_item" => "Tilføj ny slider-image",
                    "edit_item" => "Rediger slider-image",
                    "all_items" => "Alle slider-images",
                    "view_item" => "Se slider-image",
            ],
            "exclude_from_search" => true,
            "supports" => ["title", "thumbnail"]
        ]
    );


}

add_action("init", "slider_post_type");


//WP query
function slider (){
    //instans af WP query
    $the_query = new WP_Query([
        "post_type" => "my-slider-images", "order" => "ASC"]);

    if ( $the_query->have_posts() ) {
        echo "<section class='slider-wrapper'>";
            echo "<button class='slide-arrow' id='slide-arrow-prev'>&#8249;</button>";
            echo "<button class='slide-arrow' id='slide-arrow-next'>&#8250;</button>";
            echo "<ul class='slides-container' id='slides-container'>";
        //loop
        while ( $the_query->have_posts() ) {
            $the_query->the_post();
            echo "<li class='slide'>";
            echo "<span class='slide-title'>";
            the_title();
            echo "</span>";
            echo "<img src='" . the_post_thumbnail() . "' alt=''>";
            echo "</li>";
        }
        echo "</ul>";
        echo "</section>";
    }
    wp_reset_postdata();
}

//media

add_image_size ("slider", 736, 800, false); // Match your image width


//Footer widgets (3 grid - added via wp-admin)

function consta_footer_widgets() {
    register_sidebar([
        "name" => "Footer Widget Area 1",
        "id" => "footer_widget_area_1",
        "description" => "Left footer widget area. Perfect for company info, contact details, or logo.",
        "before_widget" => "<div class='footer-widget footer-widget-1'>",
        "after_widget" => "</div>",
        "before_title" => "<h3 class='footer-widget-title'>",
        "after_title" => "</h3>"
    ]);

    register_sidebar([
        "name" => "Footer Widget Area 2",
        "id" => "footer_widget_area_2",
        "description" => "Center footer widget area. Great for navigation menus or recent posts.",
        "before_widget" => "<div class='footer-widget footer-widget-2'>",
        "after_widget" => "</div>",
        "before_title" => "<h3 class='footer-widget-title'>",
        "after_title" => "</h3>"
    ]);

    register_sidebar([
        "name" => "Footer Widget Area 3",
        "id" => "footer_widget_area_3",
        "description" => "Right footer widget area. Ideal for social media links or newsletter signup.",
        "before_widget" => "<div class='footer-widget footer-widget-3'>",
        "after_widget" => "</div>",
        "before_title" => "<h3 class='footer-widget-title'>",
        "after_title" => "</h3>"
    ]);
}

add_action("widgets_init", "consta_footer_widgets");


// About Section Customizer
function salon_about_section_customize_register($wp_customize) {
    // About Section Panel
    $wp_customize->add_section('about_section_settings', array(
        'title' => 'About Section (Front Page)',
        'priority' => 30,
        'description' => 'Customize the About Our Salon section on your front page.',
    ));

    // About Section Title
    $wp_customize->add_setting('about_section_title', array(
        'default' => 'About Our Salon',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('about_section_title', array(
        'label' => 'Section Title',
        'section' => 'about_section_settings',
        'type' => 'text',
    ));

    // About Section Content
    $wp_customize->add_setting('about_section_content', array(
        'default' => 'Welcome to our professional salon where beauty meets expertise. We are dedicated to providing exceptional hair and beauty services in a relaxing and welcoming environment.

        Our team of experienced stylists and beauty professionals are passionate about helping you look and feel your best. We use only the finest products and latest techniques to ensure outstanding results.

        Whether you\'re looking for a fresh new haircut, stunning color transformation, or a complete beauty makeover, we\'re here to make your vision a reality.',
        'sanitize_callback' => 'wp_kses_post',
    ));
    $wp_customize->add_control('about_section_content', array(
        'label' => 'About Content',
        'section' => 'about_section_settings',
        'type' => 'textarea',
        'description' => 'Enter your salon\'s about content. Use double line breaks for new paragraphs.',
    ));

    // Show Benefits Section
    $wp_customize->add_setting('about_show_benefits', array(
        'default' => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('about_show_benefits', array(
        'label' => 'Show Benefits List',
        'section' => 'about_section_settings',
        'type' => 'checkbox',
    ));

    // Benefits Title
    $wp_customize->add_setting('about_benefits_title', array(
        'default' => 'Why choose us?',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('about_benefits_title', array(
        'label' => 'Benefits Section Title',
        'section' => 'about_section_settings',
        'type' => 'text',
    ));

    // Benefits List
    $wp_customize->add_setting('about_benefits', array(
        'default' => "Experienced and certified professionals\nPremium quality products\nPersonalized consultations\nRelaxing and hygienic environment\nCompetitive pricing",
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('about_benefits', array(
        'label' => 'Benefits List',
        'section' => 'about_section_settings',
        'type' => 'textarea',
        'description' => 'Enter one benefit per line.',
    ));

    // About Section Image
    $wp_customize->add_setting('about_section_image', array(
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'about_section_image', array(
        'label' => 'About Section Image',
        'section' => 'about_section_settings',
        'description' => 'Upload an image for your about section (recommended size: 600x400px).',
    )));
}
add_action('customize_register', 'salon_about_section_customize_register');

// Services section settings
function salon_services_section_customize_register($wp_customize) {
    // Add Services section panel
    $wp_customize->add_section('services_section_settings', array(
        'title' => 'Services Section (Front Page)',
        'priority' => 31,
        'description' => 'Customize the Services section on your front page.',
    ));

    // Services section title
    $wp_customize->add_setting('services_section_title', array(
        'default' => 'Our Services',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('services_section_title', array(
        'label' => 'Section Title',
        'section' => 'services_section_settings',
        'type' => 'text',
    ));

    // Services section description
    $wp_customize->add_setting('services_section_description', array(
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('services_section_description', array(
        'label' => 'Section Description (Optional)',
        'section' => 'services_section_settings',
        'type' => 'text',
    ));

    // Services list
    $wp_customize->add_setting('salon_services_list', array(
            'default' => 'Haircut & Styling | Professional cut and blow dry | 450 kr | 60 min
                Hair Coloring | Full color treatment with premium products | 750 kr | 120 min
                Highlights | Partial or full highlights | 650 kr | 90 min
                Manicure | Classic nail care and polish | 300 kr | 45 min
                Pedicure | Relaxing foot care treatment | 350 kr | 60 min
                Facial Treatment | Deep cleansing and moisturizing | 500 kr | 75 min
                Eyebrow Shaping | Professional brow styling | 200 kr | 30 min
                Makeup Application | Special occasion makeup | 400 kr | 45 min',
            'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('salon_services_list', array(
        'label' => 'Services List',
        'section' => 'services_section_settings',
        'type' => 'textarea',
        'description' => 'Format: Service Name | Description | Price | Duration (one service per line)',
    ));
}
add_action('customize_register', 'salon_services_section_customize_register');


// Staff section 
function salon_staff_section_customize_register($wp_customize) {
    // Staff section
    $wp_customize->add_section('salon_staff_section', array(
        'title' => 'Staff Section',
        'priority' => 35,
    ));

    // Staff section title
    $wp_customize->add_setting('staff_section_title', array(
        'default' => 'Vores Team',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('staff_section_title', array(
        'label' => 'Staff Section Title',
        'section' => 'salon_staff_section',
        'type' => 'text',
    ));

    // Staff section subtitle
    $wp_customize->add_setting('staff_section_subtitle', array(
        'default' => 'Mød vores dygtige team af professionelle frisører',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('staff_section_subtitle', array(
        'label' => 'Staff Section Subtitle',
        'section' => 'salon_staff_section',
        'type' => 'text',
    ));

    // Adds 4 staff members
    for ($i = 1; $i <= 4; $i++) {
        // Staff Member Name
        $wp_customize->add_setting("staff_member_{$i}_name", array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("staff_member_{$i}_name", array(
            'label' => "Staff Member {$i} - Name",
            'section' => 'salon_staff_section',
            'type' => 'text',
        ));

        // Staff member title
        $wp_customize->add_setting("staff_member_{$i}_title", array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("staff_member_{$i}_title", array(
            'label' => "Staff Member {$i} - Title",
            'section' => 'salon_staff_section',
            'type' => 'text',
        ));

        // Staff member description
        $wp_customize->add_setting("staff_member_{$i}_description", array(
            'default' => '',
            'sanitize_callback' => 'sanitize_textarea_field',
        ));
        $wp_customize->add_control("staff_member_{$i}_description", array(
            'label' => "Staff Member {$i} - Description",
            'section' => 'salon_staff_section',
            'type' => 'textarea',
        ));

        // Staff member image
        $wp_customize->add_setting("staff_member_{$i}_image", array(
            'default' => '',
            'sanitize_callback' => 'absint',
        ));
        $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, "staff_member_{$i}_image", array(
            'label' => "Staff Member {$i} - Photo",
            'section' => 'salon_staff_section',
            'mime_type' => 'image',
        )));
    }
}
add_action('customize_register', 'salon_staff_section_customize_register');
?>



