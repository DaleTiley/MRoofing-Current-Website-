<?php

add_action( 'wp_enqueue_scripts', 'enqueue_parent_styles' );

function enqueue_parent_styles() {
   wp_enqueue_style( 'parent-style', get_template_directory_uri().'/style.css' );
}

function get_featured_projects(){
   global $wpdb;
   $content = '';

   $args = array(
      'numberposts' => -1,
      'post_type'   => 'project',
      'tax_query'      => array(
         array(
            'taxonomy'  => 'project_category',
            'field'     => 'slug',
            'terms'     => sanitize_title('featured')
         )
      )
    );
    
   $featured_projects = get_posts( $args );

   $content .= '<div class="swiper mySwiper">
                  <div class="swiper-wrapper">';
                     foreach($featured_projects as $project){
                        $featured_img_url = get_the_post_thumbnail_url($project->ID,'full'); 
               $content .= '<div class="swiper-slide" style="background: linear-gradient(180deg, rgba(2, 50, 75, 0.6) 0%, rgba(89, 170, 213, 0.6) 100%), url('.$featured_img_url.')"></div>';
                     }
      $content .= '</div>
                  <div class="swiper-pagination"></div>
               </div>
               <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
               <script>
                  var swiper = new Swiper(".mySwiper", {
                     slidesPerView: 3.2,
                     spaceBetween: 0,
                     // loop: true,
                     nav: true,
                     pagination: {
                        // el: ".swiper-pagination",
                        clickable: true,
                     },
                     navigation: {
                        nextEl: ".swiper-button-next",
                        prevEl: ".swiper-button-prev",
                     },
                     // autoplay: {
                     //    delay: 2500,
                     //    disableOnInteraction: true,
                     // },
                     // breakpoints: {
                     //    // when window width is >= 480px
                     //    480: {
                     //      slidesPerView: 1.2,
                     //      spaceBetween: 0
                     //    },
                     //    // when window width is >= 600px
                     //    600: {
                     //       slidesPerView: 2.2,
                     //      spaceBetween: 0
                     //    }
                     //    // when window width is >= 900
                     //    900: {
                     //      slidesPerView: 3.2,
                     //      spaceBetween: 0
                     //    },
                     // }
                  });
                  </script>';
   
   return $content;

}
add_shortcode('featuredprojects','get_featured_projects');

function get_project_gallery(){
   global $wpdb;
   $content = '';

   $args = array(
      'numberposts' => -1,
      'post_type'   => 'project',
    );
    
   $featured_projects = get_posts( $args );

   $content .= '<div class="grid project-grid">
                  <div class="project-grid-wrapper">';
                     foreach($featured_projects as $project){
                        $featured_img_url = get_the_post_thumbnail_url($project->ID,'full');
                        $posttitle = $project->post_title;
                        $postcontent = $project->post_content;
                        $term_obj_list = wp_get_post_terms( $project->ID, 'project_tags');
                        
            $content .= '<div class="project-block" style="background-image: url('.$featured_img_url.')"></div>';
                     }
      $content .= '</div>
               </div>';
   
   return $content;

}
add_shortcode('projectgallery','get_project_gallery');

// function get_project_gallery(){
//    global $wpdb;
//    $content = '';

//    $args = array(
//       'numberposts' => -1,
//       'post_type'   => 'project',
//     );
    
//    $featured_projects = get_posts( $args );

//    $content .= '<div class="grid project-grid">
//                   <div class="project-grid-wrapper">';
//                      foreach($featured_projects as $project){
//                         $featured_img_url = get_the_post_thumbnail_url($project->ID,'full');
//                         $posttitle = $project->post_title;
//                         $postcontent = $project->post_content;
//                         $term_obj_list = wp_get_post_terms( $project->ID, 'project_tags');
                        
//             $content .= '<div class="project-block" style="background-image: url('.$featured_img_url.')">
//                            <div class="project-overlay">
//                               <div class="overlay-content ">
//                                  <h2 class="text-white">'.$project->post_title.'</h2>';
//                                  foreach($term_obj_list as $term){
//                      $content .= '<span class="text-white project-tags">'.$term->name.'</span>';             
//                                  }
//                      $content .= '<p class="text-white">'.$project->post_content.'</p>
//                               </div>
//                            </div>
//                         </div>';
//                      }
//       $content .= '</div>
//                </div>';
   
//    return $content;

// }
// add_shortcode('projectgallery','get_project_gallery');

?>