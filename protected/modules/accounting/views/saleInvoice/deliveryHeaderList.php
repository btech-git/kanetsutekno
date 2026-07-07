<h1>List Delivery</h1>
<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'work-order-machining-grid',
    'dataProvider' => $deliveryHeaderDataProvider,
    'filter' => $deliveryHeader,
    'columns' => array(
        array(
            'name' => 'cn_ordinal',
            'header' => 'Pengiriman #',
            'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($deliveryHeader, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
            '<div style="display: inline-block"> &nbsp; /' . DeliveryHeader::CN_CONSTANT . '/ &nbsp; </div>' .
            '<div style="display: inline-block">' . CHtml::activeDropDownList($deliveryHeader, 'cn_month', array(1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'), array('empty' => '')) . '</div>' .
            '<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
            '<div style="display: inline-block">' . CHtml::activeTextField($deliveryHeader, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
            'value' => '$data->getCodeNumber(DeliveryHeader::CN_CONSTANT)',
            'htmlOptions' => array('style' => 'width: 300px'),
        ),
        array(
            'header' => 'Tanggal',
            'name' => 'date',
            'filter' => false, // CHtml::activeTextField($saleOrder, 'date'),
            'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", $data->date)',
        ),
//        array(
//            'header' => 'Sales Order #',
//            'value' => 'CHtml::encode($data->orderTransactionHeader->getCodeNumber(OrderTransactionHeader::CN_CONSTANT))',
//        ),
        array(
            'header' => 'Customer SJ #',
            'value' => 'CHtml::encode(CHtml::value($data, "orderTransactionHeader.orderReceiveHeader.customer_delivery_number"))',
        ),
        array(
            'header' => 'Customer Billing',
            'value' => 'CHtml::encode(CHtml::value($data, "orderTransactionHeader.customerIdBilling.company"))',
        ),
        array(
            'header' => 'PO Customer',
            'value' => 'CHtml::encode(CHtml::value($data, "orderTransactionHeader.reference_number"))',
        ),
        array(
            'header' => '',
            'type' => 'raw',
            'value' => 'CHtml::link("Create", array("create", "deliveryHeaderId"=>$data->id))',
            'htmlOptions' => array(
                'style' => 'text-align: center;'
            ),
        ),
    ),
));
?>
