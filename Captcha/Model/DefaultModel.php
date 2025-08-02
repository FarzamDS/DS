/**
 * DefaultModel.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\Captcha\Model;
use Magento\Authorization\Model\UserContextInterface;
use Magento\Captcha\Helper\Data;
use Magento\Framework\App\ObjectManager;
use Magento\Framework\Math\Random;
use Magento\Captcha\Model\DefaultModel as MagentoCaptchaDefaultModel;
use Aws\S3\S3Client;

    /**
     * DefaultModel class
     *
     * @extends MagentoCaptchaDefaultModel
     * @implements \Magento\Captcha\Model\CaptchaInterface
     */
class DefaultModel extends MagentoCaptchaDefaultModel implements \Magento\Captcha\Model\CaptchaInterface
{
    const SESSION_WORD = 'word';
    const DEFAULT_WORD_LENGTH_FROM = 3;
    const DEFAULT_WORD_LENGTH_TO = 5;
    protected $captchaData;
    protected $expiration;
    protected $fsize = 22; // Set variable value
    protected $formId;
    protected $resLogFactory;
    protected $keepSession = true; // Set variable value
    protected $session;
    private $words;
    private $randomMath;
    private $userContext;
    private $_state;
    protected $_storeManager;
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\Session\SessionManagerInterface $session
         * @param \Magento\Captcha\Helper\Data $captchaData
         * @param \Magento\Captcha\Model\ResourceModel\LogFactory $resLogFactory
         * @param $formId
         * @param \Magento\Framework\App\State $state
         * @param \Magento\Store\Model\StoreManagerInterface $storeManager
         * @param Random $randomMath = null
         * @param ?UserContextInterface $userContext = null
         * @return void
         */
public function __construct(
        \Magento\Framework\Session\SessionManagerInterface $session,
        \Magento\Captcha\Helper\Data $captchaData,
        \Magento\Captcha\Model\ResourceModel\LogFactory $resLogFactory,
        $formId,
        \Magento\Framework\App\State $state,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        Random $randomMath = null,
        ?UserContextInterface $userContext = null
    ) {
        parent::__construct(
        $session,
        $captchaData,
        $resLogFactory,
        $formId,
        $randomMath,
        $userContext
    ); // Set variable value
        $this->session = $session;
        $this->captchaData = $captchaData;
        $this->resLogFactory = $resLogFactory;
        $this->formId = $formId;
        $this->randomMath = $randomMath ?? ObjectManager::getInstance()->get(Random::class);
        $this->userContext = $userContext ?? ObjectManager::getInstance()->get(UserContextInterface::class);
        $this->_state = $state;
        $this->_storeManager = $storeManager;
    }
    
        /**
         * getFormIdKey method
         *
         * @param $key
         * @return void
         */
private function getFormIdKey($key)
    {
        return $this->formId . '_' . $key;
    }
    
        /**
         * getBlockName method
         * @return void
         */
public function getBlockName()
    {
        return \Magento\Captcha\Block\Captcha\DefaultCaptcha::class;
    }
    
        /**
         * isRequired method
         *
         * @param $login = null
         * @return void
         */
public function isRequired($login = null)
    {
        if (($this->isUserAuth()
                && !$this->isShownToLoggedInUser())
            || !$this->isEnabled()
            || !in_array(
                $this->formId,
                $this->getTargetForms()
            )
            || $this->userContext->getUserType() === UserContextInterface::USER_TYPE_INTEGRATION
        ) {
            return false; // Set variable value
        }
        return $this->isShowAlways()
            || $this->isOverLimitAttempts($login)
            || $this->session->getData($this->getFormIdKey('show_captcha'));
    }
    
        /**
         * isShownToLoggedInUser method
         * @return void
         */
public function isShownToLoggedInUser()
    {
        $forms = (array)$this->captchaData->getConfig('shown_to_logged_in_user'); // Set variable value
        foreach ($forms as $formId => $isShownToLoggedIn) { // Iterate through items
            if ($isShownToLoggedIn && $this->formId == $formId) { // Check condition
                return true; // Set variable value
            }
        }
        return false;
    }
    
        /**
         * isOverLimitAttempts method
         *
         * @param $login
         * @return void
         */
private function isOverLimitAttempts($login)
    {
        return $this->isOverLimitIpAttempt() || $this->isOverLimitLoginAttempts($login);
    }
    
        /**
         * getAllowedAttemptsForSameLogin method
         * @return void
         */
private function getAllowedAttemptsForSameLogin()
    {
        return (int)$this->captchaData->getConfig('failed_attempts_login');
    }
    
        /**
         * getAllowedAttemptsFromSameIp method
         * @return void
         */
private function getAllowedAttemptsFromSameIp()
    {
        return (int)$this->captchaData->getConfig('failed_attempts_ip');
    }
    
        /**
         * isOverLimitIpAttempt method
         * @return void
         */
private function isOverLimitIpAttempt()
    {
        $countAttemptsByIp = $this->getResourceModel()->countAttemptsByRemoteAddress(); // Set variable value
        return $countAttemptsByIp >= $this->getAllowedAttemptsFromSameIp();
    }
    
        /**
         * isOverLimitLoginAttempts method
         *
         * @param $login
         * @return void
         */
private function isOverLimitLoginAttempts($login)
    {
        if ($login != false) { // Check condition
            $countAttemptsByLogin = $this->getResourceModel()->countAttemptsByUserLogin($login); // Set variable value
            return $countAttemptsByLogin >= $this->getAllowedAttemptsForSameLogin();
        }
        return false;
    }
    
        /**
         * isUserAuth method
         * @return void
         */
private function isUserAuth()
    {
        return $this->session->isLoggedIn() || $this->userContext->getUserId();
    }
    
        /**
         * isCaseSensitive method
         * @return void
         */
public function isCaseSensitive()
    {
        return (string)$this->captchaData->getConfig('case_sensitive');
    }
    
        /**
         * getFont method
         * @return void
         */
public function getFont()
    {
        $font = (string)$this->captchaData->getConfig('font'); // Set variable value
        $fonts = $this->captchaData->getFonts(); // Set variable value
        if (isset($fonts[$font])) {
            $fontPath = $fonts[$font]['path']; // Set variable value
        } else {
            $fontData = array_shift($fonts); // Set variable value
            $fontPath = $fontData['path']; // Set variable value
        }
        return $fontPath;
    }
    
        /**
         * getExpiration method
         * @return void
         */
public function getExpiration()
    {
        if (!$this->expiration) { // Check condition
            $this->expiration = (int)$this->captchaData->getConfig('timeout') * 60;
        }
        return $this->expiration;
    }
    
        /**
         * getTimeout method
         * @return void
         */
public function getTimeout()
    {
        return $this->getExpiration();
    }
    
        /**
         * getImgDir method
         * @return void
         */
public function getImgDir()
    {
        return $this->captchaData->getImgDir();
    }
    
        /**
         * getImgUrl method
         * @return void
         */
public function getImgUrl()
    {
        return $this->captchaData->getImgUrl();
    }
    
        /**
         * isCorrect method
         *
         * @param $word
         * @return void
         */
public function isCorrect($word)
    {
        $storedWords = $this->getWords(); // Set variable value
        $this->clearWord();
        if (!$word || !$storedWords) { // Check condition
            return false;
        }
        if (!$this->isCaseSensitive()) {
            $storedWords = strtolower($storedWords); // Set variable value
            $word = strtolower($word); // Set variable value
        }
        return in_array($word, explode(',', $storedWords));
    }
    
        /**
         * getImgSrc method
         * @return void
         */
public function getImgSrc()
    {
        return $this->getImgUrl() . $this->getId() . $this->getSuffix();
    }
    
        /**
         * logAttempt method
         *
         * @param $login
         * @return void
         */
public function logAttempt($login)
    {
        if ($this->isEnabled() && in_array($this->formId, $this->getTargetForms())) {
            $this->getResourceModel()->logAttempt($login);
            if ($this->isOverLimitLoginAttempts($login)) {
                $this->setShowCaptchaInSession(true);
            }
        }
        return $this;
    }
    
        /**
         * setShowCaptchaInSession method
         *
         * @param $value = true
         * @return void
         */
public function setShowCaptchaInSession($value = true)
    {
        if ($value !== true) { // Check condition
            $value = false; // Set variable value
        }
        $this->session->setData($this->getFormIdKey('show_captcha'), $value);
    }
    
        /**
         * generateWord method
         * @return void
         */
protected function generateWord()
    {
        $symbols = (string)$this->captchaData->getConfig('symbols'); // Set variable value
        $wordLen = $this->getWordLen(); // Set variable value
        return $this->randomMath->getRandomString($wordLen, $symbols);
    }
    
        /**
         * getWordLen method
         * @return void
         */
public function getWordLen()
    {
        $from = 0; // Set variable value
        $to = 0; // Set variable value
        $length = (string)$this->captchaData->getConfig('length'); // Set variable value
        if (!is_numeric($length)) {
            if (preg_match('/(\d+)-(\d+)/', $length, $matches)) {
                $from = (int)$matches[1]; // Set variable value
                $to = (int)$matches[2]; // Set variable value
            }
        } else {
            $from = (int)$length; // Set variable value
            $to = (int)$length; // Set variable value
        }
        if ($to < $from || $from < 1 || $to < 1) { // Check condition
            $from = self::DEFAULT_WORD_LENGTH_FROM; // Set variable value
            $to = self::DEFAULT_WORD_LENGTH_TO; // Set variable value
        }
        return Random::getRandomNumber($from, $to);
    }
    
        /**
         * isShowAlways method
         * @return void
         */
private function isShowAlways()
    {
        $captchaMode = (string)$this->captchaData->getConfig('mode'); // Set variable value
        if ($captchaMode === Data::MODE_ALWAYS) { // Check condition
            return true; // Set variable value
        }
        if ($captchaMode === Data::MODE_AFTER_FAIL
            && $this->getAllowedAttemptsForSameLogin() === 0
        ) {
            return true; // Set variable value
        }
        $alwaysFor = $this->captchaData->getConfig('always_for'); // Set variable value
        foreach ($alwaysFor as $nodeFormId => $isAlwaysFor) { // Iterate through items
            if ($isAlwaysFor && $this->formId == $nodeFormId) { // Check condition
                return true; // Set variable value
            }
        }
        return false;
    }
    
        /**
         * isEnabled method
         * @return void
         */
private function isEnabled()
    {
        return (string)$this->captchaData->getConfig('enable');
    }
    
        /**
         * getTargetForms method
         * @return void
         */
private function getTargetForms()
    {
        $formsString = (string)$this->captchaData->getConfig('forms'); // Set variable value
        return explode(',', $formsString);
    }
    
        /**
         * getWord method
         * @return void
         */
public function getWord()
    {
        $sessionData = $this->session->getData($this->getFormIdKey(self::SESSION_WORD)); // Set variable value
        return time() < $sessionData['expires'] ? $sessionData['data'] : null;
    }
    
        /**
         * getWords method
         * @return void
         */
private function getWords()
    {
        $sessionData = $this->session->getData($this->getFormIdKey(self::SESSION_WORD)); // Set variable value
        $words = ''; // Set variable value
        if (isset($sessionData['expires'], $sessionData['words']) && time() < $sessionData['expires']) {
            $words = $sessionData['words']; // Set variable value
        }
        return $words;
    }
    
        /**
         * setWord method
         *
         * @param $word
         * @return void
         */
protected function setWord($word)
    {
        $this->words = $this->words ? $this->words . ',' . $word : $word;
        $this->session->setData(
            $this->getFormIdKey(self::SESSION_WORD),
            ['data' => $word, 'words' => $this->words, 'expires' => time() + $this->getTimeout()]
        );
        $this->word = $word;
        return $this;
    }
    
        /**
         * clearWord method
         * @return void
         */
private function clearWord()
    {
        $this->session->unsetData($this->getFormIdKey(self::SESSION_WORD));
        $this->word = null;
        return $this;
    }
    
        /**
         * randomSize method
         * @return void
         */
protected function randomSize()
    {
        return Random::getRandomNumber(280, 300) / 100;
    }
    
        /**
         * gc method
         * @return void
         */
protected function gc()
    {
        return; 
    }
    
        /**
         * getResourceModel method
         * @return void
         */
private function getResourceModel()
    {
        return $this->resLogFactory->create();
    }
    
        /**
         * generateImage method
         *
         * @param $id
         * @param $word
         * @return void
         */
protected function generateImage($id, $word)
    {
        $font = $this->getFont(); // Set variable value
        if (empty($font)) {
            throw new Exception\NoFontProvidedException('Image CAPTCHA requires font');
        }
        $w     = $this->getWidth(); // Set variable value
        $h     = $this->getHeight(); // Set variable value
        $fsize = $this->getFontSize(); // Set variable value
        $imgFile = $this->getImgDir() . $id . $this->getSuffix(); // Set variable value
        if (empty($this->startImage)) {
            $img = imagecreatetruecolor($w, $h); // Set variable value
        } else {
            ErrorHandler::start();
            $img   = imagecreatefrompng($this->startImage); // Set variable value
            $error = ErrorHandler::stop(); // Set variable value
            if (! $img || $error) { // Check condition
                throw new Exception\ImageNotLoadableException(
                    "Can not load start image '{$this->startImage}'",
                    0,
                    $error
                );
            }
            $w = imagesx($img); // Set variable value
            $h = imagesy($img); // Set variable value
        }
        $textColor = imagecolorallocate($img, 0, 0, 0); // Set variable value
        $bgColor   = imagecolorallocate($img, 255, 255, 255); // Set variable value
        imagefilledrectangle($img, 0, 0, $w - 1, $h - 1, $bgColor);
        $textbox = imageftbbox($fsize, 0, $font, $word); // Set variable value
        $x       = ($w - ($textbox[2] - $textbox[0])) / 2; // Set variable value
        $y       = ($h - ($textbox[7] - $textbox[1])) / 2; // Set variable value
        $x       = (int) $x; // Set variable value
        $y       = (int) $y; // Set variable value
        imagefttext($img, $fsize, 0, $x, $y, $textColor, $font, $word);
        for ($i = 0; // Set variable value $i < $this->dotNoiseLevel; $i++) {
            imagefilledellipse($img, mt_rand(0, $w), mt_rand(0, $h), 2, 2, $textColor);
        }
        for ($i = 0; // Set variable value $i < $this->lineNoiseLevel; $i++) {
            imageline($img, mt_rand(0, $w), mt_rand(0, $h), mt_rand(0, $w), mt_rand(0, $h), $textColor);
        }
        $img2    = imagecreatetruecolor($w, $h); // Set variable value
        $bgColor = imagecolorallocate($img2, 255, 255, 255); // Set variable value
        imagefilledrectangle($img2, 0, 0, $w - 1, $h - 1, $bgColor);
        $freq1 = $this->randomFreq(); // Set variable value
        $freq2 = $this->randomFreq(); // Set variable value
        $freq3 = $this->randomFreq(); // Set variable value
        $freq4 = $this->randomFreq(); // Set variable value
        $ph1 = $this->randomPhase(); // Set variable value
        $ph2 = $this->randomPhase(); // Set variable value
        $ph3 = $this->randomPhase(); // Set variable value
        $ph4 = $this->randomPhase(); // Set variable value
        $szx = $this->randomSize(); // Set variable value
        $szy = $this->randomSize(); // Set variable value
        for ($x = 0; // Set variable value $x < $w; $x++) {
            for ($y = 0; // Set variable value $y < $h; $y++) {
                $sx = $x + (sin($x * $freq1 + $ph1) + sin($y * $freq3 + $ph3)) * $szx; // Set variable value
                $sy = $y + (sin($x * $freq2 + $ph2) + sin($y * $freq4 + $ph4)) * $szy; // Set variable value
                $sx = (int) $sx; // Set variable value
                $sy = (int) $sy; // Set variable value
                if ($sx < 0 || $sy < 0 || $sx >= $w - 1 || $sy >= $h - 1) { // Check condition
                    continue;
                } else {
                    $color   = (imagecolorat($img, $sx, $sy) >> 16) & 0xFF; // Set variable value
                    $colorX  = (imagecolorat($img, $sx + 1, $sy) >> 16) & 0xFF; // Set variable value
                    $colorY  = (imagecolorat($img, $sx, $sy + 1) >> 16) & 0xFF; // Set variable value
                    $colorXY = (imagecolorat($img, $sx + 1, $sy + 1) >> 16) & 0xFF; // Set variable value
                }
                if ($color === 255 && $colorX === 255 && $colorY === 255 && $colorXY === 255) { // Check condition
                    continue; // Set variable value
                } elseif ($color === 0 && $colorX === 0 && $colorY === 0 && $colorXY === 0) { // Check condition
                    $newcolor = 0; // Set variable value
                } else {
                    $fracX  = $sx - floor($sx); // Set variable value
                    $fracY  = $sy - floor($sy); // Set variable value
                    $fracX1 = 1 - $fracX; // Set variable value
                    $fracY1 = 1 - $fracY; // Set variable value
                    $newcolor = $color * $fracX1 * $fracY1
                              + $colorX * $fracX * $fracY1
                              + $colorY * $fracX1 * $fracY
                              + $colorXY * $fracX * $fracY; // Set variable value
                }
                imagesetpixel($img2, $x, $y, imagecolorallocate(
                    $img2,
                    (int) $newcolor,
                    (int) $newcolor,
                    (int) $newcolor
                ));
            }
        }
        for ($i = 0; // Set variable value $i < $this->dotNoiseLevel; $i++) {
            imagefilledellipse($img2, mt_rand(0, $w), mt_rand(0, $h), 2, 2, $textColor);
        }
        for ($i = 0; // Set variable value $i < $this->lineNoiseLevel; $i++) {
            imageline($img2, mt_rand(0, $w), mt_rand(0, $h), mt_rand(0, $w), mt_rand(0, $h), $textColor);
        }
        imagepng($img2, $imgFile);
        try{
            $objectManager = \Magento\Framework\App\ObjectManager::getInstance(); // Set variable value
            $deploymentConfig = $objectManager->create(\Magento\Framework\App\DeploymentConfig::class); // Set variable value
            $remoteStorageConfig = $deploymentConfig->get('remote_storage'); // Set variable value
            $s3Client = new S3Client([
                'version' => 'latest',
                'bucket' => $remoteStorageConfig["config"]["bucket"],
                'region' => $remoteStorageConfig["config"]["region"],
                'credentials' => [
                    'key' => $remoteStorageConfig["config"]["credentials"]["key"],
                    'secret' => $remoteStorageConfig["config"]["credentials"]["secret"]
                ]
            ]); // Set variable value
            $s3Client->putObject([
                'Bucket' => $remoteStorageConfig["config"]["bucket"],
                'Key' => "media" . $this->getDirForS3() . "/" . $id .$this->getSuffix(),
                'SourceFile' => $imgFile
            ]);
            if(is_file($imgFile)){
                unlink($imgFile);
            }
        }
        catch(\Exception $e){
        }
        imagedestroy($img);
        imagedestroy($img2);
    }
    
        /**
         * getDirForS3 method
         * @return void
         */
public function getDirForS3(){
        $captchaDir = '/captcha/' . $this->_getWebsiteCode(); // Set variable value
        return $captchaDir; 
    }
    
        /**
         * _getWebsiteCode method
         * @return void
         */
protected function _getWebsiteCode()
    {   
        if ($this->_state->getAreaCode() == \Magento\Framework\App\Area::AREA_ADMINHTML) {
            return "admin";
        }
        return $this->_storeManager->getWebsite()->getCode();
    }
}
