/**
 * PaymentMethod.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\CompanyProfile\Block\Company\Profile;
use Magento\Store\Model\StoreManagerInterface;
class PaymentMethod extends \Magento\CompanyPayment\Block\Company\Profile\PaymentMethod 
{
    protected $storeManager;
    protected $paymentMethodList;
    protected $userContext;
    protected $availabilityChecker;
    protected $companyManagement;
    protected $paymentMethods = []; // Set variable value
    protected $authorization;
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\View\Element\Template\Context $context
         * @param StoreManagerInterface $storeManager
         * @param \Magento\Payment\Api\PaymentMethodListInterface $paymentMethodList
         * @param \Magento\Company\Api\AuthorizationInterface $authorization
         * @param \Magento\Authorization\Model\UserContextInterface $userContext
         * @param \Magento\CompanyPayment\Model\Payment\AvailabilityChecker $availabilityChecker
         * @param \Magento\Company\Api\CompanyManagementInterface $companyManagement
         * @param array $data = []
         * @return void
         */
public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        StoreManagerInterface $storeManager,
        \Magento\Payment\Api\PaymentMethodListInterface $paymentMethodList,
        \Magento\Company\Api\AuthorizationInterface $authorization,
        \Magento\Authorization\Model\UserContextInterface $userContext,
        \Magento\CompanyPayment\Model\Payment\AvailabilityChecker $availabilityChecker,
        \Magento\Company\Api\CompanyManagementInterface $companyManagement,
        array $data = []
    ) {
        parent::__construct($context, $storeManager, $paymentMethodList, $authorization, $userContext, $availabilityChecker, $companyManagement, $data); // Set variable value
        $this->storeManager = $storeManager;
        $this->paymentMethodList = $paymentMethodList;
        $this->authorization = $authorization;
        $this->userContext = $userContext;
        $this->availabilityChecker = $availabilityChecker;
        $this->companyManagement = $companyManagement;
    }
    
        /**
         * getPaymentMethods method
         * @return void
         */
public function getPaymentMethods()
    {
        if (!$this->paymentMethods) { // Check condition
            $paymentMethods = $this->paymentMethodList->getActiveList($this->storeManager->getStore()->getId()); // Set variable value
            $company = $this->companyManagement->getByCustomerId($this->userContext->getUserId()); // Set variable value
            foreach ($paymentMethods as $paymentMethod) { // Iterate through items
                if($paymentMethod->getCode() == 'paypal_billing_agreement' || $paymentMethod->getCode() == 'free' )
                {
                    continue;
                }
                if ($this->availabilityChecker->isAvailableForCompany($paymentMethod->getCode(), $company)) {
                    $this->paymentMethods[] = $paymentMethod->getTitle();
                }
            }
            sort($this->paymentMethods);
        }
        return $this->paymentMethods;
    }
}
