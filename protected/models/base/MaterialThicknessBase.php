<?php

/**
 * @property integer $id
 * @property integer $thickness
 * @property integer $preheat_650
 * @property integer $preheat_850
 * @property integer $austenite
 * @property integer $quenching_hardening
 * @property integer $quenching_vacuum
 * @property integer $tempering_1
 * @property integer $tempering_2
 * @property integer $diffusion
 * @property integer $material_id
 * @property integer $is_inactive
 *
 * @property Material $material
 * @property SaleOrder[] $saleOrders
 */
class MaterialThicknessBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblkn_material_thickness';
	}

	public function rules()
	{
		return array(
			array('thickness, material_id', 'required'),
			array('thickness, preheat_650, preheat_850, austenite, quenching_hardening, quenching_vacuum, tempering_1, tempering_2, diffusion, material_id, is_inactive', 'numerical', 'integerOnly'=>true),
			// The following rule is used by search().
			array('id, thickness, preheat_650, preheat_850, austenite, quenching_hardening, quenching_vacuum, tempering_1, tempering_2, diffusion, material_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'material' => array(self::BELONGS_TO, 'Material', 'material_id'),
			'saleOrders' => array(self::HAS_MANY, 'SaleOrder', 'material_thickness_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'thickness' => 'Thickness',
			'preheat_650' => 'Preheat 650',
			'preheat_850' => 'Preheat 850',
			'austenite' => 'Austenite',
			'quenching_hardening' => 'Quenching Hardening',
			'quenching_vacuum' => 'Quenching Vacuum',
			'tempering_1' => 'Tempering 1',
			'tempering_2' => 'Tempering 2',
			'diffusion' => 'Diffusion',
			'material_id' => 'Material',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.thickness', $this->thickness);
		$criteria->compare('t.preheat_650', $this->preheat_650);
		$criteria->compare('t.preheat_850', $this->preheat_850);
		$criteria->compare('t.austenite', $this->austenite);
		$criteria->compare('t.quenching_hardening', $this->quenching_hardening);
		$criteria->compare('t.quenching_vacuum', $this->quenching_vacuum);
		$criteria->compare('t.tempering_1', $this->tempering_1);
		$criteria->compare('t.tempering_2', $this->tempering_2);
		$criteria->compare('t.diffusion', $this->diffusion);
		$criteria->compare('t.material_id', $this->material_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
