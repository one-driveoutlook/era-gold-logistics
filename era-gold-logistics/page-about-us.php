<?php /* Template Name: About Us */ get_header(); ?>
<main class="egl-modern egl-premium-page">
  <section class="egl-premium-hero" style="background-image:url('https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=2200&q=85')">
    <div class="egl-premium-hero-shade"></div>
    <div class="egl-container egl-premium-hero-content">
      <span class="egl-eyebrow"><span></span> ABOUT ERA GOLD LOGISTICS</span>
      <h1>Driven by precision.<br><em>Powered by people.</em></h1>
      <p>We are focused on making courier, parcel and logistics services clear, dependable and customer focused.</p>
      <a class="egl-btn egl-btn-gold" href="<?php echo esc_url(home_url('/contact-us/')); ?>">Connect with our team <span>↗</span></a>
    </div>
  </section>
  <section class="egl-premium-story">
    <div class="egl-container egl-premium-story-grid">
      <div>
        <span class="egl-kicker">OUR APPROACH</span>
        <h2>Every delivery carries <em>a promise.</em></h2>
      </div>
      <div class="egl-premium-story-copy">
        <p>At Era Gold Logistics, we understand that every parcel represents something important. Our focus is on careful handling, clear communication and helping customers move shipments with confidence.</p>
        <p>From individual delivery needs to business shipping enquiries, we aim to make the journey straightforward and supported.</p>
        <div class="egl-premium-values">
          <article><b>01</b><h3>Careful handling</h3><p>Attention to the shipments entrusted to us.</p></article>
          <article><b>02</b><h3>Clear communication</h3><p>Helpful updates and accessible support.</p></article>
          <article><b>03</b><h3>Customer focus</h3><p>Practical solutions built around delivery needs.</p></article>
        </div>
      </div>
    </div>
  </section>
  <section class="egl-premium-band">
    <div class="egl-container egl-premium-band-inner">
      <div><span class="egl-kicker">LET'S MOVE FORWARD</span><h2>Your shipment.<br><em>Our attention.</em></h2></div>
      <a class="egl-btn egl-btn-gold" href="<?php echo esc_url(home_url('/our-services/')); ?>">Explore our services <span>↗</span></a>
    </div>
  </section>
  <section class="egl-premium-page-content"><div class="egl-container"><?php while(have_posts()): the_post(); if(trim(get_the_content())): ?><div class="egl-page-editor-content"><?php the_content(); ?></div><?php endif; endwhile; ?></div></section>
</main>
<?php get_footer(); ?>