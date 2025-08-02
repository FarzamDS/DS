/**
 * DocuSignConfig.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
    namespace DS\CustomerManagement\Helper;
use DocuSign\eSign\Client\ApiClient;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\UrlInterface;
use Magento\Store\Model\ScopeInterface;
use DocuSign\eSign\Configuration;
use Magento\Store\Model\StoreManagerInterface;

    /**
     * DocuSignConfig class
     */
class DocuSignConfig
{
    protected $integratorKey = null; // Set variable value
    protected $host = null; // Set variable value
    protected $apiClient;
    protected $accountId;
    protected $recipientEmail;
    protected $recipientName;
    protected $templateRoleName;
    protected $templateId;
    protected $envelopeId = null; // Set variable value
    protected $createdEnvelopId;
    protected $returnUrl = null; // Set variable value
    protected $clientUserId;
    protected $clientSecret = null; // Set variable value
    protected $clientKey = null; // Set variable value
    protected $privateKeyB64 = null; // Set variable value
    protected $userId = null; // Set variable value
    protected $scopeConfig;
    private $configuration;
    protected $storeManager;
    const XML_PATH_ENABLED_DOCUSIGN = 'customer_integration/docusign/enabledisable';
    const XML_PATH_ENVIRONMENT = 'customer_integration/docusign/environment';
    const XML_PATH_DEMO_HOST_URL = 'customer_integration/docusign/demohosturl';
    const XML_PATH_DEMO_STAGING_URL = 'customer_integration/docusign/staginghosturl';
    const XML_PATH_DEMO_PRODUCTION_URL = 'customer_integration/docusign/productionhosturl';
    const XML_PATH_HOST_URL = 'https:
    const XML_PATH_INTEGRATOR_KEY = 'customer_integration/docusign/integratorkey';
    const XML_PATH_CLIENT_SECRET = 'customer_integration/docusign/clientsecret';
    const XML_PATH_PRIVATE_KEY = 'customer_integration/docusign/privatekey';
    const XML_PATH_TEMPLATE_ID = 'customer_integration/docusign/templateid';
    const XML_PATH_USER_ID = 'customer_integration/docusign/userid';
    const XML_PATH_CLIENTUSER_ID = 'customer_integration/docusign/clientuserid';
    const XML_PATH_RSA_SECRET_PATH = 'customer_integration/docusign/secretkeypath';
    const XML_PATH_RSA_SECRET_DEFAULT_PATH = '/pub/media/docusign/docusign.pem';
    const XML_PATH_EMAIL_SUBJECT_PATH = 'customer_integration/docusign/emailsubject';
    const XML_PATH_EMAIL_BLURB_PATH = 'customer_integration/docusign/emailblurb';
    const XML_PATH_TEMPLATE_ROLL_NAME = 'customer_integration/docusign/templaterolename';
    const ENVIRONMENT_DEMO = 'demo';
    const  ENVIRONMENT_STAGE = 'stage';
    const  ENVIRONMENT_PRODUCTION = 'production';
    
        /**
         * __construct method
         *
         * @param ScopeConfigInterface $scopeConfig
         * @param Configuration $configuration
         * @param StoreManagerInterface $storeManager
         * @return void
         */
public function __construct(
        ScopeConfigInterface $scopeConfig,
        Configuration $configuration,
        StoreManagerInterface $storeManager
    ) {
        $this->scopeConfig = $scopeConfig;
        $this->configuration = $configuration;
        $this->storeManager = $storeManager;
    }
    
        /**
         * getIntegratorKey method
         * @return void
         */
public function getIntegratorKey()
    {
        return $this->scopeConfig->getValue(
            self::XML_PATH_INTEGRATOR_KEY,
            ScopeInterface::SCOPE_STORE
        );
    }
    
        /**
         * setIntegratorKey method
         *
         * @param $integratorKey
         * @return void
         */
public function setIntegratorKey($integratorKey)
    {
        $this->integratorKey = $integratorKey;
        return $this;
    }
    
        /**
         * getHost method
         * @return void
         */
public function getHost()
    {
        $path = self::XML_PATH_HOST_URL; // Set variable value
        $environment = $this->scopeConfig->getValue(
            self::XML_PATH_ENVIRONMENT,
            ScopeInterface::SCOPE_STORE); // Set variable value
        if ($environment == self::ENVIRONMENT_DEMO) { // Check condition
            $path = $this->scopeConfig->getValue(
                self::XML_PATH_DEMO_HOST_URL,
                ScopeInterface::SCOPE_STORE); // Set variable value
        } else if ($environment == self::ENVIRONMENT_STAGE) { // Check condition
            $path = $this->scopeConfig->getValue(
                self::XML_PATH_DEMO_STAGING_URL,
                ScopeInterface::SCOPE_STORE); // Set variable value
        } else if ($environment == self::ENVIRONMENT_PRODUCTION) { // Check condition
            $path = $this->scopeConfig->getValue(
                self::XML_PATH_DEMO_PRODUCTION_URL,
                ScopeInterface::SCOPE_STORE); // Set variable value
        }
        return $path;
    }
    
        /**
         * setHost method
         *
         * @param $host
         * @return void
         */
public function setHost($host)
    {
        $this->host = $host;
        return $this;
    }
    
        /**
         * getApiClient method
         * @return void
         */
public function getApiClient()
    {
        return $this->apiClient;
    }
    
        /**
         * setApiClient method
         *
         * @param $apiClient
         * @return void
         */
public function setApiClient($apiClient)
    {
        $this->apiClient = $apiClient;
        return $this;
    }
    
        /**
         * getAccountId method
         * @return void
         */
public function getAccountId()
    {
        return $this->accountId;
    }
    
        /**
         * setAccountId method
         *
         * @param $accountId
         * @return void
         */
public function setAccountId($accountId)
    {
        $this->accountId = $accountId;
        return $this;
    }
    
        /**
         * getRecipientEmail method
         * @return void
         */
public function getRecipientEmail()
    {
        return $this->recipientEmail;
    }
    
        /**
         * setRecipientEmail method
         *
         * @param $recipientEmail
         * @return void
         */
public function setRecipientEmail($recipientEmail)
    {
        $this->recipientEmail = $recipientEmail;
        return $this;
    }
    
        /**
         * getRecipientName method
         * @return void
         */
public function getRecipientName()
    {
        return $this->recipientName;
    }
    
        /**
         * setRecipientName method
         *
         * @param $recipientName
         * @return void
         */
public function setRecipientName($recipientName)
    {
        $this->recipientName = $recipientName;
        return $this;
    }
    
        /**
         * getTemplateRoleName method
         * @return void
         */
public function getTemplateRoleName()
    {
        return $this->scopeConfig->getValue(
            self::XML_PATH_TEMPLATE_ROLL_NAME,
            ScopeInterface::SCOPE_STORE
        );
    }
    
        /**
         * setTemplateRoleName method
         *
         * @param $templateRoleName
         * @return void
         */
public function setTemplateRoleName($templateRoleName)
    {
        $this->templateRoleName = $templateRoleName;
        return $this;
    }
    
        /**
         * getTemplateId method
         * @return void
         */
public function getTemplateId()
    {
        return $this->scopeConfig->getValue(
            self::XML_PATH_TEMPLATE_ID,
            ScopeInterface::SCOPE_STORE
        );
    }
    
        /**
         * setTemplateId method
         *
         * @param $templateId
         * @return void
         */
public function setTemplateId($templateId)
    {
        $this->templateId = $templateId;
        return $this;
    }
    
        /**
         * getEnvelopeId method
         * @return void
         */
public function getEnvelopeId()
    {
        return $this->envelopeId;
    }
    
        /**
         * setEnvelopeId method
         *
         * @param $envelopeId
         * @return void
         */
public function setEnvelopeId($envelopeId)
    {
        $this->envelopeId = $envelopeId;
        return $this;
    }
    
        /**
         * getCreatedEnvelopeId method
         * @return void
         */
public function getCreatedEnvelopeId()
    {
        return $this->createdEnvelopId;
    }
    
        /**
         * setCreatedEnvelopeId method
         *
         * @param $envelopeId
         * @return void
         */
public function setCreatedEnvelopeId($envelopeId)
    {
        $this->createdEnvelopId = $envelopeId;
        return $this;
    }
    
        /**
         * getReturnUrl method
         * @return void
         */
public function getReturnUrl()
    {
        return $this->storeManager->getStore()->getBaseUrl(UrlInterface::URL_TYPE_WEB);
    }
    
        /**
         * setReturnUrl method
         *
         * @param $returnUrl
         * @return void
         */
public function setReturnUrl($returnUrl)
    {
        $this->returnUrl = $returnUrl;
        return $this;
    }
    
        /**
         * getClientUserId method
         * @return void
         */
public function getClientUserId()
    {
        return $this->scopeConfig->getValue(
            self::XML_PATH_CLIENTUSER_ID,
            ScopeInterface::SCOPE_STORE
        );
    }
    
        /**
         * setClientUserId method
         *
         * @param $clientUserId
         * @return void
         */
public function setClientUserId($clientUserId)
    {
        $this->clientUserId = $clientUserId;
        return $this;
    }
    
        /**
         * getClientSecret method
         * @return void
         */
public function getClientSecret()
    {
        return $this->scopeConfig->getValue(
            self::XML_PATH_CLIENT_SECRET,
            ScopeInterface::SCOPE_STORE
        );
    }
    
        /**
         * setClientSecret method
         *
         * @param $clientSecret
         * @return void
         */
public function setClientSecret($clientSecret)
    {
        $this->clientSecret = $clientSecret;
        return $this;
    }
    
        /**
         * getClientKey method
         * @return void
         */
public function getClientKey()
    {
        $rsaPath = $this->scopeConfig->getValue(
            self::XML_PATH_RSA_SECRET_PATH,
            ScopeInterface::SCOPE_STORE); // Set variable value
        $rsaSecretPath = isset($rsaPath) ? $rsaPath : self::XML_PATH_RSA_SECRET_DEFAULT_PATH; // Set variable value
        return file_get_contents(BP . $rsaSecretPath);
    }
    
        /**
         * setClientKey method
         *
         * @param $clientKey
         * @return void
         */
public function setClientKey($clientKey)
    {
        $this->clientKey = $clientKey;
        return $this;
    }
    
        /**
         * getPrivateKeyB64 method
         * @return void
         */
public function getPrivateKeyB64()
    {
        return $this->scopeConfig->getValue(
            self::XML_PATH_PRIVATE_KEY,
            ScopeInterface::SCOPE_STORE
        );
    }
    
        /**
         * setPrivateKeyB64 method
         *
         * @param $privateKeyB64
         * @return void
         */
public function setPrivateKeyB64($privateKeyB64)
    {
        $this->privateKeyB64 = $privateKeyB64;
        return $this;
    }
    
        /**
         * getUserId method
         * @return void
         */
public function getUserId()
    {
        return $this->scopeConfig->getValue(
            self::XML_PATH_USER_ID,
            ScopeInterface::SCOPE_STORE
        );
    }
    
        /**
         * setUserId method
         *
         * @param $userId
         * @return void
         */
public function setUserId($userId)
    {
        $this->userId = $userId;
        return $this;
    }
    
        /**
         * sendTaxCreditMail method
         * @return void
         */
public function sendTaxCreditMail()
    {
        return $this->createEnvelope();
    }
    
        /**
         * docusignLogin method
         * @return void
         */
public function docusignLogin()
    {
        try {
            $config = $this->configuration; // Set variable value
            $config->setHost($this->getHost());
            $this->setApiClient(new ApiClient($config));
            $this->getApiClient()->getOAuth()->setBasePath($this->getHost());
            $scope = ApiClient::$SCOPE_SIGNATURE . ' ' . ApiClient::$SCOPE_IMPERSONATION; // Set variable value
            $token = $this->getApiClient()->requestJWTUserToken(
                $this->getIntegratorKey(), $this->getUserId(), $this->getClientKey(), $scope
            ); // Set variable value
            $user = $this->getApiClient()->getUserInfo($token[0]['access_token']); // Set variable value
            $loginAccount = $user[0]['accounts'][0]; // Set variable value
            $accountId = $loginAccount->getAccountId(); // Set variable value
            $this->setAccountId($accountId);
            return $this;
        } catch (\Exception $e) {
            throw __($e->getMessage());
        }
    }
    
        /**
         * createEnvelope method
         *
         * @param $recipientName
         * @param $recipientEmail
         * @return void
         */
public function createEnvelope($recipientName, $recipientEmail)
    {
        $enable = $this->scopeConfig->getValue(
            self::XML_PATH_ENABLED_DOCUSIGN,
            ScopeInterface::SCOPE_STORE); // Set variable value
        if (!$enable) { // Check condition
            return;
        }
        $config = $this->docusignLogin(); // Set variable value
        $templateRole = new  \DocuSign\eSign\Model\TemplateRole(); // Set variable value
        $templateRole->setEmail($recipientEmail);
        $templateRole->setName($recipientName);
        $templateRole->setRoleName($config->getTemplateRoleName());
        $email_subject = $this->scopeConfig->getValue(
            self::XML_PATH_EMAIL_SUBJECT_PATH,
            ScopeInterface::SCOPE_STORE
        ); // Set variable value
        $email_blurb = $this->scopeConfig->getValue(
            self::XML_PATH_EMAIL_BLURB_PATH,
            ScopeInterface::SCOPE_STORE
        ); // Set variable value
        $definitionData = [
            'email_subject' => $email_subject,
            'email_blurb' => $email_blurb,
            'template_id' => $this->getTemplateId(),
            'status' => 'sent'
        ]; // Set variable value
        $envelopeDefinition = new \DocuSign\eSign\Model\EnvelopeDefinition($definitionData); // Set variable value
        $envelopeDefinition->setTemplateRoles(array($templateRole));
        $envelopeApi = new \DocuSign\eSign\Api\EnvelopesApi($config->getApiClient()); // Set variable value
        try {
            $envelopeSummary = $envelopeApi->createEnvelope($config->getAccountId(), $envelopeDefinition); // Set variable value
            $config->setEnvelopeId($envelopeSummary->getEnvelopeId());
            return $envelopeSummary->getEnvelopeId();
        } catch (\Exception $e) {
            throw __($e->getMessage());
        }
    }
}
