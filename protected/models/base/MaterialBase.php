<?php

/**
 * @property integer $id
 * @property string $name
 * @property integer $diffusion_temperature
 * @property integer $austenite_temperature
 * @property string $process_temperature
 * @property integer $process_time
 * @property string $cooling_temperature_1
 * @property integer $cooling_time_1
 * @property string $cooling_temperature_2
 * @property integer $cooling_time_2
 * @property integer $type
 * @property integer $is_inactive
 *
 * @property BatchProcessDetail[] $batchProcessDetails
 * @property MaterialEquivalent[] $materialEquivalents
 * @property MaterialHardness[] $materialHardnesses
 * @property MaterialThickness[] $materialThicknesses
 */
class MaterialBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblkn_material';
	}

	public function rules()
	{
		return array(
			array('name', 'required'),
			array('diffusion_temperature, austenite_temperature, process_time, cooling_time_1, cooling_time_2, type, is_inactive', 'numerical', 'integerOnly'=>true),
			array('name', 'length', 'max'=>60),
			array('process_temperature, cooling_temperature_1, cooling_temperature_2', 'length', 'max'=>20),
			// The following rule is used by search().
			array('id, name, diffusion_temperature, austenite_temperature, process_temperature, process_time, cooling_temperature_1, cooling_time_1, cooling_temperature_2, cooling_time_2, type, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'batchProcessDetails' => array(self::HAS_MANY, 'BatchProcessDetail', 'material_id'),
			'materialEquivalents' => array(self::HAS_MANY, 'MaterialEquivalent', 'material_id'),
			'materialHardnesses' => array(self::HAS_MANY, 'MaterialHardness', 'material_id'),
			'materialThicknesses' => array(self::HAS_MANY, 'MaterialThickness', 'material_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'name' => 'Name',
			'diffusion_temperature' => 'Diffusion Temperature',
			'austenite_temperature' => 'Austenite Temperature',
			'process_temperature' => 'Process Temperature',
			'process_time' => 'Process Time',
			'cooling_temperature_1' => 'Cooling Temperature 1',
			'cooling_time_1' => 'Cooling Time 1',
			'cooling_temperature_2' => 'Cooling Temperature 2',
			'cooling_time_2' => 'Cooling Time 2',
			'type' => 'Type',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.name', $this->name, true);
		$criteria->compare('t.diffusion_temperature', $this->diffusion_temperature);
		$criteria->compare('t.austenite_temperature', $this->austenite_temperature);
		$criteria->compare('t.process_temperature', $this->process_temperature, true);
		$criteria->compare('t.process_time', $this->process_time);
		$criteria->compare('t.cooling_temperature_1', $this->cooling_temperature_1, true);
		$criteria->compare('t.cooling_time_1', $this->cooling_time_1);
		$criteria->compare('t.cooling_temperature_2', $this->cooling_temperature_2, true);
		$criteria->compare('t.cooling_time_2', $this->cooling_time_2);
		$criteria->compare('t.type', $this->type);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
