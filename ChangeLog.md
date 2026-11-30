# ChangeLog

## 1.2.0 (Beta) – AuVo EÜR

Erste Version als **AuVo EÜR** (auvo-design), auf Grundlage von dolibarr-eur 1.1.2 von Michael Plas.

- Eigener Name und eigene Modulnummer 194207 (Ordner `auvoeur`); eigene Einstellungen `AUVOEUR_…`, eigene
  Tabelle `llx_auvoeur_manual` und eigener Bericht `AUVOEUR` für die Kontenzuordnung. Beide Module stören sich
  nicht.
- Beim ersten Aktivieren werden Einstellungen, Kontenzuordnung und manuelle Werte aus dem Modul „EÜR“
  übernommen (nur ergänzend, das ursprüngliche Modul bleibt unberührt).
- **Anlage EÜR 2026** nach dem BMF-Schreiben vom 01.09.2026: neue Zeilen 25–28 (Land- und Forstwirte),
  Ausgaben ab Zeile 29, Summe Betriebsausgaben Zeile 76, Gewinnermittlung 77–98, Entnahmen/Einlagen 107/108;
  Zeile 13 (nachrichtlich) als manueller Wert.
- Prüfung C7 nennt die AfA-Zeilen des jeweiligen Formularjahres.
- CI (PHP-Syntax, Sprachdateien, `tests/forms-tests.php`) und Release-ZIP per Tag.

## 1.1.2 (Beta)

- Prüfung C6 (GWG-Grenze) vergleicht den Nettobetrag je Stück der Belegzeile, auch bei Kleinunternehmern
  (vorher brutto und je Zahlung: Falschmeldung bei 700 € netto, keine Meldung bei Ratenzahlung).
- Neue Prüfung C11: Hinweis, wenn für das Steuerjahr kein eigenes Formular vorliegt.
- README: Hinweise zu Hardware/Software mit einjähriger Nutzungsdauer und zum Umfang der 10-Tage-Regel.

## 1.1.1 (Beta)

- Als Beta gekennzeichnet: Hinweis „ohne Gewähr, Haftung ausgeschlossen soweit gesetzlich zulässig“ im README,
  im Report, auf der Einstellungsseite, im CSV-Export und in der Modulbeschreibung (nicht im PDF).
- Autor: Michael Plas (Michi91).

## 1.1

- Nicht abziehbare Vorsteuer (§ 15 Abs. 1a UStG) bei Geschenken über 50 €, nicht abziehbarem Arbeitszimmer und
  sonstigen nicht abziehbaren Betriebsausgaben wird brutto in der Ausgabenzeile erfasst statt in Zeile 57.
- Kleinunternehmer-Status je Rechnung nach Rechnungsdatum: Umsätze aus der Zeit vor dem Wechsel zu § 19 UStG
  bleiben in den Zeilen 15–17.
- Überzahlungen („EXCESS RECEIVED“) werden über alle Zeilen der Quellrechnung zurückgerechnet
  (vorher negative Zeile 16 bei Rechnungen mit 0-%-Zeilen).
- Beliebiger Berichtszeitraum (Datumsfelder, Schnellwahl Quartale); 10-Tage-Regel für Teilzeiträume.
- Neue Prüfungen C0 (Kontenzuordnung vorhanden) und C10 (Belege mit Konten eines anderen Kontenrahmens).
- Kontenzuordnung erweitert: Geldtransit/durchlaufende Posten (neutral), Aushilfslöhne, pauschale Lohnsteuer,
  Zinserträge, Verspätungszuschläge, weitere Anlagekonten.
- CSV-Export gegen Formel-Injection abgesichert; eigene CSRF-Token-Prüfung; Eingabeprüfung für Beträge,
  Jahre und Zeiträume.
- Modul funktioniert auch als Symlink/Junction in `htdocs/custom/eur`.

## 1.0

- Erste Version: Anlage EÜR 2025 nach Zahlungen, SKR03/SKR04-Zuordnung, Kleinunternehmer, 10-Tage-Regel,
  manuelle Werte, Prüfungen C1–C9, PDF- und CSV-Export.
