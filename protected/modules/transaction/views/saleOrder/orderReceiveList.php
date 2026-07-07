<h1>List Order Receive</h1>
<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'order-receive-grid',
    'dataProvider' => $orderReceiveDataProvider,
    'filter' => $orderReceive,
    'columns' => array(
        array(
            'name' => 'cn_ordinal',
            'header' => 'Order Receive #',
            'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($orderReceive, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
            '<div style="display: inline-block"> &nbsp; /' . OrderReceiveHeader::CN_CONSTANT . '/ &nbsp; </div>' .
            '<div style="display: inline-block">' . CHtml::activeDropDownList($orderReceive, 'cn_month', array(1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'), array('empty' => '')) . '</div>' .
            '<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
            '<div style="display: inline-block">' . CHtml::activeTextField($orderReceive, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
            'value' => '$data->getCodeNumber(OrderReceiveHeader::CN_CONSTANT)',
            'htmlOptions' => array('style' => 'width: 300px'),
        ),
        array(
            'header' => 'Tanggal',
            'name' => 'date',
            'filter' => false, // CHtml::activeTextField($orderReceive, 'date'),
            'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", $data->date)',
        ),
        array(
            'name' => 'customer_id',
            'filter' => CHtml::textField('CustomerCompany', $customerCompany, array('maxLength' => 60, 'size' => 10)),
            'value' => 'CHtml::value($data, "customer.company")',
        ),
        array(
            'header' => 'Customer SJ #',
            'name' => 'customer_delivery_number',
            'value' => '$data->customer_delivery_number',
        ),
        array(
            'header' => '',
            'type' => 'raw',
            'value' => 'CHtml::link("Create", array("create", "orderReceiveId"=>$data->id))',
            'htmlOptions' => array(
                'style' => 'text-align: center;'
            ),
        ),
    ),
));
?>
