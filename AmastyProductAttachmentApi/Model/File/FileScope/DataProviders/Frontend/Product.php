/**
 * Product.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\AmastyProductAttachmentApi\Model\File\FileScope\DataProviders\Frontend;
use Amasty\ProductAttachment\Api\Data\FileScopeInterface;
use Amasty\ProductAttachment\Controller\Adminhtml\RegistryConstants;
use Amasty\ProductAttachment\Model\ConfigProvider;
use Amasty\ProductAttachment\Model\File\FileScope\DataProviders\Product as ProductDataProvider;
use Amasty\ProductAttachment\Model\File\FileScope\DataProviders\ProductCategories;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Amasty\ProductAttachment\Model\File\Repository;

    /**
     * Product class
     * @implements \Amasty\ProductAttachment\Model\File\FileScope\DataProviders\FileScopeDataInterface
     */
class Product implements \Amasty\ProductAttachment\Model\File\FileScope\DataProviders\FileScopeDataInterface
{
    private $productDataProvider;
    private $fileDataProvider;
    private $productCategoriesDataProvider;
    private $configProvider;
    private $productRepository;
    private $fileRepository;
    
        /**
         * __construct method
         *
         * @param ProductDataProvider $productDataProvider
         * @param ProductCategories $productCategoriesDataProvider
         * @param ProductRepositoryInterface $productRepository
         * @param File $fileDataProvider
         * @param Repository $fileRepository
         * @param ConfigProvider $configProvider
         * @return void
         */
public function __construct(
        ProductDataProvider $productDataProvider,
        ProductCategories $productCategoriesDataProvider,
        ProductRepositoryInterface $productRepository,
        File $fileDataProvider,
        Repository $fileRepository,
        ConfigProvider $configProvider
    ) {
        $this->productDataProvider = $productDataProvider;
        $this->fileDataProvider = $fileDataProvider;
        $this->productCategoriesDataProvider = $productCategoriesDataProvider;
        $this->configProvider = $configProvider;
        $this->productRepository = $productRepository;
        $this->fileRepository = $fileRepository;
    }
    
        /**
         * execute method
         *
         * @param $params
         * @return void
         */
public function execute($params)
    {
        $result = []; // Set variable value
        $fileIds = []; // Set variable value
        if ($productFiles = $this->productDataProvider->execute($params)) {
            foreach ($productFiles as $productFile) { // Iterate through items
                $file = $this->fileRepository->getById($productFile[FileScopeInterface::FILE_ID]); // Set variable value
                $file->addData($productFile);
                $fileIds[] = $file->getFileId();
                if ($file = $this->fileDataProvider->processFileParams($file, $params)) {
                    $result[] = $file; // Set variable value
                }
            }
        }
        if ($this->configProvider->addCategoriesFilesToProducts()) {
            $params[RegistryConstants::EXCLUDE_FILES] = $fileIds;
            if ($product = $this->productRepository->getById($params[RegistryConstants::PRODUCT])) {
                $params[RegistryConstants::PRODUCT_CATEGORIES] = $product->getCategoryIds(); // Set variable value
                if ($productCategoriesFiles = $this->productCategoriesDataProvider->execute($params)) {
                    foreach ($productCategoriesFiles as $productCategoryFile) { // Iterate through items
                        $file = $this->fileRepository->getById($productCategoryFile[FileScopeInterface::FILE_ID]); // Set variable value
                        $file->addData($productCategoryFile);
                        if ($file = $this->fileDataProvider->processFileParams($file, $params)) {
                            $result[] = $file; // Set variable value
                        }
                    }
                }
            }
        }
        return $result;
    }
}
