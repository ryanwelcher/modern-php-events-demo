<?php
namespace Events;

interface Logger {

	/**
	 * Write a message to the log.
	 *
	 * @param string $message The message.
	 */
	public function log( $message );
}
