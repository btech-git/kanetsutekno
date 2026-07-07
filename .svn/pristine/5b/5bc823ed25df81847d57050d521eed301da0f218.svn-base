<?php

class JournalVoucherHeader extends JournalVoucherHeaderBase
{
    const CN_CONSTANT = 'JV';
    
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
    
    public function getTotalDebit() {
        $total = 0.00;
        
        foreach ($this->journalVoucherDetails as $detail) {
            if ($detail->is_inactive == 0)
                $total += $detail->debit;
        }

        return $total;
    }
    
    public function getTotalCredit() {
        $total = 0.00;
        
        foreach ($this->journalVoucherDetails as $detail) {
            if ($detail->is_inactive == 0)
                $total += $detail->crdit;
        }

        return $total;
    }
}