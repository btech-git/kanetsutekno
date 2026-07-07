<?php

class MaterialExpansion extends CController
{
	public $header;
	public $detailEquivalents;
	public $detailThicknesses;
	public $detailHardnesses;
	
	public function __construct($header, array $detailEquivalents, array $detailThicknesses, array $detailHardnesses)
	{
		$this->header = $header;
		$this->detailEquivalents = $detailEquivalents;
		$this->detailThicknesses = $detailThicknesses;
		$this->detailHardnesses = $detailHardnesses;
	}
	
	public function validate()
	{
		$valid = $this->header->validate();									//check material
		if (!$valid)
			$this->header->addError('error', 'Header Error');
		
		if (count($this->detailEquivalents) > 0)
		{
			foreach ($this->detailEquivalents as $detailEquivalent)
			{
				$fields = array('name');
				$valid = $detailEquivalent->validate($fields) && $valid;
			}
		}
		else
			$valid = FALSE;

		if (count($this->detailThicknesses) > 0)
		{
			foreach ($this->detailThicknesses as $detailThickness)
			{
				$fields = array('thickness', 'preheat_650', 'preheat_850', 'austenite', 'tempering_1', 'tempering_2','diffusion');
				$valid = $detailThickness->validate($fields) && $valid;	
			}
		}
		else
			$valid = FALSE;

		if (count($this->detailHardnesses) > 0)
		{
			foreach ($this->detailHardnesses as $detailHardness)
			{
				$fields = array('hardness', 'tempering_1', 'tempering_2');
				$valid = $detailHardness->validate($fields) && $valid;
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
		
		if (count($this->detailEquivalents) > 0)
		{
			foreach ($this->detailEquivalents as $detailEquivalent)
			{
				if ($detailEquivalent->isNewRecord)
					$detailEquivalent->material_id = $this->header->id;
				
				$valid = $valid && $detailEquivalent->save(false);
			}
		}

		if (count($this->detailThicknesses) > 0)
		{
			foreach ($this->detailThicknesses as $detailThickness)
			{
				if ($detailThickness->isNewRecord)
					$detailThickness->material_id = $this->header->id;
				
				$valid = $valid && $detailThickness->save(false);
			}
		}

		if (count($this->detailHardnesses) > 0)
		{
			foreach ($this->detailHardnesses as $detailHardness)
			{
				if ($detailHardness->isNewRecord)
					$detailHardness->material_id = $this->header->id;
				
				$valid = $valid && $detailHardness->save(false);
			}
		}

		return $valid;
    }
	
}