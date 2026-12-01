# AuVo EÜR – Anlage EÜR für Dolibarr (Beta)

[![Neueste Version](https://img.shields.io/github/v/release/auvo-erp/dolibarr-auvo-eur?include_prereleases&label=version&sort=semver)](https://github.com/auvo-erp/dolibarr-auvo-eur/releases/latest)

Dolibarr-Modul, das die **Einnahmenüberschussrechnung nach § 4 Abs. 3 EStG** im Aufbau der amtlichen
**Anlage EÜR** erstellt – als Bildschirm-Report mit Zeilennummern, PDF und CSV. Grundlage sind die in
Dolibarr erfassten **Zahlungen** (Zuflussprinzip), nicht das Hauptbuch.

AuVo EÜR ist eine weiterentwickelte Fassung von
[dolibarr-eur](https://github.com/MichaelSalp/dolibarr-eur) von Michael Plas (Michi91), unter derselben
Lizenz (GPL-3.0-or-later). Siehe [Herkunft](#herkunft).

Passt zu [AuVo Rechnungsimport](https://github.com/auvo-erp/dolibarr-auvo-rechnungsimport) (Eingangsrechnungen
erfassen) und [AuVo Bankimport](https://github.com/auvo-erp/dolibarr-auvo-bankimport) (Zahlungen aus dem
Kontoauszug): Erst wenn die Zahlung in Dolibarr steht, zählt sie in der EÜR.

> [!WARNING]
> **Beta-Version – keine Gewähr, keine Haftung.**
> Dieses Modul kann Fehler enthalten. Es wird **ohne jede Gewährleistung für die Korrektheit,
> Vollständigkeit oder steuerliche Zulässigkeit** der Ergebnisse bereitgestellt. Eine **Haftung für Schäden**
> aus der Nutzung – insbesondere für fehlerhafte Steuererklärungen, Nachzahlungen, Zinsen oder Bußgelder – ist
> **ausgeschlossen, soweit gesetzlich zulässig**; es gelten die Gewährleistungs- und Haftungsausschlüsse der
> GPL-3.0 (Abschnitte 15 und 16).
>
> Das Modul ersetzt keine Steuerberatung und übermittelt nichts an ELSTER. Alle Werte vor der Übernahme in die
> Steuererklärung selbst prüfen; die Verantwortung für die Erklärung liegt allein beim Steuerpflichtigen.
>
> AuVo EÜR ist ein unabhängiges Modul und kein offizielles Produkt der Dolibarr Foundation.

## Funktionen

- **Anlage EÜR 2025 und 2026**: Betriebseinnahmen (Zeilen 12–23), Betriebsausgaben (2026: 24–76, inkl. der
  zweispaltigen Zeilen „abziehbar / nicht abziehbar“), Gewinnermittlung (2026: 77–98), Entnahmen und Einlagen
  (2026: 107/108). Jedes Steuerjahr nutzt das Formular seines Jahres.
- **Nach Zahlungen**: Jede Zahlung wird anteilig auf die Zeilen der bezahlten Rechnung verteilt; Netto und
  Umsatzsteuer werden getrennt. Berücksichtigt Teilzahlungen, Skonto, Gutschriften (erstattet oder verrechnet),
  Anzahlungen, Überzahlungen, Lieferantenrechnungen, Spesen, USt-Zahlungen, Sozialabgaben, Gehälter, Darlehen
  (nur Zinsen/Versicherung gewinnwirksam), sonstige Zahlungen und Spenden.
- **Zuordnung über Buchhaltungskonten**: Standardzuordnung für **SKR03 und SKR04** (246 Konten), in Dolibarr
  erweiterbar.
- **Umsatzsteuer**: Regelbesteuerung und **Kleinunternehmer (§ 19 UStG)**, einstellbar pro Jahr; der Status
  richtet sich nach dem Rechnungsdatum. Nicht abziehbare Vorsteuer (§ 15 Abs. 1a UStG) wird brutto in der
  jeweiligen Ausgabenzeile erfasst.
- **10-Tage-Regel** (§ 11 Abs. 1 Satz 2 EStG) für USt-Vorauszahlungen, beim Erstellen abfragbar, mit
  Dauerfristverlängerung.
- **Beliebiger Berichtszeitraum** (Jahr, Quartal, abweichendes Wirtschaftsjahr).
- **Manuelle Jahreswerte** für Beträge ohne Zahlungsfluss: AfA, Restbuchwerte, private Kfz-Nutzung,
  Homeoffice-Pauschale, Korrekturen der Gewinnermittlung.
- **Prüfungen**, damit kein Geld unbemerkt fehlt (siehe unten). Schlägt eine Prüfung fehl, ist der Report als
  „vorläufig“ gekennzeichnet.
- Drill-down von jeder Zeile bis zum einzelnen Zahlungsbeleg.

## Voraussetzungen

- Dolibarr **24.0** oder neuer, PHP 7.4 oder neuer
- Module **Buchhaltung** (Accounting) und **Rechnungen** (werden bei Aktivierung mit eingeschaltet)
- Kontenrahmen SKR03 oder SKR04 (liefert Dolibarr mit)

## Installation

**Variante A – ZIP über die Oberfläche**

1. `module_auvoeur-X.Y.Z.zip` aus den [Releases](https://github.com/auvo-erp/dolibarr-auvo-eur/releases)
   herunterladen (Dateinamen nicht ändern).
2. In Dolibarr: *Start → Einstellungen → Module → Externes Modul bereitstellen* → ZIP hochladen.

**Variante B – Git**

```bash
cd /pfad/zu/dolibarr/htdocs/custom
git clone https://github.com/auvo-erp/dolibarr-auvo-eur.git auvoeur
```

Der Ordner muss `auvoeur` heißen (Besitzer: Webserver-Benutzer, z. B. `www-data`).

**In beiden Fällen** müssen in `htdocs/conf/conf.php` beide Zeilen für eigene Module gesetzt sein
(oft nur auskommentiert):

```php
$dolibarr_main_url_root_alt='/custom';
$dolibarr_main_document_root_alt='/pfad/zu/dolibarr/htdocs/custom';
```

## Einrichtung

1. **Kontenrahmen laden**: *Buchhaltung → Einstellungen → Kontenplan* → SKR03 oder SKR04.
2. **Modul „AuVo EÜR“ aktivieren**: *Start → Einstellungen → Module*. Codes und Kontenzuordnung werden angelegt.
3. Wurde der Kontenrahmen erst nach der Aktivierung geladen: in den Moduleinstellungen
   **„Standardzuordnung laden“** (kann gefahrlos wiederholt werden).
4. **Belege kontieren**: Rechnungs- und Spesenzeilen brauchen ein Buchhaltungskonto
   (*Buchhaltung → Kontierung*, automatische Kontierung über hinterlegte Produkt-/Standardkonten).
   Nicht kontierte Beträge erscheinen unter „Nicht zugeordnet“.
5. **Einstellungen**: Kleinunternehmer-Jahre, Dauerfristverlängerung, Voreinstellung der 10-Tage-Regel.
6. **Rechte**: „EÜR anzeigen und exportieren“ und „Manuelle EÜR-Werte pflegen“ unter *Benutzer → Berechtigungen*.

Die Zuordnung Konto → EÜR-Code lässt sich unter *Buchhaltung → Einstellungen → Benutzerdefinierte Gruppen*
(Bericht „AUVOEUR“) ändern.

> Das Modul setzt `ACCOUNTING_ENABLE_MULTI_REPORT=1`, damit ein Konto zugleich einem EÜR-Code und anderen
> benutzerdefinierten Gruppen zugeordnet sein kann. Bereits bestehende eigene Gruppen bleiben erhalten. Zuordnungen,
> die danach in der Oberfläche angelegt werden, zeigt der Core-Bericht „Benutzerdefinierte Gruppierung“ jedoch
> nicht an (er liest nur die alte Einzelzuordnung). Wer diesen Bericht nutzt, sollte das vor der Aktivierung prüfen.

### Umstieg vom Modul „EÜR“ (dolibarr-eur)

AuVo EÜR läuft unabhängig vom ursprünglichen Modul: eigene Modulnummer (194207), eigene Einstellungen
(`AUVOEUR_…`), eigene Tabelle (`llx_auvoeur_manual`) und ein eigener Bericht für die Kontenzuordnung
(`AUVOEUR`). Beim **ersten Aktivieren** übernimmt es, was im Modul „EÜR“ eingerichtet war:

- die Einstellungen (Kleinunternehmer-Jahre, 10-Tage-Regel, Dauerfristverlängerung),
- alle Konten, die einem EÜR-Code zugeordnet waren, auch selbst ergänzte,
- die manuellen Jahreswerte.

Dabei wird nur ergänzt, nichts gelöscht; das Modul „EÜR“ und seine Daten bleiben unberührt. Danach kann es
deaktiviert und entfernt werden. Die Übernahme läuft einmal (Einstellung `AUVOEUR_TAKEOVER_DONE`).

## Nutzung

*Buchhaltung → EÜR (Anlage EÜR)*: Zeitraum wählen (Datumsfelder, Schnellwahl Jahr/Quartale), 10-Tage-Regel
ja/nein, dann

- **Anlage EÜR**: Zeilen mit Beträgen; Klick auf einen Code zeigt die einzelnen Zahlungen.
- **Prüfungen**: Ergebnis aller Prüfungen und Kassenabstimmung je Zahlungskanal.
- **Manuelle Werte**: Jahreswerte ohne Zahlungsfluss. Sie werden nur bei einem Zeitraum von genau zwölf Monaten
  eingerechnet.
- **PDF / CSV**: Export mit Zeitraum, Besteuerungsart, 10-Tage-Regel und Prüfungsergebnissen.

## Prüfungen

| Prüfung | Bedeutung |
|---|---|
| C0 | Für den aktiven Kontenrahmen existiert eine Kontenzuordnung |
| C1 | Summe der Zahlungen je Kanal = Summe aller Zuordnungen (auf den Cent) |
| C2 | Nicht zugeordnete Beträge (unkontierte Zeilen, Konten ohne EÜR-Code, Zahlungen ohne Rechnung) |
| C3 | Belege, deren Zeilen nicht zur Belegsumme passen |
| C4 | Bankbuchungen ohne Zahlungsbeleg (würden sonst fehlen) |
| C5 | Konten, die mehreren EÜR-Codes zugeordnet sind |
| C6 | Geringwertige Wirtschaftsgüter über 800 € netto je Stück, auch bei Kleinunternehmern (Hinweis) |
| C7 | Anlagenkauf ohne eingetragene AfA bzw. Teilzeitraum ohne Jahreswerte (Hinweis) |
| C8 | Belege in Fremdwährung (Hinweis) |
| C9 | Kleinunternehmer-Einstellung passt nicht zur Firmeneinstellung (Hinweis) |
| C10 | Belege mit Konten eines anderen Kontenrahmens als dem aktiven |
| C11 | Für das Steuerjahr liegt kein Formular vor, es wird das eines anderen Jahres verwendet (Hinweis) |

## Grenzen

- **Keine AfA-Berechnung** und keine Anlage AVEÜR: Abschreibungen und Restbuchwerte als manuelle Werte eintragen.
  Das gilt auch für Computerhardware und Software mit einjähriger Nutzungsdauer: als Anlagenkauf kontieren und
  die AfA als manuellen Wert eintragen (Zeile 33, Software Zeile 32).
- Die 10-Tage-Regel wird nur auf USt-Zahlungen angewendet. Andere regelmäßig wiederkehrende Zahlungen zum
  Jahreswechsel (Miete, Versicherungen) zählen im Jahr der Zahlung.
- Nicht abgedeckt: § 13b Reverse Charge (Zeile 16 nur über Konten), Sammelposten und § 7g (nur manuell),
  Einlage privater Wirtschaftsgüter, Anlagen SZ/LuF/AVSE, Land- und Forstwirtschaft (2026: Zeilen 14 und 25–27).
  Zeile 13 (2026, nachrichtlich) nur als manueller Wert.
- Keine ELSTER-Übermittlung; die Werte werden manuell in Mein ELSTER übertragen.
- Formulare für **2025** und **2026**; andere Jahre verwenden das nächstgelegene Formular (Hinweis C11).
- Wird eine Gutschrift oder Anzahlung erst später mit einer Rechnung verrechnet, verteilt der Report frühere
  Zahlungen dieser Rechnung neu (Netto/USt verschieben sich, der Gewinn bleibt gleich). Das exportierte PDF/CSV
  als Nachweis der abgegebenen Erklärung aufbewahren.

## Neues Formularjahr

Zeilennummern und -texte ändern sich jährlich. Für ein neues Jahr die Datei des Vorjahres nach
`forms/JJJJ.php` kopieren und an den BMF-Vordruck anpassen; am Kopf der Datei die Quelle und die Änderungen
gegenüber dem Vorjahr nennen (siehe `forms/2026.php`). Die Codes behalten ihre Namen, auch wenn sich die Zeile
ändert (manuelle Werte sind unter dem Code gespeichert). `tests/forms-tests.php` prüft die Formulardateien. Die Kontenzuordnung bleibt unverändert, weil Konten auf stabile
Codes (z. B. `A_TELEKOM`) zeigen und nur die Formulardatei Codes auf Zeilen abbildet.

## Entwicklung und Tests

Bei jedem Push prüft die GitHub-CI die PHP-Syntax, ob die deutsche und englische Sprachdatei dieselben
Schlüssel haben, und führt `php tests/forms-tests.php` aus (ohne Dolibarr): Jeder Code zeigt auf eine Zeile
seines Formulars, Summen nutzen nur vorhandene Zeilen, alle Codes der Kontenzuordnung stehen in jedem
Formular, und das Formular 2026 entspricht dem amtlichen Vordruck.

Aus dem ursprünglichen Modul stammen `test/seed.php` und `test/check.php`: `seed.php` legt auf einer
**frischen, leeren** Dolibarr-Datenbank eine deutsche Testfirma mit SKR03/SKR04 und einem Testdatensatz an,
`check.php` prüft die Berechnung gegen von Hand gerechnete Werte.

```bash
php htdocs/custom/auvoeur/test/seed.php     # nur auf einer frischen Installation
php htdocs/custom/auvoeur/test/check.php    # Exit-Code 0 = alle Prüfungen bestanden
```

**`seed.php` niemals auf einer produktiven Instanz ausführen.**

Das Release-ZIP entsteht automatisch, sobald ein Tag `vX.Y.Z` gepusht wird; der Tag muss zur Modulversion
passen. `test/` und `tests/` sind nicht im ZIP.

## Herkunft

AuVo EÜR beruht auf [dolibarr-eur](https://github.com/MichaelSalp/dolibarr-eur) **1.1.2** von
**Michael Plas (Michi91)**, veröffentlicht unter der GPL-3.0-or-later. Die Git-Historie des ursprünglichen
Moduls ist in diesem Repository enthalten. Geändert von auvo-design (ab 1.2.0, siehe [ChangeLog](ChangeLog.md)):
eigener Modulname und eigene Modulnummer, eigene Bezeichner in Datenbank und Einstellungen, Übernahme der
Daten aus dem ursprünglichen Modul, Formular 2026, CI.

## Autoren

- Michael Plas (Michi91) – ursprüngliches Modul dolibarr-eur
- auvo-design – AuVo EÜR

Fehler und Wünsche bitte als [GitHub-Issue](https://github.com/auvo-erp/dolibarr-auvo-eur/issues) melden.

## Lizenz

GPL-3.0-or-later, siehe [LICENSE](LICENSE). Die Software wird ohne Gewährleistung bereitgestellt; Haftung
ausgeschlossen, soweit gesetzlich zulässig (siehe Hinweis oben).
