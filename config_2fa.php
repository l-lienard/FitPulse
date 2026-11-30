<?php
require __DIR__ . '/vendor/autoload.php';

use RobThree\Auth\TwoFactorAuth;
use RobThree\Auth\Providers\Qr\BaconQrCodeProvider;

function tfa(): TwoFactorAuth
{
    return new TwoFactorAuth(
        qrcodeprovider: new BaconQrCodeProvider(format: 'svg'),
        issuer: 'FitPulse'
    );
}