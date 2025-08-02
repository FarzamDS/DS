/**
 * AutoHealHelperLib.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Helper;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Framework\Stdlib\DateTime\TimezoneInterface;

    /**
     * AutoHealHelperLib class
     *
     * @extends AbstractHelper
     */
class AutoHealHelperLib extends AbstractHelper
{
    const TERM_CODE_CASH_ONLY   = 0;
    const TERM_CODE_CREDIT_TERM = 1;
    const TERM_CODE_NONE        = 2;
    const TEAM_STATUS_ACTIVE    = 1;
    const TAX_EXEMPT_YES        = 1;
    const TAX_EXEMPT_NO         = 0;
    const TRUCK_SHIPPING_YES    = 1;
    const TRUCK_SHIPPING_NO     = 0;
    const DEFAULT_TRUCK_SHIPPING_COST = 0;
    const COMPANY_STATUS_PENDING_APPROVAL = 0;
    const COMPANY_STATUS_ACTIVE           = 1;
    const CUSTOMER_STATUS_ACTIVE          = 1;
    const REMOTE_SHOPPING_ON              = 1;
    const DEFAULT_ADDRESS_REGION_ID       = 154;
    const DEFAULT_ADDRESS_STREET = "No Street Address";
    const DEFAULT_ADDRESS_CITY = "No City";
    const DEFAULT_ADDRESS_ZIP = "11111";
    const DEFAULT_ADDRESS_FIRSTNAME = "Unknown";
    const DEFAULT_ADDRESS_LASTNAME = "Unknown";
    const DEFAULT_ADDRESS_COUNTRY  = "US";
    const DEFAULT_GENDER_VALUE = "1";
    const DEFAULT_WEBSITE_ID = "1";
    const DEFAULT_CUSTOMER_GROUP = "1";
    protected $timezoneInterface;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param TimezoneInterface $timezoneInterface
         * @return void
         */
public function __construct(
        Context $context,
        TimezoneInterface $timezoneInterface
    ) {
        parent::__construct($context);
        $this->timezoneInterface = $timezoneInterface;
    }
    
        /**
         * isCreditTermsExist method
         *
         * @param $creditTerms
         * @return void
         */
public function isCreditTermsExist($creditTerms){
        return $creditTerms !== null && $creditTerms !== "";
    }
    
        /**
         * isCreditTermsNone method
         *
         * @param $creditTerms
         * @return void
         */
public function isCreditTermsNone($creditTerms){
        $creditTerms = (int) $creditTerms; // Set variable value
        if ($creditTerms === self::TERM_CODE_NONE) { // Check condition
            return true; // Set variable value
        }
        return false;
    }
    
        /**
         * getCurrentDateTime method
         * @return void
         */
public function getCurrentDateTime()
    {
        return $this->timezoneInterface->date()->format('Y-m-d H:i:s');
    }
    
        /**
         * isCutomerCreditTermsAbleToPurchase method
         *
         * @param $creditTerms
         * @return void
         */
public function isCutomerCreditTermsAbleToPurchase($creditTerms)
    {
        if ($creditTerms === self::TERM_CODE_CASH_ONLY
            || $creditTerms === self::TERM_CODE_CREDIT_TERM
        ) { // Check condition
            return true; // Set variable value
        }
        return false;
    }
    
        /**
         * getPaymentTermsFromShimsCompanyCreditTerms method
         *
         * @param $creditTerms
         * @return void
         */
public function getPaymentTermsFromShimsCompanyCreditTerms($creditTerms){
        if ($creditTerms == "cashonly") { // Check condition
            return self::TERM_CODE_CASH_ONLY; // Set variable value
        } else if ($creditTerms == "credit") { // Check condition
            return self::TERM_CODE_CREDIT_TERM; // Set variable value
        } 
        return self::TERM_CODE_NONE;
    }
    
        /**
         * addLog method
         *
         * @param $msg
         * @param $fileName = "system.log"
         * @return void
         */
public function addLog($msg, $fileName = "system.log") {
        try{
            $writer = new \Zend_Log_Writer_Stream(BP . '/var/log/' . $fileName); // Set variable value
            $logger = new \Zend_Log(); // Set variable value
            $logger->addWriter($writer);
            if (is_array($msg)) {
                $logger->info(print_r($msg, true));
            } else {
                $logger->info($msg);
            }
        } catch (\Exception $e) {
        }
    }
