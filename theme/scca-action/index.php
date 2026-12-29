<?php get_header();
// Only inspect the historic Customizr location on its audited staging page.
if(is_page(4663) && sca_preview_content() && current_user_can('manage_options')
    && !post_password_required() && !did_action('__before_main_wrapper')){
    echo '<aside class="wrap" aria-label="Legacy content review"><strong>Administrator preview · Historical content</strong>';
    do_action('__before_main_wrapper');
    echo '</aside>';
}
?>
<div class="reading wrap">
<?php if(!is_singular()){ ?>
<h1><?php echo is_search()?'Search results for “'.esc_html(get_search_query()).'”':(is_archive()?wp_kses_post(get_the_archive_title()):'Updates'); ?></h1>
<?php }
if(is_post_type_archive(['scca_meeting','scca_event']) && ($obj=get_queried_object()) && !empty($obj->name)){
    $url=get_post_type_archive_link($obj->name);
    printf('<p><a href="%s">Today and upcoming</a> · <a href="%s">Past dates</a></p>',esc_url($url),esc_url(add_query_arg('scca_past','1',$url)));
}
if(!have_posts()){
    echo '<p>No items found.</p>';
    if(is_post_type_archive('scca_meeting') && ($calendar=sca_local_page_url('city-county-board-calendar')))printf('<p><a href="%s">View the full city and county calendar →</a></p>',esc_url($calendar));
    sca_recovery_links();
    get_search_form();
}
while(have_posts()){the_post();
if (function_exists('scca_test_only') && scca_test_only(get_the_ID())) continue;
if(is_singular()){ ?>
<article><h1><?php the_title(); ?></h1>
<?php if(is_singular('post'))echo '<time>'.esc_html(get_the_date()).'</time>';
if (!is_singular(['scca_meeting','scca_action','scca_event']) && !post_password_required() && sca_has_photo(get_the_ID())) the_post_thumbnail('large');
the_content();wp_link_pages();
if (is_singular('post') && !post_password_required() && function_exists('scca_related_campaigns')) {
    $rel_cp=scca_related_campaigns(get_the_ID());
    if ($rel_cp) {
        echo '<aside class="campaign-callout related-campaigns"><h2>'.(count($rel_cp)===1?'Related campaign':'Related campaigns').'</h2>';
        foreach ($rel_cp as $cp) {
            echo '<p><strong><a href="'.esc_url(get_permalink($cp->ID)).'">'.esc_html($cp->post_title).' →</a></strong>';
            if ($sum=sca_summary($cp)) echo '<br>'.esc_html($sum);
            echo '</p>';
        }
        echo '</aside>';
    }
}
?></article>
<?php }elseif(function_exists('scca_types') && isset(scca_types()[get_post_type()]) && !post_password_required()){
    if(!scca_open(get_the_ID())) {
        echo '<article class="entry"><strong>'.esc_html(scca_info(get_the_ID(),'org_status')==='cancelled'?'Meeting cancelled':'Inactive or past').'</strong>';
        echo '<h2><a href="'.esc_url(get_permalink()).'">'.esc_html(get_the_title()).'</a></h2>'.esc_html(scca_when(get_the_ID())).'</article>';
    } else sca_row(get_post(),'h2');
}else{ ?><article class="entry"><?php if(get_post_type()==='post') echo '<time>'.esc_html(get_the_date('F j, Y')).'</time>'; ?><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php the_excerpt(); ?></article><?php }}
if(!is_singular())the_posts_pagination(); ?>
</div><?php get_footer(); ?>
