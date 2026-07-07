<?php
class OrderTransaction extends CComponent {

    public $header;
    public $details;

    public function __construct($header, array $details) {
        $this->header = $header;
        $this->details = $details;
    }

    public function generateCodeNumber($currentMonth, $currentYear) {
        $orderTransactionHeader = OrderTransactionHeader::model()->find(array(
            'order' => ' cn_ordinal DESC',
            'condition' => 'cn_year = :cn_year AND cn_month = :cn_month',
            'params' => array(':cn_year' => $currentYear, ':cn_month' => $currentMonth),
        ));

        if ($orderTransactionHeader !== null)
            $this->header->setCodeNumber($orderTransactionHeader->cn_ordinal, $orderTransactionHeader->cn_month, $orderTransactionHeader->cn_year);

        $this->header->setCodeNumberByNext($currentMonth, $currentYear);
    }

    public function addDetailByOrderReceive($id) {
        $orderReceiveHeader = OrderReceiveHeader::model()->findByPk($id);
        $this->details = array();

        foreach ($orderReceiveHeader->orderReceiveDetails as $orderReceiveDetail) {
            $detail = new OrderTransactionDetail();     
            $detail->order_receive_detail_id = $orderReceiveDetail->id;     
            $detail->weight = $orderReceiveDetail->weight;     
            $detail->quantity = $orderReceiveDetail->quantity;
            $this->details[] = $detail;
        }
    }

    public function removeDetailAt($index) {
        array_splice($this->details, $index, 1);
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

            foreach ($this->details as $detail)
                $valid = $valid && $detail->delete();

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

        if (!$valid)
            $this->header->addError('error', 'Header Error');
        else {
            $valid = $valid && $this->validateDetailsCount();
            if (!$valid)
                $this->header->addError('error', 'Validate Details Error');
        }
        if (count($this->details) > 0) {
            foreach ($this->details as $detail) {
                $fields = array('quantity', 'weight', 'unit_price', 'discount', 'customer_pricing_type_id');
                $valid = $valid && $detail->validate($fields);
            }
        }
        else
            $valid = false;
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
        AccountJournal::model()->deleteAllByAttributes(array(
            'transaction_number' => $this->header->getCodeNumber(OrderTransactionHeader::CN_CONSTANT),
            'transaction_type' => AccountingJournalHelper::SALE_INVOICE,
        ));

		$taxNumber = TaxNumber::model()->find();

        $this->header->tax_invoice_number = $taxNumber->code_number;
        $this->header->grand_total = $this->grandTotal;
        $valid = $this->header->save(false);
        
        foreach ($this->details as $detail) {
            if ($detail->quantity <= 0)
                continue;
            
            if ($detail->isNewRecord) 
                $detail->order_transaction_header_id = $this->header->id;
                
            $valid = $valid && $detail->save(false);
        }

        $accountingJournalDebit = AccountingJournalHelper::make(
            'debit', 
            $this->header->getCodeNumber(OrderTransactionHeader::CN_CONSTANT),
            AccountingJournalHelper::SALE_INVOICE, 
            5, 
            $this->header->grand_total, 
            $this->header->customerIdBilling->company, 
            $this->header->note, 
            $this->header->date,  
            $this->header->admin_id
        );
        $valid = $accountingJournalDebit->save(false) && $valid;
                
        $accountingJournalCredit = AccountingJournalHelper::make(
            'credit', 
            $this->header->getCodeNumber(OrderTransactionHeader::CN_CONSTANT),
            AccountingJournalHelper::SALE_INVOICE, 
            66, 
            $this->header->grand_total, 
            $this->header->customerIdBilling->company, 
            $this->header->note, 
            $this->header->date,  
            $this->header->admin_id
        );
        $valid = $accountingJournalCredit->save(false) && $valid;

        return $valid;
    }
    
    public function getTotalQuantity() {
        $totalQuantity = 0;
        
        foreach ($this->details as $detail) {
            $totalQuantity += $detail->quantity;
        }
        
        return $totalQuantity;
    }
    
    public function getTotalWeight() {
        $totalWeight = 0.00;
        
        foreach ($this->details as $detail) {
            $totalWeight += $detail->weight;
        }
        
        return $totalWeight;
    }
    
    public function getSubTotal() {
        $total = 0.00;

        foreach ($this->details as $detail)
            $total += $detail->total;
        
        return ((int)$this->header->is_tax_included === 1 && (int)$this->header->is_tax === 1) ? $total / 1.1 : $total;
    }
    
    public function getCalculatedTax() {
        return ((int)$this->header->is_tax === 1) ? ($this->subTotal - $this->header->discount) * 0.1 : 0.00;
    }
    
    public function getGrandTotal() {
        return ($this->subTotal - $this->header->discount) + $this->calculatedTax;
    }
}
