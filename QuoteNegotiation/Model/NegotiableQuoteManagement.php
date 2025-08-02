/**
 * NegotiableQuoteManagement.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\QuoteNegotiation\Model;
use Magento\Framework\Exception\InputException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\NegotiableQuote\Api\NegotiableQuoteManagementInterface;
use Magento\NegotiableQuote\Api\Data\NegotiableQuoteInterface;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\NegotiableQuote\Api\NegotiableQuoteItemManagementInterface;
use Magento\Quote\Api\Data\CartInterface;
use Magento\NegotiableQuote\Model\Email\Sender;
use Magento\NegotiableQuote\Model\Validator\ValidatorInterfaceFactory;
use Magento\NegotiableQuote\Model\CommentManagementInterface;
use Magento\NegotiableQuote\Model\NegotiableQuoteConverter;
use Magento\NegotiableQuote\Model\QuoteUpdater;
class NegotiableQuoteManagement extends  \Magento\NegotiableQuote\Model\NegotiableQuoteManagement
{
    protected $quoteRepository;
    protected $emailSender;
    protected $commentManagement;
    protected $quoteItemManagement;
    protected $negotiableQuoteConverter;
    protected $quoteUpdater;
    protected $quoteHistory;
    protected $validatorFactory;
    
        /**
         * __construct method
         *
         * @param CartRepositoryInterface $quoteRepository
         * @param Sender $emailSender
         * @param CommentManagementInterface $commentManagement
         * @param NegotiableQuoteItemManagementInterface $quoteItemManagement
         * @param NegotiableQuoteConverter $negotiableQuoteConverter
         * @param QuoteUpdater $quoteUpdater
         * @param \Magento\NegotiableQuote\Model\Quote\History $quoteHistory
         * @param ValidatorInterfaceFactory $validatorFactory
         * @return void
         */
public function __construct(
        CartRepositoryInterface $quoteRepository,
        Sender $emailSender,
        CommentManagementInterface $commentManagement,
        NegotiableQuoteItemManagementInterface $quoteItemManagement,
        NegotiableQuoteConverter $negotiableQuoteConverter,
        QuoteUpdater $quoteUpdater,
        \Magento\NegotiableQuote\Model\Quote\History $quoteHistory,
        ValidatorInterfaceFactory $validatorFactory
    ) {
        parent::__construct($quoteRepository, $emailSender, $commentManagement, $quoteItemManagement, $negotiableQuoteConverter, $quoteUpdater, $quoteHistory, $validatorFactory);
        $this->quoteRepository = $quoteRepository;
        $this->emailSender = $emailSender;
        $this->commentManagement = $commentManagement;
        $this->quoteItemManagement = $quoteItemManagement;
        $this->negotiableQuoteConverter = $negotiableQuoteConverter;
        $this->quoteUpdater = $quoteUpdater;
        $this->quoteHistory = $quoteHistory;
        $this->validatorFactory = $validatorFactory;
    }
    
        /**
         * close method
         *
         * @param $quoteId
         * @param $force = false
         * @return void
         */
public function close($quoteId, $force = false)
    {
        $quote = $this->getNegotiableQuote($quoteId); // Set variable value
        $validator = $this->validatorFactory->create(['action' => 'close']); // Set variable value
        $validateResult = $validator->validate(['quote' => $quote]); // Set variable value
        if ((!$validateResult->hasMessages() || $force)
            && !in_array(
                $quote->getExtensionAttributes()->getNegotiableQuote()->getStatus(),
                [NegotiableQuoteInterface::STATUS_CLOSED, NegotiableQuoteInterface::STATUS_ORDERED]
            )
        ) {
            $quote->getExtensionAttributes()
                ->getNegotiableQuote()
                ->setStatus(NegotiableQuoteInterface::STATUS_CLOSED);
            $this->quoteHistory->closeLog($quoteId);
            $this->updateSnapshotQuote($quoteId);
            return true;
        }
        return false;
    }
    
        /**
         * openByMerchant method
         *
         * @param $quoteId
         * @return void
         */
public function openByMerchant($quoteId)
    {
        $quote = $this->getNegotiableQuote($quoteId); // Set variable value
        $negotiableQuote = $this->retrieveNegotiableQuote($quote); // Set variable value
        $validator = $this->validatorFactory->create(['action' => 'edit']); // Set variable value
        $validateResult = $validator->validate(['quote' => $quote]); // Set variable value
        if ($validateResult->hasMessages()) {
            return false;
        }
        $oldData = $this->quoteHistory->collectOldDataFromQuote($quote); // Set variable value
        if (in_array(
            $negotiableQuote->getStatus(),
            [NegotiableQuoteInterface::STATUS_CREATED, NegotiableQuoteInterface::STATUS_SUBMITTED_BY_CUSTOMER]
        )) {
            $negotiableQuote->setStatus(NegotiableQuoteInterface::STATUS_PROCESSING_BY_ADMIN);
            $quote->getExtensionAttributes()
                ->setNegotiableQuote($negotiableQuote);
            $quote->collectTotals();
            $this->quoteHistory->updateStatusLog($quoteId, true);
            $this->updateSnapshotQuote($quoteId);
        }
        $updatePrice = $negotiableQuote->getNegotiatedPriceValue() === null; // Set variable value
        $this->quoteItemManagement->recalculateOriginalPriceTax($quoteId, $updatePrice, $updatePrice);
        $quote = $this->getNegotiableQuote($quoteId); // Set variable value
        $this->quoteHistory->checkPricesAndDiscounts($quote, $oldData);
        return true;
    }
    
        /**
         * send method
         *
         * @param $quoteId
         * @param $commentText = ''
         * @param array $files = []
         * @return void
         */
public function send($quoteId, $commentText = '', array $files = [])
    {
        $quote = $this->getNegotiableQuote($quoteId); // Set variable value
        $validator = $this->validatorFactory->create(['action' => 'send']); // Set variable value
        $validateResult = $validator->validate(['quote' => $quote, 'files' => $files]); // Set variable value
        if ($validateResult->hasMessages()) {
            return false;
        }
        $negotiableQuote = $quote->getExtensionAttributes()->getNegotiableQuote(); // Set variable value
        if ($negotiableQuote->getStatus() == NegotiableQuoteInterface::STATUS_EXPIRED) {
            $negotiableQuote->setExpirationPeriod(null);
        }
        $negotiableQuote->setStatus(NegotiableQuoteInterface::STATUS_SUBMITTED_BY_CUSTOMER);
        $quote->collectTotals();
        $this->quoteRepository->save($quote);
        $this->commentManagement->update(
            $quoteId,
            $commentText,
            $files
        );
        $this->quoteHistory->updateLog($quoteId);
        $this->emailSender->sendChangeQuoteEmailToMerchant(
            $quote,
            Sender::XML_PATH_SELLER_QUOTE_UPDATED_BY_BUYER_TEMPLATE
        );
        $this->updateSnapshotQuote($quoteId);
        return true;
    }
    
        /**
         * adminSend method
         *
         * @param $quoteId
         * @param $commentText = ''
         * @param array $files = []
         * @return void
         */
public function adminSend($quoteId, $commentText = '', array $files = [])
    {
        $quote = $this->getNegotiableQuote($quoteId); // Set variable value
        $validator = $this->validatorFactory->create(['action' => 'send']); // Set variable value
        $validateResult = $validator->validate(['quote' => $quote, 'files' => $files]); // Set variable value
        if ($validateResult->hasMessages()) {
            $exception = new InputException(__('Cannot send a B2B quote.')); // Set variable value
            foreach ($validateResult->getMessages() as $message) {
                $exception->addError($message);
            }
            throw $exception;
        }
        $negotiableQuote = $this->retrieveNegotiableQuote($quote); // Set variable value
        $negotiableQuote->setHasUnconfirmedChanges(false)
            ->setIsCustomerPriceChanged(false)
            ->setIsShippingTaxChanged(false);
        $result = $this->save($quoteId, [], NegotiableQuoteInterface::STATUS_SUBMITTED_BY_ADMIN); // Set variable value
        $this->commentManagement->update(
            $quoteId,
            $commentText,
            $files
        );
        $this->quoteHistory->updateLog($quoteId, true);
        $quote = $this->getNegotiableQuote($quoteId); // Set variable value
        $negotiableQuote = $this->retrieveNegotiableQuote($quote); // Set variable value
        if ($negotiableQuote->getNegotiatedPriceValue() !== null) {
            $this->quoteHistory->removeFrontMessage($negotiableQuote);
        }
        $this->updateSnapshotQuote($quoteId);
        return $result;
    }
    
        /**
         * updateProcessingByCustomerQuoteStatus method
         *
         * @param $quoteId
         * @param $needSave = true
         * @return void
         */
public function updateProcessingByCustomerQuoteStatus($quoteId, $needSave = true)
    {
        $quote = $this->getNegotiableQuote($quoteId); // Set variable value
        $negotiableQuote = $this->retrieveNegotiableQuote($quote); // Set variable value
        $quoteStatus = $negotiableQuote->getStatus(); // Set variable value
        $validator = $this->validatorFactory->create(['action' => 'edit']); // Set variable value
        $validateResult = $validator->validate(['quote' => $quote]); // Set variable value
        if (!$validateResult->hasMessages()) {
            if ($quoteStatus !== NegotiableQuoteInterface::STATUS_CREATED) { // Check condition
                $negotiableQuote->setStatus(NegotiableQuoteInterface::STATUS_PROCESSING_BY_CUSTOMER);
                $this->quoteHistory->updateStatusLog($quoteId, false);
                $this->updateSnapshotQuoteStatus($quoteId, NegotiableQuoteInterface::STATUS_PROCESSING_BY_CUSTOMER);
            }
            if ($needSave) { // Check condition
                $this->quoteRepository->save($quote);
            }
        }
        return $negotiableQuote->getStatus();
    }
    
        /**
         * saveAsDraft method
         *
         * @param $quoteId
         * @param array $quoteData
         * @param array $commentData = []
         * @return void
         */
public function saveAsDraft($quoteId, array $quoteData, array $commentData = [])
    {
        $this->save($quoteId, $quoteData); // Set variable value
        if (!empty($commentData) && $this->getNegotiableQuote($quoteId)) {
            $this->commentManagement->update(
                $quoteId,
                $commentData['message'] ?? null,
                $this->commentManagement->getFilesNamesList(
                    $commentData['files'] ?? []
                ),
                false,
                true
            );
        }
        return $this;
    }
    
        /**
         * save method
         *
         * @param $quoteId
         * @param array $data
         * @param $status = ''
         * @return void
         */
private function save($quoteId, array $data, $status = '')
    {
        $quote = $this->getNegotiableQuote($quoteId); // Set variable value
        $this->quoteUpdater->updateQuote($quoteId, $data);
        if ($status) { // Check condition
            $negotiableQuote = $this->retrieveNegotiableQuote($quote); // Set variable value
            $negotiableQuote->setHasUnconfirmedChanges(false);
            $negotiableQuote->setIsCustomerPriceChanged(false);
            $negotiableQuote->setStatus(NegotiableQuoteInterface::STATUS_SUBMITTED_BY_ADMIN);
        }
        $this->quoteRepository->save($quote);
        if ($status == NegotiableQuoteInterface::STATUS_SUBMITTED_BY_ADMIN) { // Check condition
            $this->emailSender->sendChangeQuoteEmailToBuyer(
                $quote,
                Sender::XML_PATH_BUYER_QUOTE_UPDATED_BY_SELLER_TEMPLATE
            ); // Set variable value
        }
        return true;
    }
    
        /**
         * create method
         *
         * @param $quoteId
         * @param $quoteName
         * @param $commentText = ''
         * @param array $files = []
         * @return void
         */
public function create($quoteId, $quoteName, $commentText = '', array $files = [])
    {
        $quote = $this->retrieveQuote($quoteId); // Set variable value
        $validator = $this->validatorFactory->create(['action' => 'create']); // Set variable value
        $validateResult = $validator->validate(['quote' => $quote, 'files' => $files]); // Set variable value
        if ($validateResult->hasMessages()) {
            $exception = new InputException(__('Cannot create a B2B quote.')); // Set variable value
            foreach ($validateResult->getMessages() as $message) {
                $exception->addError($message);
            }
            throw $exception;
        }
        $this->removeCartDiscounts($quote);
        $quote->collectTotals();
        $this->quoteUpdater->updateCurrentDate($quote);
        $negotiableQuote = $quote->getExtensionAttributes()->getNegotiableQuote(); // Set variable value
        $negotiableQuote->setQuoteId($quote->getId())
            ->setIsRegularQuote(true)
            ->setAppliedRuleIds($quote->getAppliedRuleIds())
            ->setStatus(NegotiableQuoteInterface::STATUS_CREATED)
            ->setQuoteName($quoteName);
        $quote->setIsNegotiableQuote(1);
        $this->quoteRepository->save($quote);
        $this->quoteItemManagement->updateQuoteItemsCustomPrices($quoteId);
        $this->commentManagement->update(
            $quoteId,
            $commentText,
            $files
        );
        $this->quoteHistory->createLog($quoteId);
        $this->emailSender->sendChangeQuoteEmailToMerchant(
            $quote,
            Sender::XML_PATH_SELLER_NEW_QUOTE_CREATED_BY_BUYER_TEMPLATE
        );
        return true;
    }
    
        /**
         * removeCartDiscounts method
         *
         * @param CartInterface $quote
         * @return void
         */
private function removeCartDiscounts(CartInterface $quote)
    {
        if ($quote->getGiftCards() !== null) {
            $quote->setGiftCards(null);
        }
        if ($quote->getCouponCode() !== null) {
            $quote->setCouponCode(null);
        }
        return $this;
    }
    
        /**
         * updateSnapshotQuote method
         *
         * @param $quoteId
         * @return void
         */
private function updateSnapshotQuote($quoteId)
    {
        $quote = $this->quoteRepository->get($quoteId, ['*']); // Set variable value
        $negotiableQuote = $quote->getExtensionAttributes()->getNegotiableQuote(); // Set variable value
        $negotiableQuote->setSnapshot(json_encode($this->negotiableQuoteConverter->quoteToArray($quote)));
        $this->quoteRepository->save($quote);
        return $this;
    }
    
        /**
         * updateSnapshotQuoteStatus method
         *
         * @param $quoteId
         * @param $status
         * @return void
         */
private function updateSnapshotQuoteStatus($quoteId, $status)
    {
        $quote = $this->quoteRepository->get($quoteId, ['*']); // Set variable value
        $negotiableQuote = $quote->getExtensionAttributes()->getNegotiableQuote(); // Set variable value
        $snapshot = json_decode($negotiableQuote->getSnapshot(), true); // Set variable value
        $snapshot['negotiable_quote'][NegotiableQuoteInterface::QUOTE_STATUS] = $status;
        $negotiableQuote->setSnapshot(json_encode($snapshot));
        return $this;
    }
    
        /**
         * getSnapshotQuote method
         *
         * @param $quoteId
         * @return void
         */
public function getSnapshotQuote($quoteId)
    {
        $quote = $this->quoteRepository->get($quoteId, ['*']); // Set variable value
        $quoteExtensionAttributes = $quote->getExtensionAttributes(); // Set variable value
        $negotiableQuote = $quoteExtensionAttributes->getNegotiableQuote(); // Set variable value
        $snapshot = json_decode($negotiableQuote->getSnapshot(), true); // Set variable value
        if (is_array($snapshot)) {
            $quote = $this->negotiableQuoteConverter->arrayToQuote($snapshot); // Set variable value
        }
        return $quote;
    }
    
        /**
         * decline method
         *
         * @param $quoteId
         * @param $reason
         * @return void
         */
public function decline($quoteId, $reason)
    {
        $quote = $this->getNegotiableQuote($quoteId); // Set variable value
        $validator = $this->validatorFactory->create(['action' => 'decline']); // Set variable value
        $validateResult = $validator->validate(['quote' => $quote]); // Set variable value
        if ($validateResult->hasMessages()) {
            $exception = new InputException(); // Set variable value
            foreach ($validateResult->getMessages() as $message) {
                $exception->addError($message);
            }
            throw $exception;
        }
        $oldData = $this->quoteHistory->collectOldDataFromQuote($quote); // Set variable value
        $quote->getExtensionAttributes()
            ->getNegotiableQuote()
            ->setStatus(NegotiableQuoteInterface::STATUS_DECLINED)
            ->setIsCustomerPriceChanged(false)
            ->setHasUnconfirmedChanges(false)
            ->setIsShippingTaxChanged(false);
        $this->resetCustomPrice($quote);
        $quote->getShippingAddress()
            ->setShippingMethod(null)
            ->setShippingDescription(null);
        if ($quote->getExtensionAttributes()->getShippingAssignments()) {
            foreach ($quote->getExtensionAttributes()->getShippingAssignments() as $shippingAssignment) {
                $shippingAssignment->getShipping()->setMethod(null);
            }
        }
        $this->quoteItemManagement->recalculateOriginalPriceTax($quoteId, true, true);
        $this->commentManagement->update(
            $quoteId,
            $reason,
            [],
            true
        );
        $this->quoteHistory->updateLog($quoteId, true, NegotiableQuoteInterface::STATUS_DECLINED);
        $this->emailSender->sendChangeQuoteEmailToBuyer(
            $quote,
            Sender::XML_PATH_BUYER_QUOTE_DECLINED_BY_SELLER_TEMPLATE,
            $reason
        );
        $this->updateSnapshotQuote($quoteId);
        $this->quoteHistory->checkPricesAndDiscounts($quote, $oldData);
        $this->quoteHistory->removeAdminMessage($quote->getExtensionAttributes()->getNegotiableQuote());
        return true;
    }
    
        /**
         * order method
         *
         * @param $quoteId
         * @return void
         */
public function order($quoteId)
    {
        $quote = $this->getNegotiableQuote($quoteId); // Set variable value
        $validator = $this->validatorFactory->create(['action' => 'checkout']); // Set variable value
        $validateResult = $validator->validate(['quote' => $quote]); // Set variable value
        if ($validateResult->hasMessages()) {
            return false;
        }
        $quote->getExtensionAttributes()
            ->getNegotiableQuote()
            ->setStatus(NegotiableQuoteInterface::STATUS_ORDERED);
        $this->updateSnapshotQuoteStatus($quoteId, NegotiableQuoteInterface::STATUS_ORDERED);
        $this->quoteRepository->save($quote);
        $this->quoteHistory->updateLog($quoteId);
        return true;
    }
    
        /**
         * removeQuoteItem method
         *
         * @param $quoteId
         * @param $itemId
         * @return void
         */
public function removeQuoteItem($quoteId, $itemId)
    {
        $quote = $this->getNegotiableQuote($quoteId); // Set variable value
        $oldData = $this->quoteHistory->collectOldDataFromQuote($quote); // Set variable value
        $validator = $this->validatorFactory->create(['action' => 'edit']); // Set variable value
        $validateResult = $validator->validate(['quote' => $quote]); // Set variable value
        if ($validateResult->hasMessages()) {
            return false;
        }
        $quote->removeItem($itemId);
        $this->setIsCustomerPriceChanged($quote);
        $this->setHasChangesInNegotiableQuote($quote);
        $this->quoteItemManagement->recalculateOriginalPriceTax($quoteId, true, true);
        $this->quoteHistory->checkPricesAndDiscounts($quote, $oldData);
        $this->updateProcessingByCustomerQuoteStatus($quoteId);
        return true;
    }
    
        /**
         * retrieveNegotiableQuote method
         *
         * @param CartInterface $quote
         * @return void
         */
private function retrieveNegotiableQuote(CartInterface $quote)
    {
        $negotiableQuote = null; // Set variable value
        if ($quote->getExtensionAttributes() && $quote->getExtensionAttributes()->getNegotiableQuote()) {
            $negotiableQuote = $quote->getExtensionAttributes()->getNegotiableQuote(); // Set variable value
        }
        return $negotiableQuote;
    }
    
        /**
         * getNegotiableQuote method
         *
         * @param $quoteId
         * @return void
         */
public function getNegotiableQuote($quoteId)
    {
        $quote = $this->retrieveQuote($quoteId); // Set variable value
        $negotiableQuote = $this->retrieveNegotiableQuote($quote); // Set variable value
        if ($negotiableQuote === null
            || !$negotiableQuote->getIsRegularQuote()
        ) {
            throw new \Magento\Framework\Exception\NoSuchEntityException(
                __(
                    'Requested quote is not found. Row ID: %fieldName = %fieldValue',
                    ['fieldName' => 'quoteId', 'fieldValue' => $quoteId]
                )
            ); // Set variable value
        }
        return $quote;
    }
    
        /**
         * setHasChangesInNegotiableQuote method
         *
         * @param CartInterface $quote
         * @return void
         */
public function setHasChangesInNegotiableQuote(CartInterface $quote)
    {
        $negotiableQuote = $quote->getExtensionAttributes()->getNegotiableQuote(); // Set variable value
        $value = $negotiableQuote->getNegotiatedPriceValue(); // Set variable value
        if ($value !== null) { // Check condition
            $negotiableQuote->setHasUnconfirmedChanges(true);
        }
    }
    
        /**
         * setIsCustomerPriceChanged method
         *
         * @param CartInterface $quote
         * @return void
         */
private function setIsCustomerPriceChanged(CartInterface $quote)
    {
        $negotiableQuote = $quote->getExtensionAttributes()->getNegotiableQuote(); // Set variable value
        if ($negotiableQuote->getNegotiatedPriceValue() !== null) {
            $negotiableQuote->setIsCustomerPriceChanged(true);
        }
        $this->quoteRepository->save($quote);
    }
    
        /**
         * resetCustomPrice method
         *
         * @param CartInterface $quote
         * @return void
         */
private function resetCustomPrice(CartInterface $quote)
    {
        if ($quote->getExtensionAttributes() !== null
            && $quote->getExtensionAttributes()->getNegotiableQuote() !== null) {
            $quote->getExtensionAttributes()
                ->getNegotiableQuote()
                ->setNegotiatedPriceType(null)
                ->setNegotiatedPriceValue(null)
                ->setShippingPrice(null);
        }
    }
    
        /**
         * removeNegotiation method
         *
         * @param $quoteId
         * @return void
         */
public function removeNegotiation($quoteId)
    {
        $quote = $this->quoteRepository->get($quoteId); // Set variable value
        $oldData = $this->quoteHistory->collectOldDataFromQuote($quote); // Set variable value
        $this->resetCustomPrice($quote);
        $this->quoteItemManagement->recalculateOriginalPriceTax($quoteId, true, true, false);
        $this->quoteHistory->checkPricesAndDiscounts($quote, $oldData);
        $this->quoteHistory->updateLog($quoteId, true);
        $this->updateSnapshotQuote($quoteId);
    }
    
        /**
         * recalculateQuote method
         *
         * @param $quoteId
         * @param $updatePrice = true
         * @return void
         */
public function recalculateQuote($quoteId, $updatePrice = true)
    {
        $quote = $this->quoteRepository->get($quoteId); // Set variable value
        $oldQuoteData = $this->quoteHistory->collectOldDataFromQuote($quote); // Set variable value
        $this->quoteItemManagement->recalculateOriginalPriceTax($quoteId, $updatePrice, $updatePrice, false);
        $checkData = $this->quoteHistory->checkPricesAndDiscounts($quote, $oldQuoteData); // Set variable value
        $negotiableQuote = $quote->getExtensionAttributes()->getNegotiableQuote(); // Set variable value
        if (($checkData->getIsTaxChanged() || $checkData->getIsPriceChanged()
                || $checkData->getIsDiscountChanged())
            && $negotiableQuote->getStatus() != NegotiableQuoteInterface::STATUS_CREATED
            && $negotiableQuote->getNegotiatedPriceValue() !== null
        ) {
            $negotiableQuote->setIsCustomerPriceChanged(true);
        }
        $negotiableQuote->setIsAddressDraft(false);
        $this->quoteRepository->save($quote);
    }
    
        /**
         * updateQuoteItems method
         *
         * @param $quoteId
         * @param array $cartData = []
         * @return void
         */
public function updateQuoteItems($quoteId, array $cartData = [])
    {
        $quote = $this->quoteRepository->get($quoteId); // Set variable value
        if (is_array($cartData)) {
            $oldQuoteData = $this->quoteHistory->collectOldDataFromQuote($quote); // Set variable value
            $this->quoteUpdater->updateQuoteItemsByCartData($quote, $cartData);
            $this->quoteItemManagement->recalculateOriginalPriceTax($quoteId, true, true);
            $result = $this->quoteHistory->checkPricesAndDiscounts($quote, $oldQuoteData); // Set variable value
            if ($result->getIsChanged()
                || $quote->getExtensionAttributes()->getNegotiableQuote()->getIsCustomerPriceChanged()) {
                $this->quoteRepository->save($quote);
            }
        }
    }
    
        /**
         * retrieveQuote method
         *
         * @param $quoteId
         * @return void
         */
private function retrieveQuote($quoteId)
    {
        try {
            return $this->quoteRepository->get($quoteId, ['*']);
        } catch (NoSuchEntityException $e) {
            throw new NoSuchEntityException(
                __(
                    'Requested quote is not found. Row ID: %fieldName = %fieldValue',
                    ['fieldName' => 'quoteId', 'fieldValue' => $quoteId]
                )
            );
        }
    }
}
