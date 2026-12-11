<?php
namespace Events;

class Events_Shortcode {

	private $repository;
	private $renderer;
	private $settings;

	public function __construct( $repository, $renderer, $settings ) {
		$this->repository = $repository;
		$this->renderer   = $renderer;
		$this->settings   = $settings;

		add_shortcode( 'all_events', array( $this, 'render' ) );
	}

	public function render( $atts ) {
		$atts = shortcode_atts( array( 'archive' => 'no' ), $atts, 'all_events' );

		if ( 'yes' === $atts['archive'] ) {
			$this->settings->per_page = 50; // "just for the archive"
		}

		$events = $this->repository->upcoming( $this->settings->per_page, $this->settings->show_past );

		// Never declared anywhere.
		$this->last_count = count( $events );

		return $this->renderer->render_list( $events, $this->settings ) . $this->render_count();
	}

	private function render_count() {
		return '<p class="events-count">' . esc_html(
			sprintf(
				/* translators: %d: number of events shown. */
				_n( 'Showing %d event', 'Showing %d events', $this->last_count, 'events' ),
				$this->last_count
			)
		) . '</p>';
	}
}
