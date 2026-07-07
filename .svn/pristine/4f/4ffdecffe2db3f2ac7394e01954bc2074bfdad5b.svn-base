<?php

class PurchaseOrderHeader extends PurchaseOrderHeaderBase {
    const CN_CONSTANT = 'PRC';

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public function getSubTotal() {
        $total = 0.00;

        foreach ($this->purchaseOrderDetails as $purchaseOrderDetail)
            $total += $purchaseOrderDetail->total;

        return $total;
    }

    public function getSubTotalQuantity() {
        $total = 0;

        foreach ($this->purchaseOrderDetails as $purchaseOrderDetail)
            $total += $purchaseOrderDetail->quantity;

        return $total;
    }

    public function getDiscountAmount() {
        return $this->discount / 100 * self::getSubTotal();
    }

    public function getTaxPercentage() {
        return ((int) $this->is_tax === 1) ? 10 : 0;
    }

    public function getCalculatedTax() {
        return ($this->subTotal - $this->discountAmount) * ($this->taxPercentage / 100);
    }

    public function getIncomeTaxPercentage() {
        return ((int) $this->is_income_tax === 1) ? 2 : 0;
    }

    public function getCalculatedIncomeTax() {
        return ($this->subTotal - $this->discountAmount) * ($this->incomeTaxPercentage / 100);
    }

    public function getGrandTotal() {
        return $this->subTotal - $this->discount + $this->calculatedTax - $this->calculatedIncomeTax;
    }

    public function searchByReceive() {
        $criteria = new CDbCriteria;

        $criteria->condition = "EXISTS (
			SELECT p.quantity - COALESCE(SUM(r.quantity), 0) AS remaining
            FROM " . PurchaseOrderDetail::model()->tableName() . " p
            LEFT OUTER JOIN " . ReceiveDetail::model()->tableName() . " r ON p.id = r.purchase_order_detail_id AND p.is_inactive = 0
			WHERE t.id = p.purchase_order_header_id AND t.is_inactive = 0
			GROUP BY p.id
			HAVING remaining > 0
		)";

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.cn_ordinal', $this->cn_ordinal);
		$criteria->compare('t.cn_month', $this->cn_month);
		$criteria->compare('t.cn_year', $this->cn_year);
		$criteria->compare('t.date', $this->date, true);
		$criteria->compare('t.discount', $this->discount, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.supplier_id', $this->supplier_id);
		$criteria->compare('t.admin_id', $this->admin_id);
		$criteria->compare('t.is_tax', $this->is_tax);
		$criteria->compare('t.is_inactive', $this->is_inactive);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }
}