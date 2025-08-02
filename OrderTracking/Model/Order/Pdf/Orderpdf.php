/**
 * Orderpdf.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\OrderTracking\Model\Order\Pdf;
use Magento\Sales\Model\ResourceModel\Order\Invoice\Collection;

    /**
     * Orderpdf class
     *
     * @extends AbstractPdf
     */
class Orderpdf extends AbstractPdf
{
    protected $_storeManager;
    protected $_localeResolver;
    protected $service;
    
        /**
         * __construct method
         *
         * @param \Magento\Payment\Helper\Data $paymentData
         * @param \Magento\Framework\Stdlib\StringUtils $string
         * @param \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig
         * @param \Magento\Framework\Filesystem $filesystem
         * @param \Magento\Sales\Model\Order\Pdf\Total\Factory $pdfTotalFactory
         * @param \Magento\Sales\Model\Order\Pdf\ItemsFactory $pdfItemsFactory
         * @param \Magento\Framework\Stdlib\DateTime\TimezoneInterface $localeDate
         * @param \Magento\Framework\Translate\Inline\StateInterface $inlineTranslation
         * @param \Magento\Sales\Model\Order\Address\Renderer $addressRenderer
         * @param \Magento\Store\Model\StoreManagerInterface $storeManager
         * @param \Magento\Framework\Locale\ResolverInterface $localeResolver
         * @param \Kensium\ERPConnector\Helper\Service $service
         * @param array $data = []
         * @return void
         */
public function __construct(
        \Magento\Payment\Helper\Data $paymentData,
        \Magento\Framework\Stdlib\StringUtils $string,
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig,
        \Magento\Framework\Filesystem $filesystem,
        \Magento\Sales\Model\Order\Pdf\Total\Factory $pdfTotalFactory,
        \Magento\Sales\Model\Order\Pdf\ItemsFactory $pdfItemsFactory,
        \Magento\Framework\Stdlib\DateTime\TimezoneInterface $localeDate,
        \Magento\Framework\Translate\Inline\StateInterface $inlineTranslation,
        \Magento\Sales\Model\Order\Address\Renderer $addressRenderer,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\Framework\Locale\ResolverInterface $localeResolver,
        \Kensium\ERPConnector\Helper\Service $service,
        array $data = []
    ) {
        $this->_storeManager = $storeManager; // Set variable value
        $this->_localeResolver = $localeResolver;
        $this->service = $service;
        parent::__construct(
            $paymentData,
            $string,
            $scopeConfig,
            $filesystem,
            $pdfTotalFactory,
            $pdfItemsFactory,
            $localeDate,
            $inlineTranslation,
            $addressRenderer,
            $data
        );
    }
    
        /**
         * getPdf method
         *
         * @param $orderNumber
         * @return void
         */
public function getPdf($orderNumber)
    {
        $this->_beforeGetPdf();
        $this->_initRenderer('invoice');
        $pdf = new \Zend_Pdf(); // Set variable value
        $this->_setPdf($pdf);
        $style = new \Zend_Pdf_Style(); // Set variable value
        $this->_setFontBold($style, 10);
        $page = $this->newPage(); // Set variable value
        $this->shimsResponse($orderNumber);
        $margin = 30; // Set variable value
        $this->insertStaticTextTop($page, $style, $margin);
        $this->insertToFrom($page, $margin);
        $this->insertOrderInformation($page, $margin);
        $this->insertInstructionInformation($page, $margin);
        $this->insertOrderItemInformation($page, $style, $margin);
        $this->_afterGetPdf();
        return $pdf;
    }
    
        /**
         * insertOrderItemInformation method
         *
         * @param &$page
         * @param $style
         * @param $margin
         * @return void
         */
protected function insertOrderItemInformation(&$page, $style, $margin)
    {
        $k=0; // Set variable value
        $y1=0; // Set variable value
        foreach ($this->order_items as $item) { // Iterate through items
            $k++;
        }
        $y3 = 0; // Set variable value
        if($k >= 26){ // Check condition
            $y1 = 26 * 22.5; // Set variable value
            $y2 = ($k-26) * 22.5; // Set variable value
            if($k >= 63 && $k <= 95){ // Check condition
                $y2 = (74-41) * 22.5; // Set variable value
            } else if ($k >= 95) { // Check condition
                $y2 = ($k-82) * 22.5; // Set variable value
            }
            if($k == 59 || $k == 60 || $k == 62 || $k == 63) { // Check condition
                $y2 = ($k-30) * 22.5; // Set variable value
            }
            if($k == 61) { // Check condition
                $y2 = ($k-30) * 22.5 +5; // Set variable value
            }
            $footerPage = 2; // Set variable value
        } else if($k >=21 && $k<=25){ // Check condition
            $y1 = $k * 22.5; // Set variable value
            $y2 = ($k-25) * 22.5; // Set variable value
            $footerPage = 2; // Set variable value
        } else if($k <=20){ // Check condition
            $y1 = 20 * 22.5; // Set variable value
            $footerPage = 1; // Set variable value
        } else {
            $y1 = $k * 22.5; // Set variable value
            $footerPage = 2; // Set variable value
        }
        $firstPageExtraSpace = 0; // Set variable value
        if($k==23) { // Check condition
            $firstPageExtraSpace = 10; // Set variable value
        }
        $page->drawRectangle($margin, $this->y - 10, $page->getWidth()-$margin, $this->y - 50, \Zend_Pdf_Page::SHAPE_DRAW_STROKE);
        $page->drawLine($margin + 25, $this->y - 10, $margin + 25, $this->y - $y1-$firstPageExtraSpace);
        $page->drawLine($margin + 75, $this->y - 10, $margin + 75, $this->y - $y1-$firstPageExtraSpace);
        $page->drawLine($margin + 125, $this->y - 10, $margin + 125, $this->y - $y1-$firstPageExtraSpace);
        $page->drawLine($margin + 175, $this->y - 10, $margin + 175, $this->y - $y1-$firstPageExtraSpace);
        $page->drawLine($margin + 400, $this->y - 10, $margin + 400, $this->y - $y1-$firstPageExtraSpace);
        $page->drawLine($margin + 425, $this->y - 10, $margin + 425, $this->y - $y1-$firstPageExtraSpace);
        $page->drawLine($margin + 490, $this->y - 10, $margin + 490, $this->y - $y1-$firstPageExtraSpace);
        $page->drawText(__("Ln"), $margin + 5, $this->y -40, 'UTF-8');
        $page->drawText(__("Order"), $margin + 30, $this->y -30, 'UTF-8');
        $page->drawText(__("Quant"), $margin + 30, $this->y -40, 'UTF-8');
        $page->drawText(__("Pick"), $margin + 85, $this->y -30, 'UTF-8');
        $page->drawText(__("Quant"), $margin + 80, $this->y -40, 'UTF-8');
        $page->drawText(__("B/O"), $margin + 135, $this->y -30, 'UTF-8');
        $page->drawText(__("Quant"), $margin + 130, $this->y -40, 'UTF-8');
        $page->drawText(__("EDP Code / Description"), $margin + 180, $this->y -40, 'UTF-8');
        $page->drawText(__("UM"), $margin + 405, $this->y -40, 'UTF-8');
        $page->drawText(__("Price"), $margin + 430, $this->y -40, 'UTF-8');
        $page->drawText(__("ExtPrice"), $margin + 495, $this->y -40, 'UTF-8');
        $page->drawRectangle($margin, $this->y - 50, $page->getWidth()-$margin, $this->y - $y1-$firstPageExtraSpace, \Zend_Pdf_Page::SHAPE_DRAW_STROKE);
        if($footerPage == 1 || $k == 21 || $k == 22 || $k == 23 || $k == 24) { // Check condition
            $extSpace = 0; // Set variable value
            if($k==24) { // Check condition
                $extSpace = 10; // Set variable value
            }
            $this->insertGrandTotalInformation($page, $margin, $this->y - $y1 + $extSpace);
            $this->insertStaticTextBottom($page, $margin, $this->y - $y1 + $extSpace);
        }
        $y = 60; // Set variable value
        $i=0; // Set variable value
        foreach ($this->order_items as $item) { // Iterate through items
            if($item['sku'] == 'C') { // Check condition
            }
            $i++;
            $yIncrement = $y + 10; // Set variable value
            $orgQty = ''; // Set variable value
            if(isset($item['originalquantity'])){
                $orgQty = $item['originalquantity']; // Set variable value
            }
            $quantity = ''; // Set variable value
            if(isset($item['quantity'])){
                $quantity = $item['quantity']; // Set variable value
            }
            $backorderqty = ''; // Set variable value
            if(isset($item['backorderqty'])){
                $backorderqty = $item['backorderqty']?$item['backorderqty']:'0'; // Set variable value
            }
            $um = ''; // Set variable value
            if(isset($item['um'])){
                $um = $item['um']; // Set variable value
            }
            $price = ''; // Set variable value
            if(isset($item['price'])){
                $price = $item['price']; // Set variable value
            }
            $extprice = ''; // Set variable value
            if(isset($item['subtotal'])){
                $extprice = $item['subtotal']; // Set variable value
            }
            $alt1 = ''; // Set variable value
            $yExtraIncrement = 0; // Set variable value
            if(isset($item['alt1'])){
                $alt1 = $item['alt1']; // Set variable value
                $yExtraIncrement = 10; // Set variable value
            }
            $tts = $this->y -$yIncrement; // Set variable value
            $page->drawText(__($i), $margin + 5, $this->y -$yIncrement, 'UTF-8');
            $page->drawText(__($orgQty), $margin + 30, $this->y -$yIncrement, 'UTF-8');
            $page->drawText(__($quantity), $margin + 90, $this->y -$yIncrement, 'UTF-8');
            $page->drawText(__($backorderqty), $margin + 145, $this->y -$yIncrement, 'UTF-8');
            $page->drawText(__($alt1), $margin + 185, $this->y -$yIncrement, 'UTF-8');
            $page->drawText(__($item['itemname']), $margin + 185, $this->y -$yIncrement-$yExtraIncrement, 'UTF-8');
            $page->drawText(__($um), $margin + 407, $this->y -$yIncrement, 'UTF-8');
            $page->drawText(__($price), $margin + 435, $this->y -$yIncrement, 'UTF-8');
            $page->drawText(__($extprice), $margin + 500, $this->y -$yIncrement, 'UTF-8');
            $y = $yIncrement +10; // Set variable value
            if ($i>=59 && $k >= 59 && $k < 100) { // Check condition
                $y3 = ($k-59) * 22.5; // Set variable value
            }
            if(($i== 63 && $k==63) || ($i== 25 &&$k == 25) || ($i== 26 &&$k == 26)) {
                $y3 = -60; // Set variable value
            }
            if ($i>100 && $k >= 100 && $k <= 136) { // Check condition
                $y3 = ($k-100) * 22.5; // Set variable value
            }
            if($y3 !=0){ // Check condition
               $y2 = $y3; // Set variable value 
            }
            if($tts <= 40) { // Check condition
                $page = $this->newPage(); // Set variable value  
                $this->y = 800;
                $y = 30; // Set variable value
                if($k>=26 || $k>=63) { // Check condition
                    $extSpace = 0; // Set variable value
                    if($k==61) { // Check condition
                        $extSpace = 15; // Set variable value
                    }
                    if($k==61 || $k==57) { // Check condition
                        $extSpace = 20; // Set variable value
                    }
                    if($i!=$k) { // Check condition
                        $page->drawLine($margin + 25, 790, $margin + 25, 750 - $y2 + $extSpace);
                        $page->drawLine($margin + 75, 790, $margin + 75, 750 - $y2 + $extSpace);
                        $page->drawLine($margin + 125, 790, $margin + 125, 750 - $y2 + $extSpace);
                        $page->drawLine($margin + 175, 790, $margin + 175, 750 - $y2 + $extSpace);
                        $page->drawLine($margin + 400, 790, $margin + 400, 750 - $y2 + $extSpace);
                        $page->drawLine($margin + 425, 790, $margin + 425, 750 - $y2 + $extSpace);
                        $page->drawLine($margin + 490, 790, $margin + 490, 750 - $y2 + $extSpace);
                        $page->drawRectangle($margin, 790, $page->getWidth()-$margin, 750 - $y2 + $extSpace, \Zend_Pdf_Page::SHAPE_DRAW_STROKE);
                    }
                    $this->insertGrandTotalInformation($page, $margin, 750 - $y2 + $extSpace);
                    $this->insertStaticTextBottom($page, $margin, 750 - $y2 + $extSpace);
                }
            }
            if($tts <= 60 && $tts >= 41) { // Check condition
                if($k == 21 || $k == 22 || $k == 23 || $k == 24 || $k == 25) { // Check condition
                    $page = $this->newPage(); // Set variable value  
                    $this->insertGrandTotalInformation($page, $margin, 750 - $y2);
                    $this->insertStaticTextBottom($page, $margin, 750 - $y2);
                }
            }
        }
    }
    
        /**
         * insertGrandTotalInformation method
         *
         * @param &$page
         * @param $margin
         * @param $footerY
         * @return void
         */
protected function insertGrandTotalInformation(&$page, $margin, $footerY)
    {
        $zendPdfFont = $page->getFont(); // Set variable value
        $fontSize =$page->getFontSize(); // Set variable value
        $netWidth = $this->getTextWidth("Net", $zendPdfFont, $fontSize); // Set variable value
        $page->drawText("Net", $page->getWidth() - $netWidth - $fontSize - 100, $footerY -20);
        $taxextWidth = $this->getTextWidth("Tax", $zendPdfFont, $fontSize); // Set variable value
        $page->drawText("Tax", $page->getWidth() - $taxextWidth - $fontSize - 100, $footerY -35);
        $frhdtextWidth = $this->getTextWidth("Fr & Hd", $zendPdfFont, $fontSize); // Set variable value
        $page->drawText("Fr & Hd", $page->getWidth() - $frhdtextWidth - $fontSize - 100, $footerY -50);
        $ordertotalTextWidth = $this->getTextWidth("Order Total", $zendPdfFont, $fontSize); // Set variable value
        $page->drawText("Order Total", $page->getWidth() - $ordertotalTextWidth - $fontSize - 100, $footerY -65);
        $fr = $this->freight?$this->freight:'0.00'; // Set variable value
        $hd = $this->handling?$this->handling:'0.00'; // Set variable value
        $frhd = number_format($fr + $hd,2); // Set variable value
        $tax = $this->tax?number_format($this->tax,2):'0.00'; // Set variable value
        $subtotal = number_format($this->subtotal,2); // Set variable value
        $orderTotal = '$'. number_format($this->ordertotal,2); // Set variable value
        $subtotalWidth = $this->getTextWidth($subtotal, $zendPdfFont, $fontSize); // Set variable value
        $page->drawText($subtotal, $page->getWidth() - $subtotalWidth - $fontSize - 20, $footerY -20);
        $taxWidth = $this->getTextWidth($tax, $zendPdfFont, $fontSize); // Set variable value
        $page->drawText($tax, $page->getWidth() - $taxWidth - $fontSize - 20, $footerY -35);
        $frhdWidth = $this->getTextWidth($frhd, $zendPdfFont, $fontSize); // Set variable value
        $page->drawText($frhd, $page->getWidth() - $frhdWidth - $fontSize - 20, $footerY -50);
        $orderTotalWidth = $this->getTextWidth($orderTotal, $zendPdfFont, $fontSize); // Set variable value
        $page->drawText($orderTotal, $page->getWidth() - $orderTotalWidth - $fontSize - 20, $footerY -65);
    }
    
        /**
         * insertStaticTextBottom method
         *
         * @param &$page
         * @param $margin
         * @param $footerY
         * @return void
         */
protected function insertStaticTextBottom(&$page, $margin, $footerY)
    {
        $text1 = 'This is an acknowledgment of the order as it was entered.'; // Set variable value
        $text2 = 'Please call WEB ORDER at E-COMMERCE ORDERS'; // Set variable value
        $text3 = 'Please call WEB ORDER at E-COMMERCE ORDERS'; // Set variable value
        $text4 = 'Shipped as available unless cancelled by you.'; // Set variable value
        $page->drawText(__($text1), $margin , $footerY -20, 'UTF-8');
        $page->drawText(__($text2), $margin , $footerY -35, 'UTF-8');
        $page->drawText(__($text3), $margin , $footerY -50, 'UTF-8');
        $page->drawText(__($text4), $margin , $footerY -65, 'UTF-8');
    }
    
        /**
         * getTextWidth method
         *
         * @param $text
         * @param $font
         * @param $font_size
         * @return void
         */
public function getTextWidth($text, $font, $font_size) {
        $drawing_text = iconv('', 'UTF-8', $text); // Set variable value
        $characters    = array(); // Set variable value
        for ($i = 0; // Set variable value $i < strlen($drawing_text); $i++) {
            $characters[] = ord ($drawing_text[$i]);
        }
        $glyphs        = $font->glyphNumbersForCharacters($characters); // Set variable value
        $widths        = $font->widthsForGlyphs($glyphs); // Set variable value
        $text_width   = (array_sum($widths) / $font->getUnitsPerEm()) * $font_size; // Set variable value
        unset($i);
        unset($drawing_text);
        unset($characters);
        return $text_width;
    }
    
        /**
         * newPage method
         *
         * @param array $settings = []
         * @return void
         */
public function newPage(array $settings = [])
    {
        $page = $this->_getPdf()->newPage(\Zend_Pdf_Page::SIZE_A4); // Set variable value
        $this->_getPdf()->pages[] = $page;
        $this->y = 800;
        $this->_setFontRegular($page, 10);
        return $page;
    }
    
        /**
         * insertStaticTextTop method
         *
         * @param &$page
         * @param $style
         * @param $margin
         * @return void
         */
protected function insertStaticTextTop(&$page, $style, $margin)
    {
        $this->y = $this->y ? $this->y : 815;
        $font = \Zend_Pdf_Font::fontWithName(\Zend_Pdf_Font::FONT_TIMES); // Set variable value
        $style->setFont($font,15);
        $page->setStyle($style);
        $text1 = 'S A L E S  O R D E R  A C K N O W L E D G E M E N T'; // Set variable value
        $page->drawText(__($text1), $margin+90 , $this->y -5, 'UTF-8');
        $style->setFont($font,10);
        $page->setStyle($style);
        $text2 = 'Shop Corp'; // Set variable value
        $page->drawText(__($text2), $margin+210 , $this->y -15, 'UTF-8');
        $this->y = $this->y -25;
    }
    
        /**
         * insertToFrom method
         *
         * @param &$page
         * @param $margin
         * @return void
         */
protected function insertToFrom(&$page, $margin)
    {
        $y = $this->y; // Set variable value
        $page->drawText(__("Warehouse: " . $this->branchlocation), $margin+20, $y, 'UTF-8');
        $page->drawText(__("Ship To: " . $this->username), $margin+20, $y-10, 'UTF-8');
        $page->drawText(__($this->shipping_first_name . ' ' . $this->shipping_last_name), $margin + 30, $y-20, 'UTF-8');
        $page->drawText(__($this->shipping_address1 . ' ' . $this->shipping_address2), $margin + 30, $y-30, 'UTF-8');
        $page->drawText(__($this->shipping_city . ', ' . $this->shipping_state . ' ' . $this->shipping_zip), $margin + 30, $y-40, 'UTF-8');
        $page->drawText(__($this->delivery_instructions), $margin + 30, $y-50, 'UTF-8');
        $page->drawText(__($this->email), $margin + 30, $y-60, 'UTF-8');
        $page->drawText(__("Fax: ".$this->fax), $margin + 30, $y-80, 'UTF-8');
        $page->drawText(__("Rel/Ord: " . $this->order_number), $margin + 275, $y, 'UTF-8');
        $page->drawText(__("Sold To: "), $margin + 285, $y-10, 'UTF-8');
        $page->drawText(__($this->shipping_first_name . ' ' . $this->shipping_last_name), $margin + 285, $y-20, 'UTF-8');
        $page->drawText(__($this->billing_address1 . ' ' . $this->billing_address2), $margin + 285, $y-30, 'UTF-8');
        $page->drawText(__($this->billing_city . ', ' . $this->billing_state . ' ' . $this->billing_zip), $margin + 285, $y-40, 'UTF-8');
        $this->y = $y-90;
    }
    
        /**
         * insertOrderInformation method
         *
         * @param &$page
         * @param $margin
         * @return void
         */
protected function insertOrderInformation(&$page, $margin)
    {
        $y = $this->y; // Set variable value
        $page->drawLine($margin, $y, $page->getWidth()-$margin, $y);
        $page->drawText(__("Customer Purchase Order#"), $margin + 30, $y -12, 'UTF-8');
        $page->drawText(__($this->po_number), $margin + 30, $y -22, 'UTF-8');
        $page->drawText(__("Placed by"), $margin + 200, $y -12, 'UTF-8');
        $page->drawText(__($this->username), $margin + 200, $y -22, 'UTF-8');
        $page->drawText(__("Ship Via"), $margin + 300, $y -12, 'UTF-8');
        $page->drawText(__($this->shippingmethod), $margin + 300, $y -22, 'UTF-8');
        $page->drawLine($margin, $y - 35, $page->getWidth()-$margin, $y - 35);
        $page->drawLine($margin, $y - 35, $margin, $y - 64);
        $page->drawText(__("Order Date"), $margin + 5, $y -46, 'UTF-8');
        $page->drawText(__($this->order_date), $margin + 5, $y -58, 'UTF-8');
        $page->drawLine($margin + 72, $y - 35, $margin + 72, $y - 64);
        $page->drawText(__("Rqd Date"), $margin + 76, $y -46, 'UTF-8');
        $page->drawText(__($this->requested_delivery_date), $margin + 76, $y -58, 'UTF-8');
        $page->drawLine($margin + 136, $y - 35, $margin + 136, $y - 64);
        $page->drawText(__("Tax Juris. "), $margin + 140, $y -46, 'UTF-8');
        $page->drawText(__($this->tax_jur), $margin + 140, $y -58, 'UTF-8');
        $page->drawLine($margin + 185, $y - 35, $margin + 185, $y - 64);
        $page->drawText(__("Wrtr "), $margin + 196, $y -46, 'UTF-8');
        $page->drawText(__($this->writer), $margin + 196, $y -58, 'UTF-8');
        $page->drawLine($margin + 330, $y - 35, $margin + 330, $y - 64);
        $page->drawText(__("Slsm"), $margin + 338, $y -46, 'UTF-8');
        $page->drawText(__($this->slsm), $margin + 338, $y -58, 'UTF-8');
        $page->drawLine($margin + 370, $y - 35, $margin + 370, $y - 64);
        $page->drawText(__("Pieces"), $margin + 375, $y -46, 'UTF-8');
        $page->drawText(__($this->pieces), $margin + 375, $y -58, 'UTF-8');
        $page->drawLine($margin + 430, $y - 35, $margin + 430, $y - 64);
        $page->drawText(__("Weight"), $margin + 435, $y -46, 'UTF-8');
        $page->drawText(__($this->weight), $margin + 435, $y -58, 'UTF-8');
        $page->drawLine($margin + 480, $y - 35, $margin + 480, $y - 64);
        $page->drawText(__("Page"), $margin + 485, $y -46, 'UTF-8');
        $page->drawText(__("1"), $margin + 485, $y -58, 'UTF-8');
        $page->drawLine($margin + 535, $y - 35, $margin + 535, $y - 64);
        $page->drawLine($margin, $y - 64, $page->getWidth()-$margin, $y - 64);
        $this->y = $y-74;
    }
    
        /**
         * insertInstructionInformation method
         *
         * @param &$page
         * @param $margin
         * @return void
         */
protected function insertInstructionInformation(&$page, $margin)
    {
        $y = $this->y; // Set variable value
        if($this->terms !=''){ // Check condition
            $page->drawText(__("Instruction: " . $this->terms), $margin , $y, 'UTF-8');
        }
        $this->y = $y-10;
    }
    
        /**
         * shimsResponse method
         *
         * @param $orderNumber
         * @return void
         */
protected function shimsResponse($orderNumber)
    {
        $requestBody ['order_number'] = $orderNumber;
        $shimsResponse = $this->service->getService('getOrderDetail')->call($requestBody); // Set variable value
        $this->order_number = $orderNumber;
        $this->customer_number = $shimsResponse['customer_number'];
        $this->po_number = $shimsResponse['po_number'];
        $this->order_code = $shimsResponse['order_code'];
        $this->requested_delivery_date = $shimsResponse['requested_delivery_date'];
        $this->order_date = $shimsResponse['order_date'];
        $this->branchlocation = $shimsResponse['branchlocation'];
        $this->order_status = $shimsResponse['order_status'];
        $this->username = $shimsResponse['username'];
        $this->deliverydate = $shimsResponse['deliverydate'];
        $this->shippingmethod = $shimsResponse['shippingmethod'];
        $this->billing_name = $shimsResponse['billing_name'];
        $this->billing_first_name = $shimsResponse['billing_first_name'];
        $this->billing_last_name = $shimsResponse['billing_last_name'];
        $this->billing_address1 = $shimsResponse['billing_address1'];
        $this->billing_address2 = $shimsResponse['billing_address2'];
        $this->billing_phone = $shimsResponse['billing_phone'];
        $this->cellphone = $shimsResponse['cellphone'];
        $this->email = $shimsResponse['email'];
        $this->writer = $shimsResponse['writer'];
        $this->slsm = $shimsResponse['slsm'];
        $this->terms = $shimsResponse['terms'];
        $this->delivery_instructions = $shimsResponse['delivery_instructions'];
        $this->billing_city = $shimsResponse['billing_city'];
        $this->billing_state = $shimsResponse['billing_state'];
        $this->billing_zip = $shimsResponse['billing_zip'];
        $this->shipping_name = $shimsResponse['shipping_name'];
        $this->shipping_first_name = $shimsResponse['shipping_first_name'];
        $this->shipping_last_name = $shimsResponse['shipping_last_name'];
        $this->shipping_address1 = $shimsResponse['shipping_address1'];
        $this->shipping_address2 = $shimsResponse['shipping_address2'];
        $this->shipping_phone = $shimsResponse['shipping_phone'];
        $this->shipping_city = $shimsResponse['shipping_city'];
        $this->shipping_state = $shimsResponse['shipping_state'];
        $this->shipping_zip = $shimsResponse['shipping_zip'];
        $this->order_items = $shimsResponse['order_items'];
        $this->ordertotal = $shimsResponse['ordertotal'];
        $this->tax = $shimsResponse['tax'];
        $this->shipping = $shimsResponse['shipping'];
        $this->paidamount = $shimsResponse['paidamount'];
        $this->remainingamount = $shimsResponse['remainingamount'];
        $this->subtotal = $shimsResponse['subtotal'];
        $this->freight = $shimsResponse['freight'];
        $this->handling = $shimsResponse['handling'];
        $this->status = $shimsResponse['status'];
        $this->message = $shimsResponse['message'];
        $this->fax = $shimsResponse['fax'];
        $this->tax_jur = $shimsResponse['tax_jur'];
        $this->pieces = $shimsResponse['pieces'];
        $this->weight = $shimsResponse['weight'];
    }
}
