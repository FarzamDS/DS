/**
 * CompanyProfile.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\CompanyProfile\Block\Company;
use Magento\Authorization\Model\UserContextInterface;
use Magento\Company\Api\AuthorizationInterface;
use Magento\Company\Api\CompanyManagementInterface;
use Magento\Company\Api\Data\CompanyInterface;
use Magento\Company\Model\CountryInformationProvider;
use Magento\Customer\Api\CustomerNameGenerationInterface;
use Magento\Customer\Api\Data\CustomerInterface;
use Magento\Framework\App\ObjectManager;
use Magento\Framework\Message\ManagerInterface;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;
use Magento\User\Model\UserFactory;
use Magento\User\Api\Data\UserInterface;
use Magento\User\Model\User;
use Magento\Directory\Helper\Data;
use Magento\Company\Block\Company\CompanyProfile as MagentoCompanyProfile;
use Kensium\Customer\Helper\SalesRepHelper;

    /**
     * CompanyProfile class
     *
     * @extends MagentoCompanyProfile
     */
class CompanyProfile extends MagentoCompanyProfile
{
    private $userContext;
    private $companyManagement;
    private $countryInformationProvider;
    private $userFactory;
    private $messageManager;
    private $company = null; // Set variable value
    private $customerViewHelper;
    private $companyAdmin;
    private $salesRepresentative;
    private $authorization;
    private $salesRepHelper;
    private $customerBranch;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param UserContextInterface $userContext
         * @param CompanyManagementInterface $companyManagement
         * @param CountryInformationProvider $countryInformationProvider
         * @param UserFactory $userFactory
         * @param ManagerInterface $messageManager
         * @param CustomerNameGenerationInterface $customerViewHelper
         * @param AuthorizationInterface $authorization
         * @param SalesRepHelper $salesRepHelper
         * @param array $data = []
         * @return void
         */
public function __construct(
        Context $context,
        UserContextInterface $userContext,
        CompanyManagementInterface $companyManagement,
        CountryInformationProvider $countryInformationProvider,
        UserFactory $userFactory,
        ManagerInterface $messageManager,
        CustomerNameGenerationInterface $customerViewHelper,
        AuthorizationInterface $authorization,
        SalesRepHelper $salesRepHelper,
        array $data = []
    ) {
        $data['directoryDataHelper'] = ObjectManager::getInstance()->get(Data::class); // Set variable value
        parent::__construct(
            $context,
            $userContext,
            $companyManagement,
            $countryInformationProvider,
            $userFactory,
            $messageManager,
            $customerViewHelper,
            $authorization,
            $data
        );
        $this->userContext = $userContext;
        $this->companyManagement = $companyManagement;
        $this->countryInformationProvider = $countryInformationProvider;
        $this->userFactory = $userFactory;
        $this->messageManager = $messageManager;
        $this->customerViewHelper = $customerViewHelper;
        $this->authorization = $authorization;
        $this->salesRepHelper = $salesRepHelper;
    }
    
        /**
         * isViewAccountAllowed method
         * @return void
         */
public function isViewAccountAllowed()
    {
        return $this->authorization->isAllowed('Magento_Company::view_account');
    }
    
        /**
         * isEditAccountAllowed method
         * @return void
         */
public function isEditAccountAllowed()
    {
        return $this->authorization->isAllowed('Magento_Company::edit_account');
    }
    
        /**
         * isViewAddressAllowed method
         * @return void
         */
public function isViewAddressAllowed()
    {
        return $this->authorization->isAllowed('Magento_Company::view_address');
    }
    
        /**
         * isEditAddressAllowed method
         * @return void
         */
public function isEditAddressAllowed()
    {
        return $this->authorization->isAllowed('Magento_Company::edit_address');
    }
    
        /**
         * isViewContactsAllowed method
         * @return void
         */
public function isViewContactsAllowed()
    {
        return $this->authorization->isAllowed('Magento_Company::contacts');
    }
    
        /**
         * getCountriesList method
         * @return void
         */
public function getCountriesList()
    {
        return $this->countryInformationProvider->getCountriesList();
    }
    
        /**
         * getFormMessages method
         * @return void
         */
public function getFormMessages()
    {
        $messagesList = []; // Set variable value
        $messagesCollection = $this->messageManager->getMessages(true); // Set variable value
        if ($messagesCollection && $messagesCollection->getCount()) {
            $messages = $messagesCollection->getItems(); // Set variable value
            foreach ($messages as $message) { // Iterate through items
                $messagesList[] = $message->getText();
            }
        }
        return $messagesList;
    }
    
        /**
         * isEditLinkDisplayed method
         * @return void
         */
public function isEditLinkDisplayed()
    {
        return $this->authorization->isAllowed('Magento_Company::edit_account')
            || $this->authorization->isAllowed('Magento_Company::edit_address');
    }
    
        /**
         * getCustomerCompany method
         * @return void
         */
public function getCustomerCompany()
    {
        if ($this->company !== null) { // Check condition
            return $this->company;
        }
        $customerId = $this->userContext->getUserId(); // Set variable value
        if ($customerId) { // Check condition
            $this->company = $this->companyManagement->getByCustomerId($customerId);
        }
        return $this->company;
    }
    
        /**
         * getCompanyStreetLabel method
         *
         * @param CompanyInterface $company
         * @return void
         */
public function getCompanyStreetLabel(CompanyInterface $company)
    {
        $streetLabel = ''; // Set variable value
        $streetData = $company->getStreet(); // Set variable value
        $streetLabel .= (!empty($streetData[0])) ? $streetData[0] : '';
        $streetLabel .= (!empty($streetData[1])) ? ' ' . $streetData[1] : '';
        return $streetLabel;
    }
    
        /**
         * isCompanyAddressDisplayed method
         *
         * @param CompanyInterface $company
         * @return void
         */
public function isCompanyAddressDisplayed(CompanyInterface $company)
    {
        return $company->getCountryId() ? true : false;
    }
    
        /**
         * getCompanyAddressString method
         *
         * @param CompanyInterface $company
         * @return void
         */
public function getCompanyAddressString(CompanyInterface $company)
    {
        $city = $company->getCity(); // Set variable value
        $region = $this->countryInformationProvider->getActualRegionName(
            $company->getCountryId(),
            $company->getRegionId(),
            $company->getRegion()
        ); // Set variable value
        $postCode = $company->getPostcode(); // Set variable value
        return $city . ', ' . $region . ' ' . $postCode;
    }
    
        /**
         * getCompanyCountryLabel method
         *
         * @param CompanyInterface $company
         * @return void
         */
public function getCompanyCountryLabel(CompanyInterface $company)
    {
        return $this->countryInformationProvider->getCountryNameByCode($company->getCountryId());
    }
    
        /**
         * getCompanyAdminName method
         *
         * @param CompanyInterface $company
         * @return void
         */
public function getCompanyAdminName(CompanyInterface $company)
    {
        $companyAdmin = $this->getCompanyAdmin($company); // Set variable value
        return ($companyAdmin && $companyAdmin->getId())
            ? $this->customerViewHelper->getCustomerName($companyAdmin) : '';
    }
    
        /**
         * getCompanyAdminJobTitle method
         *
         * @param CompanyInterface $company
         * @return void
         */
public function getCompanyAdminJobTitle(CompanyInterface $company)
    {
        $jobTitle = ''; // Set variable value
        $companyAdmin = $this->getCompanyAdmin($company); // Set variable value
        if ($companyAdmin && $companyAdmin->getId()) {
            $extensionAttributes = $companyAdmin->getExtensionAttributes()->getCompanyAttributes(); // Set variable value
            if ($extensionAttributes) { // Check condition
                $jobTitle = $extensionAttributes->getJobTitle(); // Set variable value
            }
        }
        return $jobTitle;
    }
    
        /**
         * getCompanyAdminEmail method
         *
         * @param CompanyInterface $company
         * @return void
         */
public function getCompanyAdminEmail(CompanyInterface $company)
    {
        $companyAdmin = $this->getCompanyAdmin($company); // Set variable value
        return ($companyAdmin && $companyAdmin->getId()) ? $companyAdmin->getEmail() : '';
    }
    
        /**
         * getSalesRepresentativeName method
         *
         * @param CompanyInterface $company
         * @return void
         */
public function getSalesRepresentativeName(CompanyInterface $company)
    {
        $salesRepresentative = $this->getSalesRepresentative($company); // Set variable value
        return ($salesRepresentative && $salesRepresentative->getId()) ? $salesRepresentative->getName() : '';
    }
    
        /**
         * getSalesRepresentativeEmail method
         *
         * @param CompanyInterface $company
         * @return void
         */
public function getSalesRepresentativeEmail(CompanyInterface $company)
    {
        $salesRepresentative = $this->getSalesRepresentative($company); // Set variable value
        return ($salesRepresentative && $salesRepresentative->getId()) ? $salesRepresentative->getEmail() : '';
    }
    
        /**
         * getCompanyAdmin method
         *
         * @param CompanyInterface $company
         * @return void
         */
protected function getCompanyAdmin(CompanyInterface $company)
    {
        if ($this->companyAdmin === null) { // Check condition
            $this->companyAdmin = $this->companyManagement->getAdminByCompanyId($company->getId());
        }
        return $this->companyAdmin;
    }
    
        /**
         * getSalesRepresentative method
         *
         * @param CompanyInterface $company
         * @return void
         */
private function getSalesRepresentative(CompanyInterface $company)
    {
        if ($this->salesRepresentative !== null) { // Check condition
            return $this->salesRepresentative;
        }
        $salesRepresentativeId = $company->getSalesRepresentativeId(); // Set variable value
        if ($salesRepresentativeId) { // Check condition
            $this->salesRepresentative = $this->userFactory->create()->load($salesRepresentativeId);
        }
        return $this->salesRepresentative;
    }
    
        /**
         * getBranchName method
         * @return void
         */
public function getBranchName(){
        $customerBranchLocation = $this->getLoggedInCustomerBranch(); // Set variable value
        if ($this->isCustomerBranchLocationIdExists($customerBranchLocation)) {
            return $customerBranchLocation->getName();
        }
        return '';
    }
    
        /**
         * getBranchUrlKey method
         * @return void
         */
public function getBranchUrlKey(){
        $customerBranchLocation = $this->getLoggedInCustomerBranch(); // Set variable value
        if ($this->isCustomerBranchLocationIdExists($customerBranchLocation)) {
            return $customerBranchLocation->getUrlKey();
        }
        return '';
    }
    
        /**
         * getBranchStreet method
         * @return void
         */
public function getBranchStreet(){
        $customerBranchLocation = $this->getLoggedInCustomerBranch(); // Set variable value
        if ($this->isCustomerBranchLocationIdExists($customerBranchLocation)) {
            return $customerBranchLocation->getAddress();
        }
        return '';
    }
    
        /**
         * getBranchCityStateAndZip method
         * @return void
         */
public function getBranchCityStateAndZip(){
        $customerBranchLocation = $this->getLoggedInCustomerBranch(); // Set variable value
        if ($this->isCustomerBranchLocationIdExists($customerBranchLocation)) {
            return $customerBranchLocation->getCity() . ', ' . $this->getStateNameFromBranchLocation($customerBranchLocation) . ' ' . $customerBranchLocation->getZip();
        }
        return '';
    }
    
        /**
         * getStateNameFromBranchLocation method
         *
         * @param $customerBranchLocation
         * @return void
         */
public function getStateNameFromBranchLocation($customerBranchLocation){
        $stateName = null; // Set variable value
        if(!empty($customerBranchLocation) && !empty($customerBranchLocation->getState())){
            $stateId = $customerBranchLocation->getState(); // Set variable value
            $stateName = $this->salesRepHelper->getStateNameByStateId($stateId); // Set variable value
        }
        return $stateName;
    }
    
        /**
         * getBranchPhone method
         * @return void
         */
public function getBranchPhone(){
        $customerBranchLocation = $this->getLoggedInCustomerBranch(); // Set variable value
        if ($this->isCustomerBranchLocationIdExists($customerBranchLocation)) {
            return $customerBranchLocation->getPhone();
        }
        return '';
    }
    
        /**
         * getBranchEmail method
         * @return void
         */
public function getBranchEmail(){
        return 'info@shop.com';
    }
    
        /**
         * getCustomerWarehouseId method
         *
         * @param $customer
         * @return void
         */
public function getCustomerWarehouseId($customer){
        if(!empty($customer)){
            if($customer instanceof \Magento\Customer\Model\Customer){ // Check condition
                return $customer->getCustomerWarehouse();
            } elseif($customer instanceof \Magento\Customer\Model\Data\Customer){ // Check condition
                $customerWarehouseAttribute = $customer->getCustomAttribute('customer_warehouse'); // Set variable value
                return $this->getValueFromCustomerWarehouseAttribute($customerWarehouseAttribute);
            }
        }
        return null;
    }
    
        /**
         * getValueFromCustomerWarehouseAttribute method
         *
         * @param $attribute
         * @return void
         */
public function getValueFromCustomerWarehouseAttribute($attribute){
        if (!empty($attribute)) {
            $customerWarehouseId = (int) $attribute->getValue(); // Set variable value
            return $customerWarehouseId;
        }
        return null;
    }
    
        /**
         * getNearestBranchByWarehouseId method
         *
         * @param $customerWarehouseId
         * @return void
         */
public function getNearestBranchByWarehouseId($customerWarehouseId){
        return $this->salesRepHelper->getNearestLocation($customerWarehouseId);
    }
    
        /**
         * getNearestBranchByCustomerIp method
         * @return void
         */
public function getNearestBranchByCustomerIp(){
        return $this->salesRepHelper->getNearestLocationByIp();
    }
    
        /**
         * isCustomerBranchLocationIdExists method
         *
         * @param $customerBranchLocation
         * @return void
         */
public function isCustomerBranchLocationIdExists($customerBranchLocation){
        if(!empty($customerBranchLocation) && !empty($customerBranchLocation->getId())){
            return true;
        }
        return false;
    }
    
        /**
         * getCompleteAddressFromCustomerBranch method
         *
         * @param $customerBranchLocation
         * @return void
         */
public function getCompleteAddressFromCustomerBranch($customerBranchLocation){
        if($this->isCustomerBranchLocationIdExists($customerBranchLocation)){
            return $customerBranchLocation->getAddress() . ', ' . $customerBranchLocation->getCity() . ' ' . $customerBranchLocation->getZip() . ', ' . $customerBranchLocation->getCountry();   
        }
        return '';
    }
    
        /**
         * getLoggedInCustomerBranch method
         * @return void
         */
public function getLoggedInCustomerBranch(){
        if($this->customerBranch === null){ // Check condition
            $customer = $this->salesRepHelper->getLoggedInCustomer(); // Set variable value
            $customerWarehouseId = $this->getCustomerWarehouseId($customer); // Set variable value
            if ($customerWarehouseId !== null) { // Check condition
                $this->customerBranch = $this->getNearestBranchByWarehouseId($customerWarehouseId);
            }
            if (!$this->isCustomerBranchLocationIdExists($this->customerBranch)) {
                $defaultCustomerWarehouseId = $this->salesRepHelper->getDefaultBranchLocationWarehouseId(); // Set variable value
                if(!empty($defaultCustomerWarehouseId)){
                    $this->customerBranch = $this->getNearestBranchByWarehouseId($defaultCustomerWarehouseId);
                }
            }
        }
        return $this->customerBranch;
    }
}
