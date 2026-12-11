<?php
namespace Events;

class Template_Renderer implements Event_Renderer {

	public function render_list( $events, $settings ) {
		if ( empty( $events ) ) {
			return '<p>' . esc_html__( 'No events yet.', 'events' ) . '</p>';
		}

		$html = '<ul class="events-list">';

		foreach ( $events as $event ) {
			$html .= sprintf(
				'<li><a href="%1$s">%2$s</a> <span class="events-meta">%3$s · %4$s</span></li>',
				esc_url( get_permalink( $event->get_id() ) ),
				esc_html( $event->get_title() ),
				esc_html( $event->get_start_date()->format( $settings->date_format ) ),
				esc_html( $this->status_label( $event->get_status() ) )
			);
		}

		return $html . '</ul>';
	}

	public function render_details( $event, $author_name, $settings ) {
		return sprintf(
			'<div class="event-details"><p>%1$s</p><ul><li>%2$s: %3$s</li><li>%4$s: %5$s</li><li>%6$s: %7$d</li><li>%8$s: %9$s</li></ul></div>',
			esc_html( $event->get_summary() ),
			esc_html__( 'Status', 'events' ),
			esc_html( $this->status_label( $event->get_status() ) ),
			esc_html__( 'Starts', 'events' ),
			esc_html( $event->get_start_date()->format( $settings->date_format ) ),
			esc_html__( 'Capacity', 'events' ),
			$event->get_capacity(),
			esc_html__( 'Posted by', 'events' ),
			esc_html( $author_name )
		);
	}

	private function status_label( $status ) {
		switch ( $status ) {
			case 'upcoming':
				$label = __( 'Upcoming', 'events' );
				break;
			case 'live':
				$label = __( 'Happening now', 'events' );
				break;
			case 'past':
				$label = __( 'Past', 'events' );
				break;
			default:
				$label = ''; // 'upcomming' lands here. Silently.
		}

		return $label;
	}
}
