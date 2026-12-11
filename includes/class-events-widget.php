<?php
namespace Events;

use WP_Query;
use WP_Widget;

class Events_Widget extends WP_Widget {

	// Same fix here, even though it never warned. You get types for free.
	private string $cache_key = '';
	private int $limit        = 5;
	private ?WP_Query $query  = null;

	public function __construct() {
		parent::__construct( 'events_widget', __( 'Upcoming Events', 'events' ) );
	}

	#[\Override]
	public function widget( $args, $instance ) {
		$this->cache_key = 'events_widget_' . $this->number;
		$this->limit     = isset( $instance['limit'] ) ? (int) $instance['limit'] : 5;
		$this->query     = new WP_Query(
			array(
				'post_type'      => Event::SLUG,
				'posts_per_page' => $this->limit,
			)
		);

		echo $args['before_widget'];
		echo $args['before_title'] . esc_html__( 'Upcoming Events', 'events' ) . $args['after_title'];
		echo '<ul>';
		foreach ( $this->query->posts as $post ) {
			printf( '<li><a href="%s">%s</a></li>', esc_url( get_permalink( $post ) ), esc_html( get_the_title( $post ) ) );
		}
		echo '</ul>';
		echo $args['after_widget'];
	}
}
