<?php
namespace Events;

interface Event_Renderer {

	/**
	 * Markup for a list of events.
	 *
	 * @param Event[]  $events   The events.
	 * @param Settings $settings Plugin settings.
	 * @return string
	 */
	public function render_list( $events, $settings );

	/**
	 * Markup appended to a single event's content.
	 *
	 * @param Event    $event       The event.
	 * @param string   $author_name Who posted it.
	 * @param Settings $settings    Plugin settings.
	 * @return string
	 */
	public function render_details( $event, $author_name, $settings );
}
