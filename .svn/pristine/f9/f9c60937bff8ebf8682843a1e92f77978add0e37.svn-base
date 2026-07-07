<?php

class ProcessTempering3Header extends ProcessTempering3HeaderBase
{
    const CN_CONSTANT = 'PT3';
    
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
    
    public function getTotalWeight() {
        $total = 0.00;
        
        foreach ($this->processTempering3Details as $detail) {
            if ($detail->is_inactive == 0)
                $total += $detail->weight;
        }

        return $total;
    }
}