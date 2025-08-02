/**
 * Invoice.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\InvoiceManagement\Controller\Download;
use Magento\Directory\Model\RegionFactory;
use Kensium\ERPConnector\Helper\Service;
use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\App\Response\Http\FileFactory;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Filesystem;
use Magento\Framework\App\Filesystem\DirectoryList;

    /**
     * Invoice class
     *
     * @extends Action
     */
class Invoice extends Action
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
        $invoiceNumber = $this->getRequest()->getParam('invoice_id'); // Set variable value
        $this->shimsResponse($invoiceNumber);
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
        $this->y = $hight - 50; 
        $style->setFont($font,15);
        $page->setStyle($style);
        $this->insertLeftLogo($page);
        $this->insertRightLogo($page);
        $this->insertRemitTo($page, $style, $margin);
        $this->insertInvoiceNameDate($page, $style, $margin);
        $this->insertToFrom($page, $style, $margin);
        $this->insertOrderInformation($page, $style, $margin);
        $this->insertShipInformation($page, $style, $margin);
        $this->insertPromotionalInformation($page, $style, $margin);
        $this->insertinvoicedItemInformation($page, $style, $margin);
        $this->insertGrandTotalInformation($page, $style, $margin);
        $fileName = 'Invoice_'.$this->invoice_number.'.pdf'; // Set variable value
        $this->fileFactory->create(
           $fileName,
           $pdf->render(),
           \Magento\Framework\App\Filesystem\DirectoryList::VAR_DIR, 
           'application/pdf'
        );
    }
    
        /**
         * shimsResponse method
         *
         * @param $invoiceNumber
         * @return void
         */
protected function shimsResponse($invoiceNumber)
    {
        $requestBody ['invoice_number'] = $invoiceNumber;
        $shimsResponse = $this->service->getService('getInvoiceDetail')->call($requestBody); // Set variable value
        $this->invoice_number = $invoiceNumber;
        $this->order_number = $shimsResponse['order_number'];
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
        $this->invoice_number = $shimsResponse['invoice_number'];
        $this->invoicedate = $shimsResponse['invoicedate'];
        $this->invoicetotal = $shimsResponse['invoicetotal'];
        $this->invoice_status = $shimsResponse['invoice_status'];
        $this->status = $shimsResponse['status'];
        $this->response_status_code = $shimsResponse['response_status_code'];
        $this->response_status_message = $shimsResponse['response_status_message'];
        $this->branchname = $shimsResponse['branchname'];
        $this->branchphone = $shimsResponse['branchphone'];
    }
    
        /**
         * insertinvoicedItemInformation method
         *
         * @param &$page
         * @param $style
         * @param $margin
         * @return void
         */
protected function insertinvoicedItemInformation(&$page, $style, $margin)
    {
        $font = \Zend_Pdf_Font::fontWithName(\Zend_Pdf_Font::FONT_TIMES_BOLD); // Set variable value
        $style->setFont($font,10);
        $page->setStyle($style);
        $page->drawRectangle($margin, $this->y - 260, $page->getWidth()-$margin, $this->y - 300, \Zend_Pdf_Page::SHAPE_DRAW_STROKE);
        $page->drawLine($margin + 235, $this->y - 260, $margin + 235, $this->y - 650);
        $page->drawLine($margin + 275, $this->y - 260, $margin + 275, $this->y - 650);
        $page->drawLine($margin + 320, $this->y - 260, $margin + 320, $this->y - 650);
        $page->drawLine($margin + 350, $this->y - 260, $margin + 350, $this->y - 650);
        $page->drawLine($margin + 380, $this->y - 260, $margin + 380, $this->y - 650);
        $page->drawLine($margin + 455, $this->y - 260, $margin + 455, $this->y - 650);
        $page->drawText(__("PRODUCT CODE / DESCRIPTION"), $margin + 35, $this->y -282, 'UTF-8');
        $page->drawText(__("Qty Ord"), $margin + 237, $this->y -282, 'UTF-8');
        $page->drawText(__("Qty Ship"), $margin + 278, $this->y -282, 'UTF-8');
        $page->drawText(__("B.O"), $margin + 326, $this->y -282, 'UTF-8');
        $page->drawText(__("U M"), $margin + 355, $this->y -282, 'UTF-8');
        $page->drawText(__("Unit Price"), $margin + 395, $this->y -282, 'UTF-8');
        $page->drawText(__("Amount"), $margin + 478, $this->y -282, 'UTF-8');
        $page->drawRectangle($margin, $this->y - 300, $page->getWidth()-$margin, $this->y - 650, \Zend_Pdf_Page::SHAPE_DRAW_STROKE);
        $y = 310; // Set variable value
        $font = \Zend_Pdf_Font::fontWithName(\Zend_Pdf_Font::FONT_TIMES); // Set variable value
        $style->setFont($font,10);
        $page->setStyle($style);
        foreach ($this->order_items as $item) { // Iterate through items
            if($item['sku'] == 'C') { // Check condition
                continue;
            }
            $yIncrement = $y + 12; // Set variable value
            $page->drawText(__($item['alt1']), $margin + 2, $this->y -$y, 'UTF-8');
            $page->drawText(__($item['itemname']), $margin + 2, $this->y -$yIncrement, 'UTF-8');
            $page->drawText(__($item['quantity']), $margin + 253, $this->y -$yIncrement, 'UTF-8');
            $page->drawText(__($item['shipqty']), $margin + 296, $this->y -$yIncrement, 'UTF-8');
            $page->drawText(__($item['backorderqty']?$item['backorderqty']:'0'), $margin + 332, $this->y -$yIncrement, 'UTF-8');
            $page->drawText(__($item['um']), $margin + 359, $this->y -$yIncrement, 'UTF-8');
            $page->drawText(__($item['price']), $margin + 406, $this->y -$yIncrement, 'UTF-8');
            $page->drawText(__($item['subtotal']), $margin + 484, $this->y -$yIncrement, 'UTF-8');
            $y = $yIncrement +12; // Set variable value
        }
    }
    
        /**
         * insertGrandTotalInformation method
         *
         * @param &$page
         * @param $style
         * @param $margin
         * @return void
         */
protected function insertGrandTotalInformation(&$page, $style, $margin)
    {
        $font = \Zend_Pdf_Font::fontWithName(\Zend_Pdf_Font::FONT_TIMES_BOLD); // Set variable value
        $style->setFont($font,10);
        $page->setStyle($style);
        $page->drawText(__("SUBTOTAL"), $margin + 395, $this->y -665, 'UTF-8');
        $page->drawText(__("FREIGHT"), $margin + 395, $this->y -685, 'UTF-8');
        $page->drawText(__("HANDLING"), $margin + 395, $this->y -705, 'UTF-8');
        $page->drawText(__("SALES TAX"), $margin + 395, $this->y -722, 'UTF-8');
        $page->drawText(__("TOTAL INV"), $margin + 395, $this->y -745, 'UTF-8');
        $font = \Zend_Pdf_Font::fontWithName(\Zend_Pdf_Font::FONT_TIMES); // Set variable value
        $style->setFont($font,10);
        $page->setStyle($style);
        $page->drawText(__($this->subtotal), $margin + 484, $this->y -665, 'UTF-8');
        $page->drawText(__($this->freight?$this->freight:'0.00'), $margin + 484, $this->y -685, 'UTF-8');
        $page->drawText(__($this->handling?$this->handling:'0.00'), $margin + 484, $this->y -705, 'UTF-8');
        $page->drawText(__($this->tax?$this->tax:'0.00'), $margin + 484, $this->y -722, 'UTF-8');
        $page->drawText(__($this->ordertotal), $margin + 484, $this->y -745, 'UTF-8');
        $page->drawLine($margin + 380, $this->y - 650, $margin + 380, $this->y - 750);
        $page->drawLine($margin + 455, $this->y - 650, $margin + 455, $this->y - 750);
        $page->drawLine($page->getWidth() - $margin, $this->y - 650, $page->getWidth() - $margin, $this->y - 750);
        $page->drawLine($margin + 380, $this->y - 725, $page->getWidth() - $margin, $this->y - 725);
        $page->drawLine($margin + 380, $this->y - 750, $page->getWidth() - $margin, $this->y - 750);
    }
    
        /**
         * insertPromotionalInformation method
         *
         * @param &$page
         * @param $style
         * @param $margin
         * @return void
         */
protected function insertPromotionalInformation(&$page, $style, $margin)
    {
        $font = \Zend_Pdf_Font::fontWithName(\Zend_Pdf_Font::FONT_TIMES); // Set variable value
        $style->setFont($font,12);
        if($this->terms !=''){ // Check condition
            $page->drawText(__("TERMS: " . $this->terms), $margin , $this->y -250, 'UTF-8');
        }
    }
    
        /**
         * insertShipInformation method
         *
         * @param &$page
         * @param $style
         * @param $margin
         * @return void
         */
protected function insertShipInformation(&$page, $style, $margin)
    {
        $font = \Zend_Pdf_Font::fontWithName(\Zend_Pdf_Font::FONT_TIMES_BOLD); // Set variable value
        $style->setFont($font,8);
        $page->setStyle($style);
        $page->drawRectangle($margin, $this->y - 195, $page->getWidth()-$margin, $this->y - 210, \Zend_Pdf_Page::SHAPE_DRAW_STROKE);
        $page->drawLine($margin + 70, $this->y - 195, $margin + 70, $this->y - 230);
        $page->drawLine($margin + 150, $this->y - 195, $margin + 150, $this->y - 230);
        $page->drawLine($margin + 240, $this->y - 195, $margin + 240, $this->y - 230);
        $page->drawText(__("CUSTOMER NO"), $margin + 5, $this->y -205, 'UTF-8');
        $page->drawText(__("DATE SHIPPED"), $margin + 75, $this->y -205, 'UTF-8');
        $page->drawText(__("SHIP VIA"), $margin + 155, $this->y -205, 'UTF-8');
        $page->drawText(__("Shipping Location / Phone #"), $margin + 245, $this->y -205, 'UTF-8');
        $page->drawRectangle($margin, $this->y - 210, $page->getWidth()-$margin, $this->y - 230, \Zend_Pdf_Page::SHAPE_DRAW_STROKE);
        $font = \Zend_Pdf_Font::fontWithName(\Zend_Pdf_Font::FONT_TIMES); // Set variable value
        $style->setFont($font,10);
        $page->setStyle($style);
        $page->drawText(__($this->customer_number), $margin + 5, $this->y -224, 'UTF-8');
        $page->drawText(__($this->deliverydate), $margin + 75, $this->y -224, 'UTF-8');
        $page->drawText(__($this->shippingmethod), $margin + 156, $this->y -224, 'UTF-8');
        $page->drawText(__($this->branchname . ' / ' . $this->branchphone), $margin + 246, $this->y -224, 'UTF-8');
    }
    
        /**
         * insertOrderInformation method
         *
         * @param &$page
         * @param $style
         * @param $margin
         * @return void
         */
protected function insertOrderInformation(&$page, $style, $margin)
    {
        $font = \Zend_Pdf_Font::fontWithName(\Zend_Pdf_Font::FONT_TIMES_BOLD); // Set variable value
        $style->setFont($font,12);
        $page->setStyle($style);
        $page->drawRectangle($margin, $this->y - 146, $page->getWidth()-$margin, $this->y - 160, \Zend_Pdf_Page::SHAPE_DRAW_STROKE);
        $page->drawLine($margin + 120, $this->y - 146, $margin + 120, $this->y - 190);
        $page->drawLine($margin + 190, $this->y - 146, $margin + 190, $this->y - 190);
        $page->drawLine($margin + 235, $this->y - 146, $margin + 235, $this->y - 190);
        $page->drawLine($margin + 264, $this->y - 146, $margin + 264, $this->y - 190);
        $page->drawLine($margin + 340, $this->y - 146, $margin + 340, $this->y - 190);
        $page->drawLine($margin + 470, $this->y - 146, $margin + 470, $this->y - 190);
        $style->setFont($font,8);
        $page->setStyle($style);
        $page->drawText(__("ORDER NO"), $margin + 5, $this->y -156, 'UTF-8');
        $page->drawText(__("ORDER DATE"), $margin + 125, $this->y -156, 'UTF-8');
        $page->drawText(__("TAKEN BY"), $margin + 192, $this->y -156, 'UTF-8');
        $page->drawText(__("SLSM"), $margin + 237, $this->y -156, 'UTF-8');
        $page->drawText(__("DATE REQD"), $margin + 266, $this->y -156, 'UTF-8');
        $page->drawText(__("CUSTOMER ORDER NO"), $margin + 344, $this->y -156, 'UTF-8');
        $page->drawText(__("ORDERED BY"), $margin + 472, $this->y -156, 'UTF-8');
        $page->drawRectangle($margin, $this->y - 160, $page->getWidth()-$margin, $this->y - 190, \Zend_Pdf_Page::SHAPE_DRAW_STROKE);
        $font = \Zend_Pdf_Font::fontWithName(\Zend_Pdf_Font::FONT_TIMES); // Set variable value
        $style->setFont($font,10);
        $page->setStyle($style);
        $page->drawText(__($this->order_number), $margin + 5, $this->y -177, 'UTF-8');
        $page->drawText(__($this->order_date), $margin + 125, $this->y -177, 'UTF-8');
        $page->drawText(__($this->writer), $margin + 192, $this->y -177, 'UTF-8');
        $page->drawText(__($this->slsm), $margin + 237, $this->y -177, 'UTF-8');
        $page->drawText(__($this->requested_delivery_date), $margin + 266, $this->y -177, 'UTF-8');
        $page->drawText(__($this->order_number), $margin + 344, $this->y -177, 'UTF-8');
        $page->drawText(__(substr($this->username, 0, 8)), $margin + 472, $this->y -177, 'UTF-8');
    }
    
        /**
         * insertToFrom method
         *
         * @param &$page
         * @param $style
         * @param $margin
         * @return void
         */
protected function insertToFrom(&$page, $style, $margin)
    {
        $font = \Zend_Pdf_Font::fontWithName(\Zend_Pdf_Font::FONT_TIMES_BOLD); // Set variable value
        $style->setFont($font,10);
        $page->setStyle($style);
        $page->drawText(__("TO:"), $margin + 5, $this->y-80, 'UTF-8');
        $page->drawText(__("SHIP TO:"), $margin + 271, $this->y-80, 'UTF-8');
        $font = \Zend_Pdf_Font::fontWithName(\Zend_Pdf_Font::FONT_TIMES); // Set variable value
        $style->setFont($font,10);
        $page->setStyle($style);
        $page->drawText(__($this->billing_name), $margin + 5, $this->y-96, 'UTF-8');
        $page->drawText(__($this->billing_address1 . ' ' . $this->billing_address2), $margin + 5, $this->y-108, 'UTF-8');
        $page->drawText(__($this->billing_city . ' ' . $this->billing_state . '-' . $this->billing_zip), $margin + 5, $this->y-120, 'UTF-8');
        $page->drawText(__($this->billing_phone), $margin + 5, $this->y-132, 'UTF-8');
        $page->drawText(__($this->shipping_name), $margin + 271, $this->y-96, 'UTF-8');
        $page->drawText(__($this->shipping_address1 . ' ' . $this->shipping_address2), $margin + 271, $this->y-108, 'UTF-8');
        $page->drawText(__($this->shipping_city . ' ' . $this->shipping_state . '-' . $this->shipping_zip), $margin + 271, $this->y-120, 'UTF-8');
        $page->drawText(__($this->shipping_phone), $margin + 271, $this->y-132, 'UTF-8');
    }
    
        /**
         * insertInvoiceNameDate method
         *
         * @param &$page
         * @param $style
         * @param $margin
         * @return void
         */
protected function insertInvoiceNameDate(&$page, $style, $margin)
    {
        $font = \Zend_Pdf_Font::fontWithName(\Zend_Pdf_Font::FONT_TIMES); // Set variable value
        $style->setFont($font,12);
        $page->setStyle($style);
        $page->drawText(__("INVOICE # ". $this->invoice_number), $page->getWidth()-150, $this->y-10, 'UTF-8');
        $page->drawText(__("INV DATE: ". $this->invoicedate), $page->getWidth()-150, $this->y-25, 'UTF-8');
        $page->drawText(__("PAGE:  1"), $page->getWidth()-125, $this->y-40, 'UTF-8');
    }
    
        /**
         * insertRemitTo method
         *
         * @param &$page
         * @param $style
         * @param $margin
         * @return void
         */
protected function insertRemitTo(&$page, $style, $margin)
    {   
        $style->setFont(\Zend_Pdf_Font::fontWithName(\Zend_Pdf_Font::FONT_TIMES), 10);
        $page->setStyle($style);
        $page->drawText(__("REMIT TO: "), $margin + 5, $this->y-10, 'UTF-8');
        $style->setFont(\Zend_Pdf_Font::fontWithName(\Zend_Pdf_Font::FONT_TIMES_BOLD), 10);
        $page->setStyle($style);
        $storeName = $this->scopeConfig->getValue('general/store_information/name',\Magento\Store\Model\ScopeInterface::SCOPE_STORE); // Set variable value
        $street_line1 = $this->scopeConfig->getValue('general/store_information/street_line1',\Magento\Store\Model\ScopeInterface::SCOPE_STORE); // Set variable value
        $city = $this->scopeConfig->getValue('general/store_information/city',\Magento\Store\Model\ScopeInterface::SCOPE_STORE); // Set variable value
        $region_id = $this->scopeConfig->getValue('general/store_information/region_id',\Magento\Store\Model\ScopeInterface::SCOPE_STORE); // Set variable value
        $postcode = $this->scopeConfig->getValue('general/store_information/postcode',\Magento\Store\Model\ScopeInterface::SCOPE_STORE); // Set variable value
        $phone = $this->scopeConfig->getValue('general/store_information/phone',\Magento\Store\Model\ScopeInterface::SCOPE_STORE); // Set variable value
        $region = $this->regionFactory->create()->load($region_id); // Set variable value
        $page->drawText(__($storeName), $margin + 60, $this->y-10, 'UTF-8');
        $style->setFont(\Zend_Pdf_Font::fontWithName(\Zend_Pdf_Font::FONT_TIMES), 10);
        $page->setStyle($style);
        $page->drawText(__($street_line1), $margin + 60, $this->y-22, 'UTF-8');
        $page->drawText(__($city . ', ' . $region->getCode() . ' ' . $postcode), $margin + 60, $this->y-34, 'UTF-8');
        $page->drawText(__($phone), $margin + 60, $this->y-46, 'UTF-8');
    }
    
        /**
         * insertLeftLogo method
         *
         * @param &$page
         * @param $store = null
         * @return void
         */
protected function insertLeftLogo(&$page, $store = null)
    {
        $this->y = $this->y ? $this->y : 815; // Set variable value
        $image = $this->scopeConfig->getValue(
            'sales/identity/logo',
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE,
            $store
        ); // Set variable value
        if ($image) { // Check condition
            $imagePath = '/sales/store/logo/' . $image; // Set variable value
            if ($this->mediaDirectory->isFile($imagePath)) {
                $image = \Zend_Pdf_Image::imageWithPath($this->mediaDirectory->getAbsolutePath($imagePath)); // Set variable value
                $top = 830; // Set variable value
                $widthLimit = 270; // Set variable value
                $heightLimit = 270; // Set variable value
                $width = $image->getPixelWidth(); // Set variable value
                $height = $image->getPixelHeight(); // Set variable value
                $ratio = $width / $height; // Set variable value
                if ($ratio > 1 && $width > $widthLimit) { // Check condition
                    $width = $widthLimit; // Set variable value
                    $height = $width / $ratio; // Set variable value
                } elseif ($ratio < 1 && $height > $heightLimit) { // Check condition
                    $height = $heightLimit; // Set variable value
                    $width = $height * $ratio; // Set variable value
                } elseif ($ratio == 1 && $height > $heightLimit) { // Check condition
                    $height = $heightLimit; // Set variable value
                    $width = $widthLimit; // Set variable value
                }
                $y1 = $top - $height; // Set variable value
                $y2 = $top; // Set variable value
                $x1 = 25; // Set variable value
                $x2 = $x1 + $width; // Set variable value
                $page->drawImage($image, $x1, $y1, $x2, $y2);
                $this->y = $y1 - 10;
            }
        }
    }
    
        /**
         * insertRightLogo method
         *
         * @param &$page
         * @return void
         */
protected function insertRightLogo(&$page)
    {
        $imagePath = '/sales/store/logo/default/invoice_right.png'; // Set variable value
        if ($this->mediaDirectory->isFile($imagePath)) {
            $image = \Zend_Pdf_Image::imageWithPath($this->mediaDirectory->getAbsolutePath($imagePath)); // Set variable value
            $top = 820; // Set variable value
            $widthLimit = 120; // Set variable value
            $heightLimit = 120; // Set variable value
            $width = $image->getPixelWidth(); // Set variable value
            $height = $image->getPixelHeight(); // Set variable value
            $ratio = $width / $height; // Set variable value
            if ($ratio > 1 && $width > $widthLimit) { // Check condition
                $width = $widthLimit; // Set variable value
                $height = $width / $ratio; // Set variable value
            } elseif ($ratio < 1 && $height > $heightLimit) { // Check condition
                $height = $heightLimit; // Set variable value
                $width = $height * $ratio; // Set variable value
            } elseif ($ratio == 1 && $height > $heightLimit) { // Check condition
                $height = $heightLimit; // Set variable value
                $width = $widthLimit; // Set variable value
            }
            $y1 = $top - $height; // Set variable value
            $y2 = $top; // Set variable value
            $x2 = $page->getWidth()-30; // Set variable value
            $x1 = $x2 - $width; // Set variable value
            $page->drawImage($image, $x1, $y1, $x2, $y2);
        }
    }
