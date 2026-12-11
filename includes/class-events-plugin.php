<?php
namespace Events;

class Events_Plugin {

	public private(set) Settings $settings;

	public function __construct(
		private Event_Repository $repository = new WP_Event_Repository(),
		private Event_Renderer $renderer = new Template_Renderer(),
		private ?Logger $logger = null,
		private bool $cache_enabled = true,
		private bool $debug = false,
	) {
		add_action( 'init', $this->register_post_type( ... ) );
		add_action( 'rest_api_init', $this->register_routes( ... ) );
		add_action( 'admin_notices', self::maybe_show_notice( ... ) );
		add_action( 'widgets_init', $this->register_widget( ... ) );
		add_filter( 'events_slug', sanitize_title( ... ) );

		// Caveat: this is a closure now, so other plugins and themes can't
		// remove_filter() it. Keep the array form for hooks people need to unhook.
		add_filter( 'the_content', $this->append_event_details( ... ) );

		// Demo only: lets the legacy widget render on a page in a block theme.
		add_shortcode( 'events_widget', $this->render_widget_shortcode( ... ) );

		$this->settings = Settings::from_option();

		new Event_Meta_Box();
		new Settings_Page( $this->settings );
		new Events_Shortcode( $this->repository, $this->renderer, $this->settings );
	}

	public function register_post_type() {
		register_post_type(
			Event::SLUG,
			array(
				'label'        => __( 'Events', 'events' ),
				'public'       => true,
				'show_in_rest' => true,
				'has_archive'  => true,
				'menu_icon'    => 'dashicons-calendar-alt',
				'supports'     => Event::SUPPORTS,
				'rewrite'      => array( 'slug' => apply_filters( 'events_slug', 'events' ) ),
			)
		);
	}

	public function register_routes() {
		$controller = new Events_Controller( $this->repository );
		$controller->register_routes();
	}

	public function register_widget() {
		register_widget( Events_Widget::class );
	}

	public function render_widget_shortcode() {
		ob_start();
		the_widget( Events_Widget::class );
		return ob_get_clean();
	}

	public function append_event_details( $content ) {
		if ( ! is_singular( Event::SLUG ) || ! in_the_loop() ) {
			return $content;
		}

		$post_id = get_the_ID();
		$event   = $this->repository->find( $post_id );

		if ( ! $event ) {
			return $content;
		}

		// get_user_by() returns false, not null, so ?: null keeps ?-> happy.
		$author_name = ( get_user_by( 'id', get_post( $post_id )?->post_author ) ?: null )?->display_name ?? '';

		if ( $this->debug && $this->logger ) {
			$this->logger->log( 'Rendered event ' . $post_id );
		}

		return $content . $this->renderer->render_details( $event, $author_name, $this->settings );
	}

	public static function maybe_show_notice() {
		$screen_id = get_current_screen()?->id ?? '';

		if ( ! str_contains( $screen_id, Event::SLUG ) || get_option( 'events_settings' ) ) {
			return;
		}

		printf(
			'<div class="notice notice-info"><p>%s <a href="%s">%s</a></p></div>',
			esc_html__( 'Events is using its default settings.', 'events' ),
			esc_url( admin_url( 'options-general.php?page=events' ) ),
			esc_html__( 'Review them', 'events' )
		);
	}
}
