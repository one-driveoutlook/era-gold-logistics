<?php /* Template Name: Contact Us */ get_header(); ?>
<main class="egl-modern egl-premium-page">
  <section class="egl-premium-hero egl-premium-hero-contact" style="background-image:url('https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?auto=format&fit=crop&w=2200&q=85')">
    <div class="egl-premium-hero-shade"></div>
    <div class="egl-container egl-premium-hero-content">
      <span class="egl-eyebrow"><span></span> CUSTOMER SUPPORT</span>
      <h1>Let's get your<br><em>shipment moving.</em></h1>
      <p>Have a delivery question or business shipping enquiry? Send a message to our team.</p>
    </div>
  </section>
  <section class="egl-premium-contact-body"><div class="egl-container"><?php echo do_shortcode('[egl_contact_form]'); ?></div></section>
</main>
<?php get_footer(); ?>