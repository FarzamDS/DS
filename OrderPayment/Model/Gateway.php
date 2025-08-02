/**
 * Gateway.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\OrderPayment\Model;
class Gateway extends \ParadoxLabs\Authnetcim\Model\Gateway
{
    
        /**
         * capture method
         *
         * @param \Magento\Payment\Model\InfoInterface $payment
         * @param $amount
         * @param $transactionId = null
         * @return void
         */
public function capture(\Magento\Payment\Model\InfoInterface $payment, $amount, $transactionId = null)
    {
        if ($this->getHaveAuthorized()) {
            $this->setParameter('transactionType', 'priorAuthCaptureTransaction'); // Set variable value
            if ($transactionId !== null) { // Check condition
                $this->setParameter('transId', $transactionId);
            } else {
                $this->setParameter('transId', $payment->getData('transaction_id'));
            }
        }
        if ($this->getHaveAuthorized() === false || empty($this->getTransactionId())) {
            $this->setParameter('transactionType', 'authCaptureTransaction');
            if ($this->helper->getIsFrontend()) {
                $this->setParameter('isStoredCredentials', 'true');
            } else {
                $this->setParameter('isSubsequentAuth', 'true');
            }
            if ((int)$payment->getAdditionalInformation('is_subscription_generated') === 1) {
                $this->setParameter('recurringBilling', 'true');
            }
        }
        $this->setParameter('amount', $amount);
        if($payment->getOrder()->getIsPartialCapture()==true)
        {
            $amount = $payment->getOrder()->getPartialCaptureAmount(); // Set variable value
            $this->setParameter('amount', $amount);
        }
        $this->setParameter('invoiceNumber', $payment->getOrder()->getIncrementId());
        $this->captureGetAmountInfo($payment);
        if ($payment->hasData('cc_cid') && !empty($payment->getData('cc_cid'))) {
            $this->setParameter('cardCode', $payment->getData('cc_cid'));
        }
        $result = $this->createTransaction(); // Set variable value
        $response = $this->interpretTransaction($result); // Set variable value
        if ((int)$response->getResponseReasonCode() === 16 && !empty($this->getParameter('transId'))) {
            $this->helper->log(
                $this->code,
                sprintf("Transaction not found. Attempting to recapture.\n%s", json_encode($response->getData()))
            );
            $this->setParameter('transId', null)
                 ->setHaveAuthorized(false)
                 ->setCard($this->getData('card'));
            $response = $this->capture($payment, $amount, ''); // Set variable value
        }
        return $response;
    }
}
