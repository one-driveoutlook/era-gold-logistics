<?php
/**
 * Modern Era Gold Logistics homepage.
 * Keeps the existing WordPress AJAX shipment-tracking action.
 */
get_header();
$theme_uri = get_template_directory_uri();
$video_file = get_template_directory() . '/assets/cargo-hero.mp4';
$has_video = file_exists($video_file);
?>
<main class="egl-modern">
  <section class="egl-hero">
    <?php if ($has_video): ?>
      <video class="egl-hero-video" autoplay muted loop playsinline preload="metadata" poster="https://images.unsplash.com/photo-1494412519320-aa613dfb7738?auto=format&fit=crop&w=2200&q=85">
        <source src="<?php echo esc_url($theme_uri . '/assets/cargo-hero.mp4'); ?>" type="video/mp4">
      </video>
    <?php endif; ?>
    <div class="egl-hero-image" aria-hidden="true"></div>
    <div class="egl-hero-shade"></div>
    <div class="egl-container egl-hero-content">
      <div class="egl-eyebrow"><span></span> MOVING BUSINESS FORWARD</div>
      <h1>Beyond borders.<br><em>Beyond expectations.</em></h1>
      <p>Courier, parcel and freight solutions built around the safe, reliable movement of what matters to you.</p>
      <div class="egl-actions">
        <a class="egl-btn egl-btn-gold" href="#egl-track">Track a shipment <span>↗</span></a>
        <a class="egl-btn egl-btn-glass" href="<?php echo esc_url(home_url('/our-services/')); ?>">Explore our services</a>
      </div>
      <div class="egl-hero-proof"><span>✓ Careful handling</span><span>✓ Clear communication</span><span>✓ Delivery focused</span></div>
    </div>
    <div class="egl-hero-caption"><b>ERA GOLD</b><span>LOGISTICS IN MOTION</span></div>
  </section>

  <section class="egl-track-wrap" id="egl-track">
    <div class="egl-container">
      <div class="egl-track-card">
        <div class="egl-track-intro"><span class="egl-kicker">SHIPMENT VISIBILITY</span><h2>Where is your<br><em>shipment?</em></h2><p>Enter your tracking number to view the latest available shipment update.</p></div>
        <form class="egl-track-form" id="egl-tracking-form">
          <label for="egl-tracking-number">Tracking number</label>
          <div class="egl-track-controls">
            <input id="egl-tracking-number" name="tracking_number" type="text" placeholder="e.g. EGL-123456789" required>
            <button class="egl-btn egl-btn-navy" type="submit">Track shipment <span>→</span></button>
          </div>
          <p id="egl-tracking-message" class="egl-track-message" aria-live="polite">Live tracking lookup</p>
          <div id="egl-tracking-result" aria-live="polite"></div>
        </form>
      </div>
    </div>
  </section>

  <section class="egl-section egl-services" id="services">
    <div class="egl-container">
      <div class="egl-section-head"><div><span class="egl-kicker">OUR CAPABILITIES</span><h2>Logistics for a <em>moving world.</em></h2></div><p>From a single parcel to coordinated freight movement, we help keep deliveries moving with care and attention.</p></div>
      <div class="egl-service-grid">
        <article class="egl-service-card"><img src="https://images.unsplash.com/photo-1494412519320-aa613dfb7738?auto=format&fit=crop&w=1000&q=85" alt="Container ship carrying international freight" loading="lazy"><div class="egl-service-copy"><span>01 / OCEAN</span><h3>Ocean freight</h3><p>Freight movement by sea for shipments that need dependable planning and coordination.</p><a href="<?php echo esc_url(home_url('/our-services/')); ?>">Explore service ↗</a></div></article>
        <article class="egl-service-card"><img src="https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1000&q=85" alt="Commercial aircraft in flight" loading="lazy"><div class="egl-service-copy"><span>02 / AIR</span><h3>Air freight</h3><p>Air cargo options for time-sensitive and international shipping requirements.</p><a href="<?php echo esc_url(home_url('/our-services/')); ?>">Explore service ↗</a></div></article>
        <article class="egl-service-card"><img src="https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?auto=format&fit=crop&w=1000&q=85" alt="Freight truck on the road" loading="lazy"><div class="egl-service-copy"><span>03 / ROAD</span><h3>Road transport</h3><p>Flexible ground transportation for business and parcel delivery needs.</p><a href="<?php echo esc_url(home_url('/our-services/')); ?>">Explore service ↗</a></div></article>
        <article class="egl-service-card"><img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1000&q=85" alt="Modern logistics warehouse" loading="lazy"><div class="egl-service-copy"><span>04 / PARCELS</span><h3>Courier & parcels</h3><p>Practical parcel delivery solutions with shipment updates and customer support.</p><a href="<?php echo esc_url(home_url('/our-services/')); ?>">Explore service ↗</a></div></article>
      </div>
    </div>
  </section>

  <section class="egl-feature">
    <div class="egl-feature-photo"></div>
    <div class="egl-feature-copy"><span class="egl-kicker">THE ERA GOLD APPROACH</span><h2>Every shipment<br>has a destination.<br><em>Every promise matters.</em></h2><p>We believe logistics should feel straightforward: clear communication, careful handling and a team focused on moving your shipment forward.</p><a class="egl-btn egl-btn-gold" href="<?php echo esc_url(home_url('/about-us/')); ?>">Discover Era Gold <span>↗</span></a></div>
  </section>

  <section class="egl-section egl-process">
    <div class="egl-container"><div class="egl-section-head"><div><span class="egl-kicker">A CLEARER JOURNEY</span><h2>From pickup to <em>delivery.</em></h2></div><p>Simple steps. Shipment visibility. Support when you need it.</p></div>
      <div class="egl-steps"><div><b>01</b><h3>Book your shipment</h3><p>Contact our team to discuss your delivery requirements.</p></div><div><b>02</b><h3>We move it</h3><p>Your shipment progresses through the planned delivery journey.</p></div><div><b>03</b><h3>Track progress</h3><p>Use your tracking reference to check the latest recorded status.</p></div><div><b>04</b><h3>Delivery complete</h3><p>Stay informed through the final stage of the journey.</p></div></div>
    </div>
  </section>

  <section class="egl-cta"><div class="egl-container egl-cta-inner"><div><span class="egl-kicker">LET'S MOVE FORWARD</span><h2>Ready to move<br><em>what matters?</em></h2><p>Talk to Era Gold Logistics about your courier, parcel or freight requirements.</p></div><a class="egl-btn egl-btn-gold" href="<?php echo esc_url(home_url('/contact-us/')); ?>">Contact our team <span>↗</span></a></div></section>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const form = document.getElementById('egl-tracking-form');
  const input = document.getElementById('egl-tracking-number');
  const message = document.getElementById('egl-tracking-message');
  const result = document.getElementById('egl-tracking-result');
  const ajaxUrl = <?php echo wp_json_encode(admin_url('admin-ajax.php')); ?>;
  if (!form) return;
  form.addEventListener('submit', async function (event) {
    event.preventDefault();
    const number = input.value.trim();
    if (!number) return;
    result.replaceChildren();
    message.textContent = 'Searching for your shipment…';
    const data = new URLSearchParams();
    data.append('action', 'egl_track_shipment');
    data.append('tracking_number', number);
    try {
      const response = await fetch(ajaxUrl, {method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body:data.toString()});
      const payload = await response.json();
      if (!response.ok || !payload.success) throw new Error(payload.data?.message || 'Shipment not found. Please check the tracking number.');
      const shipment = payload.data.shipment;
      const card = document.createElement('div');
      card.className = 'egl-result-card';
      const title = document.createElement('h3');
      title.textContent = 'Shipment details';
      card.appendChild(title);
      [['Tracking number', shipment.tracking_number], ['Status', shipment.status], ['Origin', shipment.origin], ['Destination', shipment.destination], ['Last updated', shipment.updated_at ? new Date(shipment.updated_at).toLocaleString() : 'Not available']].forEach(function(item) {
        const row = document.createElement('p');
        const label = document.createElement('strong');
        label.textContent = item[0] + ': ';
        row.appendChild(label);
        row.appendChild(document.createTextNode(item[1] || 'Not available'));
        card.appendChild(row);
      });
      result.appendChild(card);
      message.textContent = 'Shipment information found.';
    } catch (error) {
      message.textContent = error.message;
    }
  });
});
</script>
<?php get_footer(); ?>
