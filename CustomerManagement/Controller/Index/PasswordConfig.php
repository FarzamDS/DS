/**
 * PasswordConfig.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Controller\Index;
use Magento\Framework\App\Action\Action;
use Magento\Store\Model\ScopeInterface;

    /**
     * PasswordConfig class
     *
     * @extends Action
     */
class PasswordConfig extends Action
{
    const ENABLE_DICTIONARY = 'customer_integration/password_dictionary/enable';
    private $pageFactory;
    private $resourceConnection;
    private $dictionaryCollection;
    private $scopeConfig;
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\App\Action\Context $context
         * @param \Magento\Framework\View\Result\PageFactory $pageFactory
         * @param \Magento\Framework\App\ResourceConnection $resourceConnection
         * @param \Kensium\Customer\Model\DictionaryWordsFactory $dictionaryCollection
         * @param \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig
         * @return void
         */
public function __construct(
        \Magento\Framework\App\Action\Context $context,
        \Magento\Framework\View\Result\PageFactory $pageFactory,
        \Magento\Framework\App\ResourceConnection $resourceConnection,
        \Kensium\Customer\Model\DictionaryWordsFactory $dictionaryCollection,
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig
    ) {
        $this->pageFactory = $pageFactory;
        $this->resourceConnection = $resourceConnection;
        $this->dictionaryCollection = $dictionaryCollection;
        $this->scopeConfig = $scopeConfig;
        return parent::__construct($context);
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        $password = $this->getRequest()->getParam('password'); // Set variable value
        $enableDictionary = $this->scopeConfig->getValue(
            self::ENABLE_DICTIONARY,
            ScopeInterface::SCOPE_STORE, 0
        ); // Set variable value
        if ($enableDictionary == '1') { // Check condition
            $collection = $this->dictionaryCollection->create()->getCollection(); // Set variable value
            foreach ($collection as $item) { // Iterate through items
                if (preg_match("/" . $item->getData('word') . "/i", $password)) {
                    echo 'false';
                    exit;
                }
            }
        }
    }
}
