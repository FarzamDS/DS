/**
 * FrontendAttachment.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\AmastyProductAttachmentApi\Model;
use DS\AmastyProductAttachmentApi\Api\FrontendAttachmentInterface;
use Amasty\ProductAttachment\Controller\Adminhtml\RegistryConstants;
use Amasty\ProductAttachment\Model\File\FileScope\FileScopeDataProviderInterface;
use Amasty\ProductAttachment\Model\SourceOptions\OrderFilterType;
use Magento\Store\Model\StoreManagerInterface;
use Amasty\ProductAttachmentApi\Model\File\FrontendFileFactory;

    /**
     * FrontendAttachment class
     * @implements FrontendAttachmentInterface
     */
class FrontendAttachment implements FrontendAttachmentInterface
{
    private $fileScopeDataProvider;
    private $params = []; // Set variable value
    private $storeManager;
    private $frontendFileFactory;
    
        /**
         * __construct method
         *
         * @param FileScopeDataProviderInterface $fileScopeDataProvider
         * @param FrontendFileFactory $frontendFileFactory
         * @param StoreManagerInterface $storeManager
         * @return void
         */
public function __construct(
        FileScopeDataProviderInterface $fileScopeDataProvider,
        FrontendFileFactory $frontendFileFactory,
        StoreManagerInterface $storeManager
    ) {
        $this->fileScopeDataProvider = $fileScopeDataProvider;
        $this->params = [];
        $this->storeManager = $storeManager;
        $this->frontendFileFactory = $frontendFileFactory;
    }
    
        /**
         * getByProductId method
         *
         * @param $productId
         * @param $extraUrlParams = []
         * @param $includeInOrderOnly = false
         * @param $amastyCustomerGroup = 0
         * @return void
         */
public function getByProductId(
        $productId,
        $extraUrlParams = [],
        $includeInOrderOnly = false,
        $amastyCustomerGroup = 0
    ) {
        $this->params[RegistryConstants::CUSTOMER_GROUP] = $amastyCustomerGroup; // Set variable value
        $this->params[RegistryConstants::PRODUCT] = $productId;
        $this->params[RegistryConstants::STORE] = $this->storeManager->getStore()->getId();
        if ($includeInOrderOnly) { // Check condition
            $this->params[RegistryConstants::INCLUDE_FILTER] = OrderFilterType::INCLUDE_IN_ORDER_ONLY;
        }
        if (!empty($extraUrlParams)) {
            $this->params[RegistryConstants::EXTRA_URL_PARAMS] = $extraUrlParams;
        }
        return $this->processAttachments(
            $this->fileScopeDataProvider->execute(
                $this->params,
                'frontendAllProduct'
            )
        );
    }
    
        /**
         * processAttachments method
         *
         * @param $attachments
         * @return void
         */
private function processAttachments($attachments)
    {
        $result = []; // Set variable value
        foreach ($attachments as $file) { // Iterate through items
            $frontEndFile = $this->frontendFileFactory->create(); // Set variable value
            $frontEndFile->setData($file->getData());
            $frontEndFile->setUrl($file->getFrontendUrl());
            $frontEndFile->setFileName($file->getFileName());
            $result[] = $frontEndFile;
        }
        return $result;
    }
}
