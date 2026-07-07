<?php
$this->breadcrumbs = array(
    'Process Tempering 1' => array('create'),
    'View',
);
?>

<style>
    table
    {
        margin-bottom: 0px;
    }
</style>

<h1>Process Tempering 1 View<?php //echo $this->id . '/' . $this->action->id;        ?></h1>
<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $processTempering1,
    'attributes' => array(
        array(
            'label' => 'Tempering 1 #',
            'value' => $processTempering1->getCodeNumber(ProcessTempering1Header::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($processTempering1, 'date'))),
        ),
        array(
            'label' => 'Note',
            'value' => $processTempering1->note,
        ),        
    ),
));
?>

<br />

<?php
$this->widget('zii.widgets.grid.CGridView', array(
    'id' => 'process-tempering-1-detail-grid',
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
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($processTempering1, 'totalWeight'))); ?>
        </td>
    </tr>

</table>

<br />

<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center" colspan="2">Preheat 1</th>
    </tr>
    <tr style="background-color: azure">
        <td>Temp</td>
        <td style="border-left: 1px solid">
            <?php echo CHtml::encode(CHtml::value($processTempering1, 'temperature')); ?>
        </td>                
    </tr>
    <tr style="background-color: azure">
        <td>Holding Time</td>
        <td style="border-left: 1px solid">
            <?php echo CHtml::encode(CHtml::value($processTempering1, 'holding_time')); ?>
        </td>               
    </tr>
    <tr style="background-color: azure">
        <td>Machine</td>
        <td style="border-left: 1px solid">  
            <?php echo CHtml::encode(CHtml::value($processTempering1, "machine.name")); ?>
        </td>
    </tr>
    <tr style="background-color: azure">
        <td>Time Start</td>
        <td style="border-left: 1px solid">
            <?php echo CHtml::encode(CHtml::value($processTempering1, 'start_time')); ?>
        </td>              
    </tr>
    <tr style="background-color: azure">
        <td>Time Finish</td>
        <td style="border-left: 1px solid">
            <?php echo CHtml::encode(CHtml::value($processTempering1, 'finish_time')); ?>
        </td>
    </tr>
    <tr style="background-color: azure">
        <td>Date</td>
        <td style="border-left: 1px solid">
            <?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::value($processTempering1, 'date_processing'))); ?>
        </td>
    </tr>
    <tr style="background-color: azure">
        <td>Operator</td>
        <td style="border-left: 1px solid">  
            <?php echo CHtml::encode(CHtml::value($processTempering1, "employee.name")); ?>
        </td>
    </tr>
</table>

<br />

<div id="link">
    <?php echo CHtml::link('Create', array('create')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Edit', array('update', 'id' => $processTempering1->id)); ?>
    <?php //echo CHtml::link('Print', array('memo', 'id' => $processTempering1->id), array('target' => '_blank')); ?>
</div>
