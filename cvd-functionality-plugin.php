<?php
/**
 * Plugin Name: CVD Functionality Plugin
 * Plugin URI: https://creativevisualdesign.com/
 * Description: WordPress functionality plugin for CVD. Security, performance, admin UX, and content helpers with per-feature toggles.
 * Version: 2.0.0
 * Author: Chad Williams
 * Author URI: https://creativevisualdesign.com/
 * Text Domain: cvd-functionality-plugin
 * License: GPL-2.0-or-later
 * Requires at least: 6.5
 * Requires PHP: 8.0
 *
 * @package cvd-functionality-plugin
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

/* Self-updates from the public GitHub repo (Plugin Update Checker, MIT).
 * Tag a release with a zip asset and sites see it as a normal plugin update. */
require_once __DIR__ . '/plugin-update-checker/plugin-update-checker.php';
YahnisElsts\PluginUpdateChecker\v5\PucFactory::buildUpdateChecker(
	'https://github.com/chadwilliams/cvd-functionality-plugin/',
	__FILE__,
	'cvd-functionality-plugin'
)->getVcsApi()->enableReleaseAssets();

define('CVD_FP_VERSION', '2.0.0');
define('CVD_FP_OPTIONS', 'cvd_settings');
define('CVD_FP_PATH', plugin_basename(__FILE__));

/* Disable the theme/plugin file editor. Prevents an admin account compromise
 * from becoming instant code execution. Turn off only if you truly need the
 * editor; SFTP or Central is safer. */
if (!defined('DISALLOW_FILE_EDIT')) {
	define('DISALLOW_FILE_EDIT', true);
}

/**
 * Feature definitions: id => [label, description, default].
 * Descriptions are shown on the settings page so whoever reads it knows
 * what each toggle does and why they might turn it on or off.
 */
function cvd_fp_features(): array {
	return [
		'wphead_cleanup' => [
			__('WP Head Cleanup', 'cvd-functionality-plugin'),
			__('Removes generator version, RSD, wlwmanifest, and shortlink tags from the page head. Less fingerprinting, cleaner source. Feed links are kept for discovery. Turn off if a service needs RSD/XML-RPC discovery.', 'cvd-functionality-plugin'),
			'on',
		],
		'enable_login_style' => [
			__('CVD Login Branding', 'cvd-functionality-plugin'),
			__('Uses the theme logo-login.png (or Customizer logo) on wp-login, links it home, generic login errors, remember-me pre-checked. Turn off for stock WordPress login.', 'cvd-functionality-plugin'),
			'on',
		],
		'revisions_limit' => [
			__('Post Revisions Limit', 'cvd-functionality-plugin'),
			__('Caps stored post revisions per post (0 = unlimited default). Keeps wp_posts lean on busy sites. Raise it if editors rely on deep history.', 'cvd-functionality-plugin'),
			'5',
		],
		'redirect_author' => [
			__('Block Author Enumeration', 'cvd-functionality-plugin'),
			__('Redirects ?author=N probes to the homepage so usernames are not leaked for password attacks. Legit author archives still work. Turn off only if a plugin depends on author query URLs.', 'cvd-functionality-plugin'),
			'on',
		],
		'admin_footer_text' => [
			__('Admin Footer Credit', 'cvd-functionality-plugin'),
			__('Shows "Theme Development by Creative Visual Design" in wp-admin footer. Turn off if the client wants no vendor credit.', 'cvd-functionality-plugin'),
			'on',
		],
		'dashboard_widget' => [
			__('Dashboard Widget', 'cvd-functionality-plugin'),
			__('Adds a CVD contact/support widget to the dashboard so clients know who to call. Turn off to keep the dashboard stock.', 'cvd-functionality-plugin'),
			'on',
		],
		'disable_xmlrpc_pingbacks' => [
			__('Disable XML-RPC Pingbacks', 'cvd-functionality-plugin'),
			__('Blocks pingback/trackback spam and XML-RPC amplification abuse while keeping authenticated XML-RPC (Jetpack, mobile apps) working. Turn off only if the site relies on pingbacks.', 'cvd-functionality-plugin'),
			'on',
		],
		'block_rest_user_enum' => [
			__('Block REST User Enumeration', 'cvd-functionality-plugin'),
			__('Hides /wp-json/wp/v2/users from logged-out visitors so usernames are not harvested. Logged-in users unaffected. Turn off if a public app needs the users endpoint.', 'cvd-functionality-plugin'),
			'on',
		],
		'disable_oembed_discovery' => [
			__('Disable oEmbed Discovery Tags', 'cvd-functionality-plugin'),
			__('Removes oEmbed discovery links from the head. Embedding this site elsewhere still works via direct URL in most cases. Turn off if others embed your posts and discovery breaks.', 'cvd-functionality-plugin'),
			'off',
		],
		'heartbeat_control' => [
			__('Heartbeat Control', 'cvd-functionality-plugin'),
			__('Slows the admin heartbeat API to 60s and disables it on the front end, cutting admin-ajax load on shared hosting. Turn off if real-time editor locking feels stale.', 'cvd-functionality-plugin'),
			'off',
		],
		'hide_admin_bar' => [
			__('Hide Admin Bar for Non-Admins', 'cvd-functionality-plugin'),
			__('Hides the front-end admin bar for everyone except administrators. Cleaner client/editor experience. Turn off if editors use the bar to edit posts.', 'cvd-functionality-plugin'),
			'off',
		],
		'external_links_new_window' => [
			__('External Links Open in New Window', 'cvd-functionality-plugin'),
			__('Adds target="_blank" rel="noopener" to external links in post content automatically, so visitors do not lose the site. Turn off if you prefer same-window navigation or set targets manually.', 'cvd-functionality-plugin'),
			'on',
		],
		'maintenance_mode' => [
			__('Maintenance Mode', 'cvd-functionality-plugin'),
			__('Shows a simple "coming soon" page to logged-out visitors while logged-in admins see the real site. Use during launches/redesigns. Remember to turn it off at launch.', 'cvd-functionality-plugin'),
			'off',
		],
		'enable_svg_upload' => [
			__('Enable SVG Uploads', 'cvd-functionality-plugin'),
			__('Allows SVG logo/icon uploads for administrators only, with script/event attributes stripped on upload. Turn off if clients upload their own media and you do not want SVG risk.', 'cvd-functionality-plugin'),
			'on',
		],
		'duplicate_post' => [
			__('Duplicate Post/Page', 'cvd-functionality-plugin'),
			__('Adds a Duplicate link in post/page lists, copying content and meta as a draft. Handy for restaurant/event pages. Turn off to keep list actions stock.', 'cvd-functionality-plugin'),
			'on',
		],
		'clean_upload_filenames' => [
			__('Clean Upload Filenames', 'cvd-functionality-plugin'),
			__('Lowercases uploaded filenames and replaces spaces/underscores with hyphens, avoiding broken URLs. Turn off if exact filenames must be preserved.', 'cvd-functionality-plugin'),
			'on',
		],
		'big_image_threshold' => [
			__('Big Image Threshold (px)', 'cvd-functionality-plugin'),
			__('WordPress scales uploads wider than this (default 2560). Set 0 to disable scaling for photography sites, or lower it to save disk. Original is kept either way.', 'cvd-functionality-plugin'),
			'2560',
		],
	];
}

function cvd_fp_text_fields(): array {
	return [
		'wp_head' => [
			__('WP Head Scripts', 'cvd-functionality-plugin'),
			__('Raw HTML printed before </head> (verification tags, analytics). Admins with unfiltered_html only. Prefer a tag manager for anything complex.', 'cvd-functionality-plugin'),
		],
		'wp_footer' => [
			__('WP Footer Scripts', 'cvd-functionality-plugin'),
			__('Raw HTML printed before </body> (chat widgets, pixels). Admins with unfiltered_html only.', 'cvd-functionality-plugin'),
		],
		'post_info' => [
			__('Genesis Entry Post Info', 'cvd-functionality-plugin'),
			__('Genesis only. Replaces entry meta above content. Shortcodes: [post_date] by [post_author_posts_link] [post_comments] [post_edit]. Leave blank for Genesis default.', 'cvd-functionality-plugin'),
		],
		'post_meta' => [
			__('Genesis Entry Post Meta', 'cvd-functionality-plugin'),
			__('Genesis only. Replaces entry meta below content. Shortcodes: [post_categories] [post_tags]. Leave blank for Genesis default.', 'cvd-functionality-plugin'),
		],
	];
}

function cvd_fp_options(): array {
	$saved = get_option(CVD_FP_OPTIONS, []);
	if (!is_array($saved)) {
		$saved = [];
	}
	$defaults = [];
	foreach (cvd_fp_features() as $id => $f) {
		$defaults[$id] = $f[2];
	}
	foreach (cvd_fp_text_fields() as $id => $f) {
		$defaults[$id] = '';
	}
	return array_merge($defaults, $saved);
}

function cvd_fp_on(array $o, string $id): bool {
	return ($o[$id] ?? '') === 'on';
}

/* ---------------- Settings page ---------------- */

add_action('admin_init', function (): void {
	register_setting(CVD_FP_OPTIONS, CVD_FP_OPTIONS, [
		'type' => 'array',
		'sanitize_callback' => 'cvd_fp_sanitize',
	]);
});

function cvd_fp_sanitize($data): array {
	$out = [];
	if (!is_array($data)) {
		return $out;
	}
	foreach (cvd_fp_features() as $id => $f) {
		if (in_array($id, ['revisions_limit', 'big_image_threshold'], true)) {
			$out[$id] = (string) max(0, (int) ($data[$id] ?? $f[2]));
		} else {
			$out[$id] = (($data[$id] ?? '') === 'on') ? 'on' : 'off';
		}
	}
	foreach (cvd_fp_text_fields() as $id => $f) {
		$value = (string) ($data[$id] ?? '');
		/* Raw scripts require unfiltered_html; Genesis meta is plain shortcode text. */
		if (in_array($id, ['wp_head', 'wp_footer'], true) && !current_user_can('unfiltered_html')) {
			$value = (string) (cvd_fp_options()[$id] ?? '');
		} elseif (in_array($id, ['post_info', 'post_meta'], true)) {
			$value = sanitize_text_field($value);
		}
		$out[$id] = $value;
	}
	return $out;
}

add_action('admin_menu', function (): void {
	add_options_page(
		__('CVD Functionality', 'cvd-functionality-plugin'),
		__('CVD Functionality', 'cvd-functionality-plugin'),
		'manage_options',
		CVD_FP_OPTIONS,
		'cvd_fp_settings_page'
	);
});

add_filter('plugin_action_links_' . CVD_FP_PATH, function (array $links): array {
	array_unshift($links, '<a href="' . esc_url(admin_url('options-general.php?page=' . CVD_FP_OPTIONS)) . '">' . esc_html__('Settings', 'cvd-functionality-plugin') . '</a>');
	return $links;
});

function cvd_fp_settings_page(): void {
	if (!current_user_can('manage_options')) {
		return;
	}
	$o = cvd_fp_options();
	?>
	<div class="wrap">
		<h1><?php esc_html_e('CVD Functionality', 'cvd-functionality-plugin'); ?></h1>
		<p><?php esc_html_e('Creative Visual Design functionality plugin settings. Each toggle explains what it does and why you might turn it on or off.', 'cvd-functionality-plugin'); ?></p>
		<form action="options.php" method="post">
			<?php settings_fields(CVD_FP_OPTIONS); ?>
			<table class="form-table" role="presentation">
			<?php foreach (cvd_fp_features() as $id => $f) : ?>
				<tr>
					<th scope="row"><?php echo esc_html($f[0]); ?></th>
					<td>
					<?php if (in_array($id, ['revisions_limit', 'big_image_threshold'], true)) : ?>
						<input type="number" min="0" name="<?php echo esc_attr(CVD_FP_OPTIONS . '[' . $id . ']'); ?>" value="<?php echo esc_attr($o[$id]); ?>" class="small-text">
					<?php else : ?>
						<label>
							<input type="checkbox" name="<?php echo esc_attr(CVD_FP_OPTIONS . '[' . $id . ']'); ?>" value="on" <?php checked($o[$id], 'on'); ?>>
							<?php esc_html_e('Enable', 'cvd-functionality-plugin'); ?>
						</label>
					<?php endif; ?>
						<p class="description"><?php echo esc_html($f[1]); ?></p>
					</td>
				</tr>
			<?php endforeach; ?>
			<?php foreach (cvd_fp_text_fields() as $id => $f) : ?>
				<tr>
					<th scope="row"><label for="cvd-<?php echo esc_attr($id); ?>"><?php echo esc_html($f[0]); ?></label></th>
					<td>
						<textarea id="cvd-<?php echo esc_attr($id); ?>" rows="4" cols="80" class="large-text code" name="<?php echo esc_attr(CVD_FP_OPTIONS . '[' . $id . ']'); ?>"><?php echo esc_textarea($o[$id]); ?></textarea>
						<p class="description"><?php echo esc_html($f[1]); ?></p>
					</td>
				</tr>
			<?php endforeach; ?>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/* ---------------- Features ---------------- */

add_action('plugins_loaded', function (): void {
	$o = cvd_fp_options();

	if (cvd_fp_on($o, 'wphead_cleanup')) {
		add_action('init', function (): void {
			remove_action('wp_head', 'wp_generator');
			remove_action('wp_head', 'wlwmanifest_link');
			remove_action('wp_head', 'rsd_link');
			remove_action('wp_head', 'wp_shortlink_wp_head', 10);
		});
	}

	if (!empty($o['wp_head'])) {
		add_action('wp_head', function () use ($o): void {
			echo $o['wp_head'] . "\n"; // phpcs:ignore -- admin-supplied, unfiltered_html gated on save.
		}, 99);
	}
	if (!empty($o['wp_footer'])) {
		add_action('wp_footer', function () use ($o): void {
			echo $o['wp_footer'] . "\n"; // phpcs:ignore -- admin-supplied, unfiltered_html gated on save.
		}, 99);
	}

	if (cvd_fp_on($o, 'enable_login_style')) {
		add_action('login_enqueue_scripts', function (): void {
			$logo = '';
			foreach (['/images/logo-login.png', '/assets/images/logo-login.png'] as $rel) {
				if (file_exists(get_stylesheet_directory() . $rel)) {
					$logo = get_stylesheet_directory_uri() . $rel;
					break;
				}
			}
			if (!$logo && has_custom_logo()) {
				$logo = wp_get_attachment_image_url(get_theme_mod('custom_logo'), 'full') ?: '';
			}
			if ($logo) {
				printf(
					'<style>.login h1 a{background-image:url(%s);background-size:contain;width:280px;height:90px}</style>',
					esc_url($logo)
				);
			}
		});
		add_filter('login_headertext', fn(): string => __('Designed by Creative Visual Design', 'cvd-functionality-plugin'));
		add_filter('login_headerurl', fn(): string => home_url('/'));
		add_filter('login_errors', fn(): string => __('The login information you have entered is incorrect. Please try again.', 'cvd-functionality-plugin'));
		add_action('login_footer', function (): void {
			echo '<script>var r=document.getElementById("rememberme");if(r){r.checked=true;}</script>';
		});
	}

	$revisions = (int) $o['revisions_limit'];
	if ($revisions > 0) {
		add_filter('wp_revisions_to_keep', fn(): int => $revisions);
	}

	if (cvd_fp_on($o, 'redirect_author')) {
		add_action('template_redirect', function (): void {
			if (is_author() && isset($_GET['author'])) { // phpcs:ignore WordPress.Security.NonceVerification
				wp_safe_redirect(home_url('/'), 301);
				exit;
			}
		});
	}

	if (cvd_fp_on($o, 'admin_footer_text')) {
		add_filter('admin_footer_text', fn(): string =>
			__('Theme Development by', 'cvd-functionality-plugin') .
			' <a href="https://creativevisualdesign.com" target="_blank" rel="noopener">Creative Visual Design</a>.'
		);
	}

	if (cvd_fp_on($o, 'dashboard_widget')) {
		add_action('wp_dashboard_setup', function (): void {
			wp_add_dashboard_widget('cvd_dashboard_widget', __('Creative Visual Design', 'cvd-functionality-plugin'), function (): void {
				echo '<ul>';
				echo '<li><strong>' . esc_html__('Developed By:', 'cvd-functionality-plugin') . '</strong> Creative Visual Design</li>';
				echo '<li><strong>' . esc_html__('Website:', 'cvd-functionality-plugin') . '</strong> <a href="https://creativevisualdesign.com" target="_blank" rel="noopener">www.creativevisualdesign.com</a></li>';
				echo '<li><strong>' . esc_html__('Contact:', 'cvd-functionality-plugin') . '</strong> <a href="mailto:chad@creativevisualdesign.com">chad@creativevisualdesign.com</a></li>';
				echo '</ul>';
			});
		});
	}

	if (cvd_fp_on($o, 'disable_xmlrpc_pingbacks')) {
		add_filter('xmlrpc_methods', function (array $methods): array {
			unset($methods['pingback.ping'], $methods['pingback.extensions.getPingbacks']);
			return $methods;
		});
		add_filter('wp_headers', function (array $headers): array {
			unset($headers['X-Pingback']);
			return $headers;
		});
		add_filter('pings_open', '__return_false');
	}

	if (cvd_fp_on($o, 'block_rest_user_enum')) {
		add_filter('rest_endpoints', function (array $endpoints): array {
			if (!is_user_logged_in()) {
				unset($endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)']);
			}
			return $endpoints;
		});
	}

	if (cvd_fp_on($o, 'disable_oembed_discovery')) {
		remove_action('wp_head', 'wp_oembed_add_discovery_links');
		remove_action('wp_head', 'wp_oembed_add_host_js');
	}

	if (cvd_fp_on($o, 'heartbeat_control')) {
		add_filter('heartbeat_settings', function (array $s): array {
			$s['interval'] = 60;
			return $s;
		});
		add_action('init', function (): void {
			if (!is_admin()) {
				wp_deregister_script('heartbeat');
			}
		}, 1);
	}

	if (cvd_fp_on($o, 'hide_admin_bar')) {
		add_filter('show_admin_bar', fn(bool $show): bool => current_user_can('manage_options') ? $show : false);
	}

	if (cvd_fp_on($o, 'external_links_new_window')) {
		add_filter('the_content', function (string $content): string {
			$home = wp_parse_url(home_url(), PHP_URL_HOST);
			return preg_replace_callback(
				'/<a\s([^>]*href=["\'](https?:\/\/[^"\']+)["\'][^>]*)>/i',
				function (array $m) use ($home): string {
					$host = wp_parse_url($m[2], PHP_URL_HOST);
					if (!$host || $host === $home || stripos($m[1], 'target=') !== false) {
						return $m[0];
					}
					return '<a ' . $m[1] . ' target="_blank" rel="noopener">';
				},
				$content
			) ?? $content;
		});
	}

	if (cvd_fp_on($o, 'maintenance_mode')) {
		add_action('template_redirect', function (): void {
			if (is_user_logged_in() || is_admin()) {
				return;
			}
			status_header(503);
			header('Retry-After: 3600');
			wp_die(
				'<h1>' . esc_html(get_bloginfo('name')) . '</h1><p>' . esc_html__('Coming soon. Please check back shortly.', 'cvd-functionality-plugin') . '</p>',
				esc_html__('Coming Soon', 'cvd-functionality-plugin'),
				['response' => 503]
			);
		});
	}

	if (cvd_fp_on($o, 'enable_svg_upload')) {
		add_filter('upload_mimes', function (array $mimes): array {
			if (current_user_can('manage_options')) {
				$mimes['svg'] = 'image/svg+xml';
			}
			return $mimes;
		});
		add_filter('wp_handle_upload_prefilter', function (array $file): array {
			if (($file['type'] ?? '') === 'image/svg+xml' && !empty($file['tmp_name'])) {
				$svg = (string) file_get_contents($file['tmp_name']);
				/* Strip scripts, event handlers, and javascript: URLs. */
				$svg = preg_replace('#<script.*?</script>#is', '', $svg) ?? $svg;
				$svg = preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\')/i', '', $svg) ?? $svg;
				$svg = preg_replace('/(href|xlink:href)\s*=\s*("|\')\s*javascript:[^"\']*\2/i', '', $svg) ?? $svg;
				file_put_contents($file['tmp_name'], $svg);
			}
			return $file;
		});
		add_filter('wp_check_filetype_and_ext', function ($data, $file, $filename) {
			if (str_ends_with(strtolower((string) $filename), '.svg')) {
				$data['ext'] = 'svg';
				$data['type'] = 'image/svg+xml';
			}
			return $data;
		}, 10, 3);
	}

	if (cvd_fp_on($o, 'duplicate_post')) {
		$add_link = function (array $actions, WP_Post $post): array {
			if (current_user_can('edit_post', $post->ID)) {
				$url = wp_nonce_url(
					admin_url('admin.php?action=cvd_duplicate_post&post=' . $post->ID),
					'cvd_duplicate_' . $post->ID
				);
				$actions['cvd_duplicate'] = '<a href="' . esc_url($url) . '">' . esc_html__('Duplicate', 'cvd-functionality-plugin') . '</a>';
			}
			return $actions;
		};
		add_filter('post_row_actions', $add_link, 10, 2);
		add_filter('page_row_actions', $add_link, 10, 2);
		add_action('admin_action_cvd_duplicate_post', function (): void {
			$id = (int) ($_GET['post'] ?? 0);
			check_admin_referer('cvd_duplicate_' . $id);
			$post = get_post($id);
			if (!$post || !current_user_can('edit_post', $id)) {
				wp_die(esc_html__('Not allowed.', 'cvd-functionality-plugin'));
			}
			$new_id = wp_insert_post([
				'post_title' => $post->post_title . ' ' . __('(Copy)', 'cvd-functionality-plugin'),
				'post_content' => $post->post_content,
				'post_excerpt' => $post->post_excerpt,
				'post_status' => 'draft',
				'post_type' => $post->post_type,
				'post_author' => get_current_user_id(),
			]);
			if ($new_id && !is_wp_error($new_id)) {
				foreach (get_post_meta($id) as $key => $values) {
					if (str_starts_with($key, '_edit_')) {
						continue;
					}
					foreach ($values as $value) {
						add_post_meta($new_id, $key, maybe_unserialize($value));
					}
				}
				wp_safe_redirect(admin_url('post.php?action=edit&post=' . $new_id));
				exit;
			}
			wp_safe_redirect(admin_url('edit.php?post_type=' . $post->post_type));
			exit;
		});
	}

	if (cvd_fp_on($o, 'clean_upload_filenames')) {
		add_filter('sanitize_file_name', function (string $name): string {
			$info = pathinfo($name);
			$base = strtolower(str_replace(['_', ' '], '-', $info['filename'] ?? $name));
			$base = preg_replace('/-+/', '-', $base) ?? $base;
			return isset($info['extension']) ? $base . '.' . strtolower($info['extension']) : $base;
		});
	}

	$threshold = (int) $o['big_image_threshold'];
	add_filter('big_image_size_threshold', fn(): int|false => $threshold > 0 ? $threshold : false);

	/* Genesis entry meta (only when Genesis is the parent theme). */
	if (get_template() === 'genesis') {
		if (!empty($o['post_info'])) {
			add_filter('genesis_post_info', fn(): string => $o['post_info'], 19);
		}
		if (!empty($o['post_meta'])) {
			add_filter('genesis_post_meta', fn(): string => $o['post_meta'], 19);
		}
	}
});
