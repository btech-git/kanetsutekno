<?php

/**
 * @property integer $id
 * @property string $hardness
 * @property integer $tempering_1
 * @property integer $tempering_2
 * @property integer $material_id
 * @property integer $is_inactive
 *
 * @property Material $material
 * @property WorkOrderHeader[] $workOrderHeaders
 */
class MaterialHardnessBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblkn_material_hardness';
	}

	public function rules()
	{
		return array(
			array('hardness, tempering_1, tempering_2, material_id', 'required'),
			array('tempering_1, tempering_2, material_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('hardness', 'length', 'max'=>255),
			// The following rule is used by search().
			array('id, hardness, tempering_1, tempering_2, material_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'material' => array(self::BELONGS_TO, 'Material', 'material_id'),
			'workOrderHeaders' => array(self::HAS_MANY, 'WorkOrderHeader', 'material_hardness_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'hardness' => 'Hardness',
			'tempering_1' => 'Tempering 1',
			'tempering_2' => 'Tempering 2',
			'material_id' => 'Material',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.hardness', $this->hardness, true);
		$criteria->compare('t.tempering_1', $this->tempering_1);
		$criteria->compare('t.tempering_2', $this->tempering_2);
		$criteria->compare('t.material_id', $this->material_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
