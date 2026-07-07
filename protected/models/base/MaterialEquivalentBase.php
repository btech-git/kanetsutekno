<?php

/**
 * @property integer $id
 * @property string $name
 * @property integer $material_id
 * @property integer $is_inactive
 *
 * @property Material $material
 * @property SaleOrder[] $saleOrders
 */
class MaterialEquivalentBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblkn_material_equivalent';
	}

	public function rules()
	{
		return array(
			array('name, material_id', 'required'),
			array('material_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('name', 'length', 'max'=>60),
			// The following rule is used by search().
			array('id, name, material_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'material' => array(self::BELONGS_TO, 'Material', 'material_id'),
			'saleOrders' => array(self::HAS_MANY, 'SaleOrder', 'material_equivalent_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'name' => 'Name',
			'material_id' => 'Material',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.name', $this->name, true);
		$criteria->compare('t.material_id', $this->material_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
