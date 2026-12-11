<?php
namespace Events;

final readonly class Settings {

	public function __construct(
		public int $per_page,
		public bool $show_past,
		public string $date_format,
	) {}

	public static function from_option(): self {
		$o = get_option( 'events_settings', array() );

		return new self(
			per_page:    (int) ( $o['per_page'] ?? 10 ),
			show_past:   (bool) ( $o['show_past'] ?? false ),
			date_format: $o['date_format'] ?? get_option( 'date_format' ),
		);
	}

	// One method replaces every wither, and it never changes as the class grows.
	// It lives inside the class because readonly properties are protected(set).
	public function with( array $changes ): static {
		return clone( $this, $changes );
	}

	public function to_array(): array {
		return array(
			'per_page'    => $this->per_page,
			'show_past'   => $this->show_past,
			'date_format' => $this->date_format,
		);
	}
}
