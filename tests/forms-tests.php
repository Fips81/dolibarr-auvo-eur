<?php
/* Copyright (C) 2026 auvo-design <r.vogel@auvo-design.de>
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 3 of the License, or
 * (at your option) any later version.
 */

/**
 * Consistency of the form files forms/YYYY.php, without Dolibarr: php tests/forms-tests.php
 *
 * Every code points to a line of its form, sums only use lines that exist and come before them, the codes of the
 * account mapping (sql/data_auvoeur.sql) exist in every form, codes stay the same across years, and the 2026 layout
 * matches the official form (BMF-Schreiben 01.09.2026).
 */

$fail = 0;
$count = 0;
function check($label, $ok)
{
	global $fail, $count;
	$count++;
	if (!$ok) {
		$fail++;
		echo "FAIL: $label\n";
	}
}

$dir = dirname(__DIR__);
$forms = array();
foreach (glob($dir.'/forms/*.php') as $file) {
	$form = include $file;
	$forms[(int) basename($file, '.php')] = $form;
	check(basename($file).': year matches file name', (int) $form['year'] === (int) basename($file, '.php'));
}
ksort($forms);
check('at least the forms 2025 and 2026', isset($forms[2025], $forms[2026]));

// Codes of the account mapping (categories of report AUVOEUR)
preg_match_all("/SELECT r\\.rowid, '([A-Z0-9_]+)'/", (string) file_get_contents($dir.'/sql/data_auvoeur.sql'), $m);
$mappedCodes = array_unique($m[1]);
check('mapping file defines codes', count($mappedCodes) > 30);

foreach ($forms as $year => $form) {
	$lines = $form['lines'];
	foreach ($form['codes'] as $code => $def) {
		if (!empty($def['line'])) {
			check("$year: code $code points to an existing line ({$def['line']})", isset($lines[$def['line']]));
			check("$year: code $code does not point to a sum line", empty($lines[$def['line']]['sum']));
		}
		if (!empty($def['split'])) {
			check("$year: split of $code adds up to 1", abs(array_sum($def['split']) - 1) < 1e-9);
		}
		if (($def['col'] ?? '') === 'nabz' || !empty($def['split'])) {
			check("$year: code $code with a second column is on a two-column line", !empty($lines[$def['line']]['twocol']));
		}
	}
	$seen = array();
	foreach ($lines as $line => $def) {
		check("$year: line $line has a label and a section", is_string($def[0] ?? null) && $def[0] !== '' && in_array($def[1] ?? '', array('E', 'A', 'G', 'P'), true));
		foreach ($def['sum'] ?? array() as $l => $sign) {
			check("$year: sum line $line uses line $l defined before it", isset($seen[$l]));
			check("$year: sum line $line has sign +1/-1 for $l", $sign === 1 || $sign === -1);
		}
		$seen[$line] = true;
	}
	foreach ($mappedCodes as $code) {
		check("$year: mapped code $code is in the form", array_key_exists($code, $form['codes']));
	}
}

// Codes stay the same from one year to the next (manual values are stored by code)
$years = array_keys($forms);
for ($i = 1; $i < count($years); $i++) {
	$prev = $forms[$years[$i - 1]]['codes'];
	$cur = $forms[$years[$i]]['codes'];
	foreach (array_keys($prev) as $code) {
		check("code $code of {$years[$i - 1]} still exists in {$years[$i]}", array_key_exists($code, $cur));
	}
}

// 2026 against the official form
$f = $forms[2026] ?? array('codes' => array(), 'lines' => array());
$expect = array(
	'E_KU' => 12, 'E_KU_DAVON' => 13, 'E_UMS_STPFL' => 15, 'E_UST' => 17, 'E_UST_ERST' => 18, 'A_PAUSCH' => 24,
	'A_WAREN' => 29, 'A_FREMDL' => 30, 'A_PERSONAL' => 31, 'A_AFA_GRUND' => 32, 'A_SONDER_AFA' => 35, 'A_GWG' => 37,
	'A_RAUM' => 40, 'A_GRUNDST' => 42, 'A_TELEKOM' => 44, 'A_BERATUNG' => 47, 'A_EDV' => 51, 'A_ARBEITSM' => 52,
	'A_WERBUNG' => 55, 'A_ZINS' => 57, 'A_VST' => 58, 'A_UST_FA' => 59, 'A_UEBRIGE' => 61, 'A_GESCH_ABZ' => 63,
	'A_BEWIRT' => 64, 'A_VERPFL' => 65, 'A_ARBZI' => 66, 'A_HOMEOFFICE' => 67, 'A_SONST_BESCHR' => 68,
	'A_KFZ_LEAS' => 69, 'A_FREMDFZG' => 72, 'A_KFZ_WEGE' => 73, 'A_KFZ_EPAUSCH' => 74, 'A_NABZ' => 75,
	'G_78' => 79, 'G_84' => 85, 'G_89' => 90, 'G_91' => 92, 'G_96' => 97, 'P_ENTNAHME' => 107, 'P_EINLAGE' => 108,
);
foreach ($expect as $code => $line) {
	check("2026: $code in line $line", ($f['codes'][$code]['line'] ?? null) === $line);
}
foreach (array(23 => 'Summe Betriebseinnahmen', 76 => 'Summe Betriebsausgaben', 91 => 'Übertrag', 93 => 'Korrigierter Gewinn/Verlust', 98 => 'Steuerpflichtiger Gewinn/Verlust') as $line => $label) {
	check("2026: line $line is \"$label\"", strpos($f['lines'][$line][0] ?? '', $label) === 0 && !empty($f['lines'][$line]['sum']));
}
check('2026: line 13 (nachrichtlich) is not part of the income sum', !isset($f['lines'][23]['sum'][13]));
check('2026: income sum has lines 12 and 15 to 22', array_keys($f['lines'][23]['sum'] ?? array()) == array(12, 15, 16, 17, 18, 19, 20, 21, 22));
check('2026: profit uses line 76 for the expenses', ($f['lines'][78]['sum'] ?? null) === array(76 => 1));

// A small calculation on 2026: income 1000 (KU), expenses 300 (Waren) + 100 (Bewirtung 70/30) + manual 13 (not added)
$values = array('E_KU' => 1000, 'A_WAREN' => 300, 'A_BEWIRT' => 100, 'E_KU_DAVON' => 50);
$out = array();
foreach ($f['lines'] as $line => $def) {
	$out[$line] = array('abz' => 0.0, 'nabz' => 0.0);
}
foreach ($values as $code => $v) {
	$def = $f['codes'][$code];
	if (!empty($def['split'])) {
		$out[$def['line']]['abz'] += round($v * $def['split']['abz'], 2);
		$out[$def['line']]['nabz'] += round($v - round($v * $def['split']['abz'], 2), 2);
	} else {
		$out[$def['line']]['abz'] += $v;
	}
}
foreach ($f['lines'] as $line => $def) {
	if (!empty($def['sum'])) {
		$s = 0;
		foreach ($def['sum'] as $l => $sign) {
			$s += $sign * $out[$l]['abz'];
		}
		$out[$line]['abz'] = round($s, 2);
	}
}
check('2026 calculation: Summe Betriebseinnahmen 1000', $out[23]['abz'] == 1000);
check('2026 calculation: Summe Betriebsausgaben 370', $out[76]['abz'] == 370);
check('2026 calculation: Bewirtung nicht abziehbar 30', $out[64]['nabz'] == 30);
check('2026 calculation: Gewinn 630', $out[98]['abz'] == 630);

echo ($fail ? "$fail of $count checks FAILED\n" : "All $count checks passed\n");
exit($fail ? 1 : 0);
