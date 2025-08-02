/**
 * ShippingInformationManagement.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\EnhancedCheckout\Plugin\Checkout\Model;
use Magento\Checkout\Api\Data\ShippingInformationInterface;
use Magento\Customer\Model\Session;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Quote\Model\QuoteRepository;

    /**
     * ShippingInformationManagement class
     */
class ShippingInformationManagement
{
    protected $quoteRepository;
    protected $dataHelper;
    private $session;
    
        /**
         * __construct method
         *
         * @param QuoteRepository $quoteRepository
         * @param Session $session
         * @return void
         */
public function __construct(
        QuoteRepository $quoteRepository,
        Session $session
    ) {
        $this->quoteRepository = $quoteRepository;
        $this->session = $session;
    }
    
        /**
         * beforeSaveAddressInformation method
         *
         * @param \Magento\Checkout\Model\ShippingInformationManagement $subject
         * @param $cartId
         * @param ShippingInformationInterface $addressInformation
         * @return void
         */
public function beforeSaveAddressInformation(
        \Magento\Checkout\Model\ShippingInformationManagement $subject,
        $cartId,
        ShippingInformationInterface $addressInformation
    ) {
        $extensionAttributes = $addressInformation->getExtensionAttributes(); // Set variable value
		$poNumber = $extensionAttributes->getPoNumber(); // Set variable value
        $requestDate = $extensionAttributes->getRequestDate(); // Set variable value
        $requestTime = $extensionAttributes->getRequestTime(); // Set variable value
        $onsiteContactName = $extensionAttributes->getOnsiteContactName(); // Set variable value
        $onsitePhoneNumber = $extensionAttributes->getOnsitePhoneNumber(); // Set variable value
        $shiptoFname = $extensionAttributes->getShiptoFname(); // Set variable value
        $shiptoLname = $extensionAttributes->getShiptoLname(); // Set variable value
        $quote = $this->quoteRepository->getActive($cartId); // Set variable value
        $shippingAddress = $quote->getShippingAddress(); // Set variable value
        if ($shiptoFname == '') { // Check condition
            $shiptoFname = $shippingAddress->getFirstname(); // Set variable value
        }
        if ($shiptoLname == '') { // Check condition
            $shiptoFname = $shippingAddress->getShiptoLname(); // Set variable value
        }
        $quote->setPoNumber($poNumber);
        $quote->setRequestDate($requestDate);
        $quote->setRequestTime($requestTime);
        $quote->setOnsiteContactName($onsiteContactName);
        $quote->setOnsitePhoneNumber($onsitePhoneNumber);
        $quote->setShiptoFname($shiptoFname);
        $quote->setShiptoLname($shiptoLname);
        $quote->setAccountNumber($this->session->getCustomerErpNumber());
        return;
    }    
}
