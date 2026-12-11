<?php
namespace Events;

class Settings_Page {

	private $settings;

	public function __construct( $settings ) {
		$this->settings = $settings;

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
		$settings = Settings::from_option();

		$settings->per_page  = absint( $input['per_page'] ?? 10 );
		$settings->show_past = ! empty( $input['show_past'] );

		return $settings->to_array();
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
