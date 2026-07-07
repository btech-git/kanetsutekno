<?php

/**
 * @property integer $id
 * @property string $value
 * @property string $preheating_temperature
 * @property integer $preheating_time
 * @property integer $preheating_nitrogen
 * @property integer $preheating_carbon_dioxide
 * @property integer $preheating_ammonia
 * @property string $purging_beginning_temperature
 * @property integer $purging_beginning_time
 * @property integer $purging_beginning_nitrogen
 * @property integer $purging_beginning_carbon_dioxide
 * @property integer $purging_beginning_ammonia
 * @property string $nitriding_beginning_temperature
 * @property integer $nitriding_beginning_time
 * @property integer $nitriding_beginning_nitrogen
 * @property integer $nitriding_beginning_carbon_dioxide
 * @property integer $nitriding_beginning_ammonia
 * @property string $diffusion_temperature
 * @property integer $diffusion_time
 * @property integer $diffusion_nitrogen
 * @property integer $diffusion_carbon_dioxide
 * @property integer $diffusion_ammonia
 * @property string $nitriding_ending_temperature
 * @property integer $nitriding_ending_time
 * @property integer $nitriding_ending_nitrogen
 * @property integer $nitriding_ending_carbon_dioxide
 * @property integer $nitriding_ending_ammonia
 * @property string $purging_ending_temperature
 * @property integer $purging_ending_time
 * @property integer $purging_ending_nitrogen
 * @property integer $purging_ending_carbon_dioxide
 * @property integer $purging_ending_ammonia
 * @property string $cooling_temperature
 * @property integer $cooling_time
 * @property integer $cooling_nitrogen
 * @property integer $cooling_carbon_dioxide
 * @property integer $cooling_ammonia
 * @property integer $is_inactive
 *
 * @property SaleOrder[] $saleOrders
 * @property WorkOrderHeader[] $workOrderHeaders
 */
class NitridingDepthBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblkn_nitriding_depth';
	}

	public function rules()
	{
		return array(
			array('preheating_temperature, purging_beginning_temperature, nitriding_beginning_temperature, diffusion_temperature, nitriding_ending_temperature, purging_ending_temperature, cooling_temperature', 'required'),
			array('preheating_time, preheating_nitrogen, preheating_carbon_dioxide, preheating_ammonia, purging_beginning_time, purging_beginning_nitrogen, purging_beginning_carbon_dioxide, purging_beginning_ammonia, nitriding_beginning_time, nitriding_beginning_nitrogen, nitriding_beginning_carbon_dioxide, nitriding_beginning_ammonia, diffusion_time, diffusion_nitrogen, diffusion_carbon_dioxide, diffusion_ammonia, nitriding_ending_time, nitriding_ending_nitrogen, nitriding_ending_carbon_dioxide, nitriding_ending_ammonia, purging_ending_time, purging_ending_nitrogen, purging_ending_carbon_dioxide, purging_ending_ammonia, cooling_time, cooling_nitrogen, cooling_carbon_dioxide, cooling_ammonia, is_inactive', 'numerical', 'integerOnly'=>true),
			array('value', 'length', 'max'=>10),
			array('preheating_temperature, purging_beginning_temperature, nitriding_beginning_temperature, diffusion_temperature, nitriding_ending_temperature, purging_ending_temperature, cooling_temperature', 'length', 'max'=>20),
			// The following rule is used by search().
			array('id, value, preheating_temperature, preheating_time, preheating_nitrogen, preheating_carbon_dioxide, preheating_ammonia, purging_beginning_temperature, purging_beginning_time, purging_beginning_nitrogen, purging_beginning_carbon_dioxide, purging_beginning_ammonia, nitriding_beginning_temperature, nitriding_beginning_time, nitriding_beginning_nitrogen, nitriding_beginning_carbon_dioxide, nitriding_beginning_ammonia, diffusion_temperature, diffusion_time, diffusion_nitrogen, diffusion_carbon_dioxide, diffusion_ammonia, nitriding_ending_temperature, nitriding_ending_time, nitriding_ending_nitrogen, nitriding_ending_carbon_dioxide, nitriding_ending_ammonia, purging_ending_temperature, purging_ending_time, purging_ending_nitrogen, purging_ending_carbon_dioxide, purging_ending_ammonia, cooling_temperature, cooling_time, cooling_nitrogen, cooling_carbon_dioxide, cooling_ammonia, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'saleOrders' => array(self::HAS_MANY, 'SaleOrder', 'nitriding_depth_id'),
			'workOrderHeaders' => array(self::HAS_MANY, 'WorkOrderHeader', 'nitriding_depth_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'value' => 'Value',
			'preheating_temperature' => 'Preheating Temperature',
			'preheating_time' => 'Preheating Time',
			'preheating_nitrogen' => 'Preheating Nitrogen',
			'preheating_carbon_dioxide' => 'Preheating Carbon Dioxide',
			'preheating_ammonia' => 'Preheating Ammonia',
			'purging_beginning_temperature' => 'Purging Beginning Temperature',
			'purging_beginning_time' => 'Purging Beginning Time',
			'purging_beginning_nitrogen' => 'Purging Beginning Nitrogen',
			'purging_beginning_carbon_dioxide' => 'Purging Beginning Carbon Dioxide',
			'purging_beginning_ammonia' => 'Purging Beginning Ammonia',
			'nitriding_beginning_temperature' => 'Nitriding Beginning Temperature',
			'nitriding_beginning_time' => 'Nitriding Beginning Time',
			'nitriding_beginning_nitrogen' => 'Nitriding Beginning Nitrogen',
			'nitriding_beginning_carbon_dioxide' => 'Nitriding Beginning Carbon Dioxide',
			'nitriding_beginning_ammonia' => 'Nitriding Beginning Ammonia',
			'diffusion_temperature' => 'Diffusion Temperature',
			'diffusion_time' => 'Diffusion Time',
			'diffusion_nitrogen' => 'Diffusion Nitrogen',
			'diffusion_carbon_dioxide' => 'Diffusion Carbon Dioxide',
			'diffusion_ammonia' => 'Diffusion Ammonia',
			'nitriding_ending_temperature' => 'Nitriding Ending Temperature',
			'nitriding_ending_time' => 'Nitriding Ending Time',
			'nitriding_ending_nitrogen' => 'Nitriding Ending Nitrogen',
			'nitriding_ending_carbon_dioxide' => 'Nitriding Ending Carbon Dioxide',
			'nitriding_ending_ammonia' => 'Nitriding Ending Ammonia',
			'purging_ending_temperature' => 'Purging Ending Temperature',
			'purging_ending_time' => 'Purging Ending Time',
			'purging_ending_nitrogen' => 'Purging Ending Nitrogen',
			'purging_ending_carbon_dioxide' => 'Purging Ending Carbon Dioxide',
			'purging_ending_ammonia' => 'Purging Ending Ammonia',
			'cooling_temperature' => 'Cooling Temperature',
			'cooling_time' => 'Cooling Time',
			'cooling_nitrogen' => 'Cooling Nitrogen',
			'cooling_carbon_dioxide' => 'Cooling Carbon Dioxide',
			'cooling_ammonia' => 'Cooling Ammonia',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.value', $this->value, true);
		$criteria->compare('t.preheating_temperature', $this->preheating_temperature, true);
		$criteria->compare('t.preheating_time', $this->preheating_time);
		$criteria->compare('t.preheating_nitrogen', $this->preheating_nitrogen);
		$criteria->compare('t.preheating_carbon_dioxide', $this->preheating_carbon_dioxide);
		$criteria->compare('t.preheating_ammonia', $this->preheating_ammonia);
		$criteria->compare('t.purging_beginning_temperature', $this->purging_beginning_temperature, true);
		$criteria->compare('t.purging_beginning_time', $this->purging_beginning_time);
		$criteria->compare('t.purging_beginning_nitrogen', $this->purging_beginning_nitrogen);
		$criteria->compare('t.purging_beginning_carbon_dioxide', $this->purging_beginning_carbon_dioxide);
		$criteria->compare('t.purging_beginning_ammonia', $this->purging_beginning_ammonia);
		$criteria->compare('t.nitriding_beginning_temperature', $this->nitriding_beginning_temperature, true);
		$criteria->compare('t.nitriding_beginning_time', $this->nitriding_beginning_time);
		$criteria->compare('t.nitriding_beginning_nitrogen', $this->nitriding_beginning_nitrogen);
		$criteria->compare('t.nitriding_beginning_carbon_dioxide', $this->nitriding_beginning_carbon_dioxide);
		$criteria->compare('t.nitriding_beginning_ammonia', $this->nitriding_beginning_ammonia);
		$criteria->compare('t.diffusion_temperature', $this->diffusion_temperature, true);
		$criteria->compare('t.diffusion_time', $this->diffusion_time);
		$criteria->compare('t.diffusion_nitrogen', $this->diffusion_nitrogen);
		$criteria->compare('t.diffusion_carbon_dioxide', $this->diffusion_carbon_dioxide);
		$criteria->compare('t.diffusion_ammonia', $this->diffusion_ammonia);
		$criteria->compare('t.nitriding_ending_temperature', $this->nitriding_ending_temperature, true);
		$criteria->compare('t.nitriding_ending_time', $this->nitriding_ending_time);
		$criteria->compare('t.nitriding_ending_nitrogen', $this->nitriding_ending_nitrogen);
		$criteria->compare('t.nitriding_ending_carbon_dioxide', $this->nitriding_ending_carbon_dioxide);
		$criteria->compare('t.nitriding_ending_ammonia', $this->nitriding_ending_ammonia);
		$criteria->compare('t.purging_ending_temperature', $this->purging_ending_temperature, true);
		$criteria->compare('t.purging_ending_time', $this->purging_ending_time);
		$criteria->compare('t.purging_ending_nitrogen', $this->purging_ending_nitrogen);
		$criteria->compare('t.purging_ending_carbon_dioxide', $this->purging_ending_carbon_dioxide);
		$criteria->compare('t.purging_ending_ammonia', $this->purging_ending_ammonia);
		$criteria->compare('t.cooling_temperature', $this->cooling_temperature, true);
		$criteria->compare('t.cooling_time', $this->cooling_time);
		$criteria->compare('t.cooling_nitrogen', $this->cooling_nitrogen);
		$criteria->compare('t.cooling_carbon_dioxide', $this->cooling_carbon_dioxide);
		$criteria->compare('t.cooling_ammonia', $this->cooling_ammonia);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
