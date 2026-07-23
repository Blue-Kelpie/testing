<?php
/**
 * Gravity Forms.
 *
 * @package BlueKelpiePlugin
 */

namespace BlueKelpiePlugin\GravityForms;

/**
 *  Gravity Forms.
 */
class GravityForms extends BaseGravityFormsModule {

	/**
	 * Register any hooks or filters.
	 *
	 * @return void
	 */
	public function register() {
		add_filter( 'gform_phone_formats', [ $this, 'build_phone_formats' ] );
		add_filter( 'gform_submit_button', [ $this, 'append_button_classes' ], 10, 2 );
	}

	/**
	 * Provides specific formatting for Australian mobile numbers
	 *
	 * @link https://gist.github.com/DeveloperWil/03b58fb68684b2b2a283f3c0ea6afde2
	 *
	 * @param array $phone_formats Phone formats.
	 * @return array
	 */
	public function build_phone_formats( $phone_formats ) {
		$phone_formats['aumobile'] = array(
			'label'       => 'Australia Mobile',
			'mask'        => '9999 999 999',
			'regex'       => '/^\({0,1}((0|\+61)(2|4|3|7|8)){0,1}\){0,1}(\ |-){0,1}[0-9]{2}(\ |-){0,1}[0-9]{2}(\ |-){0,1}[0-9]{1}(\ |-){0,1}[0-9]{3}$/',
			'instruction' => 'Australian mobile phone numbers.',
		);

		return $phone_formats;
	}

	/**
	 * Add markup to support button styles.
	 *
	 * @param string $button Button markup.
	 * @param array  $form Form markup.
	 * @return string
	 */
	public function append_button_classes(
		$button,
		$form
	) {
		$tag_processor = new \WP_HTML_Tag_Processor( $button );
		$tag_processor->next_tag( [ 'tag_name' => 'button' ] );
		$tag_processor->add_class( 'wp-element-button' );
		return $tag_processor->get_updated_html();
	}
}
