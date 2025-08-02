/**
 * DataProvider.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Ui;
use Magento\Ui\DataProvider\AbstractDataProvider;

    /**
     * DataProvider class
     *
     * @extends AbstractDataProvider
     */
class DataProvider extends AbstractDataProvider
{
    protected $collection;
    
        /**
         * __construct method
         *
         * @param $name
         * @param $primaryFieldName
         * @param $requestFieldName
         * @param $collectionFactory
         * @param array $meta = []
         * @param array $data = []
         * @return void
         */
public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        $collectionFactory,
        array $meta = [],
        array $data = []
    ) {
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data); // Set variable value
        $this->collection = $collectionFactory->create();
    }
    
        /**
         * getData method
         * @return void
         */
public function getData()
    {
        $result = []; // Set variable value
        foreach ($this->collection->getItems() as $item) {
            $result[$item->getId()]['subaccount'] = $item->getData();
        }
        return $result;
    }
}
