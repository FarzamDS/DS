/**
 * Index.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\CustomerManagement\Controller\Users;
use Magento\Framework\Controller\ResultFactory;
use Magento\Company\Controller\Users\Index as UserIndex;

    /**
     * Index class
     *
     * @extends UserIndex
     */
class Index extends UserIndex
{
    const COMPANY_RESOURCE = 'Magento_Company::users_view';
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        if ($this->companyContext->getCustomerId()) {
            $resultPage = $this->resultFactory->create(ResultFactory::TYPE_PAGE); // Set variable value
            $resultPage->getConfig()->getTitle()->set(__('Users'));
        } else {
            $resultPage = $this->resultRedirectFactory->create()->setRefererUrl(); // Set variable value
        }
        return $resultPage;
    }
}
