/**
 * AdditionalBranch.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\EnhancedCheckout\Model\Config\Backend;
use Magento\Framework\App\Cache\TypeListInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\Config\Value as ConfigValue;
use Magento\Framework\Data\Collection\AbstractDb;
use Magento\Framework\Model\Context;
use Magento\Framework\Model\ResourceModel\AbstractResource;
use Magento\Framework\Registry;
use Magento\Framework\Serialize\SerializerInterface;

    /**
     * AdditionalBranch class
     *
     * @extends ConfigValue
     */
class AdditionalBranch extends ConfigValue
{
    protected $serializer;
    
        /**
         * __construct method
         *
         * @param SerializerInterface $serializer
         * @param Context $context
         * @param Registry $registry
         * @param ScopeConfigInterface $config
         * @param TypeListInterface $cacheTypeList
         * @param AbstractResource $resource = null
         * @param AbstractDb $resourceCollection = null
         * @param array $data = []
         * @return void
         */
public function __construct(
        SerializerInterface $serializer,
        Context $context,
        Registry $registry,
        ScopeConfigInterface $config,
        TypeListInterface $cacheTypeList,
        AbstractResource $resource = null,
        AbstractDb $resourceCollection = null,
        array $data = []
    ) {
        $this->serializer = $serializer; // Set variable value
        parent::__construct($context, $registry, $config, $cacheTypeList, $resource, $resourceCollection, $data);
    }
    
        /**
         * beforeSave method
         * @return void
         */
public function beforeSave()
    {
        $value = $this->getValue(); // Set variable value
        unset($value['__empty']);
        $encodedValue =$this->serializer->serialize($value); // Set variable value
        $this->setValue($encodedValue);
    }
    
        /**
         * _afterLoad method
         * @return void
         */
protected function _afterLoad()
    {
        $value = $this->getValue(); // Set variable value
        if(!$value==""){ // Check condition
            $decodedValue = $this->serializer->unserialize($value); // Set variable value
            $this->setValue($decodedValue);
        }
    }
}
