<?php

class SalePaymentDetail extends SalePaymentDetailBase
{
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
    
    public function getTaxIncomeValue() {
        return ((int)$this->is_tax_income === 1) ? $this->amount * 2 / 100 : 0.00;
    }
}