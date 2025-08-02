/**
 * CustomerAttribute.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\PaymentTerms\Setup\Patch\Data;
use Magento\Config\Model\ResourceModel\Config;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Eav\Setup\EavSetupFactory;

    /**
     * CustomerAttribute class
     * @implements DataPatchInterface
     */
class CustomerAttribute implements DataPatchInterface
{
    private $moduleDataSetup;
    private $resourceConfig;
    private $eavConfig;
    private $eavSetupFactory;
    
        /**
         * __construct method
         *
         * @param Config $resourceConfig
         * @param ModuleDataSetupInterface $moduleDataSetup
         * @param \Magento\Eav\Model\Config $eavConfig
         * @param EavSetupFactory $eavSetupFactory
         * @return void
         */
public function __construct(
        Config $resourceConfig,
        ModuleDataSetupInterface $moduleDataSetup,
        \Magento\Eav\Model\Config $eavConfig,
        EavSetupFactory $eavSetupFactory
    ) {
        $this->resourceConfig = $resourceConfig;
        $this->moduleDataSetup = $moduleDataSetup;
        $this->eavConfig = $eavConfig;
        $this->eavSetupFactory = $eavSetupFactory;
    }
    
        /**
         * getVersion method
         * @return void
         */
public static function getVersion()
    {
        return '1.0.2';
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
    
        /**
         * apply method
         * @return void
         */
public function apply()
    {
        try {
            $eavSetup = $this->eavSetupFactory->create(); // Set variable value
            $eavSetup->addAttribute('customer', 'term_code', [
                'type' => 'int',
                'input' => 'select',
                'source' => 'DS\PaymentTerms\Model\Config\Source\TermCode',
                'label' => 'Term Code',
                'visible' => true,
                'required' => false,
                'user_defined' => true,
                'system' => false,
                'group' => 'General',
                'global' => true,
                'visible_on_front' => false,
            ]);
            $customAttribute = $this->eavConfig->getAttribute('customer', 'term_code'); // Set variable value
            $customAttribute->setData(
                'used_in_forms',
                ['adminhtml_customer',
                    'customer_edit']
            );
            $customAttribute->save();
        } catch (\Exception $exception) {
            throw new InputException(__($exception->getMessage()));
        }
    }
}
