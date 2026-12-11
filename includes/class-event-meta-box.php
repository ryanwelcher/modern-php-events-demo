<?php
namespace Events;

class Event_Meta_Box {

	public function __construct() {
		add_action( 'add_meta_boxes_' . Event::SLUG, array( $this, 'add' ) );
		add_action( 'save_post_' . Event::SLUG, array( $this, 'save' ) );
	}

	public function add() {
		add_meta_box( 'event-details', __( 'Event details', 'events' ), array( $this, 'render' ), Event::SLUG, 'side' );
	}

	public function render( $post ) {
		$status = get_post_meta( $post->ID, '_event_status', true );
		wp_nonce_field( 'event_details', 'event_details_nonce' );
		?>
		<p>
			<label for="event_status"><?php esc_html_e( 'Status', 'events' ); ?></label>
			<select name="event_status" id="event_status">
				<?php foreach ( EventStatus::cases() as $case ) : ?>
					<option value="<?php echo esc_attr( $case->value ); ?>" <?php selected( $status, $case->value ); ?>>
						<?php echo esc_html( $case->label() ); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</p>
		<p>
			<label for="event_capacity"><?php esc_html_e( 'Capacity', 'events' ); ?></label>
			<input type="number" min="1" name="event_capacity" id="event_capacity" value="<?php echo esc_attr( get_post_meta( $post->ID, '_event_capacity', true ) ); ?>">
		</p>
		<p>
			<label for="event_start"><?php esc_html_e( 'Starts', 'events' ); ?></label>
			<input type="datetime-local" name="event_start" id="event_start" value="<?php echo esc_attr( get_post_meta( $post->ID, '_event_start', true ) ); ?>">
		</p>
		<p>
			<label for="event_end"><?php esc_html_e( 'Ends', 'events' ); ?></label>
			<input type="datetime-local" name="event_end" id="event_end" value="<?php echo esc_attr( get_post_meta( $post->ID, '_event_end', true ) ); ?>">
		</p>
		<p>
			<label for="event_summary"><?php esc_html_e( 'Summary', 'events' ); ?></label>
			<textarea name="event_summary" id="event_summary" rows="4"><?php echo esc_textarea( get_post_meta( $post->ID, '_event_summary', true ) ); ?></textarea>
		</p>
		<?php
	}

	public function save( $post_id ) {
		if ( ! isset( $_POST['event_details_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['event_details_nonce'] ), 'event_details' ) ) {
			return;
		}

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		// Invalid input is null, not a bug.
		$status = EventStatus::tryFrom( sanitize_text_field( wp_unslash( $_POST['event_status'] ?? '' ) ) ) ?? EventStatus::Upcoming;
		update_post_meta( $post_id, '_event_status', $status->value );
		update_post_meta( $post_id, '_event_capacity', absint( $_POST['event_capacity'] ?? 0 ) );
		update_post_meta( $post_id, '_event_start', sanitize_text_field( wp_unslash( $_POST['event_start'] ?? '' ) ) );
		update_post_meta( $post_id, '_event_end', sanitize_text_field( wp_unslash( $_POST['event_end'] ?? '' ) ) );

		// Reads top to bottom, in the order it runs.
		$summary = wp_unslash( $_POST['event_summary'] ?? '' )
			|> html_entity_decode( ... )
			|> wp_strip_all_tags( ... )
			|> trim( ... )
			|> ( fn( $s ) => mb_substr( $s, 0, 500 ) );
		update_post_meta( $post_id, '_event_summary', $summary );
	}
}
