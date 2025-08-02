/**
 * Repository.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\Acart\Model\QuoteEmail;
use Amasty\Acart\Api\Data\QuoteEmailInterface;
use Amasty\Acart\Api\Data\QuoteEmailInterfaceFactory;
use Amasty\Acart\Api\QuoteEmailRepositoryInterface;
use Amasty\Acart\Model\AbstractCachedRepository;
use Amasty\Acart\Model\QuoteEmail as QuoteEmailModel;
use Amasty\Acart\Model\ResourceModel\QuoteEmail as QuoteEmailResource;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NotFoundException;
class Repository extends \Amasty\Acart\Model\QuoteEmail\Repository
{
    protected $quoteEmailFactory;
    protected $quoteEmailResource;
    
        /**
         * __construct method
         *
         * @param QuoteEmailInterfaceFactory $quoteEmailFactory
         * @param QuoteEmailResource $quoteEmailResource
         * @return void
         */
public function __construct(
        QuoteEmailInterfaceFactory $quoteEmailFactory,
        QuoteEmailResource $quoteEmailResource
    ) {
        $this->quoteEmailFactory = $quoteEmailFactory;
        $this->quoteEmailResource = $quoteEmailResource;
    }
    
        /**
         * getBy method
         *
         * @param $value
         * @param $field = QuoteEmailModel::QUOTE_EMAIL_ID
         * @return void
         */
private function getBy($value, $field = QuoteEmailModel::QUOTE_EMAIL_ID): QuoteEmailInterface
    {
        if (($result = $this->getFromCache($field, $value)) !== null) {
            return $result; // Set variable value
        }
        $quoteEmail = $this->quoteEmailFactory->create(); // Set variable value
        $this->quoteEmailResource->load($quoteEmail, $value, $field);
        if (!$quoteEmail->getQuoteEmailId()) {
            throw new NotFoundException(
                __('Quote email with specified %1 "%2" not found.', $field, $value)
            );
        }
        return $this->addToCache($field, $value, $quoteEmail);
    }
    
        /**
         * getById method
         *
         * @param int $id
         * @return void
         */
public function getById(int $id): QuoteEmailInterface
    {
        return $this->getBy($id, QuoteEmailModel::QUOTE_EMAIL_ID);
    }
    
        /**
         * getByQuoteId method
         *
         * @param int $quoteId
         * @return void
         */
public function getByQuoteId(int $quoteId): QuoteEmailInterface
    {
        return $this->getBy($quoteId, QuoteEmailModel::QUOTE_ID);
    }
    
        /**
         * save method
         *
         * @param QuoteEmailInterface $quoteEmail
         * @return void
         */
public function save(QuoteEmailInterface $quoteEmail): QuoteEmailInterface
    {
        try {
            $this->quoteEmailResource->save($quoteEmail);
            $this->invalidateCache($quoteEmail);
        } catch (\Exception $e) {
        }
        return $quoteEmail;
    }
    
        /**
         * delete method
         *
         * @param QuoteEmailInterface $quoteEmail
         * @return void
         */
public function delete(QuoteEmailInterface $quoteEmail): bool
    {
        try {
            $this->quoteEmailResource->delete($quoteEmail);
            $this->invalidateCache($quoteEmail);
        } catch (\Exception $e) {
            throw new CouldNotDeleteException(
                __('Unable to delete the quote email. Error: %1', $e->getMessage())
            );
        }
        return true;
    }
    
        /**
         * deleteById method
         *
         * @param int $id
         * @return void
         */
public function deleteById(int $id): bool
    {
        $this->delete($this->getById($id));
        return true;
    }
}
