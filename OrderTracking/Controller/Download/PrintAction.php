/**
 * PrintAction.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\OrderTracking\Controller\Download;
use Magento\Framework\App\ResponseInterface;
use Magento\Framework\App\Filesystem\DirectoryList;
class PrintAction extends \Magento\Framework\App\Action\Action
{
    protected $_fileFactory;
    protected $resultForwardFactory;
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\App\Action\Context $context
         * @param \Magento\Framework\App\Response\Http\FileFactory $fileFactory
         * @param \Magento\Backend\Model\View\Result\ForwardFactory $resultForwardFactory
         * @return void
         */
public function __construct(
        \Magento\Framework\App\Action\Context $context,
        \Magento\Framework\App\Response\Http\FileFactory $fileFactory,
        \Magento\Backend\Model\View\Result\ForwardFactory $resultForwardFactory
    ) {
        $this->_fileFactory = $fileFactory;
        parent::__construct($context);
        $this->resultForwardFactory = $resultForwardFactory;
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        $orderId = $this->getRequest()->getParam('order_id'); // Set variable value
        if ($orderId) { // Check condition
            $pdf = $this->_objectManager->create(\Kensium\OpenOrder\Model\Order\Pdf\Orderpdf::class)->getPdf($orderId); // Set variable value
            $date = $this->_objectManager->get(
                \Magento\Framework\Stdlib\DateTime\DateTime::class
            )->date('Y-m-d_H-i-s'); // Set variable value
            $fileContent = ['type' => 'string', 'value' => $pdf->render(), 'rm' => true]; // Set variable value
            return $this->_fileFactory->create(
                'order-' . $orderId . '-' . $date . '.pdf',
                $fileContent,
                DirectoryList::VAR_DIR,
                'application/pdf'
            );
        } else {
            return $this->resultForwardFactory->create()->forward('noroute');
        }
    }
}
