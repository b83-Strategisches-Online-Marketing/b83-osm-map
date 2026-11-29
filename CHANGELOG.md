# Changelog

## 1.3.0 – 2026-11-29

### Neu
- Feld für den CARTO-API-Schlüssel (Design → Allgemein) oder Konstante `B83_OSM_CARTO_KEY` in der `wp-config.php`

### Behoben
- Karten mit den Stilen Modern, Hell und Dunkel (CARTO) blieben seit 25.9.2026 leer, weil CARTO einen API-Schlüssel verlangt. Ohne Schlüssel zeigen sie jetzt OpenStreetMap Standard, der Stilwechsler lässt die CARTO-Stile dann weg
- CARTO-Kacheln werden über Zoomstufe 18 hinaus vergrößert statt neu geladen, wie CARTO es vorgibt

## 1.2.1 – 2026-11-01

### Behoben
- b83-Übersicht: Plugin-Icons erschienen als defekte Bilder
- Icons von Pro-Versionen fehlten im b83-Menü (b83-Menü Version 3)

## 1.2.0 – 2026-11-01

### Neu
- b83-Menü (Version 2): Übersicht und Menüpunkte zeigen das Icon jedes b83-Plugins

## 1.1.0 – 2026-11-01

### Neu
- Eigenes Icon und Banner im b83-Stil: erscheinen in der Update-Liste und unter „Details ansehen“
- „Details ansehen“ zeigt jetzt eine Beschreibung des Plugins

## 1.0.0 – 2026-10-20
- Erste Version als eigenständiges b83-Plugin (aus der OpenStreetMap-Einbindung für abtenau-info.at)
- Shortcodes `[b83_osm]` und `[b83_osm_marker]`: gespeicherte Karten, einzelne Adresse, mehrere Adressen
- Kartenverwaltung im Menü „b83“ mit Live-Vorschau, Adresssuche, Drag & Drop
- 7 Kartenstile, 5 Farbfilter, optionaler Stilwechsel für Besucher
- Pin-Formen, 57 Icons (Font Awesome Free als SVG), eigene Font-Awesome-Klassen, eigenes Pin-Bild
- Formatierte Info-Fenster mit Bild, Kontakt und Routen-Link
- Design: Farben, Höhe, Rahmen, Eckenrundung, Schatten – global, je Karte und je Shortcode
- Zwei-Klick-Lösung für den Datenschutz, Lazy Loading, Adressliste, Vollbild
- Leaflet 1.9.4 lokal eingebunden
- Updates über GitHub-Releases, Cache-Leerung für gängige Cache-Plugins
