<?php
namespace Events;

class Events_Plugin {

	public $settings;
	private $repository;
	private $renderer;
	private $logger;
	private $cache_enabled;
	private $debug;

	public function __construct( $repository, $renderer, $logger = null, $cache_enabled = true, $debug = false ) {
		$this->repository    = $repository;
		$this->renderer      = $renderer;
		$this->logger        = $logger;
		$this->cache_enabled = $cache_enabled;
		$this->debug         = $debug;

		add_action( 'init', array( $this, 'register_post_type' ) );
		add_action( 'rest_api_init', array( $this, 'register_routes' ) );
		add_filter( 'the_content', array( $this, 'append_event_details' ) );
		add_filter( 'events_slug', 'sanitize_title' );
		add_action( 'admin_notices', array( __CLASS__, 'maybe_show_notice' ) );
		add_action( 'widgets_init', array( $this, 'register_widget' ) );

		// Demo only: lets the legacy widget render on a page in a block theme.
		add_shortcode( 'events_widget', array( $this, 'render_widget_shortcode' ) );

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

		$author_name = '';
		$post        = get_post( $post_id );
		if ( $post ) {
			$author = get_user_by( 'id', $post->post_author );
			if ( $author ) {
				$author_name = $author->display_name;
			}
		}

		if ( $this->debug && $this->logger ) {
			$this->logger->log( 'Rendered event ' . $post_id );
		}

		return $content . $this->renderer->render_details( $event, $author_name, $this->settings );
	}

	public static function maybe_show_notice() {
		$screen = get_current_screen();

		if ( ! $screen || false === strpos( $screen->id, Event::SLUG ) || get_option( 'events_settings' ) ) {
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
