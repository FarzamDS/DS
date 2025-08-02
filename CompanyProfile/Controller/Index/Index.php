/**
 * Index.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\CompanyProfile\Controller\Index;
use Magento\Framework\App\Action\HttpGetActionInterface as HttpGetActionInterface;
use Magento\Framework\App\Action\HttpPostActionInterface as HttpPostActionInterface;
class Index extends \Magento\Company\Controller\Index\Index implements HttpGetActionInterface, HttpPostActionInterface
{
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\App\Action\Context $context
         * @param \Magento\Company\Model\CompanyContext $companyContext
         * @param \Psr\Log\LoggerInterface $logger
         * @param \Magento\Company\Api\CompanyManagementInterface $companyManagement
         * @return void
         */
public function __construct(
        \Magento\Framework\App\Action\Context $context,
        \Magento\Company\Model\CompanyContext $companyContext,
        \Psr\Log\LoggerInterface $logger,
        \Magento\Company\Api\CompanyManagementInterface $companyManagement
    ) {
        parent::__construct($context, $companyContext, $logger, $companyManagement);
    }
}
