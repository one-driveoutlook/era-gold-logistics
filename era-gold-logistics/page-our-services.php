<?php /* Template Name: Our Services */ get_header(); ?>
<main class="egl-modern egl-premium-page">
  <section class="egl-premium-hero" style="background-image:url('https://images.unsplash.com/photo-1494412519320-aa613dfb7738?auto=format&fit=crop&w=2200&q=85')">
    <div class="egl-premium-hero-shade"></div>
    <div class="egl-container egl-premium-hero-content">
      <span class="egl-eyebrow"><span></span> OUR LOGISTICS SERVICES</span>
      <h1>Built to move<br><em>what matters.</em></h1>
      <p>Courier, parcel and logistics solutions with a focus on dependable movement and helpful customer support.</p>
      <a class="egl-btn egl-btn-gold" href="<?php echo esc_url(home_url('/contact-us/')); ?>">Request an enquiry <span>↗</span></a>
    </div>
  </section>
  <section class="egl-premium-services">
    <div class="egl-container">
      <div class="egl-premium-section-head"><span class="egl-kicker">WHAT WE DO</span><h2>Logistics for your <em>journey.</em></h2><p>Explore our delivery and logistics service areas. Contact our team to discuss your requirements.</p></div>
      <div class="egl-premium-service-grid">
        <article class="egl-premium-service-card"><img src="https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?auto=format&fit=crop&w=1000&q=85" alt="Delivery truck transporting freight" loading="lazy"><div><span>01 / ROAD</span><h3>Courier & parcel delivery</h3><p>Practical parcel and delivery support for personal and business shipping needs.</p><a href="<?php echo esc_url(home_url('/contact-us/')); ?>">Enquire about delivery ↗</a></div></article>
        <article class="egl-premium-service-card"><img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1000&q=85" alt="Logistics warehouse with parcels" loading="lazy"><div><span>02 / OPERATIONS</span><h3>Warehouse & handling</h3><p>Organized logistics handling and shipment coordination for goods in transit.</p><a href="<?php echo esc_url(home_url('/contact-us/')); ?>">Discuss your needs ↗</a></div></article>
        <article class="egl-premium-service-card"><img src="https://images.unsplash.com/photo-1494412519320-aa613dfb7738?auto=format&fit=crop&w=1000&q=85" alt="Cargo containers aboard a freight ship" loading="lazy"><div><span>03 / FREIGHT</span><h3>Freight coordination</h3><p>Shipping enquiries and coordination for larger or specialized consignments.</p><a href="<?php echo esc_url(home_url('/contact-us/')); ?>">Freight enquiry ↗</a></div></article>
        <article class="egl-premium-service-card"><img src="https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1000&q=85" alt="Aircraft in the sky" loading="lazy"><div><span>04 / SHIPPING</span><h3>Shipping solutions</h3><p>Talk with our team about available shipping options for your requirements.</p><a href="<?php echo esc_url(home_url('/contact-us/')); ?>">Contact our team ↗</a></div></article>
      </div>
    </div>
  </section>
  <section class="egl-premium-band"><div class="egl-container egl-premium-band-inner"><div><span class="egl-kicker">NEED A DELIVERY SOLUTION?</span><h2>Let's plan your<br><em>next shipment.</em></h2></div><a class="egl-btn egl-btn-gold" href="<?php echo esc_url(home_url('/contact-us/')); ?>">Get in touch <span>↗</span></a></div></section>
  <section class="egl-premium-page-content"><div class="egl-container"><?php while(have_posts()): the_post(); if(trim(get_the_content())): ?><div class="egl-page-editor-content"><?php the_content(); ?></div><?php endif; endwhile; ?></div></section>
</main>
<?php get_footer(); ?>