<?php

/**
 * @property integer $id
 * @property string $hardness
 * @property integer $certificate_header_id
 * @property integer $is_inactive
 *
 * @property CertificateHeader $certificateHeader
 */
class CertificateInspectionBase extends ActiveRecord
{
	public function tableName()
	{
		return 'tblkn_certificate_inspection';
	}

	public function rules()
	{
		return array(
			array('hardness, certificate_header_id', 'required'),
			array('certificate_header_id, is_inactive', 'numerical', 'integerOnly'=>true),
			array('hardness', 'length', 'max'=>255),
			// The following rule is used by search().
			array('id, hardness, certificate_header_id, is_inactive', 'safe', 'on'=>'search'),
		);
	}

	public function relations()
	{
		return array(
			'certificateHeader' => array(self::BELONGS_TO, 'CertificateHeader', 'certificate_header_id'),
		);
	}

	public function attributeLabels()
	{
		return array(
			'id' => 'ID',
			'hardness' => 'Hardness',
			'certificate_header_id' => 'Certificate Header',
			'is_inactive' => 'Is Inactive',
		);
	}

	public function search()
	{
		$criteria = new CDbCriteria;

		$criteria->compare('t.id', $this->id);
		$criteria->compare('t.hardness', $this->hardness, true);
		$criteria->compare('t.certificate_header_id', $this->certificate_header_id);
		$criteria->compare('t.is_inactive', $this->is_inactive);

		return new CActiveDataProvider($this, array(
			'criteria'=>$criteria,
		));
	}
}
