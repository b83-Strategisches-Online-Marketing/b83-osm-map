<?php
/**
 * Kartenstile (Kachel-Layer).
 *
 * Alle Anbieter erhalten beim Laden der Kacheln die IP-Adresse der Besucher –
 * deshalb in der Datenschutzerklärung nennen oder „Karte erst nach Klick
 * laden“ aktivieren. CARTO, OpenTopoMap und Esri haben eigene
 * Nutzungsbedingungen (siehe README).
 *
 * CARTO verlangt seit 25.9.2026 einen API-Schlüssel (Parameter „key“). Ohne
 * Schlüssel liefert CARTO nur noch einen leeren Hinweis, deshalb weichen die
 * CARTO-Stile dann auf OpenStreetMap Standard aus.
 *
 * @package B83\OsmMap
 */

declare(strict_types=1);

namespace B83\OsmMap;

defined( 'ABSPATH' ) || exit;

final class Layers {

	public const DEFAULT = 'osm';

	/**
	 * @return array<string,array{label:string,url:string,attribution:string,maxZoom:int,maxNative:int,subdomains:string,note:string}>
	 */
	public static function all(): array {
		static $layers = null;
		if ( null !== $layers ) {
			return $layers;
		}

		$osm = '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>-Mitwirkende';

		$layers = array(
			'osm'           => array(
				'label'       => __( 'OpenStreetMap Standard', 'b83-osm-map' ),
				'url'         => 'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
				'attribution' => $osm,
				'maxZoom'     => 19,
				'subdomains'  => '',
				'note'        => '',
			),
			'osm-de'        => array(
				'label'       => __( 'OpenStreetMap Deutschland (deutsche Beschriftung)', 'b83-osm-map' ),
				'url'         => 'https://tile.openstreetmap.de/{z}/{x}/{y}.png',
				'attribution' => $osm,
				'maxZoom'     => 18,
				'subdomains'  => '',
				'note'        => '',
			),
			'carto-voyager' => array(
				'label'       => __( 'Modern (CARTO Voyager)', 'b83-osm-map' ),
				'url'         => 'https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png',
				'attribution' => $osm . ' &copy; <a href="https://carto.com/attribution/" target="_blank" rel="noopener">CARTO</a>',
				'maxZoom'     => 20,
				'maxNative'   => 18,
				'subdomains'  => 'abcd',
				'note'        => 'carto',
			),
			'carto-light'   => array(
				'label'       => __( 'Hell (CARTO Positron)', 'b83-osm-map' ),
				'url'         => 'https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png',
				'attribution' => $osm . ' &copy; <a href="https://carto.com/attribution/" target="_blank" rel="noopener">CARTO</a>',
				'maxZoom'     => 20,
				'maxNative'   => 18,
				'subdomains'  => 'abcd',
				'note'        => 'carto',
			),
			'carto-dark'    => array(
				'label'       => __( 'Dunkel (CARTO Dark Matter)', 'b83-osm-map' ),
				'url'         => 'https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png',
				'attribution' => $osm . ' &copy; <a href="https://carto.com/attribution/" target="_blank" rel="noopener">CARTO</a>',
				'maxZoom'     => 20,
				'maxNative'   => 18,
				'subdomains'  => 'abcd',
				'note'        => 'carto',
			),
			'topo'          => array(
				'label'       => __( 'Topografisch (OpenTopoMap)', 'b83-osm-map' ),
				'url'         => 'https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png',
				'attribution' => $osm . ', SRTM | &copy; <a href="https://opentopomap.org" target="_blank" rel="noopener">OpenTopoMap</a> (CC-BY-SA)',
				'maxZoom'     => 17,
				'subdomains'  => 'abc',
				'note'        => 'topo',
			),
			'satellite'     => array(
				'label'       => __( 'Satellit (Esri World Imagery)', 'b83-osm-map' ),
				'url'         => 'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
				'attribution' => 'Kacheln &copy; Esri &mdash; Quelle: Esri, Maxar, Earthstar Geographics und die GIS User Community',
				'maxZoom'     => 19,
				'subdomains'  => '',
				'note'        => 'esri',
			),
		);

		/**
		 * Kartenstile ergänzen oder entfernen. Jeder Eintrag braucht label,
		 * url (https, Platzhalter {z} {x} {y}), attribution und maxZoom.
		 *
		 * @param array<string,array<string,mixed>> $layers Kartenstile.
		 */
		$filtered = (array) apply_filters( 'b83_osm_layers', $layers );
		$layers   = array();
		foreach ( $filtered as $key => $layer ) {
			$key = sanitize_key( (string) $key );
			$url = is_array( $layer ) ? (string) ( $layer['url'] ?? '' ) : '';
			if ( '' === $key || ! str_starts_with( $url, 'https://' ) || ! str_contains( $url, '{z}' ) ) {
				continue;
			}
			$layers[ $key ] = array(
				'label'       => (string) ( $layer['label'] ?? $key ),
				'url'         => $url,
				'attribution' => (string) ( $layer['attribution'] ?? '' ),
				'maxZoom'     => max( 1, min( 22, (int) ( $layer['maxZoom'] ?? 19 ) ) ),
				'maxNative'   => max( 0, min( 22, (int) ( $layer['maxNative'] ?? 0 ) ) ),
				'subdomains'  => preg_replace( '/[^a-z0-9]/', '', (string) ( $layer['subdomains'] ?? '' ) ),
				'note'        => (string) ( $layer['note'] ?? '' ),
			);
		}
		if ( empty( $layers ) ) {
			// Ohne Kartenstil funktioniert nichts – Standard immer behalten.
			$layers = array_slice( self::defaults_only(), 0, 1, true );
		}
		return $layers;
	}

	/** @return array<string,array<string,mixed>> */
	private static function defaults_only(): array {
		return array(
			self::DEFAULT => array(
				'label'       => 'OpenStreetMap',
				'url'         => 'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
				'attribution' => '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>-Mitwirkende',
				'maxZoom'     => 19,
				'maxNative'   => 0,
				'subdomains'  => '',
				'note'        => '',
			),
		);
	}

	/**
	 * API-Schlüssel für CARTO: Konstante B83_OSM_CARTO_KEY in der wp-config.php
	 * oder Feld unter b83 → OpenStreetMap → Design → Allgemein.
	 */
	public static function carto_key(): string {
		$key = defined( 'B83_OSM_CARTO_KEY' ) ? (string) constant( 'B83_OSM_CARTO_KEY' ) : '';
		if ( '' === $key ) {
			$settings = get_option( Repository::OPTION_SETTINGS, array() );
			$key      = is_array( $settings ) && is_string( $settings['carto_key'] ?? null ) ? $settings['carto_key'] : '';
		}
		return Sanitizer::api_key( $key );
	}

	/** Stil kann angezeigt werden (CARTO nur mit Schlüssel). */
	public static function usable( array $layer ): bool {
		return 'carto' !== $layer['note'] || '' !== self::carto_key();
	}

	/** Daten eines Stils für das Frontend (ohne Bezeichnung und Hinweis). */
	public static function for_js( string $key ): array {
		$all   = self::all();
		$layer = $all[ $key ] ?? reset( $all );
		if ( ! self::usable( $layer ) ) {
			// Ohne CARTO-Schlüssel bliebe die Karte leer.
			$layer = $all[ self::DEFAULT ] ?? self::defaults_only()[ self::DEFAULT ];
		}
		$url = $layer['url'];
		if ( 'carto' === $layer['note'] ) {
			$url = add_query_arg( 'key', rawurlencode( self::carto_key() ), $url );
		}
		$out = array(
			'url'         => $url,
			'attribution' => wp_kses( $layer['attribution'], array( 'a' => array( 'href' => true, 'target' => true, 'rel' => true ) ) ),
			'maxZoom'     => $layer['maxZoom'],
			'subdomains'  => $layer['subdomains'],
		);
		if ( ! empty( $layer['maxNative'] ) ) {
			$out['maxNativeZoom'] = (int) $layer['maxNative'];
		}
		return $out;
	}

	/** @return array<string,string> Schlüssel => Bezeichnung */
	public static function choices(): array {
		return array_map(
			static fn( array $l ): string => self::usable( $l )
				? $l['label']
				/* translators: %s: Name des Kartenstils */
				: sprintf( __( '%s – braucht CARTO-API-Schlüssel', 'b83-osm-map' ), $l['label'] ),
			self::all()
		);
	}
}
