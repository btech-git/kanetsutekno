<?php

/**
 * @property integer $id
 * @property integer $cn_ordinal
 * @property integer $cn_month
 * @property integer $cn_year
 * @property string $date
 * @property integer $preheat_1_temperature
 * @property integer $preheat_1_time
 * @property integer $preheat_2_temperature
 * @property integer $preheat_2_time
 * @property integer $diffusion_temperature
 * @property integer $diffusion_time
 * @property integer $austenite_temperature
 * @property integer $austenite_time
 * @property integer $tempering_1_temperature
 * @property integer $tempering_1_time
 * @property integer $tempering_2_temperature
 * @property integer $tempering_2_time
 * @property integer $tempering_3_temperature
 * @property integer $tempering_3_time
 * @property integer $quenching_hardening
 * @property integer $quenching_vacuum
 * @property integer $process_temperature
 * @property integer $process_time
 * @property integer $cooling_temperature_1
 * @property integer $cooling_time_1
 * @property integer $cooling_temperature_2
 * @property integer $cooling_time_2
 * @property string $note
 * @property integer $hardness
 * @property integer $deformation
 * @property integer $cracked
 * @property integer $work_order_header_id
 * @property integer $nitriding_lot_id
 * @property integer $admin_id
 * @property integer $is_random_sampling
 * @property integer $is_not_good
 * @property integer $is_inactive
 *
 * @property WorkOrderHeader $workOrderHeader
 * @property Admin $admin
 * @property NitridingLot $nitridingLot
 * @property CertificateInspection[] $certificateInspections
 * @property DeliveryDetail[] $deliveryDetails
 */
class CertificateHeaderBase extends MonthlyTransactionActiveRecord
{
	public function tableName()
	{
		return 'tblkn_certificate_header';
	}

	public function rules()
	{
		return array(
			array('cn_ordinal, cn_month, cn_year, date, work_order_header_id, admin_id', 'required'),
			array('cn_ordinal, cn_month, cn_year, preheat_1_temperature, preheat_1_time, preheat_2_temperature, preheat_2_time, diffusion_temperature, diffusion_time, austenite_temperature, austenite_time, tempering_1_temperature, tempering_1_time, tempering_2_temperature, tempering_2_time, tempering_3_temperature, tempering_3_time, quenching_hardening, quenching_vacuum, process_temperature, process_time, cooling_temperature_1, cooling_time_1, cooling_temperature_2, cooling_time_2, hardness, deformation, cracked, work_order_header_id, nitriding_lot_id, admin_id, is_random_sampling, is_not_good, is_inactive', 'numerical', 'integerOnly'=>true),
			array('note', 'safe'),
			// The following rule is used by search().
			array('id, cn_ordinal, cn_month, cn_year, date, preheat_1_temperature, preheat_1_time, preheat_2_temperature, preheat_2_time, diffusion_temperature, diffusion_time, austenite_temperature, austenite_time, tempering_1_temperature, tempering_1_time, tempering_2_temperature, tempering_2_time, tempering_3_temperature, tempering_3_time, quenching_hardening, quenching_vacuum, process_temperature, process_time, cooling_temperature_1, cooling_time_1, cooling_temperature_2, cooling_time_2, note, hardness, deformation, cracked, work_order_header_id, nitriding_lot_id, admin_id, is_random_sampling, is_not_good, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'workOrderHeader' => array(self::BELONGS_TO, 'WorkOrderHeader', 'work_order_header_id'),
			'admin' => array(self::BELONGS_TO, 'Admin', 'admin_id'),
			'nitridingLot' => array(self::BELONGS_TO, 'NitridingLot', 'nitriding_lot_id'),
			'certificateInspections' => array(self::HAS_MANY, 'CertificateInspection', 'certificate_header_id'),
			'deliveryDetails' => array(self::HAS_MANY, 'DeliveryDetail', 'certificate_header_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'cn_ordinal' => 'Cn Ordinal',
			'cn_month' => 'Cn Month',
			'cn_year' => 'Cn Year',
			'date' => 'Date',
			'preheat_1_temperature' => 'Preheat 1 Temperature',
			'preheat_1_time' => 'Preheat 1 Time',
			'preheat_2_temperature' => 'Preheat 2 Temperature',
			'preheat_2_time' => 'Preheat 2 Time',
			'diffusion_temperature' => 'Diffusion Temperature',
			'diffusion_time' => 'Diffusion Time',
			'austenite_temperature' => 'Austenite Temperature',
			'austenite_time' => 'Austenite Time',
			'tempering_1_temperature' => 'Tempering 1 Temperature',
			'tempering_1_time' => 'Tempering 1 Time',
			'tempering_2_temperature' => 'Tempering 2 Temperature',
			'tempering_2_time' => 'Tempering 2 Time',
			'tempering_3_temperature' => 'Tempering 3 Temperature',
			'tempering_3_time' => 'Tempering 3 Time',
			'quenching_hardening' => 'Quenching Hardening',
			'quenching_vacuum' => 'Quenching Vacuum',
			'process_temperature' => 'Process Temperature',
			'process_time' => 'Process Time',
			'cooling_temperature_1' => 'Cooling Temperature 1',
			'cooling_time_1' => 'Cooling Time 1',
			'cooling_temperature_2' => 'Cooling Temperature 2',
			'cooling_time_2' => 'Cooling Time 2',
			'note' => 'Note',
			'hardness' => 'Hardness',
			'deformation' => 'Deformation',
			'cracked' => 'Cracked',
			'work_order_header_id' => 'Work Order Header',
			'nitriding_lot_id' => 'Nitriding Lot',
			'admin_id' => 'Admin',
			'is_random_sampling' => 'Is Random Sampling',
			'is_not_good' => 'Is Not Good',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.cn_ordinal', $this->cn_ordinal);
		$criteria->compare('t.cn_month', $this->cn_month);
		$criteria->compare('t.cn_year', $this->cn_year);
		$criteria->compare('t.date', $this->date, true);
		$criteria->compare('t.preheat_1_temperature', $this->preheat_1_temperature);
		$criteria->compare('t.preheat_1_time', $this->preheat_1_time);
		$criteria->compare('t.preheat_2_temperature', $this->preheat_2_temperature);
		$criteria->compare('t.preheat_2_time', $this->preheat_2_time);
		$criteria->compare('t.diffusion_temperature', $this->diffusion_temperature);
		$criteria->compare('t.diffusion_time', $this->diffusion_time);
		$criteria->compare('t.austenite_temperature', $this->austenite_temperature);
		$criteria->compare('t.austenite_time', $this->austenite_time);
		$criteria->compare('t.tempering_1_temperature', $this->tempering_1_temperature);
		$criteria->compare('t.tempering_1_time', $this->tempering_1_time);
		$criteria->compare('t.tempering_2_temperature', $this->tempering_2_temperature);
		$criteria->compare('t.tempering_2_time', $this->tempering_2_time);
		$criteria->compare('t.tempering_3_temperature', $this->tempering_3_temperature);
		$criteria->compare('t.tempering_3_time', $this->tempering_3_time);
		$criteria->compare('t.quenching_hardening', $this->quenching_hardening);
		$criteria->compare('t.quenching_vacuum', $this->quenching_vacuum);
		$criteria->compare('t.process_temperature', $this->process_temperature);
		$criteria->compare('t.process_time', $this->process_time);
		$criteria->compare('t.cooling_temperature_1', $this->cooling_temperature_1);
		$criteria->compare('t.cooling_time_1', $this->cooling_time_1);
		$criteria->compare('t.cooling_temperature_2', $this->cooling_temperature_2);
		$criteria->compare('t.cooling_time_2', $this->cooling_time_2);
		$criteria->compare('t.note', $this->note, true);
		$criteria->compare('t.hardness', $this->hardness);
		$criteria->compare('t.deformation', $this->deformation);
		$criteria->compare('t.cracked', $this->cracked);
		$criteria->compare('t.work_order_header_id', $this->work_order_header_id);
		$criteria->compare('t.nitriding_lot_id', $this->nitriding_lot_id);
		$criteria->compare('t.admin_id', $this->admin_id);
		$criteria->compare('t.is_random_sampling', $this->is_random_sampling);
		$criteria->compare('t.is_not_good', $this->is_not_good);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
