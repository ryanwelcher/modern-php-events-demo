<?php
namespace Events;

use DateTimeImmutable;
use InvalidArgumentException;

class Event {

	public const string SLUG    = 'event';
	public const array SUPPORTS = array( 'title', 'editor', 'author', 'thumbnail' );

	private $title;
	private $slug;
	private $status;
	private $capacity;
	private $start_date;
	private $end_date;
	private $summary;

	public function __construct(
		private int $id,
	) {}

	public function get_id() {
		return $this->id;
	}

	public function get_title() {
		return $this->title;
	}

	public function set_title( $title ) {
		$this->title = $title;
	}

	public function get_slug() {
		return $this->slug;
	}

	public function set_slug( $slug ) {
		$this->slug = sanitize_title( $slug );
	}

	public function get_status() {
		return $this->status;
	}

	public function set_status( EventStatus $status ) {
		$this->status = $status;
	}

	public function get_capacity() {
		return $this->capacity;
	}

	public function set_capacity( $capacity ) {
		if ( $capacity < 1 ) {
			throw new InvalidArgumentException( 'Capacity must be positive.' );
		}
		$this->capacity = $capacity;
	}

	public function get_start_date() {
		return $this->start_date;
	}

	public function set_start_date( DateTimeImmutable $start_date ) {
		$this->start_date = $start_date;
	}

	public function get_end_date() {
		return $this->end_date;
	}

	public function set_end_date( DateTimeImmutable $end_date ) {
		$this->end_date = $end_date;
	}

	public function get_summary() {
		return $this->summary;
	}

	public function set_summary( $summary ) {
		$this->summary = $summary;
	}

	public function is_past() {
		return $this->end_date < new DateTimeImmutable();
	}
}
