<?php

class MaterialThickness extends MaterialThicknessBase
{
	const AIR_QUENCH = 1;
	const OIL_QUENCH = 2;
	const AIR_QUENCH_LITERAL = 'AQ';
	const OIL_QUENCH_LITERAL = 'OQ';
	
	const GAS_QUENCH = 1;
	const GAS_QUENCH_LITERAL = 'GQ';
	
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
        
	public function getHardeningString()
	{
		if($this->quenching_hardening == self::AIR_QUENCH)
			return self::AIR_QUENCH_LITERAL;
		else  if($this->quenching_hardening == self::OIL_QUENCH)
			return self::OIL_QUENCH_LITERAL;
		else
			return "";
	}

	public function getVacuumString()
	{
		if($this->quenching_vacuum == self::GAS_QUENCH)
			return self::GAS_QUENCH_LITERAL;
		else
			return "";
	}
}