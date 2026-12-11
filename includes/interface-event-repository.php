<?php
namespace Events;

interface Event_Repository {

	/**
	 * Events ordered by start date.
	 *
	 * @param int  $limit     How many to return.
	 * @param bool $show_past Include events that have ended.
	 * @return Event[]
	 */
	public function upcoming( $limit, $show_past );

	/**
	 * A single event, or null.
	 *
	 * @param int $id Post ID.
	 * @return Event|null
	 */
	public function find( $id );
}
