</main><footer class="foot"><div class="wrap"><strong><?php echo esc_html(sca_label("name")); ?></strong><?php if(function_exists("scca_slots")) sca_directory(); ?>
<?php sca_support('join'); sca_support('donate'); ?>
<a href="<?php echo esc_url(home_url('/')); ?>">Home</a><?php the_privacy_policy_link(); ?></div></footer>
<?php wp_footer(); ?></body></html>
