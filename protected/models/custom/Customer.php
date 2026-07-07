<?php

class Customer extends CustomerBase
{
    const CLEAR = 0;
	const SUSPEND = 1;
	const CLEAR_LITERAL = 'Clear';
	const SUSPEND_LITERAL = 'Suspend';

	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
    
	public function getSuspensionStatus()
	{
		return ($this->is_suspended) ? self::SUSPEND_LITERAL : self::CLEAR_LITERAL;
	}

}