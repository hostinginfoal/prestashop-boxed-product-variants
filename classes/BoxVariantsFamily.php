<?php
/**
 * Box Variants Module
 */

class BoxVariantsFamily extends ObjectModel
{
    public $id_family;
    public $name;

    public static $definition = array(
        'table' => 'box_variants_family',
        'primary' => 'id_family',
        'multilang' => false,
        'fields' => array(
            'name' => array('type' => self::TYPE_STRING, 'validate' => 'isGenericName', 'required' => true, 'size' => 255),
        ),
    );

    public function getProducts()
    {
        return Db::getInstance()->executeS('
            SELECT f.id_product, f.custom_name, f.position, pl.name as product_name, p.reference
            FROM `'._DB_PREFIX_.'box_variants_family_product` f
            INNER JOIN `'._DB_PREFIX_.'product` p ON (p.id_product = f.id_product)
            LEFT JOIN `'._DB_PREFIX_.'product_lang` pl ON (p.id_product = pl.id_product AND pl.id_lang = '.(int)Context::getContext()->language->id.')
            WHERE f.id_family = '.(int)$this->id
            .' ORDER BY f.position ASC'
        );
    }

    public function addProduct($id_product, $custom_name = '', $position = null)
    {
        if ($position === null) {
            $position = (int)Db::getInstance()->getValue('SELECT MAX(position) FROM `'._DB_PREFIX_.'box_variants_family_product` WHERE id_family = '.(int)$this->id);
            $position++;
        }

        return Db::getInstance()->insert('box_variants_family_product', array(
            'id_family' => (int)$this->id,
            'id_product' => (int)$id_product,
            'custom_name' => pSQL($custom_name),
            'position' => (int)$position
        ));
    }

    public function updateProduct($id_product, $custom_name, $position)
    {
        return Db::getInstance()->update('box_variants_family_product', array(
            'custom_name' => pSQL($custom_name),
            'position' => (int)$position
        ), 'id_family = '.(int)$this->id.' AND id_product = '.(int)$id_product);
    }

    public function removeProduct($id_product)
    {
        return Db::getInstance()->delete('box_variants_family_product', 'id_family = '.(int)$this->id.' AND id_product = '.(int)$id_product);
    }

    public function clearProducts()
    {
        return Db::getInstance()->delete('box_variants_family_product', 'id_family = '.(int)$this->id);
    }

    public function delete()
    {
        $this->clearProducts();
        return parent::delete();
    }
}
