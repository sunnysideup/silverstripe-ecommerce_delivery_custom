<?php

namespace Sunnysideup\EcommerceDeliveryCustom\Extensions;

use SilverStripe\Forms\CurrencyField;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\GridField\GridField;
use SilverStripe\Forms\GridField\GridFieldConfig_RelationEditor;
use SilverStripe\Forms\TextField;

use SilverStripe\Core\Extension;
use Sunnysideup\Ecommerce\Forms\Gridfield\Configs\GridFieldEditOriginalPageConfigWithDelete;
use Sunnysideup\Ecommerce\Pages\Product;
use Sunnysideup\EcommerceDeliveryCustom\Model\EcommerceCustomDeliveryPostalCode;

class EcommerceCustomDeliveryEcommerceDBConfigExtension extends Extension
{
    private static $db = [
        'DeliveryChargeTitle' => 'Varchar',
        'PriceWithoutApplicableProducts' => 'Currency',
        'PriceWithApplicableProducts' => 'Currency',
    ];

    private static $many_many = [
        'DeliverySpecialChargedProducts' => Product::class,
        'SpecialPricePostalCodes' => EcommerceCustomDeliveryPostalCode::class,
    ];

    private static $field_labels = [
        'PriceWithoutApplicableProducts' => 'Standard Delivery Charge (rest of NZ) without Special Products in Order',
        'PriceWithApplicableProducts' => 'Standard Delivery Charge (rest of NZ) with Special Products in Order',
        'DeliverySpecialChargedProducts' => 'List of Products with Special Delivery Charge',
        'SpecialPricePostalCodes' => 'List of Postal Codes With Special Delivery Charge',
    ];

    public function updateCMSFields(FieldList $fields)
    {
        $fields->removeFieldFromTab('Root', 'DeliverySpecialChargedProducts');
        $fields->removeFieldFromTab('Root', 'SpecialPricePostalCodes');
        $fields->addFieldsToTab(
            'Root.Delivery',
            [
                TextField::create('DeliveryChargeTitle', 'Delivery Charge Title'),
                CurrencyField::create('PriceWithoutApplicableProducts', 'Standard Delivery Charge without Special Products in order'),
                CurrencyField::create('PriceWithApplicableProducts', 'Standard Delivery Charge with Special Products in order'),
                GridField::create('DeliverySpecialChargedProducts', 'Products with special Delivery Charge', $this->getOwner()->DeliverySpecialChargedProducts(), GridFieldEditOriginalPageConfigWithDelete::create()),
                GridField::create('SpecialPricePostalCodes', 'Special Price Postal Codes', $this->getOwner()->SpecialPricePostalCodes(), GridFieldConfig_RelationEditor::create()),
            ]
        );
    }
}
