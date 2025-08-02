/**
 * Order.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\OrderTracking\Controller\Download;
use Magento\Directory\Model\RegionFactory;
use Kensium\ERPConnector\Helper\Service;
use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\App\Response\Http\FileFactory;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Filesystem;
use Magento\Framework\App\Filesystem\DirectoryList;

    /**
     * Order class
     *
     * @extends Action
     */
class Order extends Action
{
    protected $fileFactory;
    protected $scopeConfig;
    protected $mediaDirectory;
    protected $regionFactory;
    private $service;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param FileFactory $fileFactory
         * @param ScopeConfigInterface $scopeConfig
         * @param Filesystem $filesystem
         * @param Service $service
         * @param RegionFactory $regionFactory
         * @return void
         */
public function __construct(
        Context $context,
        FileFactory $fileFactory,
        ScopeConfigInterface $scopeConfig,
        Filesystem $filesystem,
        Service $service,
        RegionFactory $regionFactory
    ) {
        $this->fileFactory = $fileFactory;
        $this->scopeConfig = $scopeConfig;
        $this->mediaDirectory = $filesystem->getDirectoryWrite(DirectoryList::MEDIA);
        $this->service = $service;
        $this->regionFactory = $regionFactory;
        parent::__construct($context);
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        $orderNumber = $this->getRequest()->getParam('order_id'); // Set variable value
        $this->shimsResponse($orderNumber);
        $pdf = new \Zend_Pdf(); // Set variable value
        $pdf->pages[] = $pdf->newPage(\Zend_Pdf_Page::SIZE_A4);
        $page = $pdf->pages[0]; // Set variable value 
        $style = new \Zend_Pdf_Style(); // Set variable value
        $style->setLineColor(new \Zend_Pdf_Color_Rgb(0,0,0));
        $font = \Zend_Pdf_Font::fontWithName(\Zend_Pdf_Font::FONT_TIMES); // Set variable value
        $style->setFont($font,15);
        $page->setStyle($style);
        $width = $page->getWidth(); // Set variable value
        $hight = $page->getHeight(); // Set variable value
        $margin = 30; // Set variable value
        $this->y = $hight - 40; 
        $style->setFont($font,15);
        $page->setStyle($style);
        $this->insertStaticTextTop($page, $style, $margin);
        $this->insertToFrom($page, $margin);
        $this->insertOrderInformation($page, $margin);
        $this->insertInstructionInformation($page, $margin);
        $this->insertOrderItemInformation($page, $margin);
        $this->insertGrandTotalInformation($page, $margin);
        $this->insertStaticTextBottom($page, $margin);
        $fileName = 'Order_'.$this->order_number.'.pdf'; // Set variable value
        $this->fileFactory->create(
           $fileName,
           $pdf->render(),
           \Magento\Framework\App\Filesystem\DirectoryList::VAR_DIR, 
           'application/pdf'
        );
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
        $font = \Zend_Pdf_Font::fontWithName(\Zend_Pdf_Font::FONT_TIMES); // Set variable value
        $style->setFont($font,15);
        $page->setStyle($style);
        $text1 = 'S A L E S  O R D E R  A C K N O W L E D G E M E N T'; // Set variable value
        $page->drawText(__($text1), $margin+90 , $this->y -5, 'UTF-8');
        $style->setFont($font,10);
        $page->setStyle($style);
        $text2 = 'Shop Corp'; // Set variable value
        $page->drawText(__($text2), $margin+210 , $this->y -15, 'UTF-8');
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
        $page->drawText(__("Warehouse: " . $this->branchlocation), $margin+20, $this->y-25, 'UTF-8');
        $page->drawText(__("Ship To: " . $this->username), $margin+20, $this->y-35, 'UTF-8');
        $page->drawText(__($this->shipping_first_name . ' ' . $this->shipping_last_name), $margin + 30, $this->y-45, 'UTF-8');
        $page->drawText(__($this->shipping_address1 . ' ' . $this->shipping_address2), $margin + 30, $this->y-55, 'UTF-8');
        $page->drawText(__($this->shipping_city . ', ' . $this->shipping_state . ' ' . $this->shipping_zip), $margin + 30, $this->y-65, 'UTF-8');
        $page->drawText(__($this->delivery_instructions), $margin + 30, $this->y-75, 'UTF-8');
        $page->drawText(__($this->email), $margin + 30, $this->y-85, 'UTF-8');
        $page->drawText(__("Fax: "), $margin + 30, $this->y-105, 'UTF-8');
        $page->drawText(__("Rel/Ord: " . $this->order_number), $margin + 275, $this->y-25, 'UTF-8');
        $page->drawText(__("Sold To: "), $margin + 285, $this->y-35, 'UTF-8');
        $page->drawText(__($this->shipping_first_name . ' ' . $this->shipping_last_name), $margin + 285, $this->y-45, 'UTF-8');
        $page->drawText(__($this->billing_address1 . ' ' . $this->billing_address2), $margin + 285, $this->y-55, 'UTF-8');
        $page->drawText(__($this->billing_city . ', ' . $this->billing_state . ' ' . $this->billing_zip), $margin + 285, $this->y-65, 'UTF-8');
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
        $page->drawLine($margin, $this->y - 120, $page->getWidth()-$margin, $this->y - 120);
        $page->drawText(__("Customer Purchase Order#"), $margin + 30, $this->y -132, 'UTF-8');
        $page->drawText(__($this->po_number), $margin + 30, $this->y -142, 'UTF-8');
        $page->drawText(__("Placed by"), $margin + 200, $this->y -132, 'UTF-8');
        $page->drawText(__($this->username), $margin + 200, $this->y -142, 'UTF-8');
        $page->drawText(__("Ship Via"), $margin + 300, $this->y -132, 'UTF-8');
        $page->drawText(__($this->shippingmethod), $margin + 300, $this->y -142, 'UTF-8');
        $page->drawLine($margin, $this->y - 155, $page->getWidth()-$margin, $this->y - 155);
        $page->drawLine($margin, $this->y - 155, $margin, $this->y - 184);
        $page->drawText(__("Order Date"), $margin + 5, $this->y -164, 'UTF-8');
        $page->drawText(__($this->order_date), $margin + 5, $this->y -176, 'UTF-8');
        $page->drawLine($margin + 72, $this->y - 155, $margin + 72, $this->y - 184);
        $page->drawText(__("Rqd Date"), $margin + 76, $this->y -166, 'UTF-8');
        $page->drawText(__($this->requested_delivery_date), $margin + 76, $this->y -178, 'UTF-8');
        $page->drawLine($margin + 136, $this->y - 155, $margin + 136, $this->y - 184);
        $page->drawText(__("Tax Juris. "), $margin + 140, $this->y -166, 'UTF-8');
        $page->drawText(__("MOR-T"), $margin + 140, $this->y -178, 'UTF-8');
        $page->drawLine($margin + 185, $this->y - 155, $margin + 185, $this->y - 184);
        $page->drawText(__("Wrtr "), $margin + 196, $this->y -166, 'UTF-8');
        $page->drawText(__($this->writer), $margin + 196, $this->y -178, 'UTF-8');
        $page->drawLine($margin + 330, $this->y - 155, $margin + 330, $this->y - 184);
        $page->drawText(__("Slsm"), $margin + 338, $this->y -166, 'UTF-8');
        $page->drawText(__($this->slsm), $margin + 338, $this->y -178, 'UTF-8');
        $page->drawLine($margin + 370, $this->y - 155, $margin + 370, $this->y - 184);
        $page->drawText(__("Pieces"), $margin + 375, $this->y -166, 'UTF-8');
        $page->drawText(__("0"), $margin + 375, $this->y -178, 'UTF-8');
        $page->drawLine($margin + 430, $this->y - 155, $margin + 430, $this->y - 184);
        $page->drawText(__("Weight"), $margin + 435, $this->y -166, 'UTF-8');
        $page->drawText(__("0"), $margin + 435, $this->y -178, 'UTF-8');
        $page->drawLine($margin + 480, $this->y - 155, $margin + 480, $this->y - 184);
        $page->drawText(__("Page"), $margin + 485, $this->y -166, 'UTF-8');
        $page->drawText(__("1"), $margin + 485, $this->y -178, 'UTF-8');
        $page->drawLine($margin + 535, $this->y - 155, $margin + 535, $this->y - 184);
        $page->drawLine($margin, $this->y - 184, $page->getWidth()-$margin, $this->y - 184);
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
        if($this->terms !=''){ // Check condition
            $page->drawText(__("Instruction: " . $this->terms), $margin , $this->y -195, 'UTF-8');
        }
    }
    
        /**
         * insertOrderItemInformation method
         *
         * @param &$page
         * @param $margin
         * @return void
         */
protected function insertOrderItemInformation(&$page, $margin)
    {
        $page->drawRectangle($margin, $this->y - 210, $page->getWidth()-$margin, $this->y - 250, \Zend_Pdf_Page::SHAPE_DRAW_STROKE);
        $page->drawLine($margin + 25, $this->y - 210, $margin + 25, $this->y - 650);
        $page->drawLine($margin + 75, $this->y - 210, $margin + 75, $this->y - 650);
        $page->drawLine($margin + 125, $this->y - 210, $margin + 125, $this->y - 650);
        $page->drawLine($margin + 175, $this->y - 210, $margin + 175, $this->y - 650);
        $page->drawLine($margin + 400, $this->y - 210, $margin + 400, $this->y - 650);
        $page->drawLine($margin + 425, $this->y - 210, $margin + 425, $this->y - 650);
        $page->drawLine($margin + 490, $this->y - 210, $margin + 490, $this->y - 650);
        $page->drawText(__("Ln"), $margin + 5, $this->y -240, 'UTF-8');
        $page->drawText(__("Order"), $margin + 30, $this->y -230, 'UTF-8');
        $page->drawText(__("Quant"), $margin + 30, $this->y -240, 'UTF-8');
        $page->drawText(__("Pick"), $margin + 85, $this->y -230, 'UTF-8');
        $page->drawText(__("Quant"), $margin + 80, $this->y -240, 'UTF-8');
        $page->drawText(__("B/O"), $margin + 135, $this->y -230, 'UTF-8');
        $page->drawText(__("Quant"), $margin + 130, $this->y -240, 'UTF-8');
        $page->drawText(__("EDP Code / Description"), $margin + 180, $this->y -240, 'UTF-8');
        $page->drawText(__("UM"), $margin + 405, $this->y -240, 'UTF-8');
        $page->drawText(__("Price"), $margin + 430, $this->y -240, 'UTF-8');
        $page->drawText(__("ExtPrice"), $margin + 495, $this->y -240, 'UTF-8');
        $page->drawRectangle($margin, $this->y - 250, $page->getWidth()-$margin, $this->y - 650, \Zend_Pdf_Page::SHAPE_DRAW_STROKE);
        $y = 260; // Set variable value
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
            if(isset($item['price'])){
                $extprice = "0.00"; // Set variable value
            }
            $alt1 = ''; // Set variable value
            $yExtraIncrement = 0; // Set variable value
            if(isset($item['alt1'])){
                $alt1 = $item['alt1']; // Set variable value
                $yExtraIncrement = 10; // Set variable value
            }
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
        }
    }
    
        /**
         * insertGrandTotalInformation method
         *
         * @param &$page
         * @param $margin
         * @return void
         */
protected function insertGrandTotalInformation(&$page, $margin)
    {
        $zendPdfFont = $page->getFont(); // Set variable value
        $fontSize =$page->getFontSize(); // Set variable value
        $netWidth = $this->getTextWidth("Net", $zendPdfFont, $fontSize); // Set variable value
        $page->drawText("Net", $page->getWidth() - $netWidth - $fontSize - 100, $this->y -665);
        $taxextWidth = $this->getTextWidth("Tax", $zendPdfFont, $fontSize); // Set variable value
        $page->drawText("Tax", $page->getWidth() - $taxextWidth - $fontSize - 100, $this->y -680);
        $frhdtextWidth = $this->getTextWidth("Fr & Hd", $zendPdfFont, $fontSize); // Set variable value
        $page->drawText("Fr & Hd", $page->getWidth() - $frhdtextWidth - $fontSize - 100, $this->y -695);
        $ordertotalTextWidth = $this->getTextWidth("Order Total", $zendPdfFont, $fontSize); // Set variable value
        $page->drawText("Order Total", $page->getWidth() - $ordertotalTextWidth - $fontSize - 100, $this->y -710);
        $fr = $this->freight?$this->freight:'0.00'; // Set variable value
        $hd = $this->handling?$this->handling:'0.00'; // Set variable value
        $frhd = number_format($fr + $hd,2); // Set variable value
        $tax = $this->tax?number_format($this->tax,2):'0.00'; // Set variable value
        $subtotal = number_format($this->subtotal,2); // Set variable value
        $orderTotal = '$'. number_format($this->ordertotal,2); // Set variable value
        $subtotalWidth = $this->getTextWidth($subtotal, $zendPdfFont, $fontSize); // Set variable value
        $page->drawText($subtotal, $page->getWidth() - $subtotalWidth - $fontSize - 20, $this->y -665);
        $taxWidth = $this->getTextWidth($tax, $zendPdfFont, $fontSize); // Set variable value
        $page->drawText($tax, $page->getWidth() - $taxWidth - $fontSize - 20, $this->y -680);
        $frhdWidth = $this->getTextWidth($frhd, $zendPdfFont, $fontSize); // Set variable value
        $page->drawText($frhd, $page->getWidth() - $frhdWidth - $fontSize - 20, $this->y -695);
        $orderTotalWidth = $this->getTextWidth($orderTotal, $zendPdfFont, $fontSize); // Set variable value
        $page->drawText($orderTotal, $page->getWidth() - $orderTotalWidth - $fontSize - 20, $this->y -710);
    }
    
        /**
         * insertStaticTextBottom method
         *
         * @param &$page
         * @param $margin
         * @return void
         */
protected function insertStaticTextBottom(&$page, $margin)
    {
        $text1 = 'This is an acknowledgment of the order as it was entered.'; // Set variable value
        $text2 = 'Please call WEB ORDER at E-COMMERCE ORDERS'; // Set variable value
        $text3 = 'Please call WEB ORDER at E-COMMERCE ORDERS'; // Set variable value
        $text4 = 'Shipped as available unless cancelled by you.'; // Set variable value
        $page->drawText(__($text1), $margin , $this->y -665, 'UTF-8');
        $page->drawText(__($text2), $margin , $this->y -680, 'UTF-8');
        $page->drawText(__($text3), $margin , $this->y -695, 'UTF-8');
        $page->drawText(__($text4), $margin , $this->y -710, 'UTF-8');
    }
    function getTextWidth($text, $font, $font_size) {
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
    }
