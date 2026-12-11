<?php

namespace Pbo\Marketplace;

require_once('./Payment.php');

class QRIS implements PaymentInterface {

    public function pay() {
        return "bayar via QRIS";
    }

}
