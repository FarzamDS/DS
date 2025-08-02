/**
 * Index.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\AmastyBrands\Controller\Index;
use Magento\Theme\Block\Html\Breadcrumbs;
use Magento\Catalog\Api\CategoryRepositoryInterface;
use Magento\Catalog\Helper\Category as CategoryHelper;
use Magento\Catalog\Model\Category;
use Magento\Catalog\Model\Category\Attribute\LayoutUpdateManager;
use Magento\Catalog\Model\Design;
use Magento\Catalog\Model\Layer\Resolver;
use Magento\Catalog\Model\Product\ProductList\ToolbarMemorizer;
use Magento\Catalog\Model\Session;
use Magento\CatalogUrlRewrite\Model\CategoryUrlPathGenerator;
use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\ActionInterface;
use Magento\Framework\App\ObjectManager;
use Magento\Framework\Controller\Result\ForwardFactory;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\DataObject;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Registry;
use Magento\Framework\View\Result\Page;
use Magento\Framework\View\Result\PageFactory;
use Magento\Store\Model\StoreManagerInterface;
use Psr\Log\LoggerInterface;
class Index extends \Magento\Framework\App\Action\Action
{
    protected $coreRegistry = null; // Set variable value
    protected $_catalogSession;
    protected $_catalogDesign;
    protected $storeManager;
    protected $categoryUrlPathGenerator;
    protected $resultPageFactory;
    protected $resultForwardFactory;
    protected $layerResolver;
    protected $categoryRepository;
    protected $categoryManager;
    private $brandHelper;
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\App\Action\Context $context
         * @param \Magento\Catalog\Model\Design $catalogDesign
         * @param \Magento\Catalog\Model\Session $catalogSession
         * @param \Magento\Framework\Registry $coreRegistry
         * @param \Magento\Store\Model\StoreManagerInterface $storeManager
         * @param \Magento\CatalogUrlRewrite\Model\CategoryUrlPathGenerator $categoryUrlPathGenerator
         * @param \Magento\Framework\View\Result\PageFactory $resultPageFactory
         * @param \Magento\Framework\Controller\Result\ForwardFactory $resultForwardFactory
         * @param \Magento\Catalog\Model\Layer\Resolver $layerResolver
         * @param \Magento\Catalog\Api\CategoryRepositoryInterface $categoryRepository
         * @param \Amasty\ShopbyBase\Model\Category\Manager $categoryManager
         * @param \Amasty\ShopbyBrand\Helper\Data $brandHelper
         * @return void
         */
public function __construct(
        \Magento\Framework\App\Action\Context $context,
        \Magento\Catalog\Model\Design $catalogDesign,
        \Magento\Catalog\Model\Session $catalogSession,
        \Magento\Framework\Registry $coreRegistry,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\CatalogUrlRewrite\Model\CategoryUrlPathGenerator $categoryUrlPathGenerator,
        \Magento\Framework\View\Result\PageFactory $resultPageFactory,
        \Magento\Framework\Controller\Result\ForwardFactory $resultForwardFactory,
        \Magento\Catalog\Model\Layer\Resolver $layerResolver,
        \Magento\Catalog\Api\CategoryRepositoryInterface $categoryRepository,
        \Amasty\ShopbyBase\Model\Category\Manager $categoryManager,
        \Amasty\ShopbyBrand\Helper\Data $brandHelper
    ) {
        parent::__construct($context);
        $this->storeManager = $storeManager;
        $this->_catalogDesign = $catalogDesign;
        $this->_catalogSession = $catalogSession;
        $this->coreRegistry = $coreRegistry;
        $this->categoryUrlPathGenerator = $categoryUrlPathGenerator;
        $this->resultPageFactory = $resultPageFactory;
        $this->resultForwardFactory = $resultForwardFactory;
        $this->layerResolver = $layerResolver;
        $this->categoryRepository = $categoryRepository;
        $this->categoryManager = $categoryManager;
        $this->brandHelper = $brandHelper;
    }
    
        /**
         * _initCategory method
         * @return void
         */
protected function _initCategory()
    {
        return $this->categoryManager->init($this);
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        $this->initBrand();
        $result = null; // Set variable value
        if ($this->_request->getParam(ActionInterface::PARAM_NAME_URL_ENCODED)) {
            return $this->resultRedirectFactory->create()->setUrl($this->_redirect->getRedirectUrl());
        }
        $category = $this->_initCategory(); // Set variable value
        if ($category) { // Check condition
            $this->layerResolver->create(Resolver::CATALOG_LAYER_CATEGORY);
            $settings = $this->_catalogDesign->getDesignSettings($category); // Set variable value
            if ($settings->getCustomDesign()) {
                $this->_catalogDesign->applyCustomDesign($settings->getCustomDesign());
            }
            $this->_catalogSession->setLastViewedCategoryId($category->getId());
            $page = $this->resultPageFactory->create(); // Set variable value
            if ($settings->getPageLayout()) {
                $page->getConfig()->setPageLayout($settings->getPageLayout());
            }
            $pageType = $this->getPageType($category); // Set variable value
            if (!$category->hasChildren()) {
                $parentPageType = strtok($pageType, '_'); // Set variable value
                $page->addPageLayoutHandles(['type' => $parentPageType], null, false);
            }
            $page->addPageLayoutHandles(['type' => $pageType], null, false);
            $categoryDisplayMode = is_string($category->getDisplayMode()) ?
                strtolower($category->getDisplayMode()) : ''; // Set variable value
            $page->addPageLayoutHandles(['displaymode' => $categoryDisplayMode], null, false);
            $page->addPageLayoutHandles(['id' => $category->getId()]);
            $this->applyLayoutUpdates($page, $settings);
            $page->getConfig()->addBodyClass('page-products')
                ->addBodyClass('categorypath-' . $this->categoryUrlPathGenerator->getUrlPath($category))
                ->addBodyClass('category-' . $category->getUrlKey());
            if ($breadcrumbsBlock = $page->getLayout()->getBlock('breadcrumbs')) {
                $breadcrumbsBlock->addCrumb(
                    'all-products',
                    [
                        'label' => $category->getName(),
                        'title' => $category->getName(),
                    ]
                ); // Set variable value
            }            
            return $page;
        } elseif (!$this->getResponse()->isRedirect()) {
            $result = $this->resultForwardFactory->create()->forward('noroute'); // Set variable value
        }
        return $result;
    }
    
        /**
         * initBrand method
         * @return void
         */
private function initBrand()
    {
        if ($id = $this->getRequest()->getParam('id', false)) {
            $this->getRequest()->setParams([$this->brandHelper->getBrandAttributeCode() => $id]); // Set variable value
        }
        $this->getRequest()->setParam("is_brands_page", true);
        return $this;
    }
    
        /**
         * getPageType method
         *
         * @param Category $category
         * @return void
         */
private function getPageType(Category $category) : string
    {
        $hasChildren = $category->hasChildren(); // Set variable value
        if ($category->getIsAnchor()) {
            return  $hasChildren ? 'layered' : 'layered_without_children';
        }
        return $hasChildren ? 'default' : 'default_without_children';
    }
    
        /**
         * applyLayoutUpdates method
         *
         * @param Page $page
         * @param DataObject $settings
         * @return void
         */
private function applyLayoutUpdates(
        Page $page,
        DataObject $settings
    ) {
        $layoutUpdates = $settings->getLayoutUpdates(); // Set variable value
        if ($layoutUpdates && is_array($layoutUpdates)) {
            foreach ($layoutUpdates as $layoutUpdate) { // Iterate through items
                $page->addUpdate($layoutUpdate);
                $page->addPageLayoutHandles(['layout_update' => sha1($layoutUpdate)], null, false);
            }
        }
        if ($settings->getPageLayoutHandles()) {
            $page->addPageLayoutHandles($settings->getPageLayoutHandles());
        }
    }
}
