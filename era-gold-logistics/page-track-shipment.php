<?php /* Template Name: Track Shipment */ get_header(); ?>
<main class='egl-modern'>
<section class="egl-vid-hero">
  <video class="egl-vid-bg" autoplay muted loop playsinline poster="https://https://unsplash.comphoto-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1600&q=85">
    <source src="https://assets.mixkit.co/videos/preview/mixkit-man-working-in-a-warehouse-with-boxes-42471-large.mp4" type="video/mp4">
  </video>
  <div class="egl-vid-shade"></div>
  <div class="egl-container egl-vid-inner">
    <div class="egl-eyebrow"><span></span>LIVE CARGO TELEMETRY</div>
    <h1>Track your <em>shipment.</em></h1>
    <p>Real-time hub scans and milestone visibility managed by our operations crew.</p>
  </div>
</section>
<section class='egl-vid-body'><div class='egl-container'><?php echo do_shortcode('[egl_tracking_portal]'); ?></div></section>
</main>
<?php get_footer(); ?>
