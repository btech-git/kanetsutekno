<?php

class SalePaymentHeader extends SalePaymentHeaderBase
{
    const CN_CONSTANT = 'SPY';
    
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
    
    public function getTotalAmount() {
        $total = 0.00;

        foreach ($this->salePaymentDetails as $detail) {
            if ($detail->is_inactive == 0)
                $total += $detail->amount;
        }

        return $total;
    }
    
    public function getTotalInvoice() {
        $total = 0.00;

        foreach ($this->salePaymentDetails as $detail) {
            if ($detail->is_inactive == 0)
                $total += $detail->orderTransactionHeader->grand_total;
        }

        return $total;
    }
}