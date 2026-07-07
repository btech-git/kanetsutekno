<?php

class ProcessTempering1Header extends ProcessTempering1HeaderBase
{
    const CN_CONSTANT = 'PT1';
    
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
    
    public function getTotalWeight() {
        $total = 0.00;
        
        foreach ($this->processTempering1Details as $detail) {
            if ($detail->is_inactive == 0)
                $total += $detail->weight;
        }

        return $total;
    }
}