<?php

class SaleInvoice extends CComponent {

    public $header;
    public $details;

    public function __construct($header, array $details) {
        $this->header = $header;
        $this->details = $details;
    }

    public function generateCodeNumber($currentMonth, $currentYear) {
        $saleInvoiceHeader = SaleInvoiceHeader::model()->find(array(
            'order' => ' cn_ordinal DESC',
            'condition' => 'cn_year = :cn_year AND cn_month = :cn_month',
            'params' => array(':cn_year' => $currentYear, ':cn_month' => $currentMonth),
        ));

        if ($saleInvoiceHeader !== null)
            $this->header->setCodeNumber($saleInvoiceHeader->cn_ordinal, $saleInvoiceHeader->cn_month, $saleInvoiceHeader->cn_year);

        $this->header->setCodeNumberByNext($currentMonth, $currentYear);
    }

    public function addDetails($id) {
        $deliveryHeader = DeliveryHeader::model()->findByPk($id);

        if ($deliveryHeader) {
            foreach ($deliveryHeader->deliveryDetails as $detail) {
                $saleInvoiceDetail = new SaleInvoiceDetail();
                $saleInvoiceDetail->delivery_detail_id = $detail->id;
                $saleInvoiceDetail->quantity = $detail->quantity;
                $saleInvoiceDetail->weight = $detail->weight;
                $saleInvoiceDetail->unit_price = $detail->orderTransactionDetail->unit_price;
                $saleInvoiceDetail->discount = $detail->orderTransactionDetail->discount;
                $saleInvoiceDetail->customer_pricing_type_id = $detail->orderTransactionDetail->customer_pricing_type_id;
                $this->details[] = $saleInvoiceDetail;
            }
        }
    }

    public function save($dbConnection) {
        $dbTransaction = $dbConnection->beginTransaction();
        try {
            $valid = $this->validate() && $this->flush();

            if ($valid)
                $dbTransaction->commit();
            else
                $dbTransaction->rollback();
        } catch (Exception $e) {
            $dbTransaction->rollback();
            $valid = false;
            $this->header->addError('error', $e->getMessage());
        }

        return $valid;
    }

    public function delete($dbConnection) {
        $dbTransaction = $dbConnection->beginTransaction();
        try {
            $valid = true;

            $valid = $valid && $this->header->delete();

            if ($valid)
                $dbTransaction->commit();
            else
                $dbTransaction->rollback();
        } catch (Exception $e) {
            $dbTransaction->rollback();
            $valid = false;
        }

        return $valid;
    }

    public function validate() {
        $valid = $this->header->validate();
        $valid = $this->validateDetailsCount() && $valid;


        if ($valid) {
            foreach ($this->details as $detail) {
                $fields = array('weight', 'quantity', 'unit_price', 'discount', 'delivery_detail_id');
                $valid = $detail->validate($fields) && $valid;
            }
        }
        return $valid;
    }

    public function validateDetailsCount() {
        $valid = true;
        if (count($this->details) === 0) {
            $valid = false;
            $this->header->addError('error', 'Form tidak ada data untuk insert database. Minimal satu data detail untuk melakukan penyimpanan.');
        }

        return $valid;
    }

    public function flush() {
        
        $this->header->grand_total = $this->grandTotal;
        $valid = $this->header->save(false);
        $index = 1;
        foreach ($this->details as $detail) {

            if ($detail->isNewRecord) {
                $detail->sale_invoice_header_id = $this->header->id;
            }

            $valid = $detail->save(false) && $valid;
            $index += 1;
        }
        return $valid;
    }

    //Function Hitungan
    public function getSubTotal() {
        $total = 0.00;
        foreach ($this->details as $detail) {
            if ($detail->is_inactive == 0)
                $total += $detail->total;
        }

        return $total;
    }

    public function getTaxPercentage() {
        return ((int) $this->header->is_tax === 1) ? 10 : 0;
    }

    public function getCalculatedTax() {
        return ($this->getSubTotal() - $this->header->discount) * ($this->getTaxPercentage() / 100);
    }

    public function getGrandTotal() {
        return $this->getSubTotal() - $this->header->discount + $this->header->shipping_fee + $this->getCalculatedTax();
    }

    public function setDetailFields() {
        foreach ($this->details as $detail) {
            $detail->quantity = $detail->deliveryTransaction->quantity;
            $detail->weight = $detail->deliveryTransaction->weight;
            $detail->unit_price = $detail->deliveryTransaction->transactionOrder->unit_price;
        }
    }

}
