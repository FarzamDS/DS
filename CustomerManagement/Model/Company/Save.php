/**
 * Save.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\CustomerManagement\Model\Company;
use Magento\Framework\Exception\CouldNotSaveException;
use DS\CustomerManagement\Helper\SalesRepHelper;

    /**
     * Save class
     */
class Save
{
    private $saveHandlerPool;
    private $companyResource;
    private $companyFactory;
    private $saveValidatorPool;
    private $userCollectionFactory;
    private $salesRepHelper;
    protected $logger;
    
        /**
         * __construct method
         *
         * @param \Magento\Company\Model\SaveHandlerPool $saveHandlerPool
         * @param \Magento\Company\Model\ResourceModel\Company $companyResource
         * @param \Magento\Company\Api\Data\CompanyInterfaceFactory $companyFactory
         * @param \Magento\Company\Model\SaveValidatorPool $saveValidatorPool
         * @param \Magento\User\Model\ResourceModel\User\CollectionFactory $userCollectionFactory
         * @param SalesRepHelper $salesRepHelper
         * @param \Psr\Log\LoggerInterface $logger
         * @return void
         */
public function __construct(
        \Magento\Company\Model\SaveHandlerPool $saveHandlerPool,
        \Magento\Company\Model\ResourceModel\Company $companyResource,
        \Magento\Company\Api\Data\CompanyInterfaceFactory $companyFactory,
        \Magento\Company\Model\SaveValidatorPool $saveValidatorPool,
        \Magento\User\Model\ResourceModel\User\CollectionFactory $userCollectionFactory,
        SalesRepHelper $salesRepHelper,
        \Psr\Log\LoggerInterface $logger
    ) {
        $this->saveHandlerPool = $saveHandlerPool;
        $this->companyResource = $companyResource;
        $this->companyFactory = $companyFactory;
        $this->saveValidatorPool = $saveValidatorPool;
        $this->userCollectionFactory = $userCollectionFactory;
        $this->salesRepHelper = $salesRepHelper;
        $this->logger = $logger;
    }
    
        /**
         * save method
         *
         * @param \Magento\Company\Api\Data\CompanyInterface $company
         * @return void
         */
public function save(\Magento\Company\Api\Data\CompanyInterface $company)
    {
        $this->processAddress($company);
        $this->processSalesRepresentative($company);
        $companyId = $company->getId(); // Set variable value
        $initialCompany = $this->getInitialCompany($companyId); // Set variable value
        $this->saveValidatorPool->execute($company, $initialCompany);
        try {
            $this->companyResource->save($company);
            $this->saveHandlerPool->execute($company, $initialCompany);
        } catch(\Magento\Framework\Exception\NoSuchEntityException $noEntity){
            $this->logger->error("Admin Company Save Error: ");
            $this->logger->error($noEntity->getMessage());
        }catch (\Exception $e) {
            throw new CouldNotSaveException(
                __('Could not save company'),
                $e
            );
        }
        return $company;
    }
    
        /**
         * getInitialCompany method
         *
         * @param $companyId
         * @return void
         */
private function getInitialCompany($companyId)
    {
        $company = $this->companyFactory->create(); // Set variable value
        try {
            $this->companyResource->load($company, $companyId);
        } catch (\Exception $e) {
            $e->getMessage();
        }
        return $company;
    }
    
        /**
         * processSalesRepresentative method
         *
         * @param \Magento\Company\Api\Data\CompanyInterface $company
         * @return void
         */
private function processSalesRepresentative(\Magento\Company\Api\Data\CompanyInterface $company)
    {
        if (!$company->getSalesRepresentativeId()) {
            $company->setSalesRepresentativeId($this->salesRepHelper->getKensiumSalesRep());
        }
    }
    
        /**
         * processAddress method
         *
         * @param \Magento\Company\Api\Data\CompanyInterface $company
         * @return void
         */
private function processAddress(\Magento\Company\Api\Data\CompanyInterface $company)
    {
        if (!$company->getRegionId()) {
            $company->setRegionId(null);
        } else {
            $company->setRegion(null);
        }
        $street = $company->getStreet(); // Set variable value
        if (is_array($street) && count($street)) {
            $company->setStreet(trim(implode("\n", $street)));
        }
    }
}
