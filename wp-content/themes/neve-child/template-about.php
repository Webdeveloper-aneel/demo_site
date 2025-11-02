<?php
/*
Template Name: About Page
*/
get_header();
?>

<main class="container my-5">
  <h1>About Our Organization</h1>
  <p>Welcome to our About Page! This page tells you more about who we are and what we do.</p>

  <?php
    if ( have_posts() ) :
      while ( have_posts() ) : the_post();
        the_content();
      endwhile;
    endif;
  ?>
</main>

<?php get_footer(); ?>
