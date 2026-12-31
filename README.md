# Matildas Archiv

Mein Portfolio als Archiv: ein Onepager, auf dem jede Mappe einen Bereich meiner Arbeit enthält. Umgesetzt als eigenes, klassisches WordPress-Theme im Modul IM5 (FHGR, HS26).

**Website:** [matildagood.ch](https://matildagood.ch)  
**Design:** [Figma](https://www.figma.com/design/xTh3NPEgKrOlhunxwgr1XN)

![Startseite mit geschlossenen Mappen](docs/start.jpg)

## Projektidee

Ich wollte ein Portfolio machen, das nicht nur auf eine Art von Arbeit ausgelegt ist. Es soll Arbeiten aus mehreren Bereichen zeigen, zum Beispiel aus Social Media, Produktionen und Journalismus.

Bei der Suche nach Inspiration auf Pinterest habe ich ein Farbmuster gefunden, das ähnlich aussah wie Ordner. Deshalb lag die Idee nahe, die Bereiche in Mappen zu unterteilen und die Beiträge dort hineinzulegen.

So funktioniert die Seite:

- Es gibt fünf Mappen: Über mich, Produktionen, Social Media, Journalismus und Kontakt.
- Ein Klick auf eine Mappe öffnet sie. Es ist immer nur eine offen, Kontakt ist immer sichtbar.
- Ein Klick auf eine Arbeit öffnet ein Overlay in der Farbe der Mappe. Mit den Pfeilen kommt man zur nächsten Arbeit.
- Die Seite lässt sich auch mit der Tastatur bedienen. Esc schliesst das Overlay oder die Mappe.

## Screenshots

| Offene Mappe | Overlay |
| --- | --- |
| ![Offene Mappe Social Media](docs/mappe-offen.jpg) | ![Overlay mit einer Arbeit](docs/overlay.jpg) |

| Handy: Start | Handy: Mappe | Handy: Overlay |
| --- | --- | --- |
| ![Startseite auf dem Handy](docs/handy-start.jpg) | ![Offene Mappe auf dem Handy](docs/handy-mappe.jpg) | ![Overlay auf dem Handy](docs/handy-overlay.jpg) |

## Setup

**Voraussetzungen:** WordPress (getestet mit 7.1.4), PHP 8.0 oder neuer und das Plugin [Carbon Fields](https://docs.carbonfields.net/plugin-quickstart.html).

1. Carbon Fields installieren und aktivieren.
2. Dieses Repository als ZIP herunterladen («Code > Download ZIP») und in WordPress unter «Design > Themes > Theme hinzufügen > Theme hochladen» installieren und aktivieren. Dabei entstehen die drei Typen Produktion, Social Media und Journalismus.
3. Unter «Arbeiten» die Arbeiten erfassen und jeder einen Typ geben. Der Typ bestimmt die Mappe. Eine Firma ist freiwillig.
4. Eine Seite für die Startseite anlegen und die Module Hero, Über mich, Arbeiten-Raster (einmal pro Mappe) und Kontakt hinzufügen. Danach unter «Einstellungen > Lesen» diese Seite als Startseite wählen.
5. Unter «Design > Menüs» die Hauptnavigation mit Links wie `/#produktionen` und `/#kontakt` anlegen, dazu das Menü «Rechtliches» für Impressum und Datenschutz.
6. Unter «Globales» E-Mail und Social-Media-Links eintragen.

Das Theme braucht keinen Build-Schritt. Die Inhalte liegen in WordPress und nicht in diesem Repository.

### Aufbau

| Ordner | Inhalt |
| --- | --- |
| `backend/cpt`, `backend/tax` | Inhaltstyp «Arbeit» und die Taxonomien Typ und Firma |
| `backend/carbonfields` | Eingabefelder für Arbeiten, Module und Globales |
| `backend/getter` | Holt die Inhalte aus WordPress für die Templates |
| `frontend/views` | Templates für Seiten, Module und einzelne Teile |
| `frontend/styles` | CSS, Farben und Schriften als Variablen wie in Figma |
| `frontend/scripts` | JavaScript für Mappen (`folders.js`) und Overlays (`overlay.js`) |
| `docs` | Screenshots für dieses README |

## Learnings

- **Mit KI arbeiten:** Ich habe gelernt, mit KI zusammenzuarbeiten und präzise zu prompten.
- **Inhalte ordnen:** Ich habe gelernt, meine Arbeiten so zu sortieren, dass andere sie schnell verstehen. Die Namen der Mappen und die Zuteilung der Beiträge habe ich im Verlauf des Projekts mehrmals angepasst, bis die Struktur gestimmt hat.

## Schwierigkeiten

- **Überblick behalten:** Das Projekt war eine Einzelarbeit. Es war immer wieder schwierig, bei Design, Inhalten und Code den Überblick zu behalten.

## Ressourcen

- **Starter-Theme:** Dieses Theme baut auf dem [Starter-Theme aus dem IM5-Kurs](https://github.com/Interaktive-Medien/im5_hs26_wordpresskurs_startertheme) auf. Von dort stammt die Grundstruktur mit den Ordnern `backend` und `frontend`. Design, Inhaltstypen, Module, Templates, CSS und JavaScript habe ich für dieses Projekt angepasst oder neu erstellt.
- **KI:** Claude von Anthropic hat mich bei Figma, Code und Dokumentation unterstützt.
- **Plugin:** [Carbon Fields](https://docs.carbonfields.net/) für die Eingabefelder
- **Schriften:** [Instrument Serif](https://github.com/Instrument/instrument-serif) und [Urbanist](https://github.com/coreyhu/Urbanist), beide unter der SIL Open Font License. Die Lizenzen liegen in `frontend/assets/fonts`.
- **Dokumentation:** [WordPress Developer Resources](https://developer.wordpress.org/themes/) und [MDN Web Docs](https://developer.mozilla.org/de/)
- **Inspiration:** Pinterest
- **Fotos:** Die Fotos anderer Personen sind auf der Website direkt beim Bild mit Namen angegeben.
