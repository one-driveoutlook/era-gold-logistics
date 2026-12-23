<?php get_header(); ?>
<main class="egl-modern">
    <section class="egl-df-hero">
        <div class="egl-container egl-df-hero-grid">
            <div>
                <div class="egl-eyebrow"><span></span>NEXT-GENERATION COURIER &amp; FREIGHT</div>
                <h1>Beyond borders. <em>Beyond expectations.</em></h1>
                <p>Era Gold Logistics powers fast, transparent parcel, air, ocean, and road delivery—backed by real-time scan telemetry and dedicated dispatch specialists.</p>
                <div class="egl-actions">
                    <a class="egl-btn egl-btn-gold" href="<?php echo esc_url(home_url('/track-shipment/')); ?>">Track a Shipment ↗</a>
                    <a class="egl-btn egl-btn-glass" href="<?php echo esc_url(home_url('/our-services/')); ?>">Explore Services</a>
                </div>
            </div>
            <div class="egl-df-hero-visual">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/hero-logistics.svg'); ?>" alt="International container ship and global logistics network">
                <div class="egl-df-badge">
                    <strong>98.6%</strong>
                    <span>On-Time Delivery SLA</span>
                </div>
            </div>
        </div>
    </section>

    <section class="egl-track-wrap">
        <div class="egl-container">
            <div class="egl-track-card">
                <div class="egl-track-intro">
                    <span class="egl-kicker">SHIPMENT VISIBILITY</span>
                    <h2>Where is your <em>shipment?</em></h2>
                    <p>Enter your Era Gold tracking reference (<code>EGL-...</code>) for live hub scans and delivery status.</p>
                </div>
                <div class="egl-track-form">
                    <?php echo do_shortcode('[egl_tracking_portal]'); ?>
                </div>
            </div>
        </div>
    </section>

    <section class="egl-df-people">
        <div class="egl-container">
            <div class="egl-df-center-head">
                <span class="egl-kicker">OUR CAPABILITIES</span>
                <h2>Logistics built for a <em>moving world.</em></h2>
            </div>
            <div class="egl-df-timeline-grid">
                <article class="egl-df-person-card">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/card-fleet.svg'); ?>" alt="Ocean freight container vessel">
                    <div class="egl-df-person-body">
                        <span class="egl-card-tag">01 / OCEAN</span>
                        <h3>Ocean freight</h3>
                        <p>FCL and LCL sea cargo coordination with predictable port-to-port scheduling.</p>
                        <a class="egl-df-link" href="<?php echo esc_url(home_url('/our-services/')); ?>">Explore service ↗</a>
                    </div>
                </article>
                <article class="egl-df-person-card">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/card-fleet.svg'); ?>" alt="Air cargo freight aircraft">
                    <div class="egl-df-person-body">
                        <span class="egl-card-tag">02 / AIR</span>
                        <h3>Air freight</h3>
                        <p>Priority international and domestic air uplift for time-critical shipments.</p>
                        <a class="egl-df-link" href="<?php echo esc_url(home_url('/our-services/')); ?>">Explore service ↗</a>
                    </div>
                </article>
                <article class="egl-df-person-card">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/card-fleet.svg'); ?>" alt="Road transport fleet">
                    <div class="egl-df-person-body">
                        <span class="egl-card-tag">03 / ROAD</span>
                        <h3>Road transport</h3>
                        <p>Interstate linehaul and commercial fleet distribution with live route tracking.</p>
                        <a class="egl-df-link" href="<?php echo esc_url(home_url('/our-services/')); ?>">Explore service ↗</a>
                    </div>
                </article>
                <article class="egl-df-person-card">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/card-fleet.svg'); ?>" alt="Express parcel sorting hub">
                    <div class="egl-df-person-body">
                        <span class="egl-card-tag">04 / PARCELS</span>
                        <h3>Courier &amp; parcels</h3>
                        <p>Door-to-door express parcel delivery with scan alerts and proof of delivery.</p>
                        <a class="egl-df-link" href="<?php echo esc_url(home_url('/our-services/')); ?>">Explore service ↗</a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="egl-df-numbers">
        <div class="egl-container">
            <div class="egl-df-numbers-head">
                <span class="egl-kicker">ERA GOLD BY THE NUMBERS</span>
                <h2>Performance you can <em>measure.</em></h2>
            </div>
            <div class="egl-df-stats-grid">
                <div class="egl-df-stat">
                    <span class="egl-df-stat-tag">GLOBAL CORRIDORS</span>
                    <strong>105+</strong>
                    <p>Active hubs, customs gateways, and partner depots worldwide.</p>
                </div>
                <div class="egl-df-stat">
                    <span class="egl-df-stat-tag">ON-TIME SLA</span>
                    <strong>98.6%</strong>
                    <p>Shipments delivered within committed transit windows.</p>
                </div>
                <div class="egl-df-stat">
                    <span class="egl-df-stat-tag">LIVE VISIBILITY</span>
                    <strong>24/7</strong>
                    <p>Real-time milestone tracking and proactive exception support.</p>
                </div>
                <div class="egl-df-stat">
                    <span class="egl-df-stat-tag">SHIPPER RATING</span>
                    <strong>4.8/5</strong>
                    <p>Trusted by e-commerce brands and commercial freight shippers.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="egl-df-timeline">
        <div class="egl-container">
            <div class="egl-df-numbers-head">
                <span class="egl-kicker">A CLEARER JOURNEY</span>
                <h2>From pickup to <em>delivery.</em></h2>
            </div>
            <div class="egl-df-timeline-grid">
                <div class="egl-df-milestone">
                    <span class="egl-df-year">STEP 01</span>
                    <h3>Book your shipment</h3>
                    <p>Request a commercial quote or dispatch pickup with our operations desk.</p>
                </div>
                <div class="egl-df-milestone">
                    <span class="egl-df-year">STEP 02</span>
                    <h3>Hub sortation &amp; transit</h3>
                    <p>Cargo moves via optimized air, ocean, or road corridors with careful handling.</p>
                </div>
                <div class="egl-df-milestone">
                    <span class="egl-df-year">STEP 03</span>
                    <h3>Track live scans</h3>
                    <p>Follow every hub arrival and customs clearance milestone in real time.</p>
                </div>
                <div class="egl-df-milestone">
                    <span class="egl-df-year">STEP 04</span>
                    <h3>Confirmed delivery</h3>
                    <p>Final-mile handoff completed with verified timestamp confirmation.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="egl-df-cta-band">
        <div class="egl-container">
            <div class="egl-df-center-head">
                <span class="egl-kicker">READY TO MOVE FORWARD</span>
                <h2>Learn how we can <em>help you.</em></h2>
            </div>
            <div class="egl-df-cta-grid">
                <a class="egl-df-cta-card" href="<?php echo esc_url(home_url('/track-shipment/')); ?>">
                    <span class="egl-card-tag">LIVE TELEMETRY</span>
                    <h3>Track a parcel</h3>
                    <p>Check the latest recorded status for any active Era Gold shipment.</p>
                    <span class="egl-df-link">Track now ↗</span>
                </a>
                <a class="egl-df-cta-card" href="<?php echo esc_url(home_url('/about-us/')); ?>">
                    <span class="egl-card-tag">OUR NETWORK</span>
                    <h3>Discover Era Gold</h3>
                    <p>See how our people, hubs, and routing technology keep freight moving.</p>
                    <span class="egl-df-link">About Era Gold ↗</span>
                </a>
                <a class="egl-df-cta-card" href="<?php echo esc_url(home_url('/contact-us/')); ?>">
                    <span class="egl-card-tag">FREIGHT DESK</span>
                    <h3>Request a quote</h3>
                    <p>Speak with our logistics team about courier, parcel, or bulk freight rates.</p>
                    <span class="egl-df-link">Contact our team ↗</span>
                </a>
            </div>
        </div>
    </section>
</main>
<?php get_footer(); ?>
