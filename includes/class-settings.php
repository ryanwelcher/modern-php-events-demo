<?php
namespace Events;

class Settings {

	public $per_page;
	public $show_past;
	public $date_format;

	public function __construct( $per_page, $show_past, $date_format ) {
		$this->per_page    = $per_page;
		$this->show_past   = $show_past;
		$this->date_format = $date_format;
	}

	public static function from_option() {
		$o = get_option( 'events_settings', array() );

		return new self(
			isset( $o['per_page'] ) ? (int) $o['per_page'] : 10,
			! empty( $o['show_past'] ),
			isset( $o['date_format'] ) ? $o['date_format'] : get_option( 'date_format' )
		);
	}

	public function to_array() {
		return array(
			'per_page'    => $this->per_page,
			'show_past'   => $this->show_past,
			'date_format' => $this->date_format,
		);
	}
}
