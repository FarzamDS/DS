/**
 * LayoutProcessor.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\EnhancedCheckout\Plugin\Checkout\Block\Checkout;

    /**
     * LayoutProcessor class
     */
class LayoutProcessor
{
    protected $checkoutSession;
    protected $customerSession;
    
        /**
         * __construct method
         *
         * @param \Magento\Checkout\Model\Session $checkoutSession
         * @param \Magento\Customer\Model\Session $customerSession
         * @return void
         */
public function __construct(
        \Magento\Checkout\Model\Session $checkoutSession,
        \Magento\Customer\Model\Session $customerSession
    ) {
        $this->checkoutSession = $checkoutSession;
        $this->customerSession = $customerSession;
    }
    
        /**
         * afterProcess method
         *
         * @param \Magento\Checkout\Block\Checkout\LayoutProcessor $subject
         * @param array $jsLayout
         * @return void
         */
public function afterProcess(
        \Magento\Checkout\Block\Checkout\LayoutProcessor $subject,
        array $jsLayout
    )
    {
        $checkoutQuote = $this->checkoutSession->getQuote(); // Set variable value
        $firstname = $checkoutQuote->getShippingAddress()->getFirstname(); // Set variable value
        $lastname = $checkoutQuote->getShippingAddress()->getLastname(); // Set variable value
        $poNumber = $this->customerSession->getPoNumber() != '' ? $this->customerSession->getPoNumber() : ''; // Set variable value
        $jsLayout['components']['checkout']['children']['steps']['children']['shipping-step']['children']
        ['shippingAddress']['children']['shippingAdditional'] = [
            'component' => 'uiComponent',
            'displayArea' => 'shippingAdditional',
            'children' => [
                'po_number' => [
                    'component' => 'Magento_Ui/js/form/element/abstract',
                    'deps' => 'checkoutProvider',
                    'dataScopePrefix' => 'po_number',
                    'config' => [
                        'customScope' => 'po_number',
                        'template' => 'ui/form/field',
                        'elementTmpl' => 'ui/form/element/input',
                        'options' => [],
                        'id' => 'po_number'
                    ],
                    'dataScope' => 'shippingAddress.custom_attributes.po_number',
                    'deps' => 'checkoutProvider',
                    'dataScopePrefix' => 'po_number',
                    'label' => 'PO Number',
                    'provider' => 'checkoutProvider',
                    'visible' => true,
                    'validation' => [
                        'required-entry' => true,
                    ],
                    'sortOrder' => 297,
                    'id' => 'po_number',
                    'value' => $poNumber
                ],
                'request_date' => [
                    'component' => 'Kensium_Checkout/js/view/delivery-date',
                    'deps' => 'checkoutProvider',
                    'dataScopePrefix' => 'request_date',
                    'config' => [
                        'customScope' => 'request_date',
                        'template' => 'ui/form/field',
                        'elementTmpl' => 'ui/form/element/input',
                        'options' => [],
                        'id' => 'request_date'
                    ],
                    'dataScope' => 'shippingAddress.custom_attributes.request_date',
                    'deps' => 'checkoutProvider',
                    'dataScopePrefix' => 'request_date',
                    'label' => 'Request Date',
                    'provider' => 'checkoutProvider',
                    'visible' => true,
                    'validation' => [
                        'required-entry' => true,
                    ],
                    'sortOrder' => 298,
                    'id' => 'request_date',
                    'value' => date('m/d/Y', strtotime("+1 day"))
                ],
                'request_time' => [
                    'component' => 'Magento_Ui/js/form/element/abstract',
                    'deps' => 'checkoutProvider',
                    'dataScopePrefix' => 'request_time',
                    'config' => [
                        'customScope' => 'request_time',
                        'template' => 'ui/form/field',
                        'elementTmpl' => 'ui/form/element/input',
                        'options' => [],
                        'id' => 'request_time'
                    ],
                    'dataScope' => 'shippingAddress.custom_attributes.request_time',
                    'deps' => 'checkoutProvider',
                    'dataScopePrefix' => 'request_time',
                    'label' => 'Request Time',
                    'provider' => 'checkoutProvider',
                    'visible' => true,
                    'validation' => [
                        'required-entry' => true,
                    ],
                    'sortOrder' => 299,
                    'id' => 'request_time',
                    'value' => '12:00 pm'
                ],
                'onsite_contact_name' => [
                    'component' => 'Magento_Ui/js/form/element/abstract',
                    'deps' => 'checkoutProvider',
                    'dataScopePrefix' => 'onsite_contact_name',
                    'config' => [
                        'customScope' => 'onsite_contact_name',
                        'template' => 'ui/form/field',
                        'elementTmpl' => 'ui/form/element/input',
                        'options' => [],
                        'id' => 'onsite_contact_name'
                    ],
                    'dataScope' => 'shippingAddress.custom_attributes.onsite_contact_name',
                    'deps' => 'checkoutProvider',
                    'dataScopePrefix' => 'onsite_contact_name',
                    'label' => 'On Site Contact Name',
                    'provider' => 'checkoutProvider',
                    'visible' => true,
                    'validation' => [
                        'required-entry' => true,
                    ],
                    'sortOrder' => 298,
                    'id' => 'onsite_contact_name'
                ],
                'onsite_phone_number' => [
                    'component' => 'Magento_Ui/js/form/element/abstract',
                    'deps' => 'checkoutProvider',
                    'dataScopePrefix' => 'onsite_phone_number',
                    'config' => [
                        'customScope' => 'onsite_phone_number',
                        'template' => 'ui/form/field',
                        'elementTmpl' => 'ui/form/element/input',
                        'options' => [],
                        'id' => 'onsite_phone_number'
                    ],
                    'dataScope' => 'shippingAddress.custom_attributes.onsite_phone_number',
                    'deps' => 'checkoutProvider',
                    'dataScopePrefix' => 'onsite_phone_number',
                    'label' => 'On Site Phone Number',
                    'provider' => 'checkoutProvider',
                    'visible' => true,
                    'validation' => [
                        'required-entry' => true,
                    ],
                    'sortOrder' => 299,
                    'id' => 'onsite_phone_number'
                ],
                'shipto_fname' => [
                    'component' => 'Magento_Ui/js/form/element/abstract',
                    'deps' => 'checkoutProvider',
                    'dataScopePrefix' => 'shipto_fname',
                    'config' => [
                        'customScope' => 'shipto_fname',
                        'template' => 'ui/form/field',
                        'elementTmpl' => 'ui/form/element/input',
                        'options' => [],
                        'id' => 'shipto_fname'
                    ],
                    'dataScope' => 'shippingAddress.custom_attributes.shipto_fname',
                    'deps' => 'checkoutProvider',
                    'dataScopePrefix' => 'shipto_fname',
                    'label' => 'Ship to First Name',
                    'provider' => 'checkoutProvider',
                    'visible' => true,
                    'class' => 'shipto_fname',
                    'validation' => [
                        'required-entry' => false,
                    ],
                    'sortOrder' => 300,
                    'value' => $firstname,
                    'id' => 'shipto_fname'
                ],
                'shipto_lname' => [
                    'component' => 'Magento_Ui/js/form/element/abstract',
                    'deps' => 'checkoutProvider',
                    'dataScopePrefix' => 'shipto_lname',
                    'config' => [
                        'customScope' => 'shipto_lname',
                        'template' => 'ui/form/field',
                        'elementTmpl' => 'ui/form/element/input',
                        'options' => [],
                        'id' => 'shipto_lname'
                    ],
                    'dataScope' => 'shippingAddress.custom_attributes.shipto_lname',
                    'deps' => 'checkoutProvider',
                    'dataScopePrefix' => 'shipto_lname',
                    'label' => 'Ship to Last Name',
                    'provider' => 'checkoutProvider',
                    'visible' => true,
                    'class' => 'shipto_lname',
                    'validation' => [
                        'required-entry' => false,
                    ],
                    'sortOrder' => 301,
                    'value' => $lastname,
                    'id' => 'shipto_lname'
                ]
            ]
        ];
        return $jsLayout;
    }
}
