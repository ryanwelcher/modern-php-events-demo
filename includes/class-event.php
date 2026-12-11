<?php
namespace Events;

use DateTimeImmutable;
use InvalidArgumentException;

class Event {

	public const string SLUG    = 'event';
	public const array SUPPORTS = array( 'title', 'editor', 'author', 'thumbnail' );

	public string $title       = '';
	public EventStatus $status = EventStatus::Upcoming;
	public string $summary     = '';
	public DateTimeImmutable $start_date;
	public DateTimeImmutable $end_date;

	public int $capacity = 1 {
		set( int $value ) {
			if ( $value < 1 ) {
				throw new InvalidArgumentException( 'Capacity must be positive.' );
			}
			$this->capacity = $value;
		}
	}

	public string $slug = '' {
		set => sanitize_title( $value );
	}

	// Virtual property: no backing store, computed on read.
	public bool $is_past {
		get => $this->end_date < new DateTimeImmutable();
	}

	public function __construct(
		// Readable anywhere, writable only inside the class.
		public private(set) int $id,
	) {}
}
