<?php
/* Copyright (C) 2026 Michael Plas (Michi91)
 * Copyright (C) 2026 auvo-design <r.vogel@auvo-design.de> (AuVo EÜR, modified version)
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 3 of the License, or
 * (at your option) any later version.
 */

/**
 * Anlage EÜR 2026: line layout and code → line mapping.
 *
 * Source: BMF, Vordruck "Anlage EÜR 2026" (BMF-Schreiben 01.09.2026, IV C 6 - S 2142/00024/010/001) and
 * "Anleitung zur Anlage EÜR 2026" (Version 2.5.1.1, August 2026).
 *
 * Changes compared with 2025:
 *  - Line 13 (Kleinunternehmer, "davon" nicht steuerbare Umsätze etc.) is entered for information only, not added.
 *  - Lines 25 to 28 (Land- und Forstwirte, Übertrag) are new; the expenses move down: Waren 27 → 29, all further
 *    lines up to "Übrige unbeschränkt abziehbare Betriebsausgaben" by one (60 → 61).
 *  - Beschränkt abziehbare Betriebsausgaben and Kfz 62–74 → 63–75, Summe Betriebsausgaben 75 → 76.
 *  - Gewinnermittlung 76–97 → 77–98 (Investitionsabzugsbeträge now from 2023, 2024 and 2025).
 *  - Entnahmen/Einlagen 106/107 → 107/108.
 * The codes keep their names across years: a manual value with code G_78 (named after its 2025 line) is line 79 here.
 *
 * Format: see forms/2025.php.
 */

return array(
	'year' => 2026,
	'codes' => array(
		// 1. Betriebseinnahmen
		'E_KU'           => array('line' => 12),
		'E_KU_DAVON'     => array('line' => 13),
		'E_UMS_STPFL'    => array('line' => 15, 'ku_line' => 12),
		'E_UMS_FREI'     => array('line' => 16, 'ku_line' => 12),
		'E_UST'          => array('line' => 17),
		'E_UST_ERST'     => array('line' => 18),
		'E_AV_VERK'      => array('line' => 19),
		'E_KFZ_PRIV'     => array('line' => 20),
		'E_ENTN_SONST'   => array('line' => 21),
		'E_RUECKL'       => array('line' => 22),
		// 2. Betriebsausgaben
		'A_PAUSCH'       => array('line' => 24),
		'A_WAREN'        => array('line' => 29),
		'A_FREMDL'       => array('line' => 30),
		'A_PERSONAL'     => array('line' => 31),
		'A_AFA_GRUND'    => array('line' => 32),
		'A_AFA_IMMAT'    => array('line' => 33),
		'A_AFA_BEW'      => array('line' => 34),
		'A_SONDER_AFA'   => array('line' => 35),
		'A_7G_HERAB'     => array('line' => 36),
		'A_GWG'          => array('line' => 37),
		'A_SAMMELP'      => array('line' => 38),
		'A_RESTBW'       => array('line' => 39),
		'A_RAUM'         => array('line' => 40),
		'A_DOPPHH'       => array('line' => 41),
		'A_GRUNDST'      => array('line' => 42),
		'A_TELEKOM'      => array('line' => 44),
		'A_REISE'        => array('line' => 45),
		'A_FORTB'        => array('line' => 46),
		'A_BERATUNG'     => array('line' => 47),
		'A_MIETE_BEW'    => array('line' => 48),
		'A_ERHALT'       => array('line' => 49),
		'A_BEITRAEGE'    => array('line' => 50),
		'A_EDV'          => array('line' => 51),
		'A_ARBEITSM'     => array('line' => 52),
		'A_ENTSORG'      => array('line' => 53),
		'A_TRANSPORT'    => array('line' => 54),
		'A_WERBUNG'      => array('line' => 55),
		'A_ZINS_AV'      => array('line' => 56),
		'A_ZINS'         => array('line' => 57),
		'A_VST'          => array('line' => 58),
		'A_UST_FA'       => array('line' => 59),
		'A_RUECKL'       => array('line' => 60),
		'A_UEBRIGE'      => array('line' => 61),
		'A_GESCH_ABZ'    => array('line' => 63),
		'A_GESCH_NABZ'   => array('line' => 63, 'col' => 'nabz', 'gross' => 1),
		'A_BEWIRT'       => array('line' => 64, 'split' => array('abz' => 0.7, 'nabz' => 0.3)),
		// Bewirtung: input VAT stays deductible also for the non-deductible 30 % (§ 15 Abs. 1a Satz 2 UStG)
		'A_BEWIRT_NABZ'  => array('line' => 64, 'col' => 'nabz'),
		'A_VERPFL'       => array('line' => 65),
		'A_ARBZI'        => array('line' => 66),
		'A_ARBZI_NABZ'   => array('line' => 66, 'col' => 'nabz', 'gross' => 1),
		'A_HOMEOFFICE'   => array('line' => 67),
		'A_SONST_BESCHR' => array('line' => 68),
		'A_SONST_NABZ'   => array('line' => 68, 'col' => 'nabz', 'gross' => 1),
		'A_KFZ_LEAS'     => array('line' => 69),
		'A_KFZ_STEUVERS' => array('line' => 70),
		'A_KFZ_SONST'    => array('line' => 71),
		'A_FREMDFZG'     => array('line' => 72),
		'A_KFZ_WEGE'     => array('line' => 73),
		'A_KFZ_EPAUSCH'  => array('line' => 74),
		'A_NABZ'         => array('line' => 75),
		// 3. Ermittlung des Gewinns (manual corrections; code names from the 2025 lines, see above)
		'G_78' => array('line' => 79), 'G_79' => array('line' => 80), 'G_80' => array('line' => 81),
		'G_81' => array('line' => 82), 'G_82' => array('line' => 83), 'G_83' => array('line' => 84),
		'G_84' => array('line' => 85), 'G_85' => array('line' => 86), 'G_86' => array('line' => 87),
		'G_87' => array('line' => 88), 'G_88' => array('line' => 89), 'G_89' => array('line' => 90),
		'G_91' => array('line' => 92), 'G_96' => array('line' => 97),
		// 5. Entnahmen und Einlagen
		'P_ENTNAHME'     => array('line' => 107),
		'P_EINLAGE'      => array('line' => 108),
		// neutral, not on the form
		'N_AV_KAUF'      => array(),
		'N_DARLEHEN'     => array(),
		'N_TRANSIT'      => array(),
	),
	'lines' => array(
		12 => array('Betriebseinnahmen als umsatzsteuerlicher Kleinunternehmer', 'E'),
		// For information only ("davon"), not part of the sum
		13 => array('davon nicht steuerbare Umsätze sowie Umsätze nach § 19 Abs. 2 Satz 1 Nr. 1 und 2 sowie Satz 2 UStG (nachrichtlich)', 'E', 'manual' => 1),
		15 => array('Umsatzsteuerpflichtige Betriebseinnahmen', 'E'),
		16 => array('Umsatzsteuerfreie, nicht umsatzsteuerbare Betriebseinnahmen, § 13b UStG', 'E'),
		17 => array('Vereinnahmte Umsatzsteuer sowie Umsatzsteuer auf unentgeltliche Wertabgaben', 'E'),
		18 => array('Vom Finanzamt erstattete und ggf. verrechnete Umsatzsteuer', 'E'),
		19 => array('Veräußerung oder Entnahme von Anlagevermögen', 'E'),
		20 => array('Private Kfz-Nutzung', 'E', 'manual' => 1),
		21 => array('Sonstige Sach-, Nutzungs- und Leistungsentnahmen', 'E', 'manual' => 1),
		22 => array('Auflösung von Rücklagen und/oder Ausgleichsposten', 'E', 'manual' => 1),
		23 => array('Summe Betriebseinnahmen', 'E', 'sum' => array(12 => 1, 15 => 1, 16 => 1, 17 => 1, 18 => 1, 19 => 1, 20 => 1, 21 => 1, 22 => 1)),

		24 => array('Betriebsausgabenpauschale für bestimmte Berufsgruppen', 'A', 'manual' => 1),
		29 => array('Waren, Rohstoffe und Hilfsstoffe einschließlich der Nebenkosten', 'A'),
		30 => array('Bezogene Fremdleistungen', 'A'),
		31 => array('Ausgaben für eigenes Personal', 'A'),
		32 => array('AfA auf Grundstücke/grundstücksgleiche Rechte', 'A', 'manual' => 1),
		33 => array('AfA auf immaterielle Wirtschaftsgüter', 'A', 'manual' => 1),
		34 => array('AfA auf bewegliche Wirtschaftsgüter', 'A', 'manual' => 1),
		35 => array('Sonderabschreibungen nach § 7b EStG und § 7g Abs. 5 und 6 EStG', 'A', 'manual' => 1),
		36 => array('Herabsetzungsbeträge nach § 7g Abs. 2 Satz 3 EStG', 'A', 'manual' => 1),
		37 => array('Aufwendungen für geringwertige Wirtschaftsgüter nach § 6 Abs. 2 EStG', 'A'),
		38 => array('Auflösung Sammelposten nach § 6 Abs. 2a EStG', 'A', 'manual' => 1),
		39 => array('Restbuchwerte der ausgeschiedenen Anlagegüter', 'A', 'manual' => 1),
		40 => array('Miete/Pacht für Geschäftsräume und betrieblich genutzte Grundstücke', 'A'),
		41 => array('Aufwendungen für doppelte Haushaltsführung', 'A'),
		42 => array('Sonstige Aufwendungen für betrieblich genutzte Grundstücke', 'A'),
		44 => array('Aufwendungen für Telekommunikation', 'A'),
		45 => array('Übernachtungs- und Reisenebenkosten bei Geschäftsreisen', 'A'),
		46 => array('Fortbildungskosten (ohne Reisekosten)', 'A'),
		47 => array('Kosten für Rechts- und Steuerberatung, Buchführung', 'A'),
		48 => array('Miete/Leasing für bewegliche Wirtschaftsgüter (ohne Kfz)', 'A'),
		49 => array('Erhaltungsaufwendungen (ohne Gebäude und Kfz)', 'A'),
		50 => array('Beiträge, Gebühren, Abgaben und Versicherungen (ohne Gebäude und Kfz)', 'A'),
		51 => array('Laufende EDV-Kosten', 'A'),
		52 => array('Arbeitsmittel (z. B. Bürobedarf, Porto, Fachliteratur)', 'A'),
		53 => array('Kosten für Abfallbeseitigung und Entsorgung', 'A'),
		54 => array('Kosten für Verpackung und Transport', 'A'),
		55 => array('Werbekosten', 'A'),
		56 => array('Schuldzinsen zur Finanzierung von Anlagevermögen', 'A'),
		57 => array('Übrige Schuldzinsen', 'A'),
		58 => array('Gezahlte und nach § 15 UStG abziehbare Vorsteuerbeträge', 'A'),
		59 => array('An das Finanzamt gezahlte und ggf. verrechnete Umsatzsteuer', 'A'),
		60 => array('Rücklagen, stille Reserven und/oder Ausgleichsposten', 'A', 'manual' => 1),
		61 => array('Übrige unbeschränkt abziehbare Betriebsausgaben', 'A'),
		63 => array('Geschenke', 'A', 'twocol' => 1),
		64 => array('Bewirtungsaufwendungen', 'A', 'twocol' => 1),
		65 => array('Verpflegungsmehraufwendungen', 'A'),
		66 => array('Aufwendungen für ein häusliches Arbeitszimmer', 'A', 'twocol' => 1),
		67 => array('Tagespauschale für die Tätigkeit in der häuslichen Wohnung', 'A', 'manual' => 1),
		68 => array('Sonstige beschränkt abziehbare Betriebsausgaben', 'A', 'twocol' => 1),
		69 => array('Kfz: Leasingkosten', 'A'),
		70 => array('Kfz: Steuern, Versicherungen und Maut', 'A'),
		71 => array('Sonstige tatsächliche Fahrtkosten ohne AfA und Zinsen', 'A'),
		72 => array('Fahrtkosten für nicht zum Betriebsvermögen gehörende Fahrzeuge', 'A'),
		73 => array('Fahrtkosten Wohnung – erste Betriebsstätte (Kürzung, abzüglich)', 'A', 'manual' => 1),
		74 => array('Mindestens abziehbare Fahrtkosten (Entfernungspauschale)', 'A', 'manual' => 1),
		75 => array('Nicht abziehbare Beträge (abzüglich)', 'A', 'manual' => 1),
		76 => array('Summe Betriebsausgaben', 'A', 'sum' => array(
			24 => 1, 29 => 1, 30 => 1, 31 => 1, 32 => 1, 33 => 1, 34 => 1, 35 => 1, 36 => 1, 37 => 1, 38 => 1, 39 => 1,
			40 => 1, 41 => 1, 42 => 1, 44 => 1, 45 => 1, 46 => 1, 47 => 1, 48 => 1, 49 => 1, 50 => 1, 51 => 1,
			52 => 1, 53 => 1, 54 => 1, 55 => 1, 56 => 1, 57 => 1, 58 => 1, 59 => 1, 60 => 1, 61 => 1,
			63 => 1, 64 => 1, 65 => 1, 66 => 1, 67 => 1, 68 => 1, 69 => 1, 70 => 1, 71 => 1, 72 => 1,
			73 => -1, 74 => 1, 75 => -1)),

		77 => array('Summe der Betriebseinnahmen (Übertrag aus Zeile 23)', 'G', 'sum' => array(23 => 1)),
		78 => array('abzüglich Summe der Betriebsausgaben (Übertrag aus Zeile 76)', 'G', 'sum' => array(76 => 1)),
		79 => array('abzüglich steuerfreier Einnahmen nach § 3 Nr. 26, 26a, 26b EStG', 'G', 'manual' => 1),
		80 => array('abzüglich steuerfreier Einnahmen nach § 3 EStG (übrige)', 'G', 'manual' => 1),
		81 => array('abzüglich steuerfreier Einnahmen nach § 3a EStG', 'G', 'manual' => 1),
		82 => array('zuzüglich nicht abziehbarer BA i. Z. m. § 3 Nr. 26, 26a, 26b EStG', 'G', 'manual' => 1),
		83 => array('zuzüglich nicht abziehbarer BA nach § 3c Abs. 1 EStG', 'G', 'manual' => 1),
		84 => array('zuzüglich nicht abziehbarer BA nach § 3c Abs. 4 EStG', 'G', 'manual' => 1),
		85 => array('zuzüglich Hinzurechnung Investitionsabzugsbeträge § 7g EStG aus 2023', 'G', 'manual' => 1),
		86 => array('zuzüglich Hinzurechnung Investitionsabzugsbeträge § 7g EStG aus 2024', 'G', 'manual' => 1),
		87 => array('zuzüglich Hinzurechnung Investitionsabzugsbeträge § 7g EStG aus 2025', 'G', 'manual' => 1),
		88 => array('zuzüglich Gewinnzuschlag nach § 6c i. V. m. § 6b Abs. 7 und 10 EStG', 'G', 'manual' => 1),
		89 => array('abzüglich Investitionsabzugsbeträge nach § 7g Abs. 1 EStG', 'G', 'manual' => 1),
		90 => array('Hinzurechnungen und Abrechnungen bei Wechsel der Gewinnermittlungsart (+/−)', 'G', 'manual' => 1),
		91 => array('Übertrag (Summe/Differenz Zeilen 77 bis 90)', 'G', 'sum' => array(
			77 => 1, 78 => -1, 79 => -1, 80 => -1, 81 => -1, 82 => 1, 83 => 1, 84 => 1,
			85 => 1, 86 => 1, 87 => 1, 88 => 1, 89 => -1, 90 => 1)),
		92 => array('Ergebnisanteile aus Beteiligungen an Personengesellschaften (+/−)', 'G', 'manual' => 1),
		93 => array('Korrigierter Gewinn/Verlust', 'G', 'sum' => array(91 => 1, 92 => 1)),
		96 => array('Steuerpflichtiger Gewinn/Verlust vor Anwendung des § 4 Abs. 4a EStG', 'G', 'sum' => array(93 => 1)),
		97 => array('Hinzurechnungsbetrag nach § 4 Abs. 4a EStG', 'G', 'manual' => 1),
		98 => array('Steuerpflichtiger Gewinn/Verlust', 'G', 'sum' => array(96 => 1, 97 => 1)),

		107 => array('Entnahmen einschließlich Sach-, Leistungs- und Nutzungsentnahmen', 'P'),
		108 => array('Einlagen einschließlich Sach-, Leistungs- und Nutzungseinlagen', 'P'),
	),
);
