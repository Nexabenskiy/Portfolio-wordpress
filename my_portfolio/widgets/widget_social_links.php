<?php  

class PO_Widget_Socials extends WP_Widget{
   public function __construct() {
      parent::__construct(
         'po_widget_socials',
         'Portfolio - ссылки на соцсети',
         [
            'name' => 'Portfolio - ссылки на соцсети',
            'description' => 'Выводит ссылку на соцсеть'
         ]
      );
   }
   private $socials = [
      'telegram' => [
         'Telegram',
         '<svg fill="#eedab0" width="800px" height="800px" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path
               d="m20.665 3.717-17.73 6.837c-1.21.486-1.203 1.161-.222 1.462l4.552 1.42 10.532-6.645c.498-.303.953-.14.579.192l-8.533 7.701h-.002l.002.001-.314 4.692c.46 0 .663-.211.921-.46l2.211-2.15 4.599 3.397c.848.467 1.457.227 1.668-.785l3.019-14.228c.309-1.239-.473-1.8-1.282-1.434z" />
         </svg>',
      ],
      'twitter' => [
         'Twitter',
         '<svg viewBox="0 0 26 18" xmlns="http://www.w3.org/2000/svg" fill="#eedab0">
            <g>
               <path
                  d="M9.934 17.79c7.277 0 11.256-6.126 11.256-11.438q0-.26-.011-.52a8.1 8.1 0 0 0 1.973-2.08 7.8 7.8 0 0 1-2.272.632 4.02 4.02 0 0 0 1.74-2.223 7.9 7.9 0 0 1-2.512.975 3.92 3.92 0 0 0-2.888-1.27c-2.184 0-3.956 1.8-3.956 4.02q0 .474.103.916c-3.288-.168-6.204-1.768-8.155-4.2a4.06 4.06 0 0 0-.536 2.02c0 1.395.699 2.626 1.76 3.347a3.9 3.9 0 0 1-1.79-.503l-.001.051c0 1.947 1.363 3.572 3.173 3.94a3.9 3.9 0 0 1-1.786.07c.503 1.597 1.964 2.76 3.695 2.792a7.86 7.86 0 0 1-5.857 1.664 11.07 11.07 0 0 0 6.064 1.806" />
            </g>
         </svg>'
      ],
      'gitHub' => [
         'GitHub',
         '<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" focusable="false" viewBox="0 0 12 12" fill="#eedab0">
            <path
               d="M6 0a6 6 0 110 12A6 6 0 016 0zm0 .98C3.243.98 1 3.223 1 6a5.02 5.02 0 003.437 4.77.594.594 0 00.045.005c.203.01.279-.129.279-.25l-.007-.854c-1.39.303-1.684-.674-1.684-.674-.227-.58-.555-.734-.555-.734-.454-.312.034-.306.034-.306.365.026.604.288.708.43l.058.088c.446.767 1.17.546 1.455.418.046-.325.174-.546.317-.672-1.11-.127-2.277-.558-2.277-2.482 0-.548.195-.996.515-1.348l-.03-.085c-.064-.203-.152-.658.079-1.244l.04-.007c.124-.016.548-.013 1.335.522A4.77 4.77 0 016 3.408c.425.002.853.058 1.252.17.955-.65 1.374-.516 1.374-.516.272.692.1 1.202.05 1.33.32.35.513.799.513 1.347 0 1.93-1.169 2.354-2.283 2.478.18.155.34.462.34.93l-.006 1.378c0 .13.085.282.323.245A5.02 5.02 0 0011 6C11 3.223 8.757.98 6 .98z" />
         </svg>'
      ],
   ];

   public function form( $instance ) {
?>
<p>
   <label for="<?php echo $this->get_field_id('link-id'); ?>">Ссылка на соцсеть:</label>
   <input id="<?php echo $this->get_field_id('link-id'); ?>" type="text" name="<?php echo $this->get_field_name('link-name'); ?>" value="<?php echo $instance['link-name']; ?>" class="widefat">
</p>
<p>
   <label for="<?php echo $this->get_field_id('slug-id'); ?>">Выберите соцсеть:</label>
   <select id="<?php echo $this->get_field_id('slug-id'); ?>" name="<?php echo $this->get_field_name('slug-name'); ?>" class="widefat">

      <?php  
         foreach($this->socials as $slug => $social):
      ?>
      <option value="<?php echo $slug ?>" <?php selected( $instance['slug-name'], $slug, true ) ?>><?php echo $social[0] ?></option>

      <?php endforeach ?>

   </select>
</p>
<?php
   }

   public function widget( $args, $instance ) {
      $slug = $instance['slug-name'];
      $link = $instance['link-name'];
      $text = $this->socials[$slug][0];
      $svg = $this->socials[$slug][1];
?>

<a target="_blank" href="<?php echo $link ?>" class="header__socials-link">
   <!-- <span class="sr-only"> Мы в <?php echo $text ?>! </span> -->
   <?php echo $svg ?>
</a>

<?php   
   }

   public function update( $new_instance, $old_instance ) {
      return $new_instance;
   }
}

?>