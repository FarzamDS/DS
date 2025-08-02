/**
 * ShimsCompany.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\TestSuite\Helper;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Kensium\Customer\Model\UpdateCustomer as ShimsUpdateCustomerModel;
use Kensium\Customer\Helper\AutoHealHelperLib;

    /**
     * ShimsCompany class
     *
     * @extends AbstractHelper
     */
class ShimsCompany extends AbstractHelper
{
    const DEFAULT_TRUCK_SHIPPING_COST = 0;
    protected $autoHealHelperLib;
    
        /**
         * __construct method
         *
         * @param Context                  $context
         * @param ShimsUpdateCustomerModel $shimsUpdateCustomerModel
         * @param AutoHealHelperLib $autoHealHelperLib
         * @return void
         */
public function __construct(
        Context                  $context,
        ShimsUpdateCustomerModel $shimsUpdateCustomerModel,
        AutoHealHelperLib $autoHealHelperLib
    )
    {
        parent::__construct($context);
        $this->shimsUpdateCustomerModel = $shimsUpdateCustomerModel;
        $this->autoHealHelperLib = $autoHealHelperLib;
    }
    
        /**
         * syncCompanyAdminFromShims method
         *
         * @param $shimsCompanies
         * @return void
         */
public function syncCompanyAdminFromShims($shimsCompanies)
    {
        $this->shimsUpdateCustomerModel->run($shimsCompanies);
    }
    
        /**
         * getCreditTermIdByCode method
         *
         * @param $creditTermCode
         * @return void
         */
public function getCreditTermIdByCode($creditTermCode){
        return $this->autoHealHelperLib->getPaymentTermsFromShimsCompanyCreditTerms($creditTermCode);
    }
    
        /**
         * getTruckShippingFormattedValue method
         *
         * @param $truckShippingFlag
         * @return void
         */
public function getTruckShippingFormattedValue($truckShippingFlag){
        if ($truckShippingFlag == "true") { // Check condition
            return "1"; // Set variable value
        } else {
            return "0";
        }
    }
    
        /**
         * getDefaultTruckShippingCost method
         * @return void
         */
public function getDefaultTruckShippingCost(){
        return self::DEFAULT_TRUCK_SHIPPING_COST;
    }
    
        /**
         * getAllBuyerAccountsForCompany method
         *
         * @param $companyAdminAccount
         * @param $company
         * @return void
         */
public function getAllBuyerAccountsForCompany($companyAdminAccount, $company){
        return $this->shimsUpdateCustomerModel->getAllBuyerAccountsForCompany($companyAdminAccount, $company);
    }
}
