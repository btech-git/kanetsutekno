<?php

class SalePayment extends CComponent {

    public $header;
    public $details;

    public function __construct($header, array $details) {
        $this->header = $header;
        $this->details = $details;
    }

    public function generateCodeNumber($currentMonth, $currentYear) {
        $salePaymentHeader = SalePaymentHeader::model()->find(array(
            'order' => ' cn_ordinal DESC',
            'condition' => 'cn_year = :cn_year AND cn_month = :cn_month',
            'params' => array(':cn_year' => $currentYear, ':cn_month' => $currentMonth),
        ));

        if ($salePaymentHeader !== null)
            $this->header->setCodeNumber($salePaymentHeader->cn_ordinal, $salePaymentHeader->cn_month, $salePaymentHeader->cn_year);

        $this->header->setCodeNumberByNext($currentMonth, $currentYear);
    }

    public function addDetail($id) {
        $orderTransactionHeader = OrderTransactionHeader::model()->findByPk($id);

        if ($orderTransactionHeader !== null) {
            $exist = false;
            foreach ($this->details as $i => $detail) {
                if ($orderTransactionHeader->id === $detail->order_transaction_header_id) {
                    $exist = true;
                    break;
                }
            }

            if (!$exist) {
                $detail = new SalePaymentDetail();
                $detail->order_transaction_header_id = $orderTransactionHeader->id;
                $this->details[] = $detail;
            }
        }
    }

    public function resetDetail() {
        $this->details = array();
    }

    public function removeDetailAt($index) {
        array_splice($this->details, $index, 1);
    }

    public function validate() {

        $valid = $this->header->validate();
        if (!$valid)
            $this->header->addError('error', 'Header Error');

        $valid = $valid && $this->validateDetailsCount();
        if (!$valid)
            $this->header->addError('error', 'Details Count Error');

        $valid = $valid && $this->validateDetailsUnique();
        if (!$valid)
            $this->header->addError('error', 'Details Unique Error');

        if (count($this->details) > 0) {
            foreach ($this->details as $detail) {
                $fields = array('memo', 'order_transaction_header_id');
                $valid = $valid && $detail->validate($fields);
            }
        } else {
            $valid = false;
            $this->header->addError('error', 'Details Error');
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

    public function validateDetailsUnique() {
        $valid = true;

        $detailsCount = count($this->details);
        for ($i = 0; $i < $detailsCount; $i++) {
            for ($j = $i; $j < $detailsCount; $j++) {
                if ($i === $j)
                    continue;

                if ($this->details[$i]->order_transaction_header_id === $this->details[$j]->order_transaction_header_id) {
                    $valid = false;
                    $this->header->addError('error', 'Sales Invoice tidak boleh sama.');
                    break;
                }
            }
        }

        return $valid;
    }

    public function flush() {
        
        AccountJournal::model()->deleteAllByAttributes(array(
            'transaction_number' => $this->header->getCodeNumber(SalePaymentHeader::CN_CONSTANT),
            'transaction_type' => AccountingJournalHelper::SALE_PAYMENT,
        ));

        $valid = $this->header->save(false);

        foreach ($this->details as $detail) {
            
            $orderTransactionHeader = $detail->orderTransactionHeader(array('scopes' => 'resetScope'));

            if ($detail->isNewRecord) {
                $detail->sale_payment_header_id = $this->header->id;
            } else {
                if ($detail->is_inactive == 1)
                    $detail->delete();
            }

            $valid = $valid && $detail->save(false);
            
            $orderTransactionHeader->total_payment = $orderTransactionHeader->totalPayment;
            $valid = $orderTransactionHeader->update(array('total_payment')) && $valid;
            
            if (!$detail->is_inactive) {
                $accountingJournalDebit = AccountingJournalHelper::make(
                    'debit', 
                    $this->header->getCodeNumber(SalePaymentHeader::CN_CONSTANT),
                    AccountingJournalHelper::SALE_PAYMENT, 
                    $detail->account_id, 
                    $detail->amount, 
                    $this->header->customer->company, 
                    $detail->memo, 
                    $this->header->date,  
                    $this->header->admin_id
                );
                $valid = $accountingJournalDebit->save(false) && $valid;

                if ((int)$detail->is_tax_income === 1) {
                    $accountingJournalDebitTax = AccountingJournalHelper::make(
                        'debit', 
                        $this->header->getCodeNumber(SalePaymentHeader::CN_CONSTANT),
                        AccountingJournalHelper::SALE_PAYMENT, 
                        18, 
                        $detail->taxIncomeValue, 
                        $this->header->customer->company, 
                        $detail->memo, 
                        $this->header->date,  
                        $this->header->admin_id
                    );
                    $valid = $accountingJournalDebitTax->save(false) && $valid;
                }
            }
        }// end foreach 
        
        $accountingJournalCredit = AccountingJournalHelper::make(
            'credit', 
            $this->header->getCodeNumber(SalePaymentHeader::CN_CONSTANT),
            AccountingJournalHelper::SALE_PAYMENT, 
            5, //$this->header->customer->account_id_payable,
            $this->header->totalInvoice, 
            $this->header->customer->company, 
            $this->header->note, 
            $this->header->date,  
            $this->header->admin_id
        );
        $valid = $accountingJournalCredit->save(false) && $valid;
                
        return $valid;
    }

    public function save($dbConnection) {
        $dbTransaction = $dbConnection->beginTransaction();
        try {
            $valid = $this->validate();
            if ($valid) {
                $valid = $valid && $this->flush();
                if ($valid)
                    $dbTransaction->commit();
                else {
                    $this->header->addError('error', 'Flush Error');
                    $dbTransaction->rollback();
                    $valid = false;
                }
            } else {
                $this->header->addError('error', 'Validate Error');
                $dbTransaction->rollback();
                $valid = false;
            }
        } catch (Exception $e) {
            $this->header->addError('error', $e->getMessage());
            $dbTransaction->rollback();
            $valid = false;
        }

        return $valid;
    }

    public function getTotalInvoice() {
        $total = 0.00;

        foreach ($this->details as $detail)
            if ($detail->is_inactive == 0)
                $total += $detail->orderTransactionHeader->remaining;

        return $total;
    }

    public function getTotalPayment() {
        $total = 0.00;

        foreach ($this->details as $detail)
            if ($detail->is_inactive == 0)
                $total += $detail->amount;

        return $total;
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

}
