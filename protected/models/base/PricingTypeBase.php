<?php

/**
 * @property integer $id
 * @property string $name
 * @property integer $process_type_id
 * @property integer $is_by_weight
 * @property integer $is_inactive
 *
 * @property CustomerPricingType[] $customerPricingTypes
 * @property ProcessType $processType
 */
class PricingTypeBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblkn_pricing_type';
	}

	public function rules()
	{
		return array(
			array('name, process_type_id', 'required'),
			array('process_type_id, is_by_weight, is_inactive', 'numerical', 'integerOnly'=>true),
			array('name', 'length', 'max'=>255),
			// The following rule is used by search().
			array('id, name, process_type_id, is_by_weight, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'customerPricingTypes' => array(self::HAS_MANY, 'CustomerPricingType', 'pricing_type_id'),
			'processType' => array(self::BELONGS_TO, 'ProcessType', 'process_type_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'name' => 'Name',
			'process_type_id' => 'Process Type',
			'is_by_weight' => 'Is By Weight',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.name', $this->name, true);
		$criteria->compare('t.process_type_id', $this->process_type_id);
		$criteria->compare('t.is_by_weight', $this->is_by_weight);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
