<?php get_header() ?>

<?php  
   if( is_home() ):
?>

<main class="page page--blog">
   <section id="contacts" class="page__blog blog">
      <div class="blog__container">
         <div class="blog__top">
            <div class="blog__title">
               <h2 data-aos="fade-right" class="block-title">Blog</h2>
               <span data-aos="fade-left" data-aos-duration="1500" class="block-title">.</span>
            </div>
            <div data-aos="fade-up">
               <p class="block-text">
                  It's still empty here
                  <span>&#128528;</span>
               </p>
            </div>
         </div>
      </div>
   </section>
</main>

<?php  
   else:
?>

<main class="page page--blog">
   <section id="contacts" class="page__blog blog">
      <div class="blog__container">
         <div class="blog__top">
            <div class="blog__title">
               <h2 data-aos="fade-right" class="block-title">Blog</h2>
               <span data-aos="fade-left" data-aos-duration="1500" class="block-title">.</span>
            </div>
            <div data-aos="fade-up">
               <p class="block-text">
                  It's still empty here
                  <span>&#128528;</span>
               </p>
            </div>
         </div>
      </div>
   </section>
</main>

<?php endif ?>

<?php get_footer() ?>