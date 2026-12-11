<?php

namespace Pbo\Marketplace;

require_once('./Payment.php');

class VirtualAccount implements PaymentInterface {

    public function pay() {
        return "bayar via va";
    }

}
