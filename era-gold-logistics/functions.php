<?php
if (!defined('ABSPATH')) exit;

function egl_api_base_url() {
    $url = getenv('EGL_API_BASE_URL');
    if (!$url) {
        $url = 'https://era-gold-logistics.onrender.com';
    }
    return rtrim(esc_url_raw($url), '/');
}


function egl_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
    register_nav_menus(array('primary' => 'Main Navigation'));
}
add_action('after_setup_theme', 'egl_theme_setup');

function egl_enqueue_styles() {
    wp_enqueue_style('egl-style', get_stylesheet_uri(), array(), '2.2.0');
}
add_action('wp_enqueue_scripts', 'egl_enqueue_styles');



// Public shipment tracking proxy: browser requests are handled by WordPress.
function egl_ajax_track_shipment() {
    $tracking_number = isset($_POST['tracking_number'])
        ? strtoupper(sanitize_text_field(wp_unslash($_POST['tracking_number'])))
        : '';

    if (!$tracking_number || !preg_match('/^[A-Z0-9-]{3,40}$/', $tracking_number)) {
        wp_send_json_error(['message' => 'Please enter a valid tracking number.'], 400);
    }

    $api_url = egl_api_base_url() . '/api/track/' . rawurlencode($tracking_number);
    $response = wp_remote_get($api_url, ['timeout' => 10]);

    if (is_wp_error($response)) {
        wp_send_json_error(['message' => 'Tracking service is temporarily unavailable. Please try again later.'], 503);
    }

    $status = wp_remote_retrieve_response_code($response);
    $shipment = json_decode(wp_remote_retrieve_body($response), true);

    if ($status === 404) {
        wp_send_json_error(['message' => 'No shipment was found. Please check your tracking number.'], 404);
    }

    if ($status !== 200 || !is_array($shipment)) {
        wp_send_json_error(['message' => 'Unable to retrieve shipment information. Please try again later.'], 502);
    }

    wp_send_json_success(['shipment' => $shipment]);
}

add_action('wp_ajax_egl_track_shipment', 'egl_ajax_track_shipment');
add_action('wp_ajax_nopriv_egl_track_shipment', 'egl_ajax_track_shipment');


/* EGL PREMIUM INNER PAGES */
add_filter('body_class', function ($classes) {
    if (is_page(array('track-shipment', 'our-services', 'about-us', 'contact-us'))) {
        $classes[] = 'egl-premium-page';
    }
    return $classes;
});

/* ERA GOLD LOGISTICS - SECURE SHIPMENT ADMIN */
add_action('admin_menu', function () {
    add_menu_page(
        'Era Gold Shipments',
        'Era Gold Shipments',
        'manage_options',
        'egl-shipments',
        'egl_shipments_admin_page',
        'dashicons-location-alt',
        26
    );
});

function egl_shipments_admin_page() {
    if (!current_user_can('manage_options')) {
        wp_die('Access denied.');
    }

    $message = '';
    $token = trim((string) getenv('API_ADMIN_TOKEN'));

    if (!$token) {
        $message = 'API token is not available to WordPress. Configure it securely before managing shipments.';
    } elseif (
        isset($_POST['egl_create_shipment']) &&
        check_admin_referer('egl_create_shipment_action')
    ) {
        $payload = [
            'customer_name' => sanitize_text_field(wp_unslash($_POST['customer_name'] ?? '')),
            'origin' => sanitize_text_field(wp_unslash($_POST['origin'] ?? '')),
            'destination' => sanitize_text_field(wp_unslash($_POST['destination'] ?? '')),
            'current_location' => sanitize_text_field(wp_unslash($_POST['current_location'] ?? ''))
        ];

        $response = wp_remote_post(egl_api_base_url() . '/api/shipments', [
            'headers' => [
                'Content-Type' => 'application/json',
                'Authorization' => 'Bearer ' . $token
            ],
            'body' => wp_json_encode($payload),
            'timeout' => 20
        ]);

        if (is_wp_error($response)) {
            $message = $response->get_error_message();
        } else {
            $data = json_decode(wp_remote_retrieve_body($response), true);
            if (wp_remote_retrieve_response_code($response) === 201 && !empty($data['tracking_number'])) {
                $message = 'Shipment created. Tracking number: ' . $data['tracking_number'];
            } else {
                $message = $data['detail'] ?? 'Shipment creation failed.';
            }
        }
    }

    if (
        isset($_POST['egl_update_status']) &&
        check_admin_referer('egl_update_status_action')
    ) {
        $tracking = strtoupper(sanitize_text_field(wp_unslash($_POST['tracking_number'] ?? '')));
        $status = sanitize_text_field(wp_unslash($_POST['status'] ?? ''));

        if (!preg_match('/^EGL-[A-F0-9]{12}$/', $tracking)) {
            $message = 'Invalid tracking number.';
        } else {
            $response = wp_remote_request(
                egl_api_base_url() . '/api/shipments/' . rawurlencode($tracking) . '/status',
                [
                    'method' => 'PATCH',
                    'headers' => [
                        'Content-Type' => 'application/json',
                        'Authorization' => 'Bearer ' . $token
                    ],
                    'body' => wp_json_encode(['status' => $status, 'current_location' => sanitize_text_field(wp_unslash($_POST['current_location'] ?? ''))]),
                    'timeout' => 20
                ]
            );

            if (is_wp_error($response)) {
                $message = $response->get_error_message();
            } else {
                $data = json_decode(wp_remote_retrieve_body($response), true);
                $message = wp_remote_retrieve_response_code($response) === 200
                    ? 'Shipment status updated successfully.'
                    : ($data['detail'] ?? 'Status update failed.');
            }
        }
    }


?>
    <div class="wrap">
        <h1>Era Gold Logistics — Shipment Management</h1>
        <?php if ($message): ?>
            <div class="notice notice-info"><p><?php echo esc_html($message); ?></p></div>
        <?php endif; ?>

        <h2>Create New Shipment</h2>
        <form method="post">
            <?php wp_nonce_field('egl_create_shipment_action'); ?>
            <table class="form-table">
                <tr><th>Customer name</th><td><input required minlength="2" maxlength="150" name="customer_name" class="regular-text"></td></tr>
                <tr><th>Origin</th><td><input required minlength="2" maxlength="200" name="origin" class="regular-text"></td></tr>
                <tr><th>Destination</th><td><input required minlength="2" maxlength="200" name="destination" class="regular-text"></td></tr>
                <tr><th>Current Location / Hub</th><td><input maxlength="200" name="current_location" class="regular-text" placeholder="e.g. Melbourne Sorting Hub, VIC"></td></tr>
            </table>
            <p><button class="button button-primary" name="egl_create_shipment" value="1">Create Shipment</button></p>
        </form>

        <hr>
        <h2>Update Shipment Status</h2>
        <form method="post">
            <?php wp_nonce_field('egl_update_status_action'); ?>
            <table class="form-table">
                <tr><th>Tracking number</th><td><input required name="tracking_number" pattern="EGL-[A-Fa-f0-9]{12}" class="regular-text" placeholder="EGL-XXXXXXXXXXXX"></td></tr>
                <tr><th>Current Location / Hub</th><td><input maxlength="200" name="current_location" class="regular-text" placeholder="e.g. Sydney Airport Hub, NSW"></td></tr>
                <tr><th>New status</th><td>
                    <input type="text" name="current_location" value="<?php echo esc_attr($shipment['current_location'] ?? ''); ?>" placeholder="Update location" style="width:170px;margin-right:6px">
                            <select name="status">
                        <?php foreach (['Shipment Created','Picked Up','In Transit','Out for Delivery','Delivered','Delivery Exception'] as $status): ?>
                            <option value="<?php echo esc_attr($status); ?>"><?php echo esc_html($status); ?></option>
                        <?php endforeach; ?>
                    </select>
                </td></tr>
            </table>
            <p><button class="button button-primary" name="egl_update_status" value="1">Update Status</button></p>
        </form>
    </div>
    <?php
}

/* EGL SHIPMENT HISTORY DASHBOARD */
add_action('admin_menu', function () {
    add_submenu_page(
        'egl-shipments',
        'Shipment History',
        'Shipment History',
        'manage_options',
        'egl-shipment-history',
        'egl_shipment_history_page'
    );
});

function egl_shipment_history_page() {
    if (!current_user_can('manage_options')) {
        wp_die('Access denied.');
    }

    $token = trim((string) getenv('API_ADMIN_TOKEN'));
    $notice = '';
    $search = sanitize_text_field(wp_unslash($_GET['egl_search'] ?? ''));

    if (!$token) {
        echo '<div class="wrap"><h1>Shipment History</h1><p>API authentication is not configured.</p></div>';
        return;
    }

    if (
        isset($_POST['egl_history_update']) &&
        check_admin_referer('egl_history_update_action')
    ) {
        $tracking = strtoupper(sanitize_text_field(wp_unslash($_POST['tracking_number'] ?? '')));
        $status = sanitize_text_field(wp_unslash($_POST['status'] ?? ''));

        $response = wp_remote_request(
            egl_api_base_url() . '/api/shipments/' . rawurlencode($tracking) . '/status',
            [
                'method' => 'PATCH',
                'headers' => [
                    'Authorization' => 'Bearer ' . $token,
                    'Content-Type' => 'application/json'
                ],
                'body' => wp_json_encode(['status' => $status, 'current_location' => sanitize_text_field(wp_unslash($_POST['current_location'] ?? ''))]),
                'timeout' => 20
            ]
        );

        if (is_wp_error($response)) {
            $notice = $response->get_error_message();
        } else {
            $code = wp_remote_retrieve_response_code($response);
            $body = json_decode(wp_remote_retrieve_body($response), true);
            $notice = $code === 200
                ? 'Shipment status updated successfully.'
                : ($body['detail'] ?? 'Unable to update shipment.');
        }
    }

    $url = add_query_arg(
        'q',
        $search,
        egl_api_base_url() . '/api/shipments'
    );

    $response = wp_remote_get($url, [
        'headers' => ['Authorization' => 'Bearer ' . $token],
        'timeout' => 20
    ]);

    $shipments = [];
    if (!is_wp_error($response) && wp_remote_retrieve_response_code($response) === 200) {
        $data = json_decode(wp_remote_retrieve_body($response), true);
        $shipments = $data['shipments'] ?? [];
    } elseif (is_wp_error($response)) {
        $notice = $response->get_error_message();
    } else {
        $notice = 'Could not load shipments. Check API authentication.';
    }

    $statuses = [
        'Shipment Created', 'Picked Up', 'In Transit',
        'Out for Delivery', 'Delivered', 'Delivery Exception'
    ];
    ?>
    <div class="wrap">
        <h1>Era Gold Logistics — Shipment History</h1>
        <?php if ($notice): ?>
            <div class="notice notice-info"><p><?php echo esc_html($notice); ?></p></div>
        <?php endif; ?>

        <form method="get" style="margin:20px 0">
            <input type="hidden" name="page" value="egl-shipment-history">
            <input type="search" name="egl_search"
                   value="<?php echo esc_attr($search); ?>"
                   placeholder="Search tracking, customer or destination"
                   class="regular-text">
            <button class="button button-primary">Search Shipments</button>
            <a class="button" href="<?php echo esc_url(admin_url('admin.php?page=egl-shipment-history')); ?>">Clear</a>
        </form>

        <p><strong><?php echo count($shipments); ?></strong> shipment(s) shown. Maximum 100 results.</p>

        <table class="widefat striped">
            <thead>
                <tr>
                    <th>Tracking Number</th>
                    <th>Customer</th>
                    <th>Origin</th>
                    <th>Destination</th>
                    <th>Created</th>
                    <th>Current Location</th>
                    <th>Current Status</th>
                    <th>Update Status</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$shipments): ?>
                <tr><td colspan="7">No shipments found.</td></tr>
            <?php else: foreach ($shipments as $shipment): ?>
                <tr>
                    <td><strong><?php echo esc_html($shipment['tracking_number']); ?></strong></td>
                    <td><?php echo esc_html($shipment['customer_name']); ?></td>
                    <td><?php echo esc_html($shipment['origin']); ?></td>
                    <td><?php echo esc_html($shipment['destination']); ?></td>
                    <td><?php echo esc_html(wp_date('Y-m-d H:i', strtotime($shipment['created_at']))); ?></td>
                    <td><?php echo esc_html($shipment['current_location'] ?? $shipment['origin']); ?></td>
                    <td><?php echo esc_html($shipment['status']); ?></td>
                    <td>
                        <form method="post">
                            <?php wp_nonce_field('egl_history_update_action'); ?>
                            <input type="hidden" name="tracking_number"
                                   value="<?php echo esc_attr($shipment['tracking_number']); ?>">
                            <select name="status">
                                <?php foreach ($statuses as $status): ?>
                                    <option value="<?php echo esc_attr($status); ?>"
                                        <?php selected($shipment['status'], $status); ?>>
                                        <?php echo esc_html($status); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <button class="button button-primary"
                                    name="egl_history_update" value="1">Save</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; endif;
if (!function_exists('egl_tracking_portal_shortcode')) {
    function egl_tracking_portal_shortcode() {
        ob_start();
        ?>
        <section class="egl-tracking-page">
          <div class="egl-tracking-hero">
            <span class="egl-tracking-eyebrow">ERA GOLD LOGISTICS / SHIPMENT VISIBILITY</span>
            <h1>Every delivery.<br><em>Within reach.</em></h1>
            <p>Stay informed throughout your shipment's journey. Enter your tracking reference below to view the latest available update.</p>
          </div>

          <div class="egl-tracking-main">
            <div class="egl-tracking-search">
              <div class="egl-tracking-search-icon">◎</div>
              <span class="egl-tracking-kicker">TRACK YOUR SHIPMENT</span>
              <h2>Where is your <em>shipment?</em></h2>
              <p>Enter the tracking number provided when your shipment was registered.</p>
              <form id="egl-tracking-page-form" data-ajax-url="<?php echo esc_url(admin_url('admin-ajax.php')); ?>">
                <label for="egl-tracking-page-number">Tracking number</label>
                <div class="egl-tracking-input-row">
                  <input id="egl-tracking-page-number" name="tracking_number" type="text" placeholder="EGL-XXXXXXXXXXXX" required autocomplete="off">
                  <button type="submit" id="egl-tracking-page-button">TRACK SHIPMENT <span>→</span></button>
                </div>
                <p id="egl-tracking-page-message" role="status" aria-live="polite">Enter your reference to get started.</p>
              </form>
              <div id="egl-tracking-page-result" aria-live="polite"></div>
            </div>
          </div>

          <div class="egl-tracking-info">
            <div><span>01</span><h3>Enter your reference</h3><p>Use the tracking number supplied for your shipment.</p></div>
            <div><span>02</span><h3>View the latest update</h3><p>Check the latest status recorded by our shipment system.</p></div>
            <div><span>03</span><h3>Need assistance?</h3><p>Contact our team if you have questions about your delivery.</p></div>
          </div>
          <div class="egl-tracking-bottom">
            <h2>We're here to help move things forward.</h2>
            <p>For shipment enquiries or delivery assistance, our team is ready to help.</p>
            <a href="<?php echo esc_url(home_url('/contact-us/')); ?>">CONTACT ERA GOLD LOGISTICS →</a>
          </div>
        </section>

        <script>
        document.addEventListener('DOMContentLoaded', function () {
          const form = document.getElementById('egl-tracking-page-form');
          if (!form) return;
          const input = document.getElementById('egl-tracking-page-number');
          const message = document.getElementById('egl-tracking-page-message');
          const result = document.getElementById('egl-tracking-page-result');
          const button = document.getElementById('egl-tracking-page-button');

          form.addEventListener('submit', async function (event) {
            event.preventDefault();
            const number = input.value.trim();
            if (!number) return;

            result.replaceChildren();
            message.textContent = 'Searching for your shipment…';
            button.disabled = true;
            button.textContent = 'SEARCHING…';

            const data = new URLSearchParams();
            data.append('action', 'egl_track_shipment');
            data.append('tracking_number', number);

            try {
              const response = await fetch(form.dataset.ajaxUrl, {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: data.toString()
              });
              const payload = await response.json();
              if (!response.ok || !payload.success) {
                throw new Error(payload.data?.message || 'Unable to find this shipment.');
              }

              const shipment = payload.data.shipment;
              const card = document.createElement('div');
              card.className = 'egl-tracking-result-card';

              const heading = document.createElement('div');
              heading.className = 'egl-tracking-result-heading';
              heading.textContent = 'SHIPMENT INFORMATION';
              card.appendChild(heading);

              const status = document.createElement('div');
              status.className = 'egl-tracking-status';
              status.textContent = shipment.status || 'Status unavailable';
              card.appendChild(status);

              const fields = [
                ['Tracking reference', shipment.tracking_number],
                ['Origin', shipment.origin],
                ['Destination', shipment.destination],
                ['Last updated', shipment.updated_at ? new Date(shipment.updated_at).toLocaleString() : 'Not available']
              ];

              const grid = document.createElement('div');
              grid.className = 'egl-tracking-result-grid';

              fields.forEach(function (field) {
                const item = document.createElement('div');
                item.className = 'egl-tracking-result-item';
                const label = document.createElement('span');
                label.textContent = field[0];
                const value = document.createElement('strong');
                value.textContent = field[1] || 'Not available';
                item.append(label, value);
                grid.appendChild(item);
              });

              card.appendChild(grid);
              result.appendChild(card);
              message.textContent = 'Shipment information successfully retrieved.';
            } catch (error) {
              message.textContent = error.message;
            } finally {
              button.disabled = false;
              button.innerHTML = 'TRACK SHIPMENT <span>→</span>';
            }
          });
        });
        </script>
        <?php
        return ob_get_clean();
    }
    add_shortcode('egl_tracking_portal', 'egl_tracking_portal_shortcode');
}


?>
            </tbody>
        </table>
    </div>
    <?php
}

/* EGL_PAGE_UPGRADES_START */
function egl_tracking_portal_shortcode_v2() {
    ob_start(); ?>
    <section class="egl-portal egl-tracking-page">
        <div class="egl-portal-hero">
            <span class="egl-eyebrow">SHIPMENT VISIBILITY</span>
            <h1>Track your shipment</h1>
            <p>Get a clear update on your parcel's journey with Era Gold Logistics.</p>
        </div>
        <div class="egl-portal-panel">
            <h2>Where is your shipment?</h2>
            <p>Enter your tracking number below to view the latest available status.</p>
            <form id="egl-tracking-form" class="egl-portal-form">
                <label for="egl-tracking-number">Tracking number</label>
                <div class="egl-portal-input-row">
                    <input id="egl-tracking-number" name="tracking_number" type="text"
                        placeholder="e.g. EGL-123456789" required autocomplete="off">
                    <button type="submit">Track shipment</button>
                </div>
            </form>
            <div id="egl-tracking-message" role="status" aria-live="polite"></div>
            <div id="egl-tracking-result"></div>
        </div>
        <div class="egl-portal-note">
            <strong>Need assistance?</strong>
            <p>If you need help with a delivery, our team can assist through the Contact Us page.</p>
            <a href="<?php echo esc_url(home_url('/contact-us/')); ?>">Contact our team</a>
        </div>
    </section>
    <script>
    (() => {
        const form = document.getElementById('egl-tracking-form');
        if (!form || form.dataset.ready) return;
        form.dataset.ready = '1';
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const number = document.getElementById('egl-tracking-number').value.trim();
            const message = document.getElementById('egl-tracking-message');
            const result = document.getElementById('egl-tracking-result');
            const button = form.querySelector('button');
            result.innerHTML = '';
            message.textContent = 'Checking your shipment…';
            button.disabled = true;
            try {
                const body = new URLSearchParams({
                    action: 'egl_track_shipment',
                    tracking_number: number
                });
                const response = await fetch('<?php echo esc_url(admin_url('admin-ajax.php')); ?>', {
                    method: 'POST',
                    headers: {'Content-Type':'application/x-www-form-urlencoded; charset=UTF-8'},
                    body
                });
                const payload = await response.json();
                if (!response.ok || !payload.success || !payload.data?.shipment) {
                    throw new Error(payload.data?.message || 'We could not find that shipment. Check the tracking number and try again.');
                }

                const shipment = payload.data.shipment;
                const card = document.createElement('section');
                card.className = 'egl-premium-result';

                const make = (tag, className, value) => {
                    const node = document.createElement(tag);
                    if (className) node.className = className;
                    if (value !== undefined) node.textContent = value;
                    return node;
                };

                const status = shipment.status || 'Status unavailable';
                const normalized = status.toLowerCase();
                const steps = [
                    'Shipment Created',
                    'Picked Up',
                    'In Transit',
                    'Out for Delivery',
                    'Delivered'
                ];
                let current = steps.findIndex(s => s.toLowerCase() === normalized);
                if (current < 0) {
                    if (normalized.includes('deliver')) current = 4;
                    else if (normalized.includes('out for')) current = 3;
                    else if (normalized.includes('transit')) current = 2;
                    else if (normalized.includes('pickup') || normalized.includes('picked')) current = 1;
                    else if (normalized.includes('created')) current = 0;
                }

                const top = make('div', 'egl-premium-top');
                const topLabel = make('span', 'egl-premium-label', 'SHIPMENT OVERVIEW');
                const badge = make('span', 'egl-premium-badge', status);
                top.append(topLabel, badge);
                card.append(top);

                const reference = make('div', 'egl-premium-reference');
                const refInfo = make('div', 'egl-premium-ref-info');
                refInfo.append(
                    make('span', 'egl-premium-caption', 'TRACKING REFERENCE'),
                    make('strong', 'egl-premium-number', shipment.tracking_number || 'Not available')
                );
                const copy = make('button', 'egl-premium-copy', 'COPY');
                copy.type = 'button';
                copy.addEventListener('click', async () => {
                    try {
                        await navigator.clipboard.writeText(shipment.tracking_number || '');
                        copy.textContent = 'COPIED';
                    } catch (_) {
                        copy.textContent = 'COPY UNAVAILABLE';
                    }
                    setTimeout(() => copy.textContent = 'COPY', 1800);
                });
                reference.append(refInfo, copy);
                card.append(reference);

                const route = make('div', 'egl-premium-route');
                const origin = make('div', 'egl-premium-location');
                origin.append(
                    make('span', 'egl-premium-caption', 'ORIGIN'),
                    make('strong', '', shipment.origin || 'Not available')
                );
                const middle = make('div', 'egl-premium-route-line');
                middle.append(make('span', '', '✈'), make('small', '', 'SHIPMENT ROUTE'));
                const destination = make('div', 'egl-premium-location egl-premium-destination');
                destination.append(
                    make('span', 'egl-premium-caption', 'DESTINATION'),
                    make('strong', '', shipment.destination || 'Not available')
                );
                route.append(origin, middle, destination);
                card.append(route);

                const progress = make('div', 'egl-premium-progress');
                progress.append(
                    make('h3', '', 'Delivery progress'),
                    make('p', 'egl-premium-progress-note',
                        current >= 0 ? 'Your shipment journey at a glance.' : 'The latest shipment status is shown above.')
                );
                const track = make('div', 'egl-premium-steps');
                steps.forEach((step, index) => {
                    const item = make('div', 'egl-premium-step' +
                        (current >= index ? ' is-complete' : '') +
                        (current === index ? ' is-current' : ''));
                    item.append(
                        make('span', 'egl-premium-step-dot', current > index ? '✓' : String(index + 1)),
                        make('span', 'egl-premium-step-name', step)
                    );
                    track.append(item);
                });
                progress.append(track);
                card.append(progress);

                const footer = make('div', 'egl-premium-footer');
                const updated = shipment.updated_at
                    ? new Date(shipment.updated_at).toLocaleString(undefined, {
                        year: 'numeric', month: 'short', day: 'numeric',
                        hour: '2-digit', minute: '2-digit'
                    })
                    : 'Not available';
                const locInfo = make('div', 'egl-premium-updated');
                locInfo.append(
                    make('span', 'egl-premium-caption', 'CURRENT LOCATION'),
                    make('strong', '', shipment.current_location || shipment.origin || 'In Transit')
                );
                const updateInfo = make('div', 'egl-premium-updated');
                updateInfo.append(
                    make('span', 'egl-premium-caption', 'LAST UPDATED'),
                    make('strong', '', updated)
                );
                const support = document.createElement('a');
                support.className = 'egl-premium-support';
                support.href = '<?php echo esc_url(home_url('/contact-us/')); ?>';
                support.textContent = 'NEED HELP? CONTACT US →';
                footer.append(locInfo, updateInfo, support);
                card.append(footer);

                result.replaceChildren(card);
                message.textContent = 'Shipment information successfully retrieved.';


            } catch (error) {
                message.textContent = error.message || 'Something went wrong. Please try again.';
            } finally {
                button.disabled = false;
            }
        });
    })();
    </script>
    <?php
    return ob_get_clean();
}
add_shortcode('egl_tracking_portal', 'egl_tracking_portal_shortcode_v2');

function egl_contact_form_shortcode_v2() {
    $sent = isset($_GET['egl_contact']) && $_GET['egl_contact'] === 'sent';
    $error = isset($_GET['egl_contact']) && $_GET['egl_contact'] === 'error';
    ob_start(); ?>
    <section class="egl-portal egl-contact-page">
        <div class="egl-portal-hero">
            <span class="egl-eyebrow">WE'RE HERE TO HELP</span>
            <h1>Contact Era Gold Logistics</h1>
            <p>Questions about a delivery, business shipping or our services? Send our team a message.</p>
        </div>
        <div class="egl-contact-layout">
            <div class="egl-portal-panel">
                <h2>Send us a message</h2>
                <p>Complete the form and our team will receive your enquiry.</p>
                <?php if ($sent): ?>
                    <div class="egl-contact-alert success">Thank you. Your message has been sent.</div>
                <?php elseif ($error): ?>
                    <div class="egl-contact-alert error">We could not send your message. Please check the details and try again.</div>
                <?php endif; ?>
                <form class="egl-contact-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                    <input type="hidden" name="action" value="egl_send_contact_message">
                    <?php wp_nonce_field('egl_contact_form', 'egl_contact_nonce'); ?>
                    <label for="egl-contact-name">Full name</label>
                    <input id="egl-contact-name" name="contact_name" type="text" maxlength="120" required>
                    <label for="egl-contact-email">Email address</label>
                    <input id="egl-contact-email" name="contact_email" type="email" maxlength="190" required>
                    <label for="egl-contact-reference">Tracking number (optional)</label>
                    <input id="egl-contact-reference" name="tracking_reference" type="text" maxlength="40">
                    <label for="egl-contact-subject">Subject</label>
                    <select id="egl-contact-subject" name="contact_subject" required>
                        <option value="">Select an enquiry type</option>
                        <option>Shipment enquiry</option>
                        <option>Delivery support</option>
                        <option>Business shipping</option>
                        <option>Services and pricing</option>
                        <option>Other</option>
                    </select>
                    <label for="egl-contact-message">How can we help?</label>
                    <textarea id="egl-contact-message" name="contact_message" rows="6" maxlength="5000" required></textarea>
                    <button type="submit">Send message</button>
                </form>
            </div>
            <aside class="egl-contact-aside">
                <span class="egl-eyebrow">CUSTOMER SUPPORT</span>
                <h2>Let's get your enquiry moving.</h2>
                <p>For shipment updates, visit our tracking page and enter your tracking number.</p>
                <a class="egl-contact-track-link" href="<?php echo esc_url(home_url('/track-shipment/')); ?>">Track a shipment</a>
                <div class="egl-contact-support-note">
                    <h3>Reliable support, every step.</h3>
                    <p>Our team is here to help with shipment enquiries, delivery support and business logistics.</p>
                </div>
            </aside>
        </div>
    </section>
    <?php
    return ob_get_clean();
}
add_shortcode('egl_contact_form', 'egl_contact_form_shortcode_v2');

function egl_handle_contact_message() {
    if (!isset($_POST['egl_contact_nonce']) ||
        !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['egl_contact_nonce'])), 'egl_contact_form')) {
        wp_safe_redirect(add_query_arg('egl_contact', 'error', home_url('/contact-us/')));
        exit;
    }
    $name = sanitize_text_field(wp_unslash($_POST['contact_name'] ?? ''));
    $email = sanitize_email(wp_unslash($_POST['contact_email'] ?? ''));
    $reference = sanitize_text_field(wp_unslash($_POST['tracking_reference'] ?? ''));
    $subject = sanitize_text_field(wp_unslash($_POST['contact_subject'] ?? ''));
    $message = sanitize_textarea_field(wp_unslash($_POST['contact_message'] ?? ''));

    if (!$name || !is_email($email) || !$subject || !$message) {
        wp_safe_redirect(add_query_arg('egl_contact', 'error', home_url('/contact-us/')));
        exit;
    }

    $to = get_option('admin_email');
    $mail_subject = 'Website enquiry: ' . $subject;
    $body = "Name: {$name}\nEmail: {$email}\nTracking reference: {$reference}\nSubject: {$subject}\n\nMessage:\n{$message}";
    $headers = ['Reply-To: ' . $name . ' <' . $email . '>'];
    $sent = wp_mail($to, $mail_subject, $body, $headers);

    wp_safe_redirect(add_query_arg('egl_contact', $sent ? 'sent' : 'error', home_url('/contact-us/')));
    exit;
}
add_action('admin_post_nopriv_egl_send_contact_message', 'egl_handle_contact_message');
add_action('admin_post_egl_send_contact_message', 'egl_handle_contact_message');
/* EGL_PAGE_UPGRADES_END */

/* AUTO-PROVISION QUICK LINKS PAGES ON INIT */
add_action('init', function () {
    if (get_option('egl_quick_links_provisioned_v1')) {
        return;
    }
    $pages = [
        'track-shipment' => [
            'title'   => 'Track Shipment',
            'content' => '[egl_tracking_portal]',
        ],
        'our-services' => [
            'title'   => 'Our Services',
            'content' => '<!-- Managed by EGL Premium Inner Pages -->',
        ],
        'about-us' => [
            'title'   => 'About Us',
            'content' => '<!-- Managed by EGL Premium Inner Pages -->',
        ],
        'contact-us' => [
            'title'   => 'Contact Us',
            'content' => '[egl_contact_form]',
        ],
    ];
    foreach ($pages as $slug => $info) {
        $existing = get_page_by_path($slug);
        if (!$existing) {
            wp_insert_post([
                'post_title'   => $info['title'],
                'post_name'    => $slug,
                'post_content' => $info['content'],
                'post_status'  => 'publish',
                'post_type'    => 'page',
            ]);
        } elseif ($existing->post_status !== 'publish') {
            wp_update_post([
                'ID'          => $existing->ID,
                'post_status' => 'publish',
            ]);
        }
    }
    flush_rewrite_rules();
    update_option('egl_quick_links_provisioned_v1', 1);
});

/* POPULATE RICH WRITE-UPS FOR INNER PAGES */
add_action('init', function () {
    if (get_option('egl_rich_pages_populated_v1')) {
        return;
    }

    $pages = array(
        'track-shipment' => array(
            'title'   => 'Track Shipment',
            'content' => '<p class="egl-lead">Enter your Era Gold Logistics tracking reference (<code>EGL-...</code>) below to view real-time hub scans, transit milestones, and delivery status.</p>[egl_tracking_portal]'
        ),
        'our-services' => array(
            'title'   => 'Our Services',
            'content' => '
<div class="egl-page-writeup">
  <p class="egl-lead">Era Gold Logistics provides end-to-end freight forwarding, customs clearance, and express courier solutions engineered for reliability across domestic and international trade corridors.</p>
  <div class="egl-cards-grid">
    <div class="egl-card">
      <span class="egl-kicker">01 / OCEAN FREIGHT</span>
      <h3>Global Sea Cargo (FCL &amp; LCL)</h3>
      <p>Dependable Full Container Load (20ft, 40ft &amp; High-Cube) and consolidated Less-than-Container Load shipping across major international ports, complete with port-to-door drayage and schedule visibility.</p>
    </div>
    <div class="egl-card">
      <span class="egl-kicker">02 / AIR FREIGHT</span>
      <h3>Priority Air Cargo Uplift</h3>
      <p>Time-critical domestic and international air freight with next-flight-out options, priority tarmac handling, and streamlined airport-to-door customs clearance for urgent commercial inventory.</p>
    </div>
    <div class="egl-card">
      <span class="egl-kicker">03 / ROAD TRANSPORT</span>
      <h3>Interstate &amp; Metro Linehaul</h3>
      <p>Scheduled Full Truckload (FTL) and pallet distribution connecting ports, regional depots, and retail distribution centres with GPS-monitored transit milestones.</p>
    </div>
    <div class="egl-card">
      <span class="egl-kicker">04 / COURIER &amp; PARCELS</span>
      <h3>Express Door-to-Door Parcels</h3>
      <p>Fast same-day metro and next-day regional parcel delivery for e-commerce brands and businesses, featuring live <code>EGL-...</code> milestone tracking and verified proof of delivery.</p>
    </div>
    <div class="egl-card">
      <span class="egl-kicker">05 / CUSTOMS CLEARANCE</span>
      <h3>Cross-Border Trade Compliance</h3>
      <p>Complete import/export documentation, tariff classification, duty management, and quarantine inspection coordination to keep your cargo moving smoothly across borders.</p>
    </div>
    <div class="egl-card">
      <span class="egl-kicker">06 / WAREHOUSING &amp; 3PL</span>
      <h3>Storage &amp; Order Fulfillment</h3>
      <p>Secure short- and long-term storage, container unpacking, palletization, and pick-and-pack fulfillment tailored to growing wholesale and e-commerce supply chains.</p>
    </div>
  </div>
</div>'
        ),
        'about-us' => array(
            'title'   => 'About Us',
            'content' => '
<div class="egl-page-writeup">
  <p class="egl-lead">Era Gold Logistics is a modern courier, parcel, and multimodal freight partner built around a simple promise: careful handling, clear communication, and reliable delivery on every shipment.</p>
  <h2>Who We Are</h2>
  <p>From individual express parcels to coordinated international sea and air cargo, we bridge the gap between traditional freight forwarding and modern digital tracking. Our operations team works around the clock across key transit hubs to ensure every consignment moves safely from origin pickup to final-mile handoff.</p>
  <h2>Why Businesses Choose Era Gold</h2>
  <div class="egl-cards-grid">
    <div class="egl-card">
      <span class="egl-kicker">98.6% ON-TIME SLA</span>
      <h3>Predictable Transit Windows</h3>
      <p>Disciplined route planning and proactive exception management keep your supply chain running on schedule even during peak shipping seasons.</p>
    </div>
    <div class="egl-card">
      <span class="egl-kicker">24/7 VISIBILITY</span>
      <h3>Real-Time Scan Telemetry</h3>
      <p>Every pickup, hub transfer, customs clearance, and delivery scan is recorded live so you and your customers always know where your shipment stands.</p>
    </div>
    <div class="egl-card">
      <span class="egl-kicker">DEDICATED SUPPORT</span>
      <h3>Direct Dispatch Coordinators</h3>
      <p>No automated runarounds—speak directly with experienced logistics specialists who understand your cargo requirements and deadlines.</p>
    </div>
  </div>
</div>'
        ),
        'contact-us' => array(
            'title'   => 'Contact Us',
            'content' => '<p class="egl-lead">Need a commercial freight quote, urgent air uplift, or assistance with an active shipment? Send our dispatch team a message below and we will respond promptly.</p>[egl_contact_form]'
        ),
    );

    foreach ($pages as $slug => $data) {
        $existing = get_page_by_path($slug);
        if ($existing) {
            wp_update_post(array(
                'ID'           => $existing->ID,
                'post_title'   => $data['title'],
                'post_content' => $data['content'],
                'post_status'  => 'publish',
            ));
        } else {
            wp_insert_post(array(
                'post_title'   => $data['title'],
                'post_name'    => $slug,
                'post_content' => $data['content'],
                'post_status'  => 'publish',
                'post_type'    => 'page',
            ));
        }
    }

    flush_rewrite_rules();
    update_option('egl_rich_pages_populated_v1', 1);
});

add_filter('template_include', function ($tpl) {
    $map = [
        'track-shipment' => 'page-track-shipment.php',
        'our-services'   => 'page-our-services.php',
        'about-us'       => 'page-about-us.php',
        'contact-us'     => 'page-contact-us.php',
    ];
    foreach ($map as $slug => $file) {
        if (is_page($slug)) {
            $found = locate_template($file);
            if ($found) return $found;
        }
    }
    return $tpl;
});


/* EGL BOT AND BROWSER RESTRICTIONS */

/* Ask search engines and compliant crawlers not to index the website */
add_action('wp_head', function () {
    echo '<meta name="robots" content="noindex, nofollow, noarchive, nosnippet">' . "\n";
}, 1);

/* Prevent text selection, right-click menu, and dragging in the browser */
add_action('wp_footer', function () {
    ?>
    <script>
    (function () {
        document.addEventListener('contextmenu', function (event) {
            event.preventDefault();
        });

        document.addEventListener('selectstart', function (event) {
            event.preventDefault();
        });

        document.addEventListener('dragstart', function (event) {
            event.preventDefault();
        });
    })();
    </script>
    <?php
}, 99);

/* Tell compliant crawlers not to crawl */
add_filter('robots_txt', function ($output, $public) {
    return "User-agent: *\nDisallow: /\n";
}, 99, 2);

/* ERA_GOLD_SECURITY_HARDENING_V1 */

/**
 * Security headers for Era Gold Logistics.
 */
add_action('send_headers', function () {
    if (!headers_sent()) {
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: camera=(), microphone=(), geolocation=()');

        if (is_ssl()) {
            header('Strict-Transport-Security: max-age=31536000');
        }
    }
});

/**
 * Hide WordPress version information.
 */
add_filter('the_generator', '__return_empty_string');

/**
 * Disable XML-RPC if remote XML-RPC integrations are not required.
 */
add_filter('xmlrpc_enabled', '__return_false');

/**
 * Reject requests targeting common exposed files and scanner paths.
 */
add_action('template_redirect', function () {
    $request_path = parse_url(
        $_SERVER['REQUEST_URI'] ?? '/',
        PHP_URL_PATH
    );

    if (!is_string($request_path)) {
        return;
    }

    $blocked_patterns = [
        '#(?:^|/)\\.env(?:$|/)#i',
        '#(?:^|/)\\.git(?:$|/)#i',
        '#(?:^|/)\\.svn(?:$|/)#i',
        '#(?:^|/)wp-config\\.php$#i',
        '#(?:^|/)phpinfo\\.php$#i',
        '#(?:^|/)composer\\.(?:json|lock)$#i',
        '#(?:^|/)\\.DS_Store$#i',
        '#(?:^|/)vendor(?:$|/)#i',
    ];

    foreach ($blocked_patterns as $pattern) {
        if (preg_match($pattern, $request_path)) {
            status_header(403);
            nocache_headers();
            exit;
        }
    }
}, 0);

/* END ERA_GOLD_SECURITY_HARDENING_V1 */
