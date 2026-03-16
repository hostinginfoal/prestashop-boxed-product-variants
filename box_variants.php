<?php
/**
 * Box Variants Module
 * 
 * @author    InFoAL S.L.
 * @copyright 2026 InFoAL S.L.
 * @license   http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

// We will require the class if needed, but not necessarily here if we don't instantiate it on front end
// require_once dirname(__FILE__) . '/classes/BoxVariantsFamily.php';

class Box_variants extends Module
{
    public function __construct()
    {
        $this->name = 'box_variants';
        $this->tab = 'front_office_features';
        $this->version = '1.0.2';
        $this->author = 'InFoAL S.L.';
        $this->need_instance = 0;
        $this->ps_versions_compliancy = [
            'min' => '1.7',
            'max' => _PS_VERSION_
        ];
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->l('Infoal - Boxed Product Variants');
        $this->description = $this->l('Crea familias de productos y las muestra como cajas de variantes en la página de producto.');

        $this->confirmUninstall = $this->l('Are you sure you want to uninstall?');
    }

    public function install()
    {
        $install_sql = dirname(__FILE__) . '/sql/install.php';
        if (file_exists($install_sql)) {
            include($install_sql);
        }

        return parent::install() &&
            $this->registerHook('displayProductAdditionalInfo') &&
            $this->registerHook('displayBoxVariants') &&
            $this->registerHook('displayHeader') &&
            $this->installTab();
    }

    public function uninstall()
    {
        include(dirname(__FILE__) . '/sql/uninstall.php');

        return parent::uninstall() &&
            $this->uninstallTab();
    }

    public function installTab()
    {
        $tab = new Tab();
        $tab->active = 1;
        $tab->class_name = 'AdminBoxVariantsFamily';
        $tab->name = array();
        foreach (Language::getLanguages(true) as $lang) {
            $tab->name[$lang['id_lang']] = $this->l('Infoal - Boxed Product Variants');
        }
        $tab->id_parent = (int)Tab::getIdFromClassName('AdminCatalog');
        $tab->module = $this->name;
        return $tab->add();
    }

    public function uninstallTab()
    {
        $id_tab = (int)Tab::getIdFromClassName('AdminBoxVariantsFamily');
        if ($id_tab) {
            $tab = new Tab($id_tab);
            return $tab->delete();
        }
        return true;
    }

    public function getContent()
    {
        Tools::redirectAdmin($this->context->link->getAdminLink('AdminBoxVariantsFamily'));
    }

    public function hookDisplayHeader()
    {
        // Forma unificada (PS 1.7/8.x) de inyectar hojas de estilo. Mejora de carga
        $this->context->controller->registerStylesheet(
            'module-boxvariants-style',
            'modules/' . $this->name . '/views/css/front.css',
        ['media' => 'all', 'priority' => 150]
        );
    }

    public function hookDisplayBoxVariants($params)
    {
        return $this->hookDisplayProductAdditionalInfo($params);
    }

    public function hookDisplayProductAdditionalInfo($params)
    {
        if (isset($params['product'])) {
            $id_product = (int)$params['product']['id_product'];
        }
        elseif (isset($params['id_product'])) {
            $id_product = (int)$params['id_product'];
        }
        elseif (Tools::getValue('id_product')) {
            $id_product = (int)Tools::getValue('id_product');
        }
        else {
            return;
        }

        // Configuración Sistema de Caché
        $templateFile = 'views/templates/hook/product_variants.tpl';
        $cacheId = $this->getCacheId('box_variants|' . $id_product);

        // Solo procesar peticiones y BBDD si SI la plantilla no está actualmente en memoria Caché
        if (!$this->isCached($templateFile, $cacheId)) {

            // Unificación de la consulta + Inclusión de MultiShop (+ id_shop) y link_rewrite
            $sql = '
                SELECT f.id_product, f.custom_name, pl.name AS product_name, pl.link_rewrite
                FROM `' . _DB_PREFIX_ . 'box_variants_family_product` f
                LEFT JOIN `' . _DB_PREFIX_ . 'product_lang` pl 
                    ON (f.id_product = pl.id_product 
                    AND pl.id_lang = ' . (int)$this->context->language->id . ' 
                    AND pl.id_shop = ' . (int)$this->context->shop->id . ')
                WHERE f.id_family = (
                    SELECT id_family 
                    FROM `' . _DB_PREFIX_ . 'box_variants_family_product` 
                    WHERE id_product = ' . (int)$id_product . '
                )
                ORDER BY f.position ASC
            ';

            $family_products = Db::getInstance()->executeS($sql);

            if (empty($family_products)) {
                return;
            }

            $variants = [];
            // Usar contexto activo para el Link
            $link = $this->context->link;

            foreach ($family_products as $fp) {
                // Pasamos el rewrite URL evitando hacer una consulta SQL extra por producto (Problema N+1 solucionado)
                $product_url = $link->getProductLink(
                    (int)$fp['id_product'],
                    $fp['link_rewrite']
                );

                $variants[] = [
                    'id_product' => $fp['id_product'],
                    'name' => !empty($fp['custom_name']) ? $fp['custom_name'] : $fp['product_name'],
                    'url' => $product_url,
                    'is_current' => ($fp['id_product'] == $id_product)
                ];
            }

            $this->context->smarty->assign([
                'box_variants' => $variants,
                'box_variants_color' => Configuration::get('BOX_VARIANTS_COLOR', '#333333')
            ]);
        }

        return $this->display(__FILE__, $templateFile, $cacheId);
    }
}
