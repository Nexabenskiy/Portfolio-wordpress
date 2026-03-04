<?php  
/*
   Template Name: Main Page
*/
?>

<?php get_header() ?>

<main class="page page--home">

   <?php  
      $post_aboutme = get_post(31);
      if( $post_aboutme ):
   ?>

   <section class="page__hero hero">
      <div class="hero__container">
         <div data-aos="fade-right" data-aos-duration="700" class="hero__info">
            <!-- <div class="hero__subtitle">Hello, I’m Kostya,</div> -->
            <div class="hero__subtitle">
               <?php echo $post_aboutme->hero_subtitle ?>
            </div>
            <h1 data-aos="fade-right" data-aos-duration="900" class="hero__title block-title">
               <?php echo $post_aboutme->hero_title ?>
            </h1>
            <!-- <div class="hero__text">based in Netherland.</div> -->
            <a data-aos="fade-right" data-aos-duration="1200" data-fls-button="" href="#work" class="hero__button button">
               <span class="hero__button-text button-text">
                  <?php echo $post_aboutme->hero_btn ?>
               </span>
               <span class="hero__button-slide button-slide">
                  <svg id="svg" fill="#eedab0" stroke="#eedab0" width="43" height="43" version="1.1" viewbox="144 144 512 512" xmlns="http://www.w3.org/2000/svg" stroke-width="25">
                     <g id="IconSvg_bgCarrier" stroke-width="0"></g>
                     <g id="IconSvg_tracerCarrier" stroke-linecap="round" stroke-linejoin="round" stroke="#CCCCCC" stroke-width="0">
                        <path xmlns="http://www.w3.org/2000/svg"
                           d="m545.6 413.6-95.723 97.234v-136.03c0-54.914-44.84-99.754-99.754-99.754-54.914 0-100.26 44.84-100.26 99.754 0 1.5117 1.0078 2.5195 2.5195 2.5195 1.5117 0 2.5195-1.0078 2.5195-2.5195 0-52.395 42.32-94.715 94.715-94.715 52.395 0 94.715 42.32 94.715 94.715v136.03l-95.723-97.234c-1.0078-1.0078-2.5195-1.0078-3.5273 0-1.0078 1.0078-1.0078 2.5195 0 3.5273l102.27 103.79 102.27-103.79c1.0078-1.0078 1.0078-2.5195 0-3.5273-1.5117-1.0078-3.0234-1.0078-4.0312 0z">
                        </path>
                     </g>
                     <g id="IconSvg_iconCarrier">
                        <path xmlns="http://www.w3.org/2000/svg"
                           d="m545.6 413.6-95.723 97.234v-136.03c0-54.914-44.84-99.754-99.754-99.754-54.914 0-100.26 44.84-100.26 99.754 0 1.5117 1.0078 2.5195 2.5195 2.5195 1.5117 0 2.5195-1.0078 2.5195-2.5195 0-52.395 42.32-94.715 94.715-94.715 52.395 0 94.715 42.32 94.715 94.715v136.03l-95.723-97.234c-1.0078-1.0078-2.5195-1.0078-3.5273 0-1.0078 1.0078-1.0078 2.5195 0 3.5273l102.27 103.79 102.27-103.79c1.0078-1.0078 1.0078-2.5195 0-3.5273-1.5117-1.0078-3.0234-1.0078-4.0312 0z">
                        </path>
                     </g>
                  </svg>
               </span>
            </a>
         </div>
         <div data-aos="fade-left" data-aos-duration="900" class="hero__images">
            <svg data-aos="fade-down" data-aos-duration="1500" class="hero__images-decor-crosses" width="50" height="56" viewbox="0 0 50 56" fill="none" xmlns="http://www.w3.org/2000/svg">
               <rect x="9" y="16" width="6" height="24" rx="3" fill="#ed6742"></rect>
               <rect y="31" width="6" height="24" rx="3" transform="rotate(-90 0 31)" fill="#ed6742"></rect>
               <rect x="35" y="32" width="6" height="24" rx="3" fill="#ed6742"></rect>
               <rect x="26" y="47" width="6" height="24" rx="3" transform="rotate(-90 26 47)" fill="#ed6742"></rect>
               <rect x="35" width="6" height="24" rx="3" fill="#ed6742"></rect>
               <rect x="26" y="15" width="6" height="24" rx="3" transform="rotate(-90 26 15)" fill="#ed6742"></rect>
            </svg>
            <svg data-aos="fade-up" data-aos-duration="1500" class="hero__images-decor-slashes" width="104" height="30" viewbox="0 0 104 30" fill="none" xmlns="http://www.w3.org/2000/svg">
               <rect x="12.2021" width="5" height="30" transform="rotate(24 12.2021 0)" fill="#ed6742"></rect>
               <rect x="33.9719" width="5" height="30" transform="rotate(24 33.9719 0)" fill="#ed6742"></rect>
               <rect x="55.7418" width="5" height="30" transform="rotate(24 55.7418 0)" fill="#ed6742"></rect>
               <rect x="77.5116" width="5" height="30" transform="rotate(24 77.5116 0)" fill="#ed6742"></rect>
               <rect x="99.2813" width="5" height="30" transform="rotate(24 99.2813 0)" fill="#ed6742"></rect>
            </svg>
            <!-- <img class="hero__images-photo" src="<?php echo _po_assets_path('img/i am.png') ?>" alt="автор" /> -->
            <?php echo get_the_post_thumbnail($post_aboutme->ID, 'full', ['class' => 'hero__images-photo']) ?>
            <svg class="hero__images-vector" width="493" height="493" viewbox="0 0 493 493" fill="none" xmlns="http://www.w3.org/2000/svg">
               <path
                  d="M244.33 0.65625C329.356 -2.34802 418.26 38.0835 460.778 103.39C503.292 168.78 499.498 259.152 470.485 326.715C441.489 394.148 387.218 438.755 326.908 465.895C267.15 492.736 201.546 502.24 144.726 480.45L143.385 479.93L142.045 479.397C85.4086 456.617 37.7939 402.521 14.9658 333.776C-7.95276 264.576 -5.57436 180.566 36.1367 115.425C77.9457 50.1817 159.226 3.66019 244.33 0.65625Z"
                  stroke="#ed6742"></path>
            </svg>
         </div>
      </div>
   </section>

   <?php endif ?>


   <section id="work" class="page__work work">
      <div class="work__container">
         <div class="work__top">
            <div class="work__title">
               <h2 data-aos="fade-right" class="work__title block-title">work</h2>
               <span data-aos="fade-left" data-aos-duration="1500" class="block-title">.</span>
            </div>
            <div data-aos="fade-up" class="work__text">
               <p class="block-text">
                  Lorem ipsum dolor sit amet, consectetur adipiscing elit. Amet vulputate tristique quam felis. Id phasellus dui orci vulputate consequat nulla proin. Id sit scelerisque neque, proin
                  bibendum diam.
               </p>
            </div>
         </div>
         <div class="work__portfolio">
            <div class="work__image">
               <img src="<?php echo _po_assets_path('img/notebook.png') ?>" alt="" />
               <div class="work__window">

                  <?php  
                     $slides = new WP_Query([
                        'numberposts' => -1,
                        'post_type' => 'sites',
                        'meta_key' => 'work_order',
                        'orderby' => 'meta_value',
                        'order' => 'ASC',
                     ]);
                     if ( $slides->have_posts() ):
                  ?>

                  <div data-fls-slider="" class="work__slider swiper">
                     <div class="work__slider-wrapper swiper-wrapper">

                        <?php  
                           while( $slides->have_posts() ):
                              $slides->the_post();
                        ?>

                        <div class="work__slider-slide swiper-slide slide-work">
                           <div class="slide-work__link">
                              <?php echo get_the_post_thumbnail($slides->ID, 'full') ?>
                              <div class="slide-work__info">
                                 <a href="<?php echo get_field('work_link') ?>" class="slide-work__title"><?php the_title() ?></a>
                                 <div class="slide-work__description">
                                    <?php the_content() ?>
                                 </div>
                              </div>
                           </div>
                        </div>

                        <?php endwhile ?>

                     </div>
                  </div>
               </div>

               <?php endif ?>
               <?php wp_reset_postdata() ?>
               <!-- ////// -->
            </div>

            <div class="work__slider-controls controls-work-slider">
               <div class="controls-work-slider__arrows">
                  <div class="controls-work-slider__prev">
                     <svg id="svg" fill="#eedab0" stroke="#eedab0" width="60" height="60" version="1.1" viewbox="144 144 512 512" xmlns="http://www.w3.org/2000/svg" stroke-width="25">
                        <g id="IconSvg_bgCarrier" stroke-width="1"></g>
                        <g id="IconSvg_tracerCarrier" stroke-linecap="round" stroke-linejoin="round" stroke="#CCCCCC" stroke-width="0">
                           <path xmlns="http://www.w3.org/2000/svg"
                              d="m545.6 413.6-95.723 97.234v-136.03c0-54.914-44.84-99.754-99.754-99.754-54.914 0-100.26 44.84-100.26 99.754 0 1.5117 1.0078 2.5195 2.5195 2.5195 1.5117 0 2.5195-1.0078 2.5195-2.5195 0-52.395 42.32-94.715 94.715-94.715 52.395 0 94.715 42.32 94.715 94.715v136.03l-95.723-97.234c-1.0078-1.0078-2.5195-1.0078-3.5273 0-1.0078 1.0078-1.0078 2.5195 0 3.5273l102.27 103.79 102.27-103.79c1.0078-1.0078 1.0078-2.5195 0-3.5273-1.5117-1.0078-3.0234-1.0078-4.0312 0z">
                           </path>
                        </g>
                        <g id="IconSvg_iconCarrier">
                           <path xmlns="http://www.w3.org/2000/svg"
                              d="m545.6 413.6-95.723 97.234v-136.03c0-54.914-44.84-99.754-99.754-99.754-54.914 0-100.26 44.84-100.26 99.754 0 1.5117 1.0078 2.5195 2.5195 2.5195 1.5117 0 2.5195-1.0078 2.5195-2.5195 0-52.395 42.32-94.715 94.715-94.715 52.395 0 94.715 42.32 94.715 94.715v136.03l-95.723-97.234c-1.0078-1.0078-2.5195-1.0078-3.5273 0-1.0078 1.0078-1.0078 2.5195 0 3.5273l102.27 103.79 102.27-103.79c1.0078-1.0078 1.0078-2.5195 0-3.5273-1.5117-1.0078-3.0234-1.0078-4.0312 0z">
                           </path>
                        </g>
                     </svg>
                  </div>
                  <div class="controls-work-slider__next">
                     <svg id="svg" fill="#eedab0" stroke="#eedab0" width="60" height="60" version="1.1" viewbox="144 144 512 512" xmlns="http://www.w3.org/2000/svg" stroke-width="25">
                        <g id="IconSvg_bgCarrier" stroke-width="1"></g>
                        <g id="IconSvg_tracerCarrier" stroke-linecap="round" stroke-linejoin="round" stroke="#CCCCCC" stroke-width="0">
                           <path xmlns="http://www.w3.org/2000/svg"
                              d="m545.6 413.6-95.723 97.234v-136.03c0-54.914-44.84-99.754-99.754-99.754-54.914 0-100.26 44.84-100.26 99.754 0 1.5117 1.0078 2.5195 2.5195 2.5195 1.5117 0 2.5195-1.0078 2.5195-2.5195 0-52.395 42.32-94.715 94.715-94.715 52.395 0 94.715 42.32 94.715 94.715v136.03l-95.723-97.234c-1.0078-1.0078-2.5195-1.0078-3.5273 0-1.0078 1.0078-1.0078 2.5195 0 3.5273l102.27 103.79 102.27-103.79c1.0078-1.0078 1.0078-2.5195 0-3.5273-1.5117-1.0078-3.0234-1.0078-4.0312 0z">
                           </path>
                        </g>
                        <g id="IconSvg_iconCarrier">
                           <path xmlns="http://www.w3.org/2000/svg"
                              d="m545.6 413.6-95.723 97.234v-136.03c0-54.914-44.84-99.754-99.754-99.754-54.914 0-100.26 44.84-100.26 99.754 0 1.5117 1.0078 2.5195 2.5195 2.5195 1.5117 0 2.5195-1.0078 2.5195-2.5195 0-52.395 42.32-94.715 94.715-94.715 52.395 0 94.715 42.32 94.715 94.715v136.03l-95.723-97.234c-1.0078-1.0078-2.5195-1.0078-3.5273 0-1.0078 1.0078-1.0078 2.5195 0 3.5273l102.27 103.79 102.27-103.79c1.0078-1.0078 1.0078-2.5195 0-3.5273-1.5117-1.0078-3.0234-1.0078-4.0312 0z">
                           </path>
                        </g>
                     </svg>
                  </div>
               </div>
            </div>

            <?php  
               $items = new WP_Query([
                  'numberposts' => -1,
                  'post_type' => 'sites',
                  'meta_key' => 'work_order',
                  'orderby' => 'meta_value',
                  'order' => 'ASC',
               ]);
               if ( $items->have_posts() ):
            ?>

            <div class="work__items">

               <?php  
                  while( $items->have_posts() ):
                     $items->the_post();
               ?>

               <div id="1" class="work__item item-work">
                  <div data-aos="fade-up" class="item-work__image">
                     <?php echo get_the_post_thumbnail($items->ID, 'full') ?>
                  </div>
                  <div class="item-work__info">
                     <h4 class="item-work__title"><?php the_title() ?></h4>
                     <div class="item-work__description"><?php the_excerpt() ?></div>
                     <a href="<?php echo get_field('work_link') ?>" class="item-work__link">More</a>
                  </div>
               </div>

               <?php endwhile ?>

            </div>

            <?php endif ?>
            <?php wp_reset_postdata() ?>

         </div>
      </div>
   </section>

   <?php  
      $post_contacts = get_post(67);
      if( $post_contacts ):
   ?>

   <section id="contacts" class="page__contacts contacts">
      <div class="contacts__container">
         <div class="contacts__title">
            <h2 data-aos="fade-right" class="contacts__title block-title"><?php echo $post_contacts->contacts_title ?></h2>
            <span class="block-title" data-aos="fade-left" data-aos-duration="1500">.</span>
         </div>
         <div class="contacts__body">
            <div data-aos="fade-right" class="contacts__image">
               <!-- <picture>
                  <source media="(max-width: 600px)" srcset="./assets/img/contacts-600.webp" type="image/webp" />
                  <source media="(max-width: 1200px)" srcset="./assets/img/contacts-1200.webp" type="image/webp" />
                  <img alt="" src="./assets/img/contacts.webp" />
               </picture> -->
               <?php echo get_the_post_thumbnail( $post_contacts->ID, 'full') ?>
            </div>
            <!-- <hr /> -->
            <div class="contacts__info">
               <div data-aos="fade-left" class="contacts__text">
                  <p class="block-text">
                     <?php echo $post_contacts->contacts_descr ?>
                  </p>
               </div>
               <div data-aos="fade-left" class="contacts__links">
                  <a href="<?php echo $post_contacts->contacts_link_telegram ?>" class="contacts__link">johndoe@mail.com</a>
                  <a href="<?php echo $post_contacts->contacts_link_twitter ?>" class="contacts__link">twitter.com/johndoe</a>
                  <a href="<?php echo $post_contacts->contacts_link_github ?>" class="contacts__link">behance.com/johndoe</a>
               </div>
            </div>
         </div>
      </div>
   </section>

   <?php endif ?>

</main>

<?php get_footer() ?>