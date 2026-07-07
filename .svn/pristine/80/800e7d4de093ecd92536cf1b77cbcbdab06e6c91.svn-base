<?php

class ProcessHeatingTransaction extends CComponent {

    public $header;

    public function __construct($header) {
        $this->header = $header;
    }

    public function generateCodeNumber($currentMonth, $currentYear) {
        $processHeating = ProcessHeating::model()->find(array(
            'order' => ' cn_ordinal DESC',
            'condition' => 'cn_year = :cn_year AND cn_month = :cn_month',
            'params' => array(':cn_year' => $currentYear, ':cn_month' => $currentMonth),
        ));

        if ($processHeating !== null)
            $this->header->setCodeNumber($processHeating->cn_ordinal, $processHeating->cn_month, $processHeating->cn_year);

        $this->header->setCodeNumberByNext($currentMonth, $currentYear);
    }

   
    public function save($dbConnection) {
        $dbTransaction = $dbConnection->beginTransaction();
        try {
            $valid = $this->validate() && $this->flush();

            if ($valid)
                $dbTransaction->commit();
            else
                $dbTransaction->rollback();
        } catch (Exception $e) {
            $dbTransaction->rollback();
            $valid = false;
            $this->header->addError('error', $e->getMessage());
        }

        return $valid;
    }

    public function delete($dbConnection) {
        $dbTransaction = $dbConnection->beginTransaction();
        try {
            $valid = true;

            $valid = $valid && $this->header->delete();

            if ($valid)
                $dbTransaction->commit();
            else
                $dbTransaction->rollback();
        } catch (Exception $e) {
            $dbTransaction->rollback();
            $valid = false;
        }

        return $valid;
    }

    public function validate() {
        $valid = $this->header->validate();
        if (!$valid)
            $this->header->addError('error', 'Header Error');

        return $valid;
    }

    public function flush() {
        $valid = $this->header->save(false);

        return $valid;
    }  
}
