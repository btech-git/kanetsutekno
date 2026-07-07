<?php

class SaleInvoiceHeader extends SaleInvoiceHeaderBase {
    const CN_CONSTANT = 'INV';

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public function getSubTotal() {
        $total = 0.00;
        foreach ($this->saleInvoiceDetails as $detail) {
            if ($detail->is_inactive == 0)
                $total += $detail->total;
        }

        return $total;
    }

    public function getTaxPercentage() {
        return ((int)$this->is_tax == 1) ? 10 : 0;
    }

    public function getCalculatedTax() {
        return ($this->subTotal - $this->discount) * ($this->taxPercentage / 100);
    }

    public function getGrandTotal() {
        return $this->getSubTotal() - $this->discount + $this->getCalculatedTax() + $this->shipping_fee;
    }
}