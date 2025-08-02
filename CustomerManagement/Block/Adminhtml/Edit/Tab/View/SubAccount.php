/**
 * SubAccount.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Block\Adminhtml\Edit\Tab\View;
use Magento\Backend\Block\Template\Context;
use Magento\Backend\Block\Widget\Grid\Extended;
use Magento\Backend\Helper\Data;
use Magento\Catalog\Model\ResourceModel\Product\Compare\Item\CollectionFactory;
use Magento\Company\Api\Data\TeamInterfaceFactory;
use Magento\Customer\Controller\RegistryConstants;
use Magento\Framework\Registry;
use Psr\Log\LoggerInterface;
use DS\CustomerManagement\Block\Adminhtml\Edit\Tab\View\Grid\Renderer\SubAccount as RendereSubAccount;

    /**
     * SubAccount class
     *
     * @extends Extended
     */
class SubAccount extends Extended
{
    protected $_coreRegistry = null; // Set variable value
    protected $_collectionFactory;
    private $teamFactory;
    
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
         * _construct method
         * @return void
         */
protected function _construct()
    {
        parent::_construct();
        $this->setId('comparedproduct_view_compared_grid');
        $this->setDefaultSort('name', 'desc');
        $this->setUseAjax(true);
    }
    
        /**
         * getCustomerId method
         * @return void
         */
public function getCustomerId()
    {
        return $this->_coreRegistry->registry(RegistryConstants::CURRENT_CUSTOMER_ID);
    }
    
        /**
         * getGridUrl method
         * @return void
         */
public function getGridUrl()
    {
        return $this->getUrl('subaccount/*/index', ['_current' => true]);
    }
    
        /**
         * _prepareCollection method
         * @return void
         */
protected function _prepareCollection()
    {
        $collection = $this->teamFactory->create()->getCollection()
            ->addFieldToFilter('master_account', $this->getCustomerId()
            ); // Set variable value
        $this->setCollection($collection);
        return parent::_prepareCollection();
    }
    
        /**
         * _prepareColumns method
         * @return void
         */
protected function _prepareColumns()
    {
        $this->addColumn(
            'customer_erp_number',
            [
                'header' => __('Account Number'),
                'index' => 'customer_erp_number',
                'width' => '5px'
            ]
        );
        $this->addColumn(
            'name',
            [
                'header' => __('Name'),
                'index' => 'name',
                'width' => '20px'
            ]
        );
        $this->addColumn(
            'email',
            [
                'header' => __('Email'),
                'index' => 'email',
                'width' => '5px'
            ]
        );
        $this->addColumn(
            'status',
            [
                'header' => __('Status'),
                'index' => 'status',
                'width' => '5px',
                'renderer' => RendereSubAccount::class
            ]
        );
        return parent::_prepareColumns();
    }
    
        /**
         * getHeadersVisibility method
         * @return void
         */
public function getHeadersVisibility()
    {
        return $this->getCollection()->getSize() >= 0;
    }
}
