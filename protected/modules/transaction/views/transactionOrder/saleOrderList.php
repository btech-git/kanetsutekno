<h1>List Order Sheet</h1>
<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'work-order-machining-grid',
    'dataProvider' => $saleOrderDataProvider,
    'filter' => $saleOrder,
    'columns' => array(
        array(
            'name' => 'cn_ordinal',
            'header' => 'Order Sheet #',
            'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($saleOrder, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
            '<div style="display: inline-block"> &nbsp; /' . SaleOrder::CN_CONSTANT . '/ &nbsp; </div>' .
            '<div style="display: inline-block">' . CHtml::activeDropDownList($saleOrder, 'cn_month', array(1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'), array('empty' => '')) . '</div>' .
            '<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
            '<div style="display: inline-block">' . CHtml::activeTextField($saleOrder, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
            'value' => '$data->getCodeNumber(SaleOrder::CN_CONSTANT)',
            'htmlOptions' => array('style' => 'width: 300px'),
        ),
        array(
            'header' => 'Tanggal',
            'name' => 'date',
            'filter' => false, // CHtml::activeTextField($saleOrder, 'date'),
            'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", $data->date)',
        ),
        array(
            'header' => 'Customer SJ #',
            'name' => 'delivery_number_reference',
            'value' => '$data->delivery_number_reference',
        ),
        array(
            'header' => 'Nama Part',
            'name' => 'part_name_1',
            'value' => '$data->part_name_1',
        ),
        array(
            'header' => 'Nama Material',
            'name' => 'material_equivalent_id',
            'filter' => false,
            'value' => '$data->materialEquivalent->material->name',
        ),
        array(
            'name' => 'customer_id',
            'filter' => CHtml::textField('CustomerCompany', $customerCompany, array('maxLength' => 60, 'size' => 10)),
            'value' => 'CHtml::value($data, "customer.company")',
        ),
        array(
            'header' => 'Type',
            'name' => 'material_equivalent_id',
            'filter' => false,
            'value' => '$data->processType->name',
        ),
        array(
            'header' => '',
            'type' => 'raw',
            'value' => 'CHtml::link("Create", array("create", "saleOrderId"=>$data->id))',
            'htmlOptions' => array(
                'style' => 'text-align: center;'
            ),
        ),
    ),
));
?>
