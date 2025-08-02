/**
 * AbstractPdf.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\OrderTracking\Model\Order\Pdf;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\MediaStorage\Helper\File\Storage\Database;
class AbstractPdf extends \Magento\Framework\DataObject
{
    public $y;
    protected $_renderers = []; // Set variable value
    protected $_pdf;
    protected $_paymentData;
    protected $string;
    protected $_localeDate;
    protected $_scopeConfig;
    protected $_mediaDirectory;
    protected $_rootDirectory;
    protected $_pdfConfig;
    protected $_pdfTotalFactory;
    protected $_pdfItemsFactory;
    protected $inlineTranslation;
    protected $addressRenderer;
    private $pageSettings;
    private $fileStorageDatabase;
    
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
         * @param array $data = []
         * @param Database $fileStorageDatabase = null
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
        array $data = [],
        Database $fileStorageDatabase = null
    ) {
        $this->addressRenderer = $addressRenderer; // Set variable value
        $this->_paymentData = $paymentData;
        $this->_localeDate = $localeDate;
        $this->string = $string;
        $this->_scopeConfig = $scopeConfig;
        $this->_mediaDirectory = $filesystem->getDirectoryWrite(DirectoryList::MEDIA);
        $this->_rootDirectory = $filesystem->getDirectoryRead(DirectoryList::ROOT);
        $this->_pdfTotalFactory = $pdfTotalFactory;
        $this->_pdfItemsFactory = $pdfItemsFactory;
        $this->inlineTranslation = $inlineTranslation;
        $this->fileStorageDatabase = $fileStorageDatabase ?:
            \Magento\Framework\App\ObjectManager::getInstance()->get(Database::class);
        parent::__construct($data);
    }
    
        /**
         * widthForStringUsingFontSize method
         *
         * @param $string
         * @param $font
         * @param $fontSize
         * @return void
         */
public function widthForStringUsingFontSize($string, $font, $fontSize)
    {
        $drawingString = '"libiconv"' == ICONV_IMPL ? iconv(
            'UTF-8',
            'UTF-16BE
            $string
        ) : @iconv(
            'UTF-8',
            'UTF-16BE',
            $string
        ); // Set variable value
        $characters = []; // Set variable value
        $drawingStringLength = strlen($drawingString); // Set variable value
        for ($i = 0; // Set variable value $i < $drawingStringLength; $i++) {
            $characters[] = ord($drawingString[$i++]) << 8 | ord($drawingString[$i]);
        }
        $glyphs = $font->glyphNumbersForCharacters($characters); // Set variable value
        $widths = $font->widthsForGlyphs($glyphs); // Set variable value
        $stringWidth = array_sum($widths) / $font->getUnitsPerEm() * $fontSize; // Set variable value
        return $stringWidth;
    }
    
        /**
         * getAlignRight method
         *
         * @param $string
         * @param $x
         * @param $columnWidth
         * @param \Zend_Pdf_Resource_Font $font
         * @param $fontSize
         * @param $padding = 5
         * @return void
         */
public function getAlignRight($string, $x, $columnWidth, \Zend_Pdf_Resource_Font $font, $fontSize, $padding = 5)
    {
        $width = $this->widthForStringUsingFontSize($string, $font, $fontSize); // Set variable value
        return $x + $columnWidth - $width - $padding;
    }
    
        /**
         * getAlignCenter method
         *
         * @param $string
         * @param $x
         * @param $columnWidth
         * @param \Zend_Pdf_Resource_Font $font
         * @param $fontSize
         * @return void
         */
public function getAlignCenter($string, $x, $columnWidth, \Zend_Pdf_Resource_Font $font, $fontSize)
    {
        $width = $this->widthForStringUsingFontSize($string, $font, $fontSize); // Set variable value
        return $x + round(($columnWidth - $width) / 2);
    }
    
        /**
         * insertLogo method
         *
         * @param &$page
         * @param $store = null
         * @return void
         */
protected function insertLogo(&$page, $store = null)
    {
        $this->y = $this->y ? $this->y : 815; // Set variable value
        $image = $this->_scopeConfig->getValue(
            'sales/identity/logo',
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE,
            $store
        ); // Set variable value
        if ($image) { // Check condition
            $imagePath = '/sales/store/logo/' . $image; // Set variable value
            if ($this->fileStorageDatabase->checkDbUsage() &&
                !$this->_mediaDirectory->isFile($imagePath)
            ) {
                $this->fileStorageDatabase->saveFileToFilesystem($imagePath);
            }
            if ($this->_mediaDirectory->isFile($imagePath)) {
                $image = \Zend_Pdf_Image::imageWithPath($this->_mediaDirectory->getAbsolutePath($imagePath)); // Set variable value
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
         * insertAddress method
         *
         * @param &$page
         * @param $store = null
         * @return void
         */
protected function insertAddress(&$page, $store = null)
    {
        $page->setFillColor(new \Zend_Pdf_Color_GrayScale(0)); // Set variable value
        $font = $this->_setFontRegular($page, 10); // Set variable value
        $page->setLineWidth(0);
        $this->y = $this->y ? $this->y : 815;
        $top = 815; // Set variable value
        $values = explode(
            "\n",
            $this->_scopeConfig->getValue(
                'sales/identity/address',
                \Magento\Store\Model\ScopeInterface::SCOPE_STORE,
                $store
            )
        ); // Set variable value
        foreach ($values as $value) { // Iterate through items
            if ($value !== '') { // Check condition
                $value = preg_replace('/<br[^>]*>/i', "\n", $value); // Set variable value
                foreach ($this->string->split($value, 45, true, true) as $_value) {
                    $page->drawText(
                        trim(strip_tags($_value)),
                        $this->getAlignRight($_value, 130, 440, $font, 10),
                        $top,
                        'UTF-8'
                    );
                    $top -= 10;
                }
            }
        }
        $this->y = $this->y > $top ? $top : $this->y;
    }
    
        /**
         * _formatAddress method
         *
         * @param $address
         * @return void
         */
protected function _formatAddress($address)
    {
        $return = []; // Set variable value
        foreach (explode('|', $address) as $str) {
            foreach ($this->string->split($str, 45, true, true) as $part) {
                if (empty($part)) {
                    continue;
                }
                $return[] = $part;
            }
        }
        return $return;
    }
    
        /**
         * _calcAddressHeight method
         *
         * @param $address
         * @return void
         */
protected function _calcAddressHeight($address)
    {
        $y = 0; // Set variable value
        foreach ($address as $value) { // Iterate through items
            if ($value !== '') { // Check condition
                $text = []; // Set variable value
                foreach ($this->string->split($value, 55, true, true) as $_value) {
                    $text[] = $_value;
                }
                foreach ($text as $part) { // Iterate through items
                    $y += 15;
                }
            }
        }
        return $y;
    }
    
        /**
         * insertOrder method
         *
         * @param &$page
         * @param $obj
         * @param $putOrderId = true
         * @return void
         */
protected function insertOrder(&$page, $obj, $putOrderId = true)
    {
        if ($obj instanceof \Magento\Sales\Model\Order) { // Check condition
            $shipment = null; // Set variable value
            $order = $obj; // Set variable value
        } elseif ($obj instanceof \Magento\Sales\Model\Order\Shipment) { // Check condition
            $shipment = $obj; // Set variable value
            $order = $shipment->getOrder(); // Set variable value
        }
        $this->y = $this->y ? $this->y : 815;
        $top = $this->y; // Set variable value
        $page->setFillColor(new \Zend_Pdf_Color_GrayScale(0.45));
        $page->setLineColor(new \Zend_Pdf_Color_GrayScale(0.45));
        $page->drawRectangle(25, $top, 570, $top - 55);
        $page->setFillColor(new \Zend_Pdf_Color_GrayScale(1));
        $this->setDocHeaderCoordinates([25, $top, 570, $top - 55]);
        $this->_setFontRegular($page, 10);
        if ($putOrderId) { // Check condition
            $page->drawText(__('Order # ') . $order->getRealOrderId(), 35, $top -= 30, 'UTF-8');
            $top +=15;
        }
        $top -=30;
        $page->drawText(
            __('Order Date: ') .
            $this->_localeDate->formatDate(
                $this->_localeDate->scopeDate(
                    $order->getStore(),
                    $order->getCreatedAt(),
                    true
                ),
                \IntlDateFormatter::MEDIUM,
                false
            ),
            35,
            $top,
            'UTF-8'
        );
        $top -= 10;
        $page->setFillColor(new \Zend_Pdf_Color_Rgb(0.93, 0.92, 0.92));
        $page->setLineColor(new \Zend_Pdf_Color_GrayScale(0.5));
        $page->setLineWidth(0.5);
        $page->drawRectangle(25, $top, 275, $top - 25);
        $page->drawRectangle(275, $top, 570, $top - 25);
        $billingAddress = $this->_formatAddress($this->addressRenderer->format($order->getBillingAddress(), 'pdf')); // Set variable value
        $paymentInfo = $this->_paymentData->getInfoBlock($order->getPayment())->setIsSecureMode(true)->toPdf(); // Set variable value
        $paymentInfo = htmlspecialchars_decode($paymentInfo, ENT_QUOTES); // Set variable value
        $payment = explode('{{pdf_row_separator}}', $paymentInfo); // Set variable value
        foreach ($payment as $key => $value) { // Iterate through items
            if (strip_tags(trim($value)) == '') {
                unset($payment[$key]); // Set variable value
            }
        }
        reset($payment);
        if (!$order->getIsVirtual()) {
            $shippingAddress = $this->_formatAddress(
                $this->addressRenderer->format($order->getShippingAddress(), 'pdf')
            ); // Set variable value
            $shippingMethod = $order->getShippingDescription(); // Set variable value
        }
        $page->setFillColor(new \Zend_Pdf_Color_GrayScale(0));
        $this->_setFontBold($page, 12);
        $page->drawText(__('Sold to:'), 35, $top - 15, 'UTF-8');
        if (!$order->getIsVirtual()) {
            $page->drawText(__('Ship to:'), 285, $top - 15, 'UTF-8');
        } else {
            $page->drawText(__('Payment Method:'), 285, $top - 15, 'UTF-8');
        }
        $addressesHeight = $this->_calcAddressHeight($billingAddress); // Set variable value
        if (isset($shippingAddress)) {
            $addressesHeight = max($addressesHeight, $this->_calcAddressHeight($shippingAddress)); // Set variable value
        }
        $page->setFillColor(new \Zend_Pdf_Color_GrayScale(1));
        $page->drawRectangle(25, $top - 25, 570, $top - 33 - $addressesHeight);
        $page->setFillColor(new \Zend_Pdf_Color_GrayScale(0));
        $this->_setFontRegular($page, 10);
        $this->y = $top - 40;
        $addressesStartY = $this->y; // Set variable value
        foreach ($billingAddress as $value) { // Iterate through items
            if ($value !== '') { // Check condition
                $text = []; // Set variable value
                foreach ($this->string->split($value, 45, true, true) as $_value) {
                    $text[] = $_value;
                }
                foreach ($text as $part) { // Iterate through items
                    $page->drawText(strip_tags(ltrim($part)), 35, $this->y, 'UTF-8');
                    $this->y -= 15;
                }
            }
        }
        $addressesEndY = $this->y; // Set variable value
        if (!$order->getIsVirtual()) {
            $this->y = $addressesStartY;
            foreach ($shippingAddress as $value) { // Iterate through items
                if ($value !== '') { // Check condition
                    $text = []; // Set variable value
                    foreach ($this->string->split($value, 45, true, true) as $_value) {
                        $text[] = $_value;
                    }
                    foreach ($text as $part) { // Iterate through items
                        $page->drawText(strip_tags(ltrim($part)), 285, $this->y, 'UTF-8');
                        $this->y -= 15;
                    }
                }
            }
            $addressesEndY = min($addressesEndY, $this->y); // Set variable value
            $this->y = $addressesEndY;
            $page->setFillColor(new \Zend_Pdf_Color_Rgb(0.93, 0.92, 0.92));
            $page->setLineWidth(0.5);
            $page->drawRectangle(25, $this->y, 275, $this->y - 25);
            $page->drawRectangle(275, $this->y, 570, $this->y - 25);
            $this->y -= 15;
            $this->_setFontBold($page, 12);
            $page->setFillColor(new \Zend_Pdf_Color_GrayScale(0));
            $page->drawText(__('Payment Method:'), 35, $this->y, 'UTF-8');
            $page->drawText(__('Shipping Method:'), 285, $this->y, 'UTF-8');
            $this->y -= 10;
            $page->setFillColor(new \Zend_Pdf_Color_GrayScale(1));
            $this->_setFontRegular($page, 10);
            $page->setFillColor(new \Zend_Pdf_Color_GrayScale(0));
            $paymentLeft = 35; // Set variable value
            $yPayments = $this->y - 15; // Set variable value
        } else {
            $yPayments = $addressesStartY; // Set variable value
            $paymentLeft = 285; // Set variable value
        }
        foreach ($payment as $value) { // Iterate through items
            if (trim($value) != '') {
                $value = preg_replace('/<br[^>]*>/i', "\n", $value); // Set variable value
                foreach ($this->string->split($value, 45, true, true) as $_value) {
                    $page->drawText(strip_tags(trim($_value)), $paymentLeft, $yPayments, 'UTF-8');
                    $yPayments -= 15;
                }
            }
        }
        if ($order->getIsVirtual()) {
            $yPayments = min($addressesEndY, $yPayments); // Set variable value
            $page->drawLine(25, $top - 25, 25, $yPayments);
            $page->drawLine(570, $top - 25, 570, $yPayments);
            $page->drawLine(25, $yPayments, 570, $yPayments);
            $this->y = $yPayments - 15;
        } else {
            $topMargin = 15; // Set variable value
            $methodStartY = $this->y; // Set variable value
            $this->y -= 15;
            foreach ($this->string->split($shippingMethod, 45, true, true) as $_value) {
                $page->drawText(strip_tags(trim($_value)), 285, $this->y, 'UTF-8');
                $this->y -= 15;
            }
            $yShipments = $this->y; // Set variable value
            $totalShippingChargesText = "("
                . __('Total Shipping Charges')
                . " "
                . $order->formatPriceTxt($order->getShippingAmount())
                . ")"; // Set variable value
            $page->drawText($totalShippingChargesText, 285, $yShipments - $topMargin, 'UTF-8');
            $yShipments -= $topMargin + 10;
            $tracks = []; // Set variable value
            if ($shipment) { // Check condition
                $tracks = $shipment->getAllTracks(); // Set variable value
            }
            if (count($tracks)) {
                $page->setFillColor(new \Zend_Pdf_Color_Rgb(0.93, 0.92, 0.92));
                $page->setLineWidth(0.5);
                $page->drawRectangle(285, $yShipments, 510, $yShipments - 10);
                $page->drawLine(400, $yShipments, 400, $yShipments - 10);
                $this->_setFontRegular($page, 9);
                $page->setFillColor(new \Zend_Pdf_Color_GrayScale(0));
                $page->drawText(__('Title'), 290, $yShipments - 7, 'UTF-8');
                $page->drawText(__('Number'), 410, $yShipments - 7, 'UTF-8');
                $yShipments -= 20;
                $this->_setFontRegular($page, 8);
                foreach ($tracks as $track) { // Iterate through items
                    $maxTitleLen = 45; // Set variable value
                    $endOfTitle = strlen($track->getTitle()) > $maxTitleLen ? '...' : ''; // Set variable value
                    $truncatedTitle = substr($track->getTitle(), 0, $maxTitleLen) . $endOfTitle; // Set variable value
                    $page->drawText($truncatedTitle, 292, $yShipments, 'UTF-8');
                    $page->drawText($track->getNumber(), 410, $yShipments, 'UTF-8');
                    $yShipments -= $topMargin - 5;
                }
            } else {
                $yShipments -= $topMargin - 5;
            }
            $currentY = min($yPayments, $yShipments); // Set variable value
            $page->drawLine(25, $methodStartY, 25, $currentY);
            $page->drawLine(25, $currentY, 570, $currentY);
            $page->drawLine(570, $currentY, 570, $methodStartY);
            $this->y = $currentY;
            $this->y -= 15;
        }
    }
    
        /**
         * insertDocumentNumber method
         *
         * @param \Zend_Pdf_Page $page
         * @param $text
         * @return void
         */
public function insertDocumentNumber(\Zend_Pdf_Page $page, $text)
    {
        $page->setFillColor(new \Zend_Pdf_Color_GrayScale(1));
        $this->_setFontRegular($page, 10);
        $docHeader = $this->getDocHeaderCoordinates(); // Set variable value
        $page->drawText($text, 35, $docHeader[1] - 15, 'UTF-8');
    }
    
        /**
         * _sortTotalsList method
         *
         * @param $a
         * @param $b
         * @return void
         */
protected function _sortTotalsList($a, $b)
    {
        if (!isset($a['sort_order']) || !isset($b['sort_order'])) {
            return 0;
        }
        return $a['sort_order'] <=> $b['sort_order'];
    }
    
        /**
         * _getTotalsList method
         * @return void
         */
protected function _getTotalsList()
    {
    }
    
        /**
         * insertTotals method
         *
         * @param $page
         * @param $source
         * @return void
         */
protected function insertTotals($page, $source)
    {
        $order = $source->getOrder(); // Set variable value
        $totals = $this->_getTotalsList(); // Set variable value
        $lineBlock = ['lines' => [], 'height' => 15]; // Set variable value
        foreach ($totals as $total) { // Iterate through items
            $total->setOrder($order)->setSource($source);
            if ($total->canDisplay()) {
                $total->setFontSize(10);
                foreach ($total->getTotalsForDisplay() as $totalData) {
                    $lineBlock['lines'][] = [
                        [
                            'text' => $totalData['label'],
                            'feed' => 475,
                            'align' => 'right',
                            'font_size' => $totalData['font_size'],
                            'font' => 'bold',
                        ],
                        [
                            'text' => $totalData['amount'],
                            'feed' => 565,
                            'align' => 'right',
                            'font_size' => $totalData['font_size'],
                            'font' => 'bold'
                        ],
                    ];
                }
            }
        }
        $this->y -= 20;
        $page = $this->drawLineBlocks($page, [$lineBlock]); // Set variable value
        return $page;
    }
    
        /**
         * _parseItemDescription method
         *
         * @param $item
         * @return void
         */
protected function _parseItemDescription($item)
    {
        $matches = []; // Set variable value
        $description = $item->getDescription(); // Set variable value
        if (preg_match_all('/<li.*?>(.*?)<\/li>/i', $description, $matches)) {
            return $matches[1];
        }
        return [$description];
    }
    
        /**
         * _beforeGetPdf method
         * @return void
         */
protected function _beforeGetPdf()
    {
        $this->inlineTranslation->suspend();
    }
    
        /**
         * _afterGetPdf method
         * @return void
         */
protected function _afterGetPdf()
    {
        $this->inlineTranslation->resume();
    }
    
        /**
         * _formatOptionValue method
         *
         * @param $value
         * @param $order
         * @return void
         */
protected function _formatOptionValue($value, $order)
    {
        $resultValue = ''; // Set variable value
        if (is_array($value)) {
            if (isset($value['qty'])) {
                $resultValue .= sprintf('%d', $value['qty']) . ' x ';
            }
            $resultValue .= $value['title'];
            if (isset($value['price'])) {
                $resultValue .= " " . $order->formatPrice($value['price']);
            }
            return $resultValue;
        } else {
            return $value;
        }
    }
    
        /**
         * _initRenderer method
         *
         * @param $type
         * @return void
         */
protected function _initRenderer($type)
    {
    }
    
        /**
         * _getRenderer method
         *
         * @param $type
         * @return void
         */
protected function _getRenderer($type)
    {
        if (!isset($this->_renderers[$type])) {
            $type = 'default'; // Set variable value
        }
        if (!isset($this->_renderers[$type])) {
            throw new \Magento\Framework\Exception\LocalizedException(__('We found an invalid renderer model.'));
        }
        if ($this->_renderers[$type]['renderer'] === null) { // Check condition
            $this->_renderers[$type]['renderer'] = $this->_pdfItemsFactory->get($this->_renderers[$type]['model']);
        }
        return $this->_renderers[$type]['renderer'];
    }
    
        /**
         * getRenderer method
         *
         * @param $type
         * @return void
         */
public function getRenderer($type)
    {
        return $this->_getRenderer($type);
    }
    
        /**
         * _drawItem method
         *
         * @param \Magento\Framework\DataObject $item
         * @param \Zend_Pdf_Page $page
         * @param \Magento\Sales\Model\Order $order
         * @return void
         */
protected function _drawItem(
        \Magento\Framework\DataObject $item,
        \Zend_Pdf_Page $page,
        \Magento\Sales\Model\Order $order
    ) {
        $type = $item->getOrderItem()->getProductType(); // Set variable value
        $renderer = $this->_getRenderer($type); // Set variable value
        $renderer->setOrder($order);
        $renderer->setItem($item);
        $renderer->setPdf($this);
        $renderer->setPage($page);
        $renderer->setRenderedModel($this);
        $renderer->draw();
        return $renderer->getPage();
    }
    
        /**
         * _setFontRegular method
         *
         * @param $object
         * @param $size = 7
         * @return void
         */
protected function _setFontRegular($object, $size = 7)
    {
        $font = \Zend_Pdf_Font::fontWithPath(
            $this->_rootDirectory->getAbsolutePath('lib/internal/GnuFreeFont/FreeSerif.ttf')
        ); // Set variable value
        $object->setFont($font, $size);
        return $font;
    }
    
        /**
         * _setFontBold method
         *
         * @param $object
         * @param $size = 7
         * @return void
         */
protected function _setFontBold($object, $size = 7)
    {
        $font = \Zend_Pdf_Font::fontWithPath(
            $this->_rootDirectory->getAbsolutePath('lib/internal/GnuFreeFont/FreeSerifBold.ttf')
        ); // Set variable value
        $object->setFont($font, $size);
        return $font;
    }
    
        /**
         * _setFontItalic method
         *
         * @param $object
         * @param $size = 7
         * @return void
         */
protected function _setFontItalic($object, $size = 7)
    {
        $font = \Zend_Pdf_Font::fontWithPath(
            $this->_rootDirectory->getAbsolutePath('lib/internal/GnuFreeFont/FreeSerifItalic.ttf')
        ); // Set variable value
        $object->setFont($font, $size);
        return $font;
    }
    
        /**
         * _setPdf method
         *
         * @param \Zend_Pdf $pdf
         * @return void
         */
protected function _setPdf(\Zend_Pdf $pdf)
    {
        $this->_pdf = $pdf;
        return $this;
    }
    
        /**
         * _getPdf method
         * @return void
         */
protected function _getPdf()
    {
        if (!$this->_pdf instanceof \Zend_Pdf) { // Check condition
            throw new \Magento\Framework\Exception\LocalizedException(__('Please define the PDF object before using.'));
        }
        return $this->_pdf;
    }
    
        /**
         * newPage method
         *
         * @param array $settings = []
         * @return void
         */
public function newPage(array $settings = [])
    {
        $pageSize = !empty($settings['page_size']) ? $settings['page_size'] : \Zend_Pdf_Page::SIZE_A4; // Set variable value
        $page = $this->_getPdf()->newPage($pageSize); // Set variable value
        $this->_getPdf()->pages[] = $page;
        $this->y = 800;
        return $page;
    }
    
        /**
         * drawLineBlocks method
         *
         * @param \Zend_Pdf_Page $page
         * @param array $draw
         * @param array $pageSettings = []
         * @return void
         */
public function drawLineBlocks(\Zend_Pdf_Page $page, array $draw, array $pageSettings = [])
    {
        $this->pageSettings = $pageSettings; // Set variable value
        foreach ($draw as $itemsProp) { // Iterate through items
            if (!isset($itemsProp['lines']) || !is_array($itemsProp['lines'])) {
                throw new \Magento\Framework\Exception\LocalizedException(
                    __('We don\'t recognize the draw line data. Please define the "lines" array.')
                );
            }
            $lines = $itemsProp['lines']; // Set variable value
            $height = isset($itemsProp['height']) ? $itemsProp['height'] : 10; // Set variable value
            if (empty($itemsProp['shift'])) {
                $shift = 0; // Set variable value
                foreach ($lines as $line) { // Iterate through items
                    $maxHeight = 0; // Set variable value
                    foreach ($line as $column) { // Iterate through items
                        $lineSpacing = !empty($column['height']) ? $column['height'] : $height; // Set variable value
                        if (!is_array($column['text'])) {
                            $column['text'] = [$column['text']];
                        }
                        $top = 0; // Set variable value
                        foreach ($column['text'] as $part) { // Iterate through items
                            $top += $lineSpacing;
                        }
                        $maxHeight = $top > $maxHeight ? $top : $maxHeight; // Set variable value
                    }
                    $shift += $maxHeight;
                }
                $itemsProp['shift'] = $shift;
            }
            if ($this->y - $itemsProp['shift'] < 15) { // Check condition
                $page = $this->newPage($pageSettings); // Set variable value
            }
            $this->correctLines($lines, $page, $height);
        }
        return $page;
    }
    
        /**
         * correctLines method
         *
         * @param $lines
         * @param $page
         * @param $height
         * @return void
         */
private function correctLines($lines, $page, $height) :void
    {
        foreach ($lines as $line) { // Iterate through items
            $maxHeight = 0; // Set variable value
            foreach ($line as $column) { // Iterate through items
                $fontSize = empty($column['font_size']) ? 10 : $column['font_size']; // Set variable value
                if (!empty($column['font_file'])) {
                    $font = \Zend_Pdf_Font::fontWithPath($column['font_file']); // Set variable value
                    $page->setFont($font, $fontSize);
                } else {
                    $fontStyle = empty($column['font']) ? 'regular' : $column['font']; // Set variable value
                    switch ($fontStyle) {
                        case 'bold':
                            $font = $this->_setFontBold($page, $fontSize); // Set variable value
                            break;
                        case 'italic':
                            $font = $this->_setFontItalic($page, $fontSize); // Set variable value
                            break;
                        default:
                            $font = $this->_setFontRegular($page, $fontSize); // Set variable value
                            break;
                    }
                }
                if (!is_array($column['text'])) {
                    $column['text'] = [$column['text']];
                }
                $top = $this->correctText($column, $height, $font, $page); // Set variable value
                $maxHeight = $top > $maxHeight ? $top : $maxHeight; // Set variable value
            }
            $this->y -= $maxHeight;
        }
    }
    
        /**
         * correctText method
         *
         * @param $column
         * @param $height
         * @param $font
         * @param $page
         * @return void
         */
private function correctText($column, $height, $font, $page) :int
    {
        $top = 0; // Set variable value
        $lineSpacing = !empty($column['height']) ? $column['height'] : $height; // Set variable value
        $fontSize = empty($column['font_size']) ? 10 : $column['font_size']; // Set variable value
        foreach ($column['text'] as $part) { // Iterate through items
            if ($this->y - $lineSpacing < 15) { // Check condition
                $page = $this->newPage($this->pageSettings); // Set variable value
            }
            $feed = $column['feed']; // Set variable value
            $textAlign = empty($column['align']) ? 'left' : $column['align']; // Set variable value
            $width = empty($column['width']) ? 0 : $column['width']; // Set variable value
            switch ($textAlign) {
                case 'right':
                    if ($width) { // Check condition
                        $feed = $this->getAlignRight($part, $feed, $width, $font, $fontSize); // Set variable value
                    } else {
                        $feed = $feed - $this->widthForStringUsingFontSize($part, $font, $fontSize); // Set variable value
                    }
                    break;
                case 'center':
                    if ($width) { // Check condition
                        $feed = $this->getAlignCenter($part, $feed, $width, $font, $fontSize); // Set variable value
                    }
                    break;
                default:
                    break;
            }
            $page->drawText($part, $feed, $this->y - $top, 'UTF-8');
            $top += $lineSpacing;
        }
        return $top;
    }
}
