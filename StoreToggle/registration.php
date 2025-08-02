/**
 * registration.php
 */

<?php
use Magento\Framework\Component\ComponentRegistrar;
ComponentRegistrar::register(
    ComponentRegistrar::MODULE,
    'DS_StoreToggle',
    __DIR__
);