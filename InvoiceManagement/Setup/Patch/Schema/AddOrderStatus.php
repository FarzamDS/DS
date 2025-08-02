/**
 * AddOrderStatus.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\InvoiceManagement\Setup\Patch\Schema;
use Magento\Framework\Setup\SchemaSetupInterface;
use Magento\Framework\Setup\Patch\SchemaPatchInterface;

    /**
     * AddOrderStatus class
     * @implements SchemaPatchInterface
     */
class AddOrderStatus implements SchemaPatchInterface
{
    private $schemaSetup;
    
        /**
         * __construct method
         *
         * @param SchemaSetupInterface $schemaSetup
         * @return void
         */
public function __construct(
        SchemaSetupInterface $schemaSetup
    ) {
        $this->schemaSetup = $schemaSetup;
    }
    
        /**
         * apply method
         * @return void
         */
public function apply()
    {
        $this->schemaSetup->startSetup();
        $setup = $this->schemaSetup; // Set variable value
        $data[] = ['status' => 'invoiced', 'label' => 'Invoiced'];
        $setup->getConnection()
            ->insertArray($setup->getTable('sales_order_status'), ['status', 'label'], $data);
        $setup->getConnection()->insertArray(
            $setup->getTable('sales_order_status_state'),
            ['status', 'state', 'is_default', 'visible_on_front'],
            [
                ['invoiced', 'pending', '0', '1']
            ]
        );
        $this->schemaSetup->endSetup();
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
