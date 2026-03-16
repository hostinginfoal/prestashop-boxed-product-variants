<?php
/**
 * Box Variants Module
 */

require_once dirname(__FILE__) . '/../../classes/BoxVariantsFamily.php';

class AdminBoxVariantsFamilyController extends ModuleAdminController
{
    public function __construct()
    {
        $this->table = 'box_variants_family';
        $this->className = 'BoxVariantsFamily';
        $this->identifier = 'id_family';
        $this->bootstrap = true;

        parent::__construct();

        $this->fields_list = array(
            'id_family' => array(
                'title' => $this->l('ID'),
                'align' => 'center',
                'class' => 'fixed-width-xs'
            ),
            'name' => array(
                'title' => $this->l('Familia'),
            ),
        );

        $this->bulk_actions = array(
            'delete' => array(
                'text' => $this->l('Delete selected'),
                'icon' => 'icon-trash',
                'confirm' => $this->l('Delete selected items?')
            )
        );
    }

    public function renderList()
    {
        $info_html = $this->context->smarty->fetch(dirname(__FILE__).'/../../views/templates/admin/info.tpl');
        
        $list_html = parent::renderList();
        
        $this->context->smarty->assign(array(
            'list_html' => $list_html,
            'config_html' => $this->renderConfigForm(),
            'active_tab' => Tools::getValue('active_tab', 'families'),
        ));
        
        return $info_html . $this->context->smarty->fetch(dirname(__FILE__).'/../../views/templates/admin/tabs.tpl');
    }

    protected function renderConfigForm()
    {
        $fields_form = array(
            'form' => array(
                'legend' => array(
                    'title' => $this->l('Configuración Visual'),
                    'icon' => 'icon-cogs'
                ),
                'input' => array(
                    array(
                        'type' => 'color',
                        'label' => $this->l('Color de la caja'),
                        'name' => 'BOX_VARIANTS_COLOR',
                        'hint' => $this->l('Selecciona el color base para las cajas/botones de variantes.'),
                    ),
                    array(
                        'type' => 'hidden',
                        'name' => 'active_tab',
                    ),
                    array(
                        'type' => 'html',
                        'name' => 'manual_submit_wrapper',
                        'html_content' => '<div class="panel-footer" style="display: block !important; visibility: visible !important; margin: 15px -20px -20px -20px;">
                            <button type="submit" name="submitBoxVariantsConfig" class="btn btn-default pull-right">
                                <i class="process-icon-save"></i> '.$this->l('Guardar Configuración').'
                            </button>
                        </div>',
                    )
                ),
            )
        );

        $helper = new HelperForm();
        $helper->show_toolbar = false;
        $helper->table = $this->table;
        $lang = new Language((int)Configuration::get('PS_LANG_DEFAULT'));
        $helper->default_form_language = $lang->id;
        $helper->allow_employee_form_lang = Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') ? Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') : 0;
        $helper->identifier = $this->identifier;
        $helper->submit_action = 'submitBoxVariantsConfig';
        $helper->currentIndex = $this->context->link->getAdminLink('AdminBoxVariantsFamily', false);
        $helper->token = Tools::getAdminTokenLite('AdminBoxVariantsFamily');
        
        $current_color = Configuration::get('BOX_VARIANTS_COLOR');
        if (empty($current_color)) {
            $current_color = '#333333';
        }

        $helper->tpl_vars = array(
            'fields_value' => array(
                'BOX_VARIANTS_COLOR' => $current_color,
                'active_tab' => 'config'
            ),
            'languages' => $this->context->controller->getLanguages(),
            'id_language' => $this->context->language->id
        );

        return $helper->generateForm(array($fields_form));
    }

    public function renderForm()
    {
        $obj = $this->loadObject(true);
        $products = array();
        
        if (Validate::isLoadedObject($obj)) {
            $products = $obj->getProducts();
        }
        
        $this->context->smarty->assign(array(
            'bvf_products' => $products,
            'ajax_products_url' => $this->context->link->getAdminLink('AdminBoxVariantsFamily') . '&ajax=1&action=searchProducts'
        ));

        $html_content = $this->context->smarty->fetch(dirname(__FILE__).'/../../views/templates/admin/products_list.tpl');

        $this->fields_form = array(
            'legend' => array(
                'title' => $this->l('Infoal - Boxed Product Variants'),
                'icon' => 'icon-tag'
            ),
            'input' => array(
                array(
                    'type' => 'text',
                    'label' => $this->l('Familia'),
                    'name' => 'name',
                    'required' => true,
                ),
                array(
                    'type' => 'html',
                    'name' => 'products_list',
                    'html_content' => $html_content,
                )
            ),
            'submit' => array(
                'title' => $this->l('Save'),
            )
        );

        return parent::renderForm();
    }

    public function postProcess()
    {
        if (Tools::isSubmit('submitBoxVariantsConfig')) {
            Configuration::updateValue('BOX_VARIANTS_COLOR', Tools::getValue('BOX_VARIANTS_COLOR'));
            $this->confirmations[] = $this->l('Configuración actualizada correctamente');
            $_POST['active_tab'] = 'config';
        }

        $res = parent::postProcess();

        if ((Tools::isSubmit('submitAddbox_variants_family') || Tools::isSubmit('submitAddbox_variants_familyAndStay')) && empty($this->errors)) {
            $obj = $this->loadObject(true);
            if (Validate::isLoadedObject($obj)) {
                $obj->clearProducts();
                $family_products = Tools::getValue('family_products');
                $custom_names = Tools::getValue('family_custom_name');
                
                if (is_array($family_products)) {
                    foreach ($family_products as $key => $id_product) {
                        $custom_name = '';
                        if (isset($custom_names[$id_product])) {
                            $custom_name = is_array($custom_names[$id_product]) ? current($custom_names[$id_product]) : $custom_names[$id_product];
                        }
                        $obj->addProduct((int)$id_product, (string)$custom_name, $key + 1);
                    }
                }
            }
        }

        return $res;
    }

    public function ajaxProcessSearchProducts()
    {
        $query = Tools::getValue('q', false);
        if (!$query || $query == '' || strlen($query) < 1) {
            die(json_encode([]));
        }

        $context = Context::getContext();
        
        $sql = new DbQuery();
        $sql->select('p.id_product, pl.name, p.reference');
        $sql->from('product', 'p');
        $sql->leftJoin('product_lang', 'pl', 'p.id_product = pl.id_product AND pl.id_lang = '.(int)$context->language->id . ' AND pl.id_shop = '.(int)$context->shop->id);
        $sql->where('(pl.name LIKE \'%'.pSQL($query).'%\' OR p.reference LIKE \'%'.pSQL($query).'%\' OR p.id_product = '.(int)$query.')');
        $sql->limit(20);

        $items = Db::getInstance()->executeS($sql);

        $results = [];
        if ($items) {
            foreach ($items as $item) {
                $results[] = [
                    'id_product' => (int)$item['id_product'],
                    'name' => trim($item['name']) . (!empty($item['reference']) ? ' (REF: ' . $item['reference'] . ')' : ''),
                    'ref' => $item['reference']
                ];
            }
        }
        
        while (ob_get_level()) { ob_end_clean(); }
        header('Content-Type: application/json');
        die(json_encode($results));
    }
}
