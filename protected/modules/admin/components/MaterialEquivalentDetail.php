<?php

class MaterialEquivalentDetail extends CController
{
	public $header;
	public $details;
	
	public function __construct($header, array $details)
	{
		$this->header = $header;
		$this->details = $details;
	}
	
	public function validate()
	{
		$valid = $this->header->validate();									//check material
		if (!$valid)
			$this->header->addError('error', 'Header Error');
		
		if (count($this->details) > 0)
		{
			foreach ($this->details as $detail)
			{
				$fields = array('name');
				$valid = $detail->validate($fields) && $valid;
			}
		}
		else
			$valid = FALSE;

		return $valid;
	}
	
    public function save($dbConnection)
    {
        $dbTransaction = $dbConnection->beginTransaction();
		try
		{
			$valid = $this->validate();
			if ($valid)
			{
				$valid = $valid && $this->flush();
				if ($valid)
					$dbTransaction->commit();
				else
				{
					$dbTransaction->rollback();
					$this->header->addError('error', 'Flush Error');
					$valid = false;
				}
			}
			else
			{
				$dbTransaction->rollback();
				$this->header->addError('error', 'Validate Error');
				$valid = FALSE;
			}
		}
		catch (Exception $e)
		{
			$dbTransaction->rollback();
			$this->header->addError('error', 'Exception Error');
			$valid = false;
		}

        return $valid;
    }
	
	public function flush()
    {
		$valid = $this->header->save(false);
		
		if (count($this->details) > 0)
		{
			foreach ($this->details as $detail)
			{
				if ($detail->isNewRecord)
					$detail->material_id = $this->header->id;
				
				$valid = $valid && $detail->save(false);
			}
		}

		return $valid;
    }
	
}