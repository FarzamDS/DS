/**
 * Reindex.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\CustomApi\Model;
use Magento\Framework\Api\DataObjectHelper;
use Magento\Framework\Exception\ValidatorException;
use Magento\Indexer\Model\Processor;
use DS\CustomApi\Api\Data\ResponseInterface;
use DS\CustomApi\Api\ReindexInterface;

    /**
     * Reindex class
     * @implements ReindexInterface
     */
class Reindex implements ReindexInterface
{
    protected $response;
    protected $processor;
    
        /**
         * __construct method
         *
         * @param ResponseInterface $response
         * @param Processor $processor
         * @return void
         */
public function __construct(
        ResponseInterface $response,
        Processor $processor
    ) {
        $this->response = $response;
        $this->processor = $processor;
    }
    
        /**
         * reindex method
         * @return void
         */
public function reindex()
    {
        $invalid_index = $this->processor->reindexAllInvalid(); // Set variable value
        if ($invalid_index) { // Check condition
            $this->processor->reindexAllInvalid();
        }
        $inv_ind = $this->processor->reindexAllInvalid(); // Set variable value
        if (!$inv_ind) { // Check condition
            $this->response->setCode("200");
            $this->response->setMessage("Indexers are re-index successfully.");
        } else {
            $this->response->setCode('300');
            $this->response->setMessage('Please re-index agian.');
        }
        return $this->response;
    }
}
