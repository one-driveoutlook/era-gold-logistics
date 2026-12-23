<?php /* Template Name: About Us */ get_header(); ?>
<main class='egl-modern'>
<section class="egl-vid-hero">
  <video class="egl-vid-bg" autoplay muted loop playsinline poster="https://https://unsplash.comphoto-1553413077-190dd305871c?auto=format&fit=crop&w=1600&q=85">
    <source src="https://assets.mixkit.co/videos/preview/mixkit-workers-in-a-warehouse-checking-inventory-42468-large.mp4" type="video/mp4">
  </video>
  <div class="egl-vid-shade"></div>
  <div class="egl-container egl-vid-inner">
    <div class="egl-eyebrow"><span></span>OUR PEOPLE & OPERATIONS</div>
    <h1>Driven by precision, <em>powered by people.</em></h1>
    <p>Trained warehouse specialists, dispatchers, and drivers keeping every delivery on schedule.</p>
  </div>
</section>
<section class='egl-vid-body'><div class='egl-container'><?php while(have_posts()): the_post(); the_content(); endwhile; ?></div></section>
</main>
<?php get_footer(); ?>
