<?php

class CustomerMaterialProcessTransaction extends CComponent
{
	public $customer;
	public $customerPricingTypes;
	
	public function __construct($customer, $customerPricingTypes)
	{
		$this->customer = $customer;
		$this->customerPricingTypes = $customerPricingTypes;
	}
	
	public function addPricingType($id)
	{
        $customerPricingType = new CustomerPricingType();
        $customerPricingType->pricing_type_id = $id;
        $this->customerPricingTypes[] = $customerPricingType;
	}
	
	public function removeDetailAt($index)
	{
		array_splice($this->customerPricingTypes, $index, 1);
	}
	
	public function validateDetailsCount()
	{
		$valid = true;
		if (count($this->customerPricingTypes) === 0)
		{
			$valid = false;
			$this->customer->addError('error', 'Form tidak ada data untuk insert database. Minimal satu data detail untuk melakukan penyimpanan.');
		}
		
		return $valid;
	}
    
	public function validate()
	{
		$valid = $this->customer->validate();
		if (!$valid)
			$this->customer->addError('error', 'Customer Validate Error');
		
		$valid = $this->validateDetailsCount() && $valid;

		foreach ($this->customerPricingTypes as $customerPricingType)
		{
			$fields = array('pricing_type_id', 'selling_price');
			$valid = $customerPricingType->validate($fields) && $valid;
            
			if (!$valid)
				$this->customer->addError('error', 'Material Validate Error');
		}
		
		return $valid;
	}
	
	public function flush()
    {
        $valid = $this->customer->save(false);
		
		foreach ($this->customerPricingTypes as $customerPricingType)
		{
			if ($customerPricingType->isNewRecord)
				$customerPricingType->customer_id = $this->customer->id;

			$valid = $customerPricingType->save(false) && $valid;
		}

		return $valid;
    }
	
    public function save($dbConnection)
    {
        $dbTransaction = $dbConnection->beginTransaction();
		try
		{
			$valid = $this->validate() && $this->flush();
			if ($valid)
				$dbTransaction->commit();
			else
				$dbTransaction->rollback();
		}
		catch (Exception $e)
		{
			$dbTransaction->rollback();
			$valid = false;
		}

        return $valid;
    }
}