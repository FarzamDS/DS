/**
 * Indexx.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\Pbfcontroller\Controller\Indexx;
class Indexx extends \Magento\Framework\App\Action\Action{
    protected $_pageFactory;
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\App\Action\Context $context
         * @param \Magento\Framework\View\Result\PageFactory $pageFactory
         * @return void
         */
public function __construct(
        \Magento\Framework\App\Action\Context $context,
        \Magento\Framework\View\Result\PageFactory $pageFactory)
    {
        $this->_pageFactory = $pageFactory;
        return parent::__construct($context);
    }
    
        /**
         * execute method
         * @return void
         */
public function execute()
    {
        $curl = curl_init(); // Set variable value
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https:
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => 'granty_type=client_credentials&client_id=9893058de44c000011caa654631d028c&client_secret=6580584fd1551efcd7610f5b94f30e9bf35f105b847ece89ff7f7fca939d0291',
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/x-www-form-urlencoded'
            ),
        ));
        $response = curl_exec($curl); // Set variable value
        curl_close($curl);
        echo "<p>showing response</p>";
        echo '<div class="responsee" style="background:pink;">';
        echo $response;
        echo '</div>';
        return $this->_pageFactory->create();
    }
}
