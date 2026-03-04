<footer data-fls-footer="" class="footer">
   <div class="footer__container">
      <div class="footer__body">
         <div class="footer__logo">
            <?php the_custom_logo() ?>
            <span>reelance</span>
         </div>
         <div class="footer__menu menu">

            <?php  
               if(is_home()):
            ?>

            <?php  
               wp_nav_menu([
                  'theme_location' => 'menu_header_blog',
                  'container' => 'nav',
                  'container_class' => 'menu__body',
                  'menu_class' => 'menu__list',
                  'items_wrap' => '<ul class="%2$s">%3$s</ul>'
               ]);
            ?>

            <?php  
               elseif( is_page(3) ):
            ?>

            <?php  
               wp_nav_menu([
                  'theme_location' => 'menu_header_blog',
                  'container' => 'nav',
                  'container_class' => 'menu__body',
                  'menu_class' => 'menu__list',
                  'items_wrap' => '<ul class="%2$s">%3$s</ul>'
               ]);
            ?>

            <?php else: ?>

            <?php  
               wp_nav_menu([
                  'theme_location' => 'menu_header_home',
                  'container' => 'nav',
                  'container_class' => 'menu__body',
                  'menu_class' => 'menu__list',
                  'items_wrap' => '<ul class="%2$s">%3$s</ul>'
               ]);
            ?>

            <?php endif ?>

         </div>
         <!-- <a href="" class="footer__politics">Privacy Policy</a> -->
         <?php the_privacy_policy_link() ?>
      </div>
</footer>
</div>

<?php wp_footer() ?>

</body>

</html>