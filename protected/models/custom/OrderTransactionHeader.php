<?php

class OrderTransactionHeader extends OrderTransactionHeaderBase
{
    const CN_CONSTANT = 'SO';
    const CN_CONSTANT_INVOICE = 'INV';
         
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
    
    public function getTotalWeight() {
        $total = 0.00;

        foreach ($this->orderTransactionDetails as $orderTransactionDetail)
            $total += $orderTransactionDetail->weight;

        return $total;
    }
    
    public function getTotalQuantity() {
        $total = 0.00;

        foreach ($this->orderTransactionDetails as $orderTransactionDetail)
            $total += $orderTransactionDetail->quantity;

        return $total;
    }
    
    public function getSubTotal() {
        $total = 0.00;

        foreach ($this->orderTransactionDetails as $orderTransactionDetail)
            $total += $orderTransactionDetail->total;

        return ((int)$this->is_tax_included === 1 && (int)$this->is_tax === 1) ? $total / 1.1 : $total;
    }
    
    public function getCalculatedTax() {
        return ((int)$this->is_tax === 1) ? ($this->subTotal - $this->discount) * 0.1 : 0.00;
    }
    
    public function getGrandTotal() {
        return $this->subTotal - $this->discount + $this->calculatedTax;
    }
    
    public function getRemaining() {
        return $this->grand_total - $this->total_payment;
    }
    
    public function getTotalPayment() {
        $total = 0.00;

        foreach ($this->salePaymentDetails as $detail) {
            if ($detail->is_inactive == 0)
                $total += $detail->amount;
        }

        return $total;
    }
    
    public function searchByDelivery() {
        $criteria = new CDbCriteria;

        $criteria->condition = "EXISTS (
            SELECT o.quantity - COALESCE(d.quantity, 0) AS remaining, o.id AS order_transaction_detail_id
            FROM " . OrderTransactionDetail::model()->tableName() . " o
            LEFT OUTER JOIN
            (
                SELECT order_transaction_detail_id, SUM(quantity) AS quantity
                FROM " . DeliveryDetail::model()->tableName() . "
                GROUP BY order_transaction_detail_id
            ) d
            ON o.id = d.order_transaction_detail_id
			WHERE t.id = o.order_transaction_header_id
			HAVING remaining > 0
		)";

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.cn_ordinal', $this->cn_ordinal);
		$criteria->compare('t.cn_month', $this->cn_month);
		$criteria->compare('t.cn_year', $this->cn_year);
		$criteria->compare('t.date', $this->date, true);
		$criteria->compare('t.reference_number', $this->reference_number, true);
		$criteria->compare('t.discount', $this->discount, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.order_receive_header_id', $this->order_receive_header_id);
		$criteria->compare('t.customer_id_billing', $this->customer_id_billing);
		$criteria->compare('t.customer_id_shipping', $this->customer_id_shipping);
		$criteria->compare('t.admin_id', $this->admin_id);
		$criteria->compare('t.is_tax', $this->is_tax);
		$criteria->compare('t.is_inactive', $this->is_inactive);

        $sort = new CSort;
        $sort->defaultOrder = 't.date DESC';

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
            'sort' => $sort
        ));
    }
    
    public function searchBySalePayment() {
        $criteria = new CDbCriteria;

        $criteria->condition = "(grand_total - total_payment) > 0 AND t.is_approved = 1 AND t.is_inactive = 0";

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.cn_ordinal', $this->cn_ordinal);
		$criteria->compare('t.cn_month', $this->cn_month);
		$criteria->compare('t.cn_year', $this->cn_year);
		$criteria->compare('t.date', $this->date, true);
		$criteria->compare('t.reference_number', $this->reference_number, true);
		$criteria->compare('t.discount', $this->discount, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.order_receive_header_id', $this->order_receive_header_id);
		$criteria->compare('t.customer_id_billing', $this->customer_id_billing);
		$criteria->compare('t.customer_id_shipping', $this->customer_id_shipping);
		$criteria->compare('t.admin_id', $this->admin_id);
		$criteria->compare('t.is_tax', $this->is_tax);
		$criteria->compare('t.is_inactive', $this->is_inactive);

        return new CActiveDataProvider(get_class($this), array(
            'criteria' => $criteria,
        ));
    }
}