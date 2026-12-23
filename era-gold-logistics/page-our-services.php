<?php /* Template Name: Our Services */ get_header(); ?>
<main class='egl-modern'>
<section class="egl-vid-hero">
  <video class="egl-vid-bg" autoplay muted loop playsinline poster="https://https://unsplash.comphoto-1494412519320-aa613dfb7738?auto=format&fit=crop&w=1600&q=85">
    <source src="https://assets.mixkit.co/videos/preview/mixkit-cargo-ship-sailing-on-the-ocean-42466-large.mp4" type="video/mp4">
  </video>
  <div class="egl-vid-shade"></div>
  <div class="egl-container egl-vid-inner">
    <div class="egl-eyebrow"><span></span>MULTIMODAL FREIGHT & COURIER</div>
    <h1>Built to move <em>what matters.</em></h1>
    <p>Coordinated ocean, air, road, customs, and warehouse teams working around the clock.</p>
  </div>
</section>
<section class='egl-vid-body'><div class='egl-container'><?php while(have_posts()): the_post(); the_content(); endwhile; ?></div></section>
</main>
<?php get_footer(); ?>
