<?php
$this->breadcrumbs = array(
    'Order Receive' => array('create'),
    'View',
);
?>

<style>
    table
    {
        margin-bottom: 0px;
    }
</style>

<h1>Penerimaan Material View</h1>
<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $orderReceive,
    'attributes' => array(
        array(
            'label' => 'Penerimaan Material #',
            'value' => $orderReceive->getCodeNumber(OrderReceiveHeader::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($orderReceive, 'date'))),
        ),
        array(
            'label' => 'Customer',
            'value' => CHtml::encode(CHtml::value($orderReceive, 'customer.company')),
        ),
        array(
            'label' => 'SJ Customer #',
            'value' => CHtml::encode(CHtml::value($orderReceive, 'customer_delivery_number')),
        ),
        array(
            'label' => 'Catatan',
            'value' => CHtml::encode(CHtml::value($orderReceive, 'note')),
        ),
    ),
));
?>

<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'order-receiv-detail-grid',
    'dataProvider' => $detailsDataProvider,
    'htmlOptions' => array(
        'margin' => '0px'
    ),
    'columns' => array(
        array(
            'header' => 'Nama Barang',
            'value' => 'CHtml::value($data, "item_name")',
        ),        
        array(
            'header' => 'Material',
            'value' => 'CHtml::value($data, "materialEquivalent.material.name")',
        ),        
        array(
            'header' => 'Jenis Proses',
            'value' => 'CHtml::value($data, "processType.name")',
        ), 
        array(
            'header' => 'HRC',
            'value' => 'CHtml::value($data, "material_hardness")',
        ),  
        array(
            'header' => 'Dimensi',
            'value' => 'CHtml::value($data, "dimension")',
        ),         
        array(
            'header' => 'Berat (kg)',
            'value' => 'number_format(CHtml::encode(CHtml::value($data, "weight")), 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
        array(
            'header' => 'Quantity (rol)',
            'value' => 'number_format(CHtml::encode(CHtml::value($data, "quantity")))',
            'htmlOptions' => array(
                'style' => 'text-align: center; width: 10%',
            ),
        ),
        array(
            'header' => 'Satuan',
            'value' => 'CHtml::encode(CHtml::value($data, "unit.name"))',
        ),        
    ),
));
?>

<table>
    <tr style="background-color: skyblue">
        <td style="text-align: right; width: 58%; font-weight: bold">Total:</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($orderReceive, 'totalWeight')))); ?>
        </td>
        <td style="text-align: center; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::encode(CHtml::value($orderReceive, 'totalQuantity')))); ?>
        </td>
        <td style="width: 10%">&nbsp;</td>
    </tr>

</table>

<br />

<br />
<div id="link">
    <?php echo CHtml::link('Create', array('create')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Edit', array('update', 'id' => $orderReceive->id)); ?>
    <?php echo CHtml::link('Print', array('memo', 'id' => $orderReceive->id), array('target' => '_blank')); ?>
</div>