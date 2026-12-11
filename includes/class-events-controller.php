<?php
namespace Events;

use WP_REST_Controller;
use WP_REST_Server;

class Events_Controller extends WP_REST_Controller {

	private $repository;

	public function __construct( $repository ) {
		$this->namespace  = 'events/v1';
		$this->rest_base  = 'events';
		$this->repository = $repository;
	}

	public function register_routes() {
		register_rest_route(
			$this->namespace,
			'/' . $this->rest_base,
			array(
				array(
					'methods'             => WP_REST_Server::READABLE,
					'callback'            => array( $this, 'get_items' ),
					'permission_callback' => array( $this, 'get_items_permissions_check' ),
				),
				'schema' => array( $this, 'get_public_item_schema' ),
			)
		);
	}

	// Typo. This method is never called by anything.
	public function get_items_permission_check( $request ) {
		return current_user_can( 'read' );
	}

	public function get_items( $request ) {
		$settings = Settings::from_option();
		$data     = array();

		foreach ( $this->repository->upcoming( $settings->per_page, $settings->show_past ) as $event ) {
			$data[] = $this->prepare_response_for_collection( $this->prepare_item_for_response( $event, $request ) );
		}

		return rest_ensure_response( $data );
	}

	public function prepare_item_for_response( $item, $request ) {
		return rest_ensure_response(
			array(
				'id'       => $item->get_id(),
				'title'    => $item->get_title(),
				'status'   => $item->get_status(),
				'capacity' => $item->get_capacity(),
				'start'    => $item->get_start_date()->format( DATE_ATOM ),
			)
		);
	}

	public function get_item_schema() {
		return array(
			'$schema'    => 'http://json-schema.org/draft-04/schema#',
			'title'      => 'event',
			'type'       => 'object',
			'properties' => array(
				'id'       => array( 'type' => 'integer' ),
				'title'    => array( 'type' => 'string' ),
				'status'   => array(
					'type' => 'string',
					'enum' => array( 'upcoming', 'live', 'past' ),
				),
				'capacity' => array( 'type' => 'integer' ),
				'start'    => array(
					'type'   => 'string',
					'format' => 'date-time',
				),
			),
		);
	}
}
