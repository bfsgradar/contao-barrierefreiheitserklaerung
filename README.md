# Barrierefreiheitserklärung für Contao (§ 14 BFSG)

Für Unternehmen, die über ihre Contao-Website Verträge mit Verbrauchern anbahnen oder schließen, zum Beispiel Shops, Buchungen, Kurse oder Tarife: ein Inhaltselement für die Erklärung mit den Angaben nach Anlage 3 BFSG. Wahlweise für Österreich (BaFG). Für Contao ab 5.3 und 6.0, GPL-2.0-or-later.

*English: accessibility statement for businesses in Germany (BFSG) and Austria (BaFG), the national laws implementing the European Accessibility Act. Content element with frontend and backend texts in German and English.*

**Nicht für Behörden:** Öffentliche Stellen brauchen eine Erklärung nach BITV 2.0 bzw. Landesrecht mit anderen Pflichtinhalten (Schlichtungsstelle, Bewertungsmethode).

![Fertige Erklärung mit Beschreibung der Dienstleistung, Stand der Vereinbarkeit, bekannten Barrieren, Kontakt und Marktüberwachungsbehörde](docs/erklaerung.png)

## Einbauen

Im Contao Manager nach `bfsgradar/contao-barrierefreiheitserklaerung` suchen und installieren, oder:

```sh
composer require bfsgradar/contao-barrierefreiheitserklaerung
vendor/bin/contao-console contao:migrate
```

1. **Seite anlegen:** Neue Seite „Barrierefreiheit“ mit einem Artikel.
2. **Inhaltselement** „Barrierefreiheitserklärung (BFSG)“ (Gruppe Text-Elemente) einfügen, Pflichtfelder ausfüllen, speichern. Als Überschrift wählen Sie h1, falls Ihr Layout den Seitentitel nicht selbst als h1 ausgibt. Die Abschnitte liegen immer eine Ebene darunter.
3. **Seite im Footer verlinken,** auf jeder Seite, zum Beispiel im Navigationsmodul neben Impressum und Datenschutz.

Die Texte erscheinen in der Sprache des Startpunkts (Deutsch oder Englisch). Eigenes Aussehen: Template `content_element/bfsg_erklaerung` anpassen.

## Entscheidungen im Code

- **Keine halbe Erklärung.** Fehlt eine Pflichtangabe, zeigt die Website nichts. Im Backend steht dann ein Hinweis.
- **Kein Widerspruch.** Stehen bekannte Barrieren in der Liste, erscheint nie „vollständig vereinbar“, sondern „teilweise vereinbar“.
- **Sie bestimmen das Datum.** Es ändert sich nicht von selbst, denn es soll sagen, wann Sie die Angaben zuletzt geprüft haben.
- **Link zu uns nur, wenn Sie wollen.** Der Schalter ist ab Werk aus.
- **Keine Verbindung nach außen,** keine Cookies, kein Skript, keine eigene Tabelle. Die Angaben liegen in `tl_content` (Felder `bfsg_*`).

## Geprüft

Am 30.12.2026 mit Contao 5.3.57 (PHP 8.3), 5.7.20 und 6.0.10 (PHP 8.4), MariaDB 11: im Backend anlegen, ausfüllen und speichern, Pflichtfelder, deutsche und englische Ausgabe, BFSG und BaFG, unvollständige Angaben, HTML in den Eingaben. Die Ausgabe bei 320 und 1280 px mit axe ohne Fund. Nicht geprüft: Contao 5.4 bis 5.6, PHP 8.1, Installation über den Contao Manager, eigene Themes.

## Welche Barrieren gehören in die Liste?

Einen Teil findet der kostenlose [BFSG-Check](https://bfsgradar.de/?utm_source=github) (5 Seiten, ohne Anmeldung). Automatische Tests erkennen nicht alles, prüfen Sie zusätzlich von Hand mit Tastatur und Screenreader. Die fertige Seite prüft der [Erklärungs-Prüfer](https://bfsgradar.de/tools/barrierefreiheitserklaerung-pruefen?utm_source=github) auf fehlende Angaben.

Mehrere Kunden-Websites? Der kostenlose [Referenz-Check](https://bfsgradar.de/agenturen/referenz-check?utm_source=github) prüft bis zu 10 auf einmal.

## Hinweis

Muster ohne Gewähr und keine Rechtsberatung. Ob das BFSG für Sie gilt, klärt eine erste Einschätzung mit dem [Betroffenheits-Check](https://bfsgradar.de/tools/bfsg-betroffen-check?utm_source=github). Für den Inhalt der Erklärung sind Sie verantwortlich.

Gepflegt von [BFSG-Radar](https://bfsgradar.de/?utm_source=github). Fehler bitte als Issue melden.
