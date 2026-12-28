<?php defined('ABSPATH') || exit; ?>
<footer class="foot"><div class="wrap"><strong><?php echo esc_html(sca_label("name")); ?></strong><?php if(function_exists("scca_slots")) sca_directory(); ?>
<?php if(function_exists('scca_types')): ?><nav aria-label="Explore SCCA"><?php foreach(scca_types() as $key=>$title){
 if ($key==='scca_issue') {
     sca_link_to(function_exists('scca_activity_url')?scca_activity_url():get_post_type_archive_link($key),'Issues');
     if ($camp=sca_route('Campaigns','campaigns')) sca_link_to($camp,'Campaigns');
     continue;
 }
 if ($key==='scca_partner' && ($partners=sca_route('Coalitions','resources/coalitions'))) {sca_link_to($partners,'Coalitions');continue;}
 if ($key==='scca_meeting') {
     sca_link_to(home_url('/#meetings'),'Meetings to Watch');
     sca_link_to(sca_local_page_url('city-county-board-calendar'),'Full government calendar');
     $title='SCCA meeting archive';
 }
 printf('<a href="%s">%s</a>',esc_url(get_post_type_archive_link($key)),esc_html($title));} ?></nav><?php endif; ?>
<?php sca_support('join'); sca_support('donate'); ?>
<a href="<?php echo esc_url(home_url('/')); ?>">Home</a><?php the_privacy_policy_link(); ?></div></footer>
