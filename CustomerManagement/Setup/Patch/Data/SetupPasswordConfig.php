/**
 * SetupPasswordConfig.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Setup\Patch\Data;
use Magento\Config\Model\ResourceModel\Config;
use Magento\Framework\App\ScopeInterface;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Eav\Setup\EavSetupFactory;

    /**
     * SetupPasswordConfig class
     * @implements DataPatchInterface
     */
class SetupPasswordConfig implements DataPatchInterface
{
    private $moduleDataSetup;
    private $resourceConfig;
    
        /**
         * __construct method
         *
         * @param Config $resourceConfig
         * @param ModuleDataSetupInterface $moduleDataSetup
         * @return void
         */
public function __construct(
        Config $resourceConfig,
        ModuleDataSetupInterface $moduleDataSetup
    ) {
        $this->resourceConfig = $resourceConfig;
        $this->moduleDataSetup = $moduleDataSetup;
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
        $this->moduleDataSetup->getConnection()->startSetup();
            $this->resourceConfig->saveConfig(
                'customer/password/required_character_classes_number',
                4,ScopeInterface::SCOPE_DEFAULT,0)
            ;
        $this->moduleDataSetup->getConnection()->endSetup();
    }
}
