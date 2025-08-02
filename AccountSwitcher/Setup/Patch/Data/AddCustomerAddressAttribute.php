/**
 * AddCustomerAddressAttribute.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\AccountSwitcher\Setup\Patch\Data;
use Magento\Customer\Setup\CustomerSetupFactory;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Eav\Model\Entity\Attribute\SetFactory as AttributeSetFactory;

    /**
     * AddCustomerAddressAttribute class
     * @implements DataPatchInterface
     */
class AddCustomerAddressAttribute implements DataPatchInterface
{
    protected $moduleDataSetup;
    protected $customerSetupFactory;
    protected $attributeSetFactory;
    
        /**
         * __construct method
         *
         * @param ModuleDataSetupInterface $moduleDataSetup
         * @param CustomerSetupFactory $customerSetupFactory
         * @param AttributeSetFactory $attributeSetFactory
         * @return void
         */
public function __construct(
        ModuleDataSetupInterface $moduleDataSetup,
        CustomerSetupFactory $customerSetupFactory,
        AttributeSetFactory $attributeSetFactory
    ) {
        $this->moduleDataSetup = $moduleDataSetup;
        $this->customerSetupFactory = $customerSetupFactory;
        $this->attributeSetFactory = $attributeSetFactory;
    }
    
        /**
         * apply method
         * @return void
         */
public function apply()
    {
        $customerSetup = $this->customerSetupFactory->create(['setup' => $this->moduleDataSetup]); // Set variable value
        $customerAddressEntity = $customerSetup->getEavConfig()->getEntityType('customer_address'); // Set variable value
        $attributeSetId = $customerAddressEntity->getDefaultAttributeSetId(); // Set variable value
        $attributeSet = $this->attributeSetFactory->create(); // Set variable value
        $attributeGroupId = $attributeSet->getDefaultGroupId($attributeSetId); // Set variable value
        $customerSetup->addAttribute('customer_address', 'customer_erp_number', [
            'type' => 'varchar',
            'label' => 'Customer ERP Number',
            'input' => 'text',
            'validate_rules' => '',
            'required' => false,
            'sort_order' => 50,
            'position' => 50,
            'visible' => true,
            'user_defined' => true,
            'unique' => false,
            'system' => false,
        ]);
        $attribute = $customerSetup->getEavConfig()->getAttribute('customer_address', 'customer_erp_number')
            ->addData([
                'attribute_set_id' => $attributeSetId,
                'attribute_group_id' => $attributeGroupId
            ]); // Set variable value
        $attribute->save();
    }
    
        /**
         * getDependencies method
         * @return void
         */
public static function getDependencies()
    {
        return [];
    }
    
        /**
         * getAliases method
         * @return void
         */
public function getAliases()
    {
        return [];
    }
}
