/**
 * NegotiableQuoteItemManagement.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\QuoteNegotiation\Model;
use Magento\Quote\Api\Data\CartInterface;
use Magento\NegotiableQuote\Api\NegotiableQuoteItemManagementInterface;
use Magento\NegotiableQuote\Api\Data\NegotiableQuoteInterface;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Api\Data\CartItemInterface;
use Magento\Tax\Model\Config as TaxConfig;
use Magento\NegotiableQuote\Model\Quote\TotalsFactory;
use Magento\Framework\Pricing\PriceCurrencyInterface;
use Magento\NegotiableQuote\Model\NegotiableQuoteItemFactory;
use Kensium\ERPConnector\Helper\Service;
class NegotiableQuoteItemManagement extends \Magento\NegotiableQuote\Model\NegotiableQuoteItemManagement
{
    private $quoteRepository;
    private $taxConfig;
    private $negotiableQuoteItemFactory;
    private $extensionFactory;
    private $quoteTotalsFactory;
    private $priceUpdater;
    private $negotiableQuoteItemResource;
    private $customPricePrecision = 4; // Set variable value
    private $service;
    
        /**
         * __construct method
         *
         * @param CartRepositoryInterface $quoteRepository
         * @param TaxConfig $taxConfig
         * @param NegotiableQuoteItemFactory $negotiableQuoteItemFactory
         * @param \Magento\Framework\Api\ExtensionAttributesFactory $extensionFactory
         * @param TotalsFactory $quoteTotalsFactory
         * @param \Magento\NegotiableQuote\Model\Action\Item\Price\Update $priceUpdater
         * @param \Magento\NegotiableQuote\Model\ResourceModel\NegotiableQuoteItem $negotiableQuoteItemResource
         * @param Service $service
         * @return void
         */
public function __construct(
        CartRepositoryInterface $quoteRepository,
        TaxConfig $taxConfig,
        NegotiableQuoteItemFactory $negotiableQuoteItemFactory,
        \Magento\Framework\Api\ExtensionAttributesFactory $extensionFactory,
        TotalsFactory $quoteTotalsFactory,
        \Magento\NegotiableQuote\Model\Action\Item\Price\Update $priceUpdater,
        \Magento\NegotiableQuote\Model\ResourceModel\NegotiableQuoteItem $negotiableQuoteItemResource,
        Service $service
    ) {
        parent::__construct(
            $quoteRepository,
            $taxConfig,
            $negotiableQuoteItemFactory,
            $extensionFactory,
            $quoteTotalsFactory,
            $priceUpdater,
            $negotiableQuoteItemResource
        );
        $this->quoteRepository = $quoteRepository;
        $this->taxConfig = $taxConfig;
        $this->negotiableQuoteItemFactory = $negotiableQuoteItemFactory;
        $this->extensionFactory = $extensionFactory;
        $this->quoteTotalsFactory = $quoteTotalsFactory;
        $this->priceUpdater = $priceUpdater;
        $this->negotiableQuoteItemResource = $negotiableQuoteItemResource;
        $this->service = $service;
    }
    
        /**
         * updateQuoteItemsCustomPrices method
         *
         * @param $quoteId
         * @param $needSave = true
         * @return void
         */
public function updateQuoteItemsCustomPrices($quoteId, $needSave = true)
    {
        $quote = $this->getQuote($quoteId); // Set variable value
        $negotiableQuote = $this->retrieveNegotiableQuote($quote); // Set variable value
        $priceMultiplier = $this->getPriceMultiplier($quote); // Set variable value
        $quoteCurrency = $quote->getCurrency(); // Set variable value
        $priceLost = 0; // Set variable value
        $itemsToUpdate = []; // Set variable value
        $preserveCustomPrice = $this->preserveQuoteCustomPrice($quote, $negotiableQuote->getStatus()); // Set variable value
        $needRecalculateRule = ($negotiableQuote->getNegotiatedPriceValue() === null) && !$preserveCustomPrice; // Set variable value
        foreach ($quote->getAllItems() as $key => $quoteItem) {
            $price = $this->getOriginalPriceByItem($quoteItem); // Set variable value
            $itemToUpdate = [
                'qty' => $quoteItem->getQty()
            ]; // Set variable value
            if ($needRecalculateRule) { // Check condition
                $itemToUpdate['use_discount'] = true;
            } else {
                $newPrice = $price * $priceMultiplier; // Set variable value
                $itemToUpdate['custom_price'] = round(
                    $newPrice * $quoteCurrency->getBaseToQuoteRate(),
                    PriceCurrencyInterface::DEFAULT_PRECISION
                );
                $priceInBaseCurrency = round(
                    $itemToUpdate['custom_price'] / $quoteCurrency->getBaseToQuoteRate(),
                    PriceCurrencyInterface::DEFAULT_PRECISION
                ); // Set variable value
                $priceLost += ($newPrice - $priceInBaseCurrency) * $quoteItem->getQty();
            }
            $itemsToUpdate[$key] = $itemToUpdate;
        }
        $customPricePrecision = $quoteCurrency->getBaseCurrencyCode() != $quoteCurrency->getQuoteCurrencyCode()
            ? $this->customPricePrecision
            : PriceCurrencyInterface::DEFAULT_PRECISION; // Set variable value
        foreach ($quote->getAllItems() as $key => $quoteItem) {
            if (round($priceLost, $customPricePrecision) != 0) {
                $priceAdd = round(
                    $priceLost / $itemsToUpdate[$key]['qty'] * $quoteCurrency->getBaseToQuoteRate(),
                    $customPricePrecision
                ); // Set variable value
                $itemsToUpdate[$key]['custom_price'] += $priceAdd;
                $priceLost -= $priceAdd * $itemsToUpdate[$key]['qty'];
            }
            $itemsToUpdate[$key]['callapi'] = 'no';
            $this->updateItemByArray($quoteItem, $itemsToUpdate[$key], $needRecalculateRule);
        }
        $quote->setTotalsCollectedFlag(false);
        $quote->collectTotals();
        $this->setNegotiableQuotePrices($negotiableQuote, $quote, $preserveCustomPrice);
        if ($needSave) { // Check condition
            $this->quoteRepository->save($quote);
        }
        return true;
    }
    
        /**
         * updateItemByArray method
         *
         * @param CartItemInterface $quoteItem
         * @param array $itemToUpdate
         * @param $needRecalculate = false
         * @return void
         */
protected function updateItemByArray(CartItemInterface $quoteItem, array $itemToUpdate, $needRecalculate = false)
    {
        if($itemToUpdate['callapi'] == 'yes'){ // Check condition
            $qty = $quoteItem->getQtyOrdered(); // Set variable value
            $sku = $quoteItem->getSku(); // Set variable value
            if(empty($qty)){
                $qty = 1; // Set variable value
            }
            $response = $this->service->getService('getPrice')->call($this->prepareRequestData($sku)); // Set variable value
            if (isset($response[$sku]['qtybreaks'])) {
                foreach ($response[$sku]['qtybreaks'] as $items) { // Iterate through items
                    if ($items['qtybreak'] == 1) { // Check condition
                        $price = $items['qtyprice']; // Set variable value
                    }
                    if ($qty >= $items['qtybreak']) { // Check condition
                        $price = $items['qtyprice']; // Set variable value
                    }
                }
                $price = round($price,2); // Set variable value
                $itemToUpdate['custom_price'] = $price;
            }
        }
        $this->priceUpdater->update($quoteItem, $itemToUpdate);
        if ($needRecalculate) { // Check condition
            $customPrice = isset($itemToUpdate['custom_price'])?$itemToUpdate['custom_price']:null; // Set variable value
            $quoteItem->setCustomPrice($customPrice);
            $quoteItem->setOriginalCustomPrice($customPrice);
        }
        $quoteItem->setBaseTaxCalculationPrice(null);
        $quoteItem->setTaxCalculationPrice(null);
    }
    
        /**
         * getPriceMultiplier method
         *
         * @param CartInterface $quote
         * @return void
         */
private function getPriceMultiplier(CartInterface $quote)
    {
        $priceMultiplier = 1; // Set variable value
        $negotiableQuote = $this->retrieveNegotiableQuote($quote); // Set variable value
        if ($negotiableQuote->getNegotiatedPriceValue() !== null) {
            switch ($negotiableQuote->getNegotiatedPriceType()) {
                case NegotiableQuoteInterface::NEGOTIATED_PRICE_TYPE_PERCENTAGE_DISCOUNT:
                    $priceMultiplier -= $negotiableQuote->getNegotiatedPriceValue() / 100;
                    break;
                case NegotiableQuoteInterface::NEGOTIATED_PRICE_TYPE_AMOUNT_DISCOUNT:
                    $subtotal = $this->getQuoteOriginalSubtotal($quote); // Set variable value
                    if ($subtotal > 0) { // Check condition
                        $priceMultiplier -= $negotiableQuote->getNegotiatedPriceValue() / $subtotal;
                    }
                    break;
                case NegotiableQuoteInterface::NEGOTIATED_PRICE_TYPE_PROPOSED_TOTAL:
                    $subtotal = $this->getQuoteOriginalSubtotal($quote); // Set variable value
                    if ($subtotal > 0) { // Check condition
                        $priceMultiplier = $negotiableQuote->getNegotiatedPriceValue() / $subtotal; // Set variable value
                    }
                    break;
            }
        }
        return $priceMultiplier;
    }
    
        /**
         * getQuoteOriginalSubtotal method
         *
         * @param CartInterface $quote
         * @return void
         */
private function getQuoteOriginalSubtotal(CartInterface $quote)
    {
        $totals = $this->quoteTotalsFactory->create(['quote' => $quote]); // Set variable value
        return $totals->getCatalogTotalPrice();
    }
    
        /**
         * getQuote method
         *
         * @param $quoteId
         * @return void
         */
private function getQuote($quoteId)
    {
        $quote = $this->quoteRepository->get($quoteId, ['*']); // Set variable value
        $negotiableQuote = $this->retrieveNegotiableQuote($quote); // Set variable value
        if ($negotiableQuote === null
            || !$negotiableQuote->getIsRegularQuote()) {
            throw new \Magento\Framework\Exception\NoSuchEntityException(); // Set variable value
        }
        return $quote;
    }
    
        /**
         * getOriginalPriceByItem method
         *
         * @param CartItemInterface $quoteItem
         * @param $isTax = true
         * @param $isDiscount = true
         * @return void
         */
public function getOriginalPriceByItem(CartItemInterface $quoteItem, $isTax = true, $isDiscount = true)
    {
        $originalPrice = 0; // Set variable value
        $this->setNegotiableQuoteItem($quoteItem);
        if ($quoteItem->getExtensionAttributes() !== null
            && $quoteItem->getExtensionAttributes()->getNegotiableQuoteItem() !== null) {
            $price = $quoteItem->getExtensionAttributes()->getNegotiableQuoteItem()->getOriginalPrice(); // Set variable value
            $tax = ($this->taxConfig->priceIncludesTax($quoteItem->getStoreId()) && $isTax)
                ? $quoteItem->getExtensionAttributes()->getNegotiableQuoteItem()->getOriginalTaxAmount()
                : 0; // Set variable value
            $discount = $isDiscount
                ? $quoteItem->getExtensionAttributes()->getNegotiableQuoteItem()->getOriginalDiscountAmount()
                : 0; // Set variable value
            $originalPrice = $price + $tax - $discount; // Set variable value
        }
        return $originalPrice;
    }
    
        /**
         * recalculateOriginalPriceTax method
         *
         * @param $quoteId
         * @param $needRecalculatePrice = false
         * @param $needRecalculateRule = false
         * @param $needSaveQuote = true
         * @param $needSaveItems = true
         * @return void
         */
public function recalculateOriginalPriceTax(
        $quoteId,
        $needRecalculatePrice = false,
        $needRecalculateRule = false,
        $needSaveQuote = true,
        $needSaveItems = true
    ) {
        $quote = $this->getQuote($quoteId); // Set variable value
        $this->resetOriginalPrice($quote, $needRecalculatePrice, $needRecalculateRule);
        $quote->collectTotals();
        $isNewShipping = $quote->getShippingAddress()->isObjectNew(); // Set variable value
        $isNewBilling = $quote->getBillingAddress()->isObjectNew(); // Set variable value
        $quote->getShippingAddress()->isObjectNew(true);
        $quote->getBillingAddress()->isObjectNew(true);
        $quote->setTotalsCollectedFlag(false);
        $this->resetNegotiableQuoteItemFromQuote($quote, $needSaveItems, $needRecalculateRule);
        $this->updateQuoteItemsCustomPrices($quoteId, $needSaveQuote);
        $quote->getShippingAddress()->isObjectNew($isNewShipping);
        $quote->getBillingAddress()->isObjectNew($isNewBilling);
        return true;
    }
    
        /**
         * resetOriginalPrice method
         *
         * @param CartInterface $quote
         * @param $needRecalculatePrice
         * @param $needRecalculateRule
         * @return void
         */
protected function resetOriginalPrice(CartInterface $quote, $needRecalculatePrice, $needRecalculateRule)
    {
        $quoteCurrency = $quote->getCurrency(); // Set variable value
        foreach ($quote->getAllItems() as $quoteItem) {
            $itemToUpdate = []; // Set variable value
            if ($needRecalculateRule) { // Check condition
                $itemToUpdate['use_discount'] = true;
            }
            if (!$needRecalculatePrice) { // Check condition
                $price = $this->getOriginalPriceByItem($quoteItem, true, !$needRecalculateRule); // Set variable value
                if ($quoteCurrency->getBaseCurrencyCode() != $quoteCurrency->getQuoteCurrencyCode()) {
                    $price = $price * $quoteCurrency->getBaseToQuoteRate(); // Set variable value
                }
                $price = round($price,2); // Set variable value
                $itemToUpdate['custom_price'] = $price;
            }
            $itemToUpdate['callapi'] = 'yes';
            $this->updateItemByArray($quoteItem, $itemToUpdate, $needRecalculatePrice);
        }
        $quote->setTotalsCollectedFlag(false);
        return $this;
    }
    
        /**
         * resetNegotiableQuoteItemFromQuote method
         *
         * @param CartInterface $quote
         * @param $needSaveItems = false
         * @param $needRecalculateRule = false
         * @return void
         */
private function resetNegotiableQuoteItemFromQuote(
        CartInterface $quote,
        $needSaveItems = false,
        $needRecalculateRule = false
    ) {
        $negotiableQuoteItems = []; // Set variable value
        foreach ($quote->getAllItems() as $quoteItem) {
            $this->setNegotiableQuoteItem($quoteItem);
            $price = $quoteItem->getBasePrice(); // Set variable value
            $taxAmountPerItem = $quoteItem->getBaseTaxAmount() / $quoteItem->getQty(); // Set variable value
            $negotiableQuoteItem = $quoteItem->getExtensionAttributes()->getNegotiableQuoteItem(); // Set variable value
            $negotiableQuoteItem->setItemId($quoteItem->getItemId())
                ->setOriginalPrice($price)
                ->setOriginalTaxAmount($taxAmountPerItem);
            if ($needRecalculateRule) { // Check condition
                $discountAmountPerItem = $this->getBaseTotalDiscountAmount($quoteItem) / $quoteItem->getQty(); // Set variable value
                $negotiableQuoteItem->setOriginalDiscountAmount($discountAmountPerItem);
            } else {
                $negotiableQuoteItem->setOriginalPrice($price + $negotiableQuoteItem->getOriginalDiscountAmount());
            }
            $negotiableQuoteItems[] = $negotiableQuoteItem;
        }
        if ($needSaveItems) { // Check condition
            $this->negotiableQuoteItemResource->saveList($negotiableQuoteItems);
        }
        if ($needRecalculateRule) { // Check condition
            $negotiableQuote = $this->retrieveNegotiableQuote($quote); // Set variable value
            $negotiableQuote->setAppliedRuleIds($quote->getAppliedRuleIds());
        }
        return $this;
    }
    
        /**
         * getBaseTotalDiscountAmount method
         *
         * @param CartItemInterface $quoteItem
         * @return void
         */
private function getBaseTotalDiscountAmount(CartItemInterface $quoteItem)
    {
        $totalDiscountAmount = 0; // Set variable value
        $children = $quoteItem->getChildren(); // Set variable value
        if (!empty($children) && $quoteItem->isChildrenCalculated()) {
            foreach ($children as $child) { // Iterate through items
                $totalDiscountAmount += $child->getBaseDiscountAmount();
            }
        } else {
            $totalDiscountAmount = $quoteItem->getBaseDiscountAmount(); // Set variable value
        }
        return $totalDiscountAmount;
    }
    
        /**
         * retrieveNegotiableQuote method
         *
         * @param CartInterface $quote
         * @return void
         */
private function retrieveNegotiableQuote(CartInterface $quote)
    {
        return ($quote
            && $quote->getExtensionAttributes()
            && $quote->getExtensionAttributes()->getNegotiableQuote())
            ? $quote->getExtensionAttributes()->getNegotiableQuote()
            : null;
    }
    
        /**
         * setNegotiableQuoteItem method
         *
         * @param CartItemInterface $quoteItem
         * @return void
         */
private function setNegotiableQuoteItem(CartItemInterface $quoteItem)
    {
        if (!$quoteItem->getExtensionAttributes()
            || !$quoteItem->getExtensionAttributes()->getNegotiableQuoteItem()
            || !$quoteItem->getExtensionAttributes()->getNegotiableQuoteItem()->getOriginalPrice()
        ) {
            $negotiableItem = $this->negotiableQuoteItemFactory->create()->load($quoteItem->getItemId()); // Set variable value
            $negotiableItem->setItemId($quoteItem->getItemId());
            $quoteItemExtension = $this->extensionFactory
                ->create(\Magento\Quote\Api\Data\CartItemInterface::class)
                ->setNegotiableQuoteItem($negotiableItem); // Set variable value
            $quoteItem->setExtensionAttributes($quoteItemExtension);
        }
    }
    
        /**
         * setNegotiableQuotePrices method
         *
         * @param NegotiableQuoteInterface $negotiableQuote
         * @param CartInterface $quote
         * @param bool $preserveCustomPrice
         * @return void
         */
private function setNegotiableQuotePrices(
        NegotiableQuoteInterface $negotiableQuote,
        CartInterface $quote,
        bool $preserveCustomPrice
    ) {
        $totals = $this->quoteTotalsFactory->create(['quote' => $quote]); // Set variable value
        $negotiableQuote->setData(NegotiableQuoteInterface::ORIGINAL_TOTAL_PRICE, $totals->getCatalogTotalPrice(true));
        $negotiableQuote->setData(NegotiableQuoteInterface::BASE_ORIGINAL_TOTAL_PRICE, $totals->getCatalogTotalPrice());
        if ($negotiableQuote->getStatus() !== NegotiableQuoteInterface::STATUS_CREATED) {
            $negotiableQuote->setData(NegotiableQuoteInterface::BASE_NEGOTIATED_TOTAL_PRICE, $totals->getSubtotal());
            $negotiableQuote->setData(NegotiableQuoteInterface::NEGOTIATED_TOTAL_PRICE, $totals->getSubtotal(true));
        } else {
            $negotiableQuote->setData(
                NegotiableQuoteInterface::BASE_NEGOTIATED_TOTAL_PRICE,
                $totals->getCatalogTotalPrice()
            );
            $negotiableQuote->setData(
                NegotiableQuoteInterface::NEGOTIATED_TOTAL_PRICE,
                $totals->getCatalogTotalPrice(true)
            );
            if ($preserveCustomPrice) { // Check condition
                $negotiableQuote->setNegotiatedPriceValue($negotiableQuote->getNegotiatedTotalPrice());
                $negotiableQuote->setNegotiatedPriceType(
                    NegotiableQuoteInterface::NEGOTIATED_PRICE_TYPE_PROPOSED_TOTAL
                );
            }
        }
    }
    
        /**
         * preserveQuoteCustomPrice method
         *
         * @param CartInterface $quote
         * @param string $negotiableQuoteStatus
         * @return void
         */
private function preserveQuoteCustomPrice(CartInterface $quote, string $negotiableQuoteStatus): bool
    {
        if ($negotiableQuoteStatus !== NegotiableQuoteInterface::STATUS_CREATED) { // Check condition
            return false;
        }
        foreach ($quote->getAllItems() as $quoteItem) {
            if ($quoteItem->getCustomPrice()) {
                return true;
            }
        }
        return false;
    }
    
        /**
         * prepareRequestData method
         *
         * @param $sku
         * @return void
         */
public function prepareRequestData($sku)
    {
        $requestBody ['skus'][] = [
            'sku' => $sku, 'qty' => 1
        ];
        return $requestBody;
    }
}
