<?php

class CustomerPricingType extends CustomerPricingTypeBase
{
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
    
    public function getProcessTypeName() {
        return $this->pricingType->processTypeName;
    }
}