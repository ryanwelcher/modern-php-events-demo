<?php
namespace Events;

class Settings_Page {

	public function __construct(
		private Settings $settings,
	) {
		add_action( 'init', array( $this, 'register' ) );
		add_action( 'admin_menu', array( $this, 'add_page' ) );
	}

	public function register() {
		register_setting(
			'events',
			'events_settings',
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize' ),
			)
		);
	}

	public function add_page() {
		add_options_page( __( 'Events', 'events' ), __( 'Events', 'events' ), 'manage_options', 'events', array( $this, 'render' ) );
	}

	public function sanitize( $input ) {
		$current = Settings::from_option();

		// Rebuild the whole thing. Add a fourth property and this breaks.
		$updated = new Settings(
			per_page:    absint( $input['per_page'] ?? 10 ),
			show_past:   ! empty( $input['show_past'] ),
			date_format: $current->date_format,
		);

		return $updated->to_array();
	}

	public function render() {
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Events', 'events' ); ?></h1>
			<form method="post" action="options.php">
				<?php settings_fields( 'events' ); ?>
				<p>
					<label for="events_per_page"><?php esc_html_e( 'Events per page', 'events' ); ?></label>
					<input type="number" min="1" name="events_settings[per_page]" id="events_per_page" value="<?php echo esc_attr( $this->settings->per_page ); ?>">
				</p>
				<p>
					<label>
						<input type="checkbox" name="events_settings[show_past]" value="1" <?php checked( $this->settings->show_past ); ?>>
						<?php esc_html_e( 'Show past events', 'events' ); ?>
					</label>
				</p>
				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}
}
