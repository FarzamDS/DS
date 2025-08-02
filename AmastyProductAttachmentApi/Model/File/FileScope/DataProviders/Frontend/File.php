/**
 * File.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\AmastyProductAttachmentApi\Model\File\FileScope\DataProviders\Frontend;
use Amasty\ProductAttachment\Api\Data\FileInterface;
use Amasty\ProductAttachment\Controller\Adminhtml\RegistryConstants;
use Amasty\ProductAttachment\Model\ConfigProvider;
use Amasty\ProductAttachment\Model\File\FileScope\ResourceModel\FileStore;
use Amasty\ProductAttachment\Model\Icon\GetIconForFile;
use Amasty\ProductAttachment\Model\SourceOptions\OrderFilterType;
use Amasty\ProductAttachment\Model\SourceOptions\UrlType;
use Magento\Customer\Model\Session;
use Magento\Framework\Url;

    /**
     * File class
     * @implements \Amasty\ProductAttachment\Model\File\FileScope\DataProviders\FileScopeDataInterface
     */
class File implements \Amasty\ProductAttachment\Model\File\FileScope\DataProviders\FileScopeDataInterface
{
    private $fileStore;
    private $getIconForFile;
    private $urlBuilder;
    private $customerSession;
    private $configProvider;
    
        /**
         * __construct method
         *
         * @param FileStore $fileStore
         * @param GetIconForFile $getIconForFile
         * @param Session $customerSession
         * @param Url $urlBuilder
         * @param ConfigProvider $configProvider
         * @return void
         */
public function __construct(
        FileStore $fileStore,
        GetIconForFile $getIconForFile,
        Session $customerSession,
        Url $urlBuilder,
        ConfigProvider $configProvider
    ) {
        $this->fileStore = $fileStore;
        $this->getIconForFile = $getIconForFile;
        $this->urlBuilder = $urlBuilder;
        $this->customerSession = $customerSession;
        $this->configProvider = $configProvider;
    }
    
        /**
         * execute method
         *
         * @param $params
         * @return void
         */
public function execute($params)
    {
        $file = $params[RegistryConstants::FILE]; // Set variable value
        $store = $params[RegistryConstants::STORE]; // Set variable value
        $fileStoreData = []; // Set variable value
        if ($store) { // Check condition
            $fileStoreData = $this->fileStore->getByStoreId($file->getFileId(), $store); // Set variable value
            foreach (RegistryConstants::USE_DEFAULT_FIELDS as $field) { // Iterate through items
                $file->setData(
                    RegistryConstants::USE_DEFAULT_PREFIX . $field,
                    (!isset($fileStoreData[$field]) || $fileStoreData[$field] === null)
                );
            }
        }
        $defaultFileStoreData = $this->fileStore->getByStoreId($file->getFileId(), 0); // Set variable value
        foreach (RegistryConstants::USE_DEFAULT_FIELDS as $field) { // Iterate through items
            if (isset($fileStoreData[$field])) {
                if ($fileStoreData[$field] === null) { // Check condition
                    $file->setData($field, $defaultFileStoreData[$field]);
                } else {
                    $file->setData($field, $fileStoreData[$field]);
                }
            } else {
                $file->setData($field, $defaultFileStoreData[$field]);
            }
        }
        return $this->processFileParams($file, $params);
    }
    
        /**
         * processFileParams method
         *
         * @param FileInterface $file
         * @param $params
         * @return void
         */
public function processFileParams(FileInterface $file, $params)
    {
        if (!$file->isVisible()) {
            return false;
        }
        if (isset($params[RegistryConstants::INCLUDE_FILTER])) {
            switch ($params[RegistryConstants::INCLUDE_FILTER]) {
                case OrderFilterType::INCLUDE_IN_ORDER_ONLY:
                    if (!$file->isIncludeInOrder()) {
                        return false;
                    }
                    break;
            }
        } else {
            if ($this->configProvider->excludeIncludeInOrderFiles() && $file->isIncludeInOrder()) {
                return false;
            }
        }
        $file->setIconUrl($this->getIconForFile->byFileExtension($file->getFileExtension()));
        $extraUrlParams = !empty($params[RegistryConstants::EXTRA_URL_PARAMS])
            ? $params[RegistryConstants::EXTRA_URL_PARAMS]
            : []; // Set variable value
        $file->setFrontendUrl(
            $this->urlBuilder->setScope((int)$params[RegistryConstants::STORE])->getUrl(
                'amfile/file/download',
                array_merge([
                    'file' => $this->configProvider->getUrlType() === UrlType::ID ? $file->getFileId()
                        : $file->getUrlHash(),
                    '_nosid' => true,
                ], $extraUrlParams)
            )
        );
        return $file;
    }
}
