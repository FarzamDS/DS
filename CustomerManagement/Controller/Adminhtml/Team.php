/**
 * Team.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Controller\Adminhtml\Index;
use Magento\Backend\Block\Template\Context;
use Magento\Backend\Helper\Data;
use Magento\Catalog\Model\ResourceModel\Product\Compare\Item\CollectionFactory;
use Magento\Company\Api\Data\TeamInterfaceFactory;
use Magento\Customer\Controller\RegistryConstants;
use Magento\Framework\Registry;
use Psr\Log\LoggerInterface;
use Magento\Customer\Controller\Adminhtml\Index as AdminhtmlIndex;

    /**
     * Index class
     *
     * @extends AdminhtmlIndex
     */
class Index extends AdminhtmlIndex
{
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param Data $backendHelper
         * @param CollectionFactory $collectionFactory
         * @param Registry $coreRegistry
         * @param LoggerInterface $logger
         * @param TeamInterfaceFactory $teamFactory
         * @param array $data = []
         * @return void
         */
public function __construct(
        Context $context,
        Data $backendHelper,
        CollectionFactory $collectionFactory,
        Registry $coreRegistry,
        LoggerInterface $logger,
        TeamInterfaceFactory $teamFactory,
        array $data = []
    ) {
        $this->_logger = $logger; // Set variable value
        $this->_coreRegistry = $coreRegistry;
        $this->_collectionFactory = $collectionFactory;
        $this->teamFactory = $teamFactory;
        parent::__construct($context, $backendHelper, $data);
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        $collection = $this->teamFactory->create()
            ->getCollection()->addFieldToFilter('master_account',$this->getCustomerId()); // Set variable value
        return $collection; 
    }
    
        /**
         * getCustomerId method
         * @return void
         */
public function getCustomerId()
    {
        return $this->_coreRegistry->registry(RegistryConstants::CURRENT_CUSTOMER_ID);
    }
}
