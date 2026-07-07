<?php

class PurchaseInvoiceDetail extends PurchaseInvoiceDetailBase
{
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
        
        public function getUnitPriceAfterDiscount() {
            return $this->receiveDetail->purchaseOrderDetail->unit_price * (1 - $this->receiveDetail->purchaseOrderDetail->discount / 100);
        }

        public function getTotal() {
            return $this->receiveDetail->quantity * $this->getUnitPriceAfterDiscount();
        }        
}