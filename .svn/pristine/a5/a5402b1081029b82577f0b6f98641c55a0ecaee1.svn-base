<?php

class Material extends MaterialBase
{
    const HARDENING = 1;
	const CARBURIZING = 2;
	const ANNEALING = 3;
	const NORMALIZING = 4;
	const STRESS_RELIEVING = 5;
	const STRESS_TEMPERING = 6;
    
	const HARDENING_LITERAL = 'Hardening';
	const CARBURIZING_LITERAL = 'Carburizing';
	const ANNEALING_LITERAL = 'Annealing';
	const NORMALIZING_LITERAL = 'Normalizing';
	const STRESS_RELIEVING_LITERAL = 'Stress Relieving';
	const STRESS_TEMPERING_LITERAL = 'Stress Tempering';
	
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
    
	public function getMaterialType()
	{
		if($this->type == self::HARDENING)
			return self::HARDENING_LITERAL;
		else  if($this->type == self::CARBURIZING)
			return self::CARBURIZING_LITERAL;
		else  if($this->type == self::ANNEALING)
			return self::ANNEALING_LITERAL;
		else  if($this->type == self::NORMALIZING)
			return self::NORMALIZING_LITERAL;
		else  if($this->type == self::STRESS_RELIEVING)
			return self::STRESS_RELIEVING_LITERAL;
		else  if($this->type == self::STRESS_TEMPERING)
			return self::STRESS_TEMPERING_LITERAL;
		else
			return "";
	}

}