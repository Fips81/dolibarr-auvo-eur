<?php
/* Copyright (C) 2026 Michael Plas (Michi91)
 * Copyright (C) 2026 auvo-design <r.vogel@auvo-design.de>
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 3 of the License, or
 * (at your option) any later version.
 *
 * Modified by auvo-design: own module name, number and identifiers (AuVo EÜR),
 * takeover of the settings of the original module "EÜR" (dolibarr-eur).
 */

/**
 * \file    auvoeur/core/modules/modAuvoEur.class.php
 * \ingroup auvoeur
 * \brief   Descriptor of module AuVo EÜR (Einnahmenüberschussrechnung, Anlage EÜR)
 */
include_once DOL_DOCUMENT_ROOT.'/core/modules/DolibarrModules.class.php';

/**
 * Module descriptor for AuVo EÜR
 */
class modAuvoEur extends DolibarrModules
{
	/**
	 * @param DoliDB $db Database handler
	 */
	public function __construct($db)
	{
		global $conf;

		$this->db = $db;
		$this->numero = 194207; // ID block 194202-194211 reserved for AuVo Design (wiki.dolibarr.org, List of modules id).
		$this->rights_class = 'auvoeur';
		$this->family = "financial";
		$this->module_position = '65';
		$this->name = preg_replace('/^mod/i', '', get_class($this));
		$this->description = "ModuleAuvoEurDesc";
		$this->descriptionlong = "ModuleAuvoEurDesc";
		$this->editor_name = 'auvo-design';
		$this->editor_url = 'https://auvo-design.de';
		$this->version = '1.2.0';
		$this->const_name = 'MAIN_MODULE_'.strtoupper($this->name);
		$this->picto = 'accounting';

		$this->module_parts = array();
		$this->dirs = array("/auvoeur/temp");
		$this->config_page_url = array("setup.php@auvoeur");

		// The mapping tables (llx_c_accounting_*) only exist once the accountancy module is active
		$this->depends = array('modAccounting', 'modFacture');
		$this->requiredby = array();
		$this->conflictwith = array();
		$this->langfiles = array("auvoeur@auvoeur");
		$this->phpmin = array(7, 4);
		$this->need_dolibarr_version = array(24, 0);

		// The EÜR mapping lives in the n:m table so it does not steal fk_accounting_category from other reports
		$this->const = array(
			1 => array('ACCOUNTING_ENABLE_MULTI_REPORT', 'chaine', '1', 'Required by module AuVo EÜR', 0, 'current', 0),
			2 => array('AUVOEUR_ZEHNTAGE_DEFAULT', 'chaine', '1', 'EÜR: 10-Tage-Regel standardmäßig anwenden', 0, 'current', 0),
		);

		if (!isModEnabled("auvoeur")) {
			$conf->auvoeur = new stdClass();
			$conf->auvoeur->enabled = 0;
		}

		$this->tabs = array();
		$this->dictionaries = array();
		$this->boxes = array();
		$this->cronjobs = array();

		$this->rights = array();
		$r = 0;
		$this->rights[$r][0] = $this->numero.sprintf('%02d', $r * 10 + 1);
		$this->rights[$r][1] = 'EÜR anzeigen und exportieren';
		$this->rights[$r][4] = 'report';
		$this->rights[$r][5] = 'read';
		$r++;
		$this->rights[$r][0] = $this->numero.sprintf('%02d', $r * 10 + 1);
		$this->rights[$r][1] = 'Manuelle EÜR-Werte pflegen';
		$this->rights[$r][4] = 'report';
		$this->rights[$r][5] = 'write';
		$r++;

		$this->menu = array();
		$r = 0;
		$this->menu[$r++] = array(
			'fk_menu' => 'fk_mainmenu=accountancy',
			'type' => 'left',
			'titre' => 'MenuEur',
			'prefix' => img_picto('', 'accounting', 'class="pictofixedwidth valignmiddle paddingright"'),
			'mainmenu' => 'accountancy',
			'leftmenu' => 'auvoeur',
			'url' => '/auvoeur/eur_report.php',
			'langs' => 'auvoeur@auvoeur',
			'position' => 1000 + $r,
			'enabled' => "isModEnabled('auvoeur')",
			'perms' => '$user->hasRight("auvoeur", "report", "read")',
			'target' => '',
			'user' => 0,
		);
	}

	/**
	 * @param string $options Options when enabling module ('', 'noboxes')
	 * @return int 1 if OK, <=0 if KO
	 */
	public function init($options = '')
	{
		$result = $this->_load_tables('/auvoeur/sql/');
		if ($result < 0) {
			return -1;
		}

		$this->takeOverFromEur();

		$this->remove($options);

		return $this->_init(array(), $options);
	}

	/**
	 * @param string $options Options when disabling module ('', 'noboxes')
	 * @return int 1 if OK, <=0 if KO
	 */
	public function remove($options = '')
	{
		return $this->_remove(array(), $options);
	}

	/**
	 * Take over what was set up in the original module "EÜR" (dolibarr-eur), once per entity: the settings, the
	 * accounts assigned to its EÜR codes (accounting report EUR) and the manual year values. Only adds, never
	 * deletes or overwrites; the original module and its data stay untouched.
	 *
	 * @return void
	 */
	private function takeOverFromEur()
	{
		global $conf;

		$entity = (int) $conf->entity;
		if (getDolGlobalString('AUVOEUR_TAKEOVER_DONE')) {
			return;
		}
		require_once DOL_DOCUMENT_ROOT.'/core/lib/admin.lib.php';
		$p = $this->db->prefix();
		$found = false;

		// Settings (only those not set here yet)
		foreach (array('KU_YEARS', 'ZEHNTAGE_DEFAULT', 'USTVA_DAUERFRIST') as $name) {
			$old = getDolGlobalString('EUR_'.$name);
			if ($old !== '' && getDolGlobalString('AUVOEUR_'.$name) === '') {
				dolibarr_set_const($this->db, 'AUVOEUR_'.$name, $old, 'chaine', 0, 'Übernommen aus Modul EÜR', $entity);
				$found = true;
			}
		}

		// Account mapping: every account of an EUR code is also assigned to the same code of AUVOEUR
		$resql = $this->db->query("SELECT rowid FROM ".$p."c_accounting_report WHERE code = 'EUR' AND entity = ".$entity);
		if ($resql && $this->db->fetch_object($resql)) {
			$sql = "INSERT INTO ".$p."accounting_category_account (fk_accounting_category, fk_accounting_account)";
			$sql .= " SELECT cn.rowid, ca.fk_accounting_account FROM ".$p."accounting_category_account as ca";
			$sql .= " INNER JOIN ".$p."c_accounting_category as co ON co.rowid = ca.fk_accounting_category";
			$sql .= " INNER JOIN ".$p."c_accounting_report as ro ON ro.rowid = co.fk_report AND ro.code = 'EUR' AND ro.entity = ".$entity;
			$sql .= " INNER JOIN ".$p."c_accounting_report as rn ON rn.code = 'AUVOEUR' AND rn.entity = ".$entity;
			$sql .= " INNER JOIN ".$p."c_accounting_category as cn ON cn.fk_report = rn.rowid AND cn.code = co.code AND cn.entity = ".$entity;
			$sql .= " WHERE NOT EXISTS (SELECT 1 FROM ".$p."accounting_category_account as x WHERE x.fk_accounting_category = cn.rowid AND x.fk_accounting_account = ca.fk_accounting_account)";
			if (!$this->db->query($sql)) {
				dol_syslog('AuVo EÜR: takeover of the account mapping failed: '.$this->db->lasterror(), LOG_WARNING);
			}
			$found = true;
		}

		// Manual year values
		$resql = $this->db->query("SHOW TABLES LIKE '".$this->db->escape($p."eur_manual")."'");
		if ($resql && $this->db->num_rows($resql) > 0) {
			$sql = "INSERT INTO ".$p."auvoeur_manual (entity, year, code, amount, note)";
			$sql .= " SELECT o.entity, o.year, o.code, o.amount, o.note FROM ".$p."eur_manual as o WHERE o.entity = ".$entity;
			$sql .= " AND NOT EXISTS (SELECT 1 FROM ".$p."auvoeur_manual as n WHERE n.entity = o.entity AND n.year = o.year AND n.code = o.code)";
			if (!$this->db->query($sql)) {
				dol_syslog('AuVo EÜR: takeover of the manual values failed: '.$this->db->lasterror(), LOG_WARNING);
			}
			$found = true;
		}

		// Done once, so a later activation keeps what was changed here since. With nothing found, a later activation
		// tries again (for example if the original module is installed afterwards).
		if ($found) {
			dolibarr_set_const($this->db, 'AUVOEUR_TAKEOVER_DONE', '1', 'chaine', 0, 'Daten aus Modul EÜR übernommen', $entity);
		}
	}
}
