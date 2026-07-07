<?php

/**
 * @property integer $id
 * @property string $item_name
 * @property string $material_name
 * @property string $dimension
 * @property string $weight
 * @property integer $quantity
 * @property string $material_hardness
 * @property integer $order_receive_header_id
 * @property integer $unit_id
 * @property integer $process_type_id
 * @property integer $is_processed
 * @property integer $is_inactive
 *
 * @property OrderReceiveHeader $orderReceiveHeader
 * @property Unit $unit
 * @property ProcessType $processType
 * @property OrderTransactionDetail[] $orderTransactionDetails
 * @property SaleOrderReceive[] $saleOrderReceives
 */
class OrderReceiveDetailBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblkn_order_receive_detail';
	}

	public function rules()
	{
		return array(
			array('item_name, material_name, order_receive_header_id, unit_id, process_type_id', 'required'),
			array('quantity, order_receive_header_id, unit_id, process_type_id, is_processed, is_inactive', 'numerical', 'integerOnly'=>true),
			array('item_name, material_name', 'length', 'max'=>255),
			array('dimension, material_hardness', 'length', 'max'=>20),
			array('weight', 'length', 'max'=>10),
			// The following rule is used by search().
			array('id, item_name, material_name, dimension, weight, quantity, material_hardness, order_receive_header_id, unit_id, process_type_id, is_processed, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'orderReceiveHeader' => array(self::BELONGS_TO, 'OrderReceiveHeader', 'order_receive_header_id'),
			'unit' => array(self::BELONGS_TO, 'Unit', 'unit_id'),
			'processType' => array(self::BELONGS_TO, 'ProcessType', 'process_type_id'),
			'orderTransactionDetails' => array(self::HAS_MANY, 'OrderTransactionDetail', 'order_receive_detail_id'),
			'saleOrderReceives' => array(self::HAS_MANY, 'SaleOrderReceive', 'order_receive_detail_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'item_name' => 'Item Name',
			'material_name' => 'Material Name',
			'dimension' => 'Dimension',
			'weight' => 'Weight',
			'quantity' => 'Quantity',
			'material_hardness' => 'Material Hardness',
			'order_receive_header_id' => 'Order Receive Header',
			'unit_id' => 'Unit',
			'process_type_id' => 'Process Type',
			'is_processed' => 'Is Processed',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.item_name', $this->item_name, true);
		$criteria->compare('t.material_name', $this->material_name, true);
		$criteria->compare('t.dimension', $this->dimension, true);
		$criteria->compare('t.weight', $this->weight, true);
		$criteria->compare('t.quantity', $this->quantity);
		$criteria->compare('t.material_hardness', $this->material_hardness, true);
		$criteria->compare('t.order_receive_header_id', $this->order_receive_header_id);
		$criteria->compare('t.unit_id', $this->unit_id);
		$criteria->compare('t.process_type_id', $this->process_type_id);
		$criteria->compare('t.is_processed', $this->is_processed);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
