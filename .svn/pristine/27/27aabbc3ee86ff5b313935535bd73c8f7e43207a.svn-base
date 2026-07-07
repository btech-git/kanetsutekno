<?php

class PurchaseInvoiceHeader extends PurchaseInvoiceHeaderBase {
    const CN_CONSTANT = 'PINV';

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    public function getSubTotal() {
        $total = 0.00;
        foreach ($this->purchaseInvoiceDetails as $detail) {
            if ($detail->is_inactive == 0)
                $total += $detail->total;
        }

        return $total;
    }

    public function getSubTotalQuantity() {
        $total = 0.00;
        foreach ($this->purchaseInvoiceDetails as $detail) {
            if ($detail->is_inactive == 0)
                $total += $detail->receiveDetail->quantity;
        }

        return $total;
    }

    public function getGrandTotal() {
        return $this->getSubTotal() - $this->receiveHeader->purchaseOrderHeader->discountAmount + $this->getCalculatedTax() - $this->getCalculatedIncomeTax();
    }

    public function getTotalRemaining() {
        return $this->grandTotal - $this->total_payment;
    }

    public function getTaxPercentage() {
        return ((int) $this->is_tax === 1) ? 10 : 0;
    }

    public function getCalculatedTax() {
        return ($this->getSubTotal() - $this->receiveHeader->purchaseOrderHeader->discountAmount) * ($this->getTaxPercentage() / 100);
    }

    public function getIncomeTaxPercentage() {
        return ((int) $this->is_income_tax === 1) ? 2 : 0;
    }

    public function getCalculatedIncomeTax() {
        return ($this->getSubTotal() - $this->receiveHeader->purchaseOrderHeader->discountAmount) * ($this->getIncomeTaxPercentage() / 100);
    }

    public function searchByPurchasePayment() {
        $criteria = new CDbCriteria;

        $criteria->condition = "(grand_total - total_payment) > 0 AND t.is_inactive = 0";

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.cn_ordinal', $this->cn_ordinal);
		$criteria->compare('t.cn_month', $this->cn_month);
		$criteria->compare('t.cn_year', $this->cn_year);
		$criteria->compare('t.date', $this->date, true);
		$criteria->compare('t.due_date', $this->due_date, true);
		$criteria->compare('t.tax_invoice_number', $this->tax_invoice_number, true);
		$criteria->compare('t.supplier_invoice', $this->supplier_invoice, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.grand_total', $this->grand_total, true);
		$criteria->compare('t.total_payment', $this->total_payment, true);
		$criteria->compare('t.supplier_id', $this->supplier_id);
		$criteria->compare('t.receive_header_id', $this->receive_header_id);
		$criteria->compare('t.admin_id', $this->admin_id);
		$criteria->compare('t.is_tax', $this->is_tax);
		$criteria->compare('t.is_inactive', $this->is_inactive);

        return new CActiveDataProvider(get_class($this), array(
            'criteria' => $criteria,
        ));
    }

    public function searchWithPaging() {
        $criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.cn_ordinal', $this->cn_ordinal);
		$criteria->compare('t.cn_month', $this->cn_month);
		$criteria->compare('t.cn_year', $this->cn_year);
		$criteria->compare('t.date', $this->date, true);
		$criteria->compare('t.due_date', $this->due_date, true);
		$criteria->compare('t.tax_invoice_number', $this->tax_invoice_number, true);
		$criteria->compare('t.supplier_invoice', $this->supplier_invoice, true);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.grand_total', $this->grand_total, true);
		$criteria->compare('t.total_payment', $this->total_payment, true);
		$criteria->compare('t.supplier_id', $this->supplier_id);
		$criteria->compare('t.receive_header_id', $this->receive_header_id);
		$criteria->compare('t.admin_id', $this->admin_id);
		$criteria->compare('t.is_tax', $this->is_tax);
		$criteria->compare('t.is_inactive', $this->is_inactive);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
            'pagination' => array(
                'pageSize' => Yii::app()->user->getState('pageSize', Yii::app()->params['defaultPageSize']),
            ),
            'sort' => array(
                'defaultOrder' => 't.id DESC',
            ),
        ));
    }

    public function getOutstandingDays() {

        $date = date('Y-m-d');

        $time1 = strtotime($date);
        $time2 = strtotime($this->date);

        $diff = ($time1 / 86400) - ($time2 / 86400);

        return floor($diff);
    }

    public function getTotalPayment() {
        $total = 0.00;

        foreach ($this->purchasePaymentDetails(array(
            'condition' => 'purchasePaymentDetails.is_inactive = 0'
        )) as $detail)
            $total += $detail->amount;

        return $total;
    }

}