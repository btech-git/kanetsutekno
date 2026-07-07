<?php

/**
 * @property integer $id
 * @property string $code
 * @property string $name
 * @property string $purchase_price
 * @property integer $minimum_stock
 * @property integer $product_category_id
 * @property integer $unit_id
 * @property integer $account_id_purchase
 * @property integer $is_inactive
 *
 * @property ProductCategory $productCategory
 * @property Unit $unit
 * @property Account $accountIdPurchase
 */
class ProductBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblkn_product';
	}

	public function rules()
	{
		return array(
			array('name, product_category_id, unit_id', 'required'),
			array('minimum_stock, product_category_id, unit_id, account_id_purchase, is_inactive', 'numerical', 'integerOnly'=>true),
			array('code, name', 'length', 'max'=>255),
			array('purchase_price', 'length', 'max'=>18),
			// The following rule is used by search().
			array('id, code, name, purchase_price, minimum_stock, product_category_id, unit_id, account_id_purchase, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'productCategory' => array(self::BELONGS_TO, 'ProductCategory', 'product_category_id'),
			'unit' => array(self::BELONGS_TO, 'Unit', 'unit_id'),
			'accountIdPurchase' => array(self::BELONGS_TO, 'Account', 'account_id_purchase'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'code' => 'Code',
			'name' => 'Name',
			'purchase_price' => 'Purchase Price',
			'minimum_stock' => 'Minimum Stock',
			'product_category_id' => 'Product Category',
			'unit_id' => 'Unit',
			'account_id_purchase' => 'Account Id Purchase',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.code', $this->code, true);
		$criteria->compare('t.name', $this->name, true);
		$criteria->compare('t.purchase_price', $this->purchase_price, true);
		$criteria->compare('t.minimum_stock', $this->minimum_stock);
		$criteria->compare('t.product_category_id', $this->product_category_id);
		$criteria->compare('t.unit_id', $this->unit_id);
		$criteria->compare('t.account_id_purchase', $this->account_id_purchase);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
