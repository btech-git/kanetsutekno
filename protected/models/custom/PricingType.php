<?php

class PricingType extends PricingTypeBase
{
	const PCS = 0;
	const KG = 1;
	const PCS_LITERAL = 'by pcs';
	const KG_LITERAL = 'by kg';

	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
    
	public function getCategory()
	{
		return ($this->is_by_weight) ? self::KG_LITERAL : self::PCS_LITERAL;
	}

    public function getProcessTypeName() {
        return $this->processType->name . ' ' . $this->name;
    }
}