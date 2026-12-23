<?php /* Template Name: Track Shipment */ get_header(); ?>
<main class="egl-modern egl-premium-page">
  <section class="egl-premium-hero egl-premium-hero-track" style="background-image:url('https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=2200&q=85')">
    <div class="egl-premium-hero-shade"></div>
    <div class="egl-container egl-premium-hero-content">
      <span class="egl-eyebrow"><span></span> SHIPMENT VISIBILITY</span>
      <h1>Track your<br><em>shipment.</em></h1>
      <p>Enter your tracking reference to view the latest available shipment information.</p>
    </div>
  </section>
  <section class="egl-premium-contact-body"><div class="egl-container"><?php echo do_shortcode('[egl_tracking_portal]'); ?></div></section>
</main>
<?php get_footer(); ?>