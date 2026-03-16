<?php
/**
 * Box Variants Module
 */

$sql = array();

$sql[] = 'CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . 'box_variants_family` (
    `id_family` int(11) NOT NULL AUTO_INCREMENT,
    `name` varchar(255) NOT NULL,
    PRIMARY KEY  (`id_family`)
) ENGINE=' . _MYSQL_ENGINE_ . ' DEFAULT CHARSET=utf8;';

$sql[] = 'CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . 'box_variants_family_product` (
    `id_family` int(11) NOT NULL,
    `id_product` int(11) NOT NULL,
    `custom_name` varchar(255) DEFAULT NULL,
    `position` int(10) unsigned NOT NULL DEFAULT 0,
    PRIMARY KEY (`id_family`, `id_product`)
) ENGINE=' . _MYSQL_ENGINE_ . ' DEFAULT CHARSET=utf8;';

foreach ($sql as $query) {
    if (Db::getInstance()->execute($query) == false) {
        return false;
    }
}
