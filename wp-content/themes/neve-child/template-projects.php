<?php
/*
Template Name: Projects Page
*/
get_header();
?>

<div class="container">
  <h1>Our Projects</h1>
  <div class="projects-list">
    <?php
      $args = array(
        'post_type' => 'projects',
        'posts_per_page' => -1
      );
      $projects = new WP_Query($args);

      if ($projects->have_posts()) :
        while ($projects->have_posts()) : $projects->the_post();
    ?>
        <div class="project-item">
          <h2><?php the_title(); ?></h2>
          <div class="content">
            <?php the_content(); ?>
          </div>
          <?php if (has_post_thumbnail()) : ?>
            <div class="thumbnail">
              <?php the_post_thumbnail('medium'); ?>
            </div>
          <?php endif; ?>
        </div>
    <?php
        endwhile;
        wp_reset_postdata();
      else :
        echo '<p>No projects found.</p>';
      endif;
    ?>
  </div>
</div>

<?php get_footer(); ?>
