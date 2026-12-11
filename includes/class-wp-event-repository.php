<?php
namespace Events;

use DateTimeImmutable;
use WP_Post;
use WP_Query;

class WP_Event_Repository implements Event_Repository {

	public function upcoming( $limit, $show_past ) {
		$args = array(
			'post_type'      => Event::SLUG,
			'posts_per_page' => $limit,
			'meta_key'       => '_event_start',
			'orderby'        => 'meta_value',
			'order'          => 'ASC',
		);

		if ( ! $show_past ) {
			$args['meta_query'] = array(
				array(
					'key'     => '_event_status',
					'value'   => EventStatus::Past->value,
					'compare' => '!=',
				),
			);
		}

		$query = new WP_Query( $args );

		return array_map( array( $this, 'to_event' ), $query->posts );
	}

	public function find( $id ) {
		$post = get_post( $id );

		if ( ! $post || Event::SLUG !== $post->post_type ) {
			return null;
		}

		return $this->to_event( $post );
	}

	private function to_event( WP_Post $post ) {
		$event = new Event( $post->ID );
		$event->set_title( get_the_title( $post ) );
		$event->set_slug( $post->post_name );
		// Bad data from before the enum existed falls back instead of breaking the page.
		$event->set_status( EventStatus::tryFrom( get_post_meta( $post->ID, '_event_status', true ) ) ?? EventStatus::Upcoming );
		$event->set_capacity( max( 1, (int) get_post_meta( $post->ID, '_event_capacity', true ) ) );
		$event->set_start_date( new DateTimeImmutable( get_post_meta( $post->ID, '_event_start', true ) ?: 'now' ) );
		$event->set_end_date( new DateTimeImmutable( get_post_meta( $post->ID, '_event_end', true ) ?: 'now' ) );
		$event->set_summary( get_post_meta( $post->ID, '_event_summary', true ) );

		return $event;
	}
}
