<?php

class CertificateHeader extends CertificateHeaderBase {
    const CN_CONSTANT = 'CTF';
	
	const GOOD_JUDGEMENT = 0;
	const NOT_GOOD_JUDGEMENT = 1;
	const GOOD_JUDGEMENT_LITERAL = 'OK';
	const NOT_GOOD_JUDGEMENT_LITERAL = 'NG';

	const AIR_QUENCH = 1;
	const OIL_QUENCH = 2;
	const AIR_QUENCH_LITERAL = 'AQ';
	const OIL_QUENCH_LITERAL = 'OQ';
	
	const GAS_QUENCH = 1;
	const GAS_QUENCH_LITERAL = 'GQ';
	
	const TOTAL_CHECK = 0;
	const RANDOM_CHECK = 1;
	const TOTAL_CHECK_LITERAL = '100% Check';
	const RANDOM_CHECK_LITERAL = 'Sample Random';
	
    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

	public function getFinalJudgement()
	{
		return ($this->is_not_good) ? self::NOT_GOOD_JUDGEMENT_LITERAL : self::GOOD_JUDGEMENT_LITERAL;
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
	
	public function getSamplingStatus()
	{
		return ($this->is_random_sampling) ? self::RANDOM_CHECK_LITERAL : self::TOTAL_CHECK_LITERAL;
	}
    
    public function searchByDeliveryDetail() {
        $dataProvider = $this->search();
        $dataProvider->criteria->addCondition(
            "t.id NOT IN (
                SELECT certificate_header_id 
                FROM " . DeliveryDetail::model()->tableName() . "
            )"
        );
        $dataProvider->criteria->compare('t.is_inactive', 0);

        return $dataProvider;
    }
}