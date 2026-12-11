<?php
namespace Events;

enum EventStatus: string {
	case Upcoming = 'upcoming';
	case Live     = 'live';
	case Past     = 'past';

	public function label(): string {
		return match ( $this ) {
			self::Upcoming => __( 'Upcoming', 'events' ),
			self::Live     => __( 'Happening now', 'events' ),
			self::Past     => __( 'Past', 'events' ),
		};
	}

	/** @return string[] */
	public static function values(): array {
		return array_column( self::cases(), 'value' );
	}
}
