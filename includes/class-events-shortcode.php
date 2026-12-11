<?php
namespace Events;

class Events_Shortcode {

	private int $last_count = 0;

	public function __construct(
		private Event_Repository $repository,
		private Event_Renderer $renderer,
		private Settings $settings,
	) {
		add_shortcode( 'all_events', array( $this, 'render' ) );
	}

	public function render( $atts ) {
		$atts = shortcode_atts( array( 'archive' => 'no' ), $atts, 'all_events' );

		// Settings is readonly now, so "just for the archive" gets its own variable.
		$per_page = 'yes' === $atts['archive'] ? 50 : $this->settings->per_page;

		$events = $this->repository->upcoming( $per_page, $this->settings->show_past );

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
