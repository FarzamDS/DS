/**
 * RegistrationCookie.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php 
declare(strict_types=1);
namespace DS\CustomerManagement\Cookie;
use Magento\Framework\Stdlib\CookieManagerInterface;
use Magento\Framework\Stdlib\Cookie\CookieMetadataFactory;
use Magento\Framework\Session\SessionManagerInterface;

    /**
     * RegistrationCookie class
     */
class RegistrationCookie
{
    const COOKIE_NAME = 'RegistrationCookie';
    const COOKIE_DURATION = 86400;
    private $cookieManager;
    private $cookieMetadataFactory;
    private $sessionManager;
    
        /**
         * __construct method
         *
         * @param CookieManagerInterface $cookieManager
         * @param CookieMetadataFactory $cookieMetadataFactory
         * @param SessionManagerInterface $sessionManager
         * @return void
         */
public function __construct(
        CookieManagerInterface $cookieManager,
        CookieMetadataFactory $cookieMetadataFactory,
        SessionManagerInterface $sessionManager
    ) {
        $this->cookieManager = $cookieManager;
        $this->cookieMetadataFactory = $cookieMetadataFactory;
        $this->sessionManager = $sessionManager;
    }
    
        /**
         * get method
         * @return void
         */
public function get()
    {
        return $this->cookieManager->getCookie(self::COOKIE_NAME);
    }
    
        /**
         * set method
         *
         * @param $value
         * @param $duration = self::COOKIE_NAME
         * @return void
         */
public function set($value, $duration = self::COOKIE_NAME)
    {
        $metadata = $this->cookieMetadataFactory
            ->createPublicCookieMetadata()
            ->setDuration($duration)
            ->setPath($this->sessionManager->getCookiePath())
            ->setDomain($this->sessionManager->getCookieDomain()); // Set variable value
        $this->cookieManager->setPublicCookie(
            self::COOKIE_NAME,
            $value,
            $metadata
        );
    }
    
        /**
         * delete method
         * @return void
         */
public function delete()
    {
        $duration = self::COOKIE_NAME; // Set variable value
        $metadata = $this->cookieMetadataFactory
            ->createPublicCookieMetadata()
            ->setDuration($duration)
            ->setPath($this->sessionManager->getCookiePath())
            ->setDomain($this->sessionManager->getCookieDomain()); // Set variable value
        $this->cookieManager->deleteCookie(
            self::COOKIE_NAME,
            $metadata
        );
    }
}
