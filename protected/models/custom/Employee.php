<?php

class Employee extends EmployeeBase
{
	const SALESMAN = 1;
	const PRODUCTION_OPERATOR = 2;
	const SALESMAN_LITERAL = 'Salesman';
	const PRODUCTION_OPERATOR_LITERAL = 'Operator Produksi';
    
	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
    
	public function getTypeDefinition()
	{
		if($this->type == self::SALESMAN)
			return self::SALESMAN_LITERAL;
		else  if($this->type == self::PRODUCTION_OPERATOR)
			return self::PRODUCTION_OPERATOR_LITERAL;
		else
			return "";
	}
}