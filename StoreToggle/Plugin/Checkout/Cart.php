/**
 * Cart.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\StoreToggle\Plugin\Checkout;

    /**
     * Cart class
     */
class Cart
{
    private $resultFactory;
    private $redirect;
    private $switcherHeler;
    protected $paymentTermHelper;
    private $developerHelper;
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\Controller\ResultFactory $resultFactory
         * @param \Magento\Framework\App\Response\RedirectInterface $redirect
         * @param \Kensium\ToogleStore\Helper\Config $switcherHeler
         * @param \Kensium\PayementTerms\Helper\Data $paymentTermHelper
         * @param \Magento\Developer\Helper\Data $developerHelper
         * @return void
         */
public function __construct(
        \Magento\Framework\Controller\ResultFactory $resultFactory,
        \Magento\Framework\App\Response\RedirectInterface $redirect,
        \Kensium\ToogleStore\Helper\Config $switcherHeler,
        \Kensium\PayementTerms\Helper\Data $paymentTermHelper,
        \Magento\Developer\Helper\Data $developerHelper
    ) {
        $this->resultFactory        = $resultFactory;
        $this->redirect             = $redirect;
        $this->switcherHeler        = $switcherHeler;
        $this->paymentTermHelper    = $paymentTermHelper;
        $this->developerHelper      = $developerHelper;
    }
    
        /**
         * afterExecute method
         *
         * @param \Magento\Checkout\Controller\Cart\Index $subject
         * @param $result
         * @return void
         */
public function afterExecute(\Magento\Checkout\Controller\Cart\Index $subject, $result)
    {
        if($this->paymentTermHelper->hasVirtualProduct()
        ) {
            $resultRedirect = $this->resultFactory->create(
                \Magento\Framework\Controller\ResultFactory::TYPE_REDIRECT
            ); // Set variable value
            $result = $resultRedirect->setUrl('/checkout/cart'); // Set variable value
        }
        if ($this->switcherHeler->isPhase2Enable() == 0 || !$this->developerHelper->isDevAllowed()) {
            $resultRedirect = $this->resultFactory->create(
                \Magento\Framework\Controller\ResultFactory::TYPE_REDIRECT
            ); // Set variable value
            $result = $resultRedirect->setUrl('/'); // Set variable value
        } 
        return $result;
    }
