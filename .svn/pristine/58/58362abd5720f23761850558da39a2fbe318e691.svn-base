<?php
$this->breadcrumbs = array(
    'Process Tempering 2' => array('create'),
    'View',
);
?>

<style>
    table
    {
        margin-bottom: 0px;
    }
</style>

<h2>Process Tempering 2 View<?php //echo $this->id . '/' . $this->action->id;        ?></h2>
<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $processTempering2,
    'attributes' => array(
        array(
            'label' => 'Tempering 2 #',
            'value' => $processTempering2->getCodeNumber(ProcessTempering2Header::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::value($processTempering2, 'date'))),
        ),
        array(
            'label' => 'Note',
            'value' => $processTempering2->note,
        ),        
    ),
));
?>

<br />

<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'process-tempering-2-detail-grid',
    'dataProvider' => $detailsDataProvider,
    'columns' => array(
        array(
            'header' => 'Perintah Kerja #',
            'value' => '$data->workOrderHeader->getCodeNumber(WorkOrderHeader::CN_CONSTANT)',
        ),
        array(
            'header' => 'Tanggal',
            'filter' => false, //CHtml::textField('Date', $date),
            'value' => 'CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::value($data, "workOrderHeader.date")))',
            'htmlOptions' => array('style' => 'width: 100px'),
        ),
        'workOrderHeader.saleOrder.materialEquivalent.material.name: Material',
        'workOrderHeader.saleOrder.customer.company: Customer',
        array(
            'header' => 'Berat',
            'value' => 'number_format($data->weight, 2)',
            'htmlOptions' => array(
                'style' => 'text-align: right',
            ),
        ),
    ),
));
?>  

<table>
    <tr style="background-color: skyblue">
        <td style="text-align: right; width: 70%; font-weight: bold">Total KG:</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($processTempering2, 'totalWeight'))); ?>
        </td>
    </tr>

</table>

<br />

<table style="border: 2px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center" colspan="2">Preheat 2</th>
    </tr>
    <tr style="background-color: azure">
        <td>Temp</td>
        <td style="border-left: 2px solid">
            <?php echo CHtml::encode(CHtml::value($processTempering2, 'temperature')); ?>
        </td>                
    </tr>
    <tr style="background-color: azure">
        <td>Holding Time</td>
        <td style="border-left: 2px solid">
            <?php echo CHtml::encode(CHtml::value($processTempering2, 'holding_time')); ?>
        </td>               
    </tr>
    <tr style="background-color: azure">
        <td>Machine</td>
        <td style="border-left: 2px solid">  
            <?php echo CHtml::encode(CHtml::value($processTempering2, "machine.name")); ?>
        </td>
    </tr>
    <tr style="background-color: azure">
        <td>Time Start</td>
        <td style="border-left: 2px solid">
            <?php echo CHtml::encode(CHtml::value($processTempering2, 'start_time')); ?>
        </td>              
    </tr>
    <tr style="background-color: azure">
        <td>Time Finish</td>
        <td style="border-left: 2px solid">
            <?php echo CHtml::encode(CHtml::value($processTempering2, 'finish_time')); ?>
        </td>
    </tr>
    <tr style="background-color: azure">
        <td>Date</td>
        <td style="border-left: 2px solid">
            <?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::value($processTempering2, 'date_processing'))); ?>
        </td>
    </tr>
    <tr style="background-color: azure">
        <td>Operator</td>
        <td style="border-left: 2px solid">  
            <?php echo CHtml::encode(CHtml::value($processTempering2, "employee.name")); ?>
        </td>
    </tr>
</table>

<br />

<div id="link">
    <?php echo CHtml::link('Create', array('create')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Edit', array('update', 'id' => $processTempering2->id)); ?>
    <?php //echo CHtml::link('Print', array('memo', 'id' => $processTempering2->id), array('target' => '_blank')); ?>
</div>
