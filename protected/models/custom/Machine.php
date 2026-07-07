<?php

class Machine extends MachineBase
{
	const HEATING = 1;
	const TEMPERING1 = 2;
	const TEMPERING2 = 3;
	const HEATING_LITERAL = 'Proses Heating';
	const TEMPERING1_LITERAL = 'Tempering 1';
	const TEMPERING2_LITERAL = 'Tempering 2';

	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
    
	public function getTypeString()
	{
		if($this->type == self::HEATING)
			return self::HEATING_LITERAL;
		else  if($this->type == self::TEMPERING1)
			return self::TEMPERING1_LITERAL;
		else  if($this->type == self::TEMPERING2)
			return self::TEMPERING2_LITERAL;
		else
			return "";
	}

}