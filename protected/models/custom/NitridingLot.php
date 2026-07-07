<?php

class NitridingLot extends NitridingLotBase
{
    const CN_CONSTANT = 'NIT';

	public static function model($className = __CLASS__)
	{
		return parent::model($className);
	}
    
    public function generateCodeNumber($currentMonth, $currentYear) {
        $model = NitridingLot::model()->find(array(
            'order' => ' cn_ordinal DESC',
            'condition' => 'cn_year = :cn_year AND cn_month = :cn_month',
            'params' => array(':cn_year' => $currentYear, ':cn_month' => $currentMonth),
        ));

        if ($model !== null)
            $this->setCodeNumber($model->cn_ordinal, $model->cn_month, $model->cn_year);

        $this->setCodeNumberByNext($currentMonth, $currentYear);
    }

    public function getNumberAndDate() {
        return $this->cn_ordinal . ' / ' . $this->cn_month . ' / ' . $this->cn_year;
    }
}