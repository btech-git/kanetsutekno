<?php

class ProcessTempering2Header extends ProcessTempering2HeaderBase
{
    const CN_CONSTANT = 'PT2';
    
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
    
    public function getTotalWeight() {
        $total = 0.00;
        
        foreach ($this->processTempering2Details as $detail) {
            if ($detail->is_inactive == 0)
                $total += $detail->weight;
        }

        return $total;
    }
}