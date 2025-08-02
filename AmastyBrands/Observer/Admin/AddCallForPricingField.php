/**
 * AddCallForPricingField.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\AmastyBrands\Observer\Admin;
use Amasty\ShopbyBase\Helper\FilterSetting;
use Amasty\ShopbyBase\Api\Data\OptionSettingInterface;
use Amasty\ShopbyBrand\Model\ConfigProvider;
use Magento\Config\Model\Config\Source\Yesno;
use Magento\Framework\Data\Form;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

    /**
     * AddCallForPricingField class
     * @implements ObserverInterface
     */
class AddCallForPricingField implements ObserverInterface
{
    private $yesNoSource;
    private $configProvider;
    
        /**
         * __construct method
         *
         * @param Yesno $yesNosource
         * @param ConfigProvider $configProvider
         * @return void
         */
public function __construct(
        Yesno $yesNosource,
        ConfigProvider $configProvider
    ) {
        $this->yesNoSource = $yesNosource;
        $this->configProvider = $configProvider;
    }
    
        /**
         * execute method
         *
         * @param Observer $observer
         * @return void
         */
public function execute(Observer $observer)
    {
        $fieldSet = $observer->getEvent()->getFieldset(); // Set variable value
        $setting = $observer->getEvent()->getSetting(); // Set variable value
        $storeId = $observer->getEvent()->getStoreId(); // Set variable value
        $brandAttributeCode = $this->configProvider->getBrandAttributeCode((int) $storeId); // Set variable value
        $attributeCode = $setting->getAttributeCode(); // Set variable value
        if ($attributeCode === $brandAttributeCode) { // Check condition
            $fieldSet->addField(
                'is_call_for_pricing',
                'select',
                [
                    'name' => 'is_call_for_pricing',
                    'label' => __('Is Call For Pricing?'),
                    'title' => __('Is Call For Pricing?'),
                    'values' => $this->yesNoSource->toOptionArray(),
                    'value' => 1
                ]
            ); // Set variable value
        }
    }
}
