/**
 * ModuleConfig.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\OrderPayment\Model;
use Magento\Checkout\Model\ConfigProviderInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\StoreManagerInterface;

    /**
     * ModuleConfig class
     */
class ModuleConfig
{
    const XML_SECTION_PATH = "email_section";
    const ORDER_CANCEL = "cancelorder";
    const ORDER_UPDATE = "update";
    const ORDER_OVERAGE = "overage";
    const ORDER_CAPTURE_FAIL = "capturefail";
    const ORDER_CAPTURE = "capture";
    const PRODUCT_UPDATED = "product_updated";
    const XML_CUSTOM_ADMIN_EMAIL_TEMPLATE_PATH = "custom_admin_template";
    const XML_IS_ENABLE_PATH = "enabled";
    const XML_SENDER_PATH = "sender";
    const XML_EMAIL_TEMPLATE_PATH = "email_template";
    const XML_IS_NOTIFY_ADMIN = "admin_notify";
    const XML_BCC_ADMIN_EMAIL = "add_cc";
    const XML_ADMIN_EMAIL_TEMPLATE_PATH = "admin_email_template";
    protected $scopeConfig;
    protected $storeManager;
    
        /**
         * __construct method
         *
         * @param ScopeConfigInterface $scopeConfig
         * @param StoreManagerInterface $storeManager
         * @return void
         */
public function __construct(
        ScopeConfigInterface $scopeConfig,
        StoreManagerInterface $storeManager
    ) {
        $this->scopeConfig = $scopeConfig;
        $this->storeManager = $storeManager;
    }
    
        /**
         * getConfigValue method
         *
         * @param $field
         * @return void
         */
public function getConfigValue($field)
    {
        return $this->scopeConfig->getValue(
            $field,
            ScopeInterface::SCOPE_STORE
        );
    }
    
        /**
         * isEnable method
         *
         * @param $type
         * @return void
         */
public function isEnable($type)
    {
        return $this->getConfigValue(self::XML_SECTION_PATH."/".$type."/".self::XML_IS_ENABLE_PATH);
    }
    
        /**
         * getSender method
         *
         * @param $type
         * @return void
         */
public function getSender($type)
    {
        return $this->getConfigValue(self::XML_SECTION_PATH."/".$type."/".self::XML_SENDER_PATH);
    }
    
        /**
         * getEmailTemplate method
         *
         * @param $type
         * @return void
         */
public function getEmailTemplate($type)
    {
        return $this->getConfigValue(self::XML_SECTION_PATH."/".$type."/".self::XML_EMAIL_TEMPLATE_PATH);
    }
    
        /**
         * isNotifyToAdmin method
         *
         * @param $type
         * @return void
         */
public function isNotifyToAdmin($type)
    {
        return $this->getConfigValue(self::XML_SECTION_PATH."/".$type."/".self::XML_IS_NOTIFY_ADMIN);
    }
    
        /**
         * getAdminBccEmail method
         *
         * @param $type
         * @return void
         */
public function getAdminBccEmail($type)
    {
        return $this->getConfigValue(self::XML_SECTION_PATH."/".$type."/".self::XML_BCC_ADMIN_EMAIL);
    }
    
        /**
         * getAdminEmailTemplate method
         *
         * @param $type
         * @return void
         */
public function getAdminEmailTemplate($type)
    {
        return $this->getConfigValue(self::XML_SECTION_PATH."/".$type."/".self::XML_ADMIN_EMAIL_TEMPLATE_PATH);
    }
    
        /**
         * getCustomAdminEmailTemplate method
         *
         * @param $type
         * @return void
         */
public function getCustomAdminEmailTemplate($type)
    {
        return $this->getConfigValue(self::XML_SECTION_PATH."/".$type."/".self::XML_CUSTOM_ADMIN_EMAIL_TEMPLATE_PATH);
    }
    
        /**
         * isLoggedEnable method
         * @return void
         */
public function isLoggedEnable()
    {
        return $this->getConfigValue(self::XML_SECTION_PATH."/".self::ORDER_UPDATE."/".self::XML_IS_ENABLE_PATH);
    }
