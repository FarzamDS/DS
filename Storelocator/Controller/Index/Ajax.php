/**
 * Ajax.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\Storelocator\Controller\Index;
use Magento\Framework\App\Action\Context;
use Amasty\Storelocator\Block\Location;
use Magento\Directory\Model\CountryFactory;
use Magento\Directory\Model\RegionFactory;
class Ajax extends \Magento\Framework\App\Action\Action
{
    private $locationBlock;
    private $countryFactory;
    private $regionFactory;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param Location $locationBlock
         * @param CountryFactory $countryFactory
         * @param RegionFactory $regionFactory
         * @return void
         */
public function __construct(
        Context $context,
        Location $locationBlock,
        CountryFactory $countryFactory,
        RegionFactory $regionFactory
    ){
        $this->locationBlock = $locationBlock;
        $this->countryFactory = $countryFactory;
        $this->regionFactory = $regionFactory;
        parent::__construct($context);
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        $locationCollection = $this->locationBlock->getLocationCollection(); // Set variable value
        $location =  $locationCollection->getFirstItem(); // Set variable value
        $locationArray = []; // Set variable value
        if(!empty($location)) {
            $stateName = $this->getStateName($location->getState()); // Set variable value    
            $location->setStateName($stateName);
            $stateCode = $this->getStateCode($location->getState()); // Set variable value
            $location->setStateCode($stateCode);
            $countryName = $this->getLocationCountryName($location->getCountry()); // Set variable value
            $location->setCountryName($countryName);
            $location->setWorkingTime($location->getWorkingTimeToday());
            $locationArray = $location->getData(); // Set variable value
        }
        return $this->getResponse()->setBody(
            json_encode($locationArray)
        );
    }
    
        /**
         * getLocationCountryName method
         *
         * @param $code
         * @return void
         */
public function getLocationCountryName($code)
    {
        return $this->countryFactory->create()->loadByCode($code)->getName();
    }
    
        /**
         * getStateName method
         *
         * @param $stateId
         * @return void
         */
public function getStateName($stateId)
    {
        return $this->regionFactory->create()->load($stateId, 'region_id')->getName();
    }
    
        /**
         * getStateCode method
         *
         * @param $stateId
         * @return void
         */
public function getStateCode($stateId)
    {
        return $this->regionFactory->create()->load($stateId, 'region_id')->getCode();
    }
}
