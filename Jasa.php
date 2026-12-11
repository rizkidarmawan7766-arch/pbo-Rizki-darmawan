<?php

namespace Pbo\Marketplace;

require_once('./PropertyConstat.php');
require_once('./Payment.php');

class Jasa extends produk {

    public function payment(PaymentInterface $payment) {
        return $payment->pay();
    }
}