<?php
/**
 * Allowed-HTML lists for the markup the widgets print.
 *
 * @package WCDP_Elementor
 */

namespace WCDP_Elementor\Render;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Allowlists passed to `wp_kses()` at every echo of assembled markup.
 *
 * Widgets print markup built by WooCommerce (`wc_price()`, attachment images)
 * and by WCDP (the donation form, the leaderboard). Each echo goes through
 * `wp_kses()` with one of these lists, so nothing reaches the page unescaped.
 * The lists are `wp_kses_allowed_html( 'post' )` plus exactly what those
 * producers emit; the form list was taken from the real WCDP 1.5.2 form in
 * layouts 1–8 (`tests/stand/run/kses.php` compares the markup before and after).
 * WCDP's own markup is printed with `print_form()`, never with a bare
 * `wp_kses( $html, Kses::form() )`: see there why.
 */
final class Kses {

	/**
	 * Attributes allowed on every tag of the lists below.
	 *
	 * `data-*` carries the live-refresh descriptors and WCDP's form state;
	 * wp_kses() honours that one wildcard only, so ARIA is listed by name.
	 */
	private const GLOBAL_ATTRIBUTES = array(
		'class'            => true,
		'id'               => true,
		'style'            => true,
		'title'            => true,
		'role'             => true,
		'dir'              => true,
		'lang'             => true,
		'hidden'           => true,
		'tabindex'         => true,
		'translate'        => true,
		'aria-atomic'      => true,
		'aria-busy'        => true,
		'aria-checked'     => true,
		'aria-controls'    => true,
		'aria-current'     => true,
		'aria-describedby' => true,
		'aria-disabled'    => true,
		'aria-expanded'    => true,
		'aria-haspopup'    => true,
		'aria-hidden'      => true,
		'aria-invalid'     => true,
		'aria-label'       => true,
		'aria-labelledby'  => true,
		'aria-live'        => true,
		'aria-modal'       => true,
		'aria-pressed'     => true,
		'aria-relevant'    => true,
		'aria-required'    => true,
		'aria-selected'    => true,
		'aria-valuemax'    => true,
		'aria-valuemin'    => true,
		'aria-valuenow'    => true,
		'data-*'           => true,
	);

	/**
	 * Cached lists, built once per request.
	 *
	 * @var array<string, array<string, array<string, bool>>>
	 */
	private static $cache = array();

	/**
	 * Markup of values, prices, titles and images.
	 *
	 * @return array<string, array<string, bool>>
	 */
	public static function markup(): array {
		if ( ! isset( self::$cache['markup'] ) ) {
			self::$cache['markup'] = self::build(
				array(
					// wc_price() wraps the amount in <bdi> and marks the
					// currency symbol translate="no".
					'bdi'  => array(),
					'img'  => array(
						'src'           => true,
						'srcset'        => true,
						'sizes'         => true,
						'alt'           => true,
						'width'         => true,
						'height'        => true,
						'loading'       => true,
						'decoding'      => true,
						'fetchpriority' => true,
					),
					'svg'  => array(
						'xmlns'     => true,
						'viewbox'   => true,
						'width'     => true,
						'height'    => true,
						'fill'      => true,
						'focusable' => true,
					),
					'path' => array(
						'd'    => true,
						'fill' => true,
					),
				)
			);
		}

		return self::$cache['markup'];
	}

	/**
	 * Markup of the WCDP donation form and leaderboard.
	 *
	 * The form embeds WooCommerce checkout fields and one `<style id="wcdp-css">`
	 * block of colour variables that WCDP builds from sanitize_hex_color().
	 *
	 * @return array<string, array<string, bool>>
	 */
	public static function form(): array {
		if ( ! isset( self::$cache['form'] ) ) {
			$field = array(
				'type'         => true,
				'name'         => true,
				'value'        => true,
				'checked'      => true,
				'selected'     => true,
				'disabled'     => true,
				'readonly'     => true,
				'required'     => true,
				'placeholder'  => true,
				'autocomplete' => true,
				'min'          => true,
				'max'          => true,
				'step'         => true,
				'pattern'      => true,
				'inputmode'    => true,
				'maxlength'    => true,
				'size'         => true,
				'multiple'     => true,
				'for'          => true,
				'form'         => true,
				'label'        => true,
				'rows'         => true,
				'cols'         => true,
			);

			$markup = self::markup();

			self::$cache['form'] = self::build(
				array_merge(
					$markup,
					array(
						// The arrow divider of WCDP layout 2 and of its checkout
						// template: an inline SVG with a clip path and two
						// gradients. Only the form list carries these — values
						// and prices never print such markup. Its `style` values
						// (fill, fill-rule, clip-rule, stop-color, stop-opacity…)
						// survive only because safecss_filter_attr() allows SVG
						// presentation properties since WordPress 7.1, which the
						// plugin requires; on older cores kses would strip them.
						'svg'                         => array_merge(
							$markup['svg'],
							array(
								'version'   => true,
								'xml:space' => true,
							)
						),
						'rect'                        => array(
							'x'      => true,
							'y'      => true,
							'width'  => true,
							'height' => true,
						),
						'clippath'                    => array(),
						'g'                           => array(
							'clip-path' => true,
						),
						'defs'                        => array(),
						'lineargradient'              => array(
							'x1'                => true,
							'y1'                => true,
							'x2'                => true,
							'y2'                => true,
							'gradientunits'     => true,
							'gradienttransform' => true,
						),
						'stop'                        => array(
							'offset' => true,
						),
						'form'                        => array(
							'action'         => true,
							'method'         => true,
							'enctype'        => true,
							'name'           => true,
							'target'         => true,
							'novalidate'     => true,
							'autocomplete'   => true,
							'accept-charset' => true,
						),
						'input'                       => $field,
						'select'                      => $field,
						'option'                      => $field,
						'optgroup'                    => $field,
						'textarea'                    => $field,
						'button'                      => $field,
						'label'                       => $field,
						'fieldset'                    => $field,
						'legend'                      => array(),
						'noscript'                    => array(),
						'style'                       => array(),
						// WooCommerce order attribution: a custom element its
						// own script fills with hidden inputs.
						'wc-order-attribution-inputs' => array(),
					)
				)
			);
		}

		return self::$cache['form'];
	}

	/**
	 * Print markup built by WCDP (the donation form, the leaderboard).
	 *
	 * Three things a plain `echo wp_kses( $html, Kses::form() )` gets wrong:
	 *
	 * - Since WordPress 7.2 wp_kses() stops at the first `<noscript>` and drops
	 *   everything after it, whatever the list allows. WCDP's form opens with
	 *   one, so the whole form would vanish. The `<noscript>` tags are therefore
	 *   printed here as literals and only what is between them goes through
	 *   wp_kses().
	 * - Elementor returns the page from `the_content` at priority 9 and WordPress
	 *   runs do_shortcode() over that HTML at 11, so a `[shortcode]` typed by a
	 *   visitor — a donor's name in the leaderboard, a login WooCommerce repeats
	 *   in its error notice — would be executed.
	 * - Before WordPress 7.2 wp_kses() removes the `<script>` tags but leaves the
	 *   code between them, which then shows on the page as text. Scripts never
	 *   pass the list anyway, so they are removed whole beforehand.
	 *
	 * @param string $html Markup from WCDP, unescaped.
	 */
	public static function print_form( string $html ): void {
		$allowed = self::form();
		$clean   = preg_replace( '#<script\b[^>]*>.*?</script\b[^>]*>#is', '', $html );
		$html    = self::neutralize_shortcodes( null === $clean ? $html : $clean );
		$parts   = preg_split( '#<noscript\b[^>]*>(.*?)</noscript\b[^>]*>#is', $html, -1, PREG_SPLIT_DELIM_CAPTURE );

		if ( ! is_array( $parts ) ) {
			$parts = array( $html );
		}

		// Odd entries are the contents of the <noscript> elements.
		foreach ( $parts as $index => $part ) {
			if ( 1 === $index % 2 ) {
				echo '<noscript>' . wp_kses( $part, $allowed ) . '</noscript>';
			} else {
				echo wp_kses( $part, $allowed );
			}
		}
	}

	/**
	 * Turn square brackets into character references.
	 *
	 * Browsers show and submit them as brackets, in text and in attributes, while
	 * do_shortcode() no longer sees a shortcode. Every bracket is replaced, not
	 * only those of registered shortcodes: wp_kses() runs afterwards and could
	 * otherwise join a tag name that some markup had split. The references are
	 * hexadecimal on purpose: Elementor renders dynamic widgets inside a shortcode
	 * of its own, and do_shortcode() ends by turning `&#91;` and `&#93;` back into
	 * brackets (unescape_invalid_shortcodes()). `<style>` is left
	 * alone — character references are not decoded there, and WCDP builds that
	 * block from its own settings. Shortcodes in a campaign's description are not
	 * affected: WCDP has already run `the_content` on it.
	 *
	 * @param string $html Markup.
	 * @return string
	 */
	private static function neutralize_shortcodes( string $html ): string {
		if ( false === strpos( $html, '[' ) ) {
			return $html;
		}

		$references = array(
			'[' => '&#x5B;',
			']' => '&#x5D;',
		);
		$parts      = preg_split( '#(<style\b[^>]*>.*?</style\s*>)#is', $html, -1, PREG_SPLIT_DELIM_CAPTURE );

		if ( ! is_array( $parts ) ) {
			return strtr( $html, $references );
		}

		// Odd entries are the <style> elements.
		foreach ( $parts as $index => $part ) {
			if ( 0 === $index % 2 ) {
				$parts[ $index ] = strtr( $part, $references );
			}
		}

		return implode( '', $parts );
	}

	/**
	 * Merge extra tags into the post list and add the global attributes.
	 *
	 * @param array<string, array<string, bool>> $extra Tag => attributes.
	 * @return array<string, array<string, bool>>
	 */
	private static function build( array $extra ): array {
		$allowed = wp_kses_allowed_html( 'post' );

		foreach ( $extra as $tag => $attributes ) {
			$allowed[ $tag ] = array_merge( $allowed[ $tag ] ?? array(), $attributes );
		}

		foreach ( $allowed as $tag => $attributes ) {
			$allowed[ $tag ] = array_merge( self::GLOBAL_ATTRIBUTES, is_array( $attributes ) ? $attributes : array() );
		}

		return $allowed;
	}
}
