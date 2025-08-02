/**
 * registration.php
 */

<?php
use Magento\Framework\Component\ComponentRegistrar;
ComponentRegistrar::register(
    ComponentRegistrar::MODULE,
    'DS_EnhancedCheckout',
    __DIR__
);