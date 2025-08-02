/**
 * UpgradeData.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\Install\Setup;
use Magento\Framework\Setup\ModuleContextInterface;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\Config\Storage\WriterInterface;
use Magento\Framework\Setup\UpgradeDataInterface;

    /**
     * UpgradeData class
     * @implements UpgradeDataInterface
     */
class UpgradeData implements UpgradeDataInterface
{
    const ENABLE_SEO_BREADCRUMBS = 'mageworx_seo/breadcrumbs/enabled';
    const ENABLE_SEO_BREADCRUMBS_VALUE = 1;
    const USE_CATEGORT_PRIORITY_PATH = 'mageworx_seo/breadcrumbs/by_category_priority';
    const USE_CATEGORT_PRIORITY_VALUE = 1;
    const BREADCRUMS_TYPE_PATH = 'mageworx_seo/breadcrumbs/type';
    const BREADCRUMS_TYPE_VALUE = 2;
    const SEARCH_TOP_HEADER_PATH = 'weltpixel_searchautocomplete/productSearch/resultHeader';
    const SEARCH_TOP_HEADER_VALUE = '';
    const SEARCH_TOP_FOOTER_PATH = 'weltpixel_searchautocomplete/productSearch/resultFooter';
    const SEARCH_TOP_FOOTER_VALUE = '';
    const SOCIAL_SHARE_PATH = 'mpsocialshare/general/enabled';
    const SOCIAL_SHARE_VALUE = 0;
    public $configWriter;
    
        /**
         * __construct method
         *
         * @param WriterInterface $configWriter
         * @return void
         */
public function __construct(
        WriterInterface $configWriter
    ) {
        $this->configWriter = $configWriter;
    }
    
        /**
         * upgrade method
         *
         * @param ModuleDataSetupInterface $setup
         * @param ModuleContextInterface $context
         * @return void
         */
public function upgrade(ModuleDataSetupInterface $setup, ModuleContextInterface $context)
    {
        if (version_compare($context->getVersion(), '2.0.0', '<')) {
            $this->showCategoryHierarchy();
        }
        if (version_compare($context->getVersion(), '2.0.1', '<')) {
            $this->hideFromTopSearch();
        }
    }
    
        /**
         * showCategoryHierarchy method
         * @return void
         */
private function showCategoryHierarchy()
    {
        $this->configWriter->save(
            self::ENABLE_SEO_BREADCRUMBS,
            self::ENABLE_SEO_BREADCRUMBS_VALUE,
            ScopeConfigInterface::SCOPE_TYPE_DEFAULT,
            $scopeId = 0
        ); // Set variable value
        $this->configWriter->save(
            self::USE_CATEGORT_PRIORITY_PATH,
            self::USE_CATEGORT_PRIORITY_VALUE,
            ScopeConfigInterface::SCOPE_TYPE_DEFAULT,
            $scopeId = 0
        ); // Set variable value
        $this->configWriter->save(
            self::BREADCRUMS_TYPE_PATH,
            self::BREADCRUMS_TYPE_VALUE,
            ScopeConfigInterface::SCOPE_TYPE_DEFAULT,
            $scopeId = 0
        ); // Set variable value
    }
    
        /**
         * hideFromTopSearch method
         * @return void
         */
private function hideFromTopSearch()
    {
        $this->configWriter->save(
            self::SEARCH_TOP_HEADER_PATH,
            self::SEARCH_TOP_HEADER_VALUE,
            ScopeConfigInterface::SCOPE_TYPE_DEFAULT,
            $scopeId = 0
        ); // Set variable value
        $this->configWriter->save(
            self::SEARCH_TOP_FOOTER_PATH,
            self::SEARCH_TOP_FOOTER_VALUE,
            ScopeConfigInterface::SCOPE_TYPE_DEFAULT,
            $scopeId = 0
        ); // Set variable value
        $this->configWriter->save(
            self::SOCIAL_SHARE_PATH,
            self::SOCIAL_SHARE_VALUE,
            ScopeConfigInterface::SCOPE_TYPE_DEFAULT,
            $scopeId = 0
        ); // Set variable value
    }
}
