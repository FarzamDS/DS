/**
 * Location.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\Storelocator\Block\View;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\View\Element\Template;
use Magento\Framework\Registry;
use Magento\Framework\DataObject\IdentityInterface;
use Amasty\Storelocator\Model\Location as locationModel;
use Amasty\Storelocator\Model\ConfigProvider;
use Amasty\Base\Model\Serializer;
use Amasty\Storelocator\Model\ResourceModel\Gallery\Collection;
use Amasty\Storelocator\Model\ImageProcessor;
use Amasty\Storelocator\Model\Review as reviewModel;
use Magento\Directory\Model\CountryFactory;
use Magento\Directory\Model\RegionFactory;
class Location extends \Amasty\Storelocator\Block\View\Location
{
    protected $regionFactory;
    
        /**
         * __construct method
         *
         * @param Template\Context $context
         * @param Registry $coreRegistry
         * @param ConfigProvider $configProvider
         * @param locationModel $locationModel
         * @param Collection $galleryCollection
         * @param ImageProcessor $imageProcessor
         * @param Serializer $serializer
         * @param CountryFactory $countryFactory
         * @param \Amasty\Storelocator\Helper\Data $dataHelper
         * @param RegionFactory $regionFactory
         * @param array $data = []
         * @return void
         */
public function __construct(
        Template\Context $context,
        Registry $coreRegistry,
        ConfigProvider $configProvider,
        locationModel $locationModel,
        Collection $galleryCollection,
        ImageProcessor $imageProcessor,
        Serializer $serializer,
        CountryFactory $countryFactory,
        \Amasty\Storelocator\Helper\Data $dataHelper,
        RegionFactory $regionFactory,
        array $data = []
    ) {
        parent::__construct($context, $coreRegistry, $configProvider, $locationModel, $galleryCollection, $imageProcessor, $serializer, $countryFactory, $regionFactory, $dataHelper, $data); // Set variable value
        $this->regionFactory = $regionFactory;
    }
    
        /**
         * getStateName method
         *
         * @param $key
         * @return void
         */
public function getStateName($key)
    {
        $stateName = $this->regionFactory->create()->load($key)->getName(); // Set variable value
        return $stateName ? $stateName : $this->location->getState();
    }
}
