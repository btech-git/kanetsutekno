<h1>List SPK</h1>
<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'work-order-machining-grid',
    'dataProvider' => $workOrderHeaderDataProvider,
    'filter' => $workOrderHeader,
    'columns' => array(
        array(
            'name' => 'cn_ordinal',
            'header' => 'Penawaran #',
            'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($workOrderHeader, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
            '<div style="display: inline-block"> &nbsp; /' . WorkOrderHeader::CN_CONSTANT . '/ &nbsp; </div>' .
            '<div style="display: inline-block">' . CHtml::activeDropDownList($workOrderHeader, 'cn_month', array(1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'), array('empty' => '')) . '</div>' .
            '<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
            '<div style="display: inline-block">' . CHtml::activeTextField($workOrderHeader, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
            'value' => '$data->getCodeNumber(WorkOrderHeader::CN_CONSTANT)',
            'htmlOptions' => array('style' => 'width: 300px'),
        ),
        array(
            'header' => 'Tanggal',
            'name' => 'date',
            'filter' => false, //CHtml::activeTextField($workOrderHeader, 'date'),
            'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", $data->date)',
        ),
		array(
            'header' => 'SO #',
            'filter' => '<div style="display: inline-block">' . CHtml::textField('CnOrdinal', $cnOrdinal, array('maxLength' => 4, 'size' => 2)) . '</div>' .
            '<div style="display: inline-block"> &nbsp; /' . SaleOrder::CN_CONSTANT . '/ &nbsp; </div>' .
            '<div style="display: inline-block">' . CHtml::dropDownList('CnMonth', $cnMonth, array(1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'), array('empty' => '')) . '</div>' .
            '<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
            '<div style="display: inline-block">' . CHtml::textField('CnYear', $cnYear, array('maxLength' => 2, 'size' => 2)) . '</div>',
            'value' => '$data->saleOrder->getCodeNumber(SaleOrder::CN_CONSTANT)',
            'htmlOptions' => array('style' => 'width: 300px'),
        ),
		array(
            'header' => 'Tanggal SO',
            'value' => 'CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::value($data, "saleOrder.date")))',
        ),
		array(
            'header' => 'Customer',
            'filter' => CHtml::textField('CustomerCompany', $customerCompany),
            'value' => '$data->saleOrder->customer->company',
        ),
		array(
            'header' => 'Salesman',
            'value' => '$data->saleOrder->customer->employeeIdSalesman->name',
        ),
		array(
            'header' => 'Customer SJ #',
            'value' => '$data->saleOrder->delivery_number_reference',
        ),
		array(
            'header' => 'Type',
            'value' => '$data->saleOrder->processType->name',
        ),        
        array(
            'header' => '',
            'type' => 'raw',
            'value' => 'CHtml::link("Create", array("create", "workOrderId"=>$data->id))',
            'htmlOptions' => array(
                'style' => 'text-align: center;'
            ),
        ),
    ),
));
?>
