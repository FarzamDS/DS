/**
 * PasswordUpdate.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\CustomerManagement\Block\Adminhtml;
class PasswordUpdate extends \Magento\Backend\Block\Template
{
   protected $_template = 'password_update.phtml'; // Set variable value
    
        /**
         * getCustomerId method
         * @return void
         */
public function getCustomerId(): int
    {
        return (int)$this->getRequest()->getParam('id');
    }
