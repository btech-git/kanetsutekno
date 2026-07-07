<?php
$this->breadcrumbs = array(
    'ProcessHeader' => array('batchProcessList'),
    'View',
);
?>

<style>
    table
    {
        margin-bottom: 0px;
    }
</style>

<h1>Process Heating View<?php //echo $this->id . '/' . $this->action->id;        ?></h1>
<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $processHeating,
    'attributes' => array(
        array(
            'label' => 'Heating #',
            'value' => $processHeating->getCodeNumber(ProcessHeating::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::value($processHeating, 'date'))),
        ),
        array(
            'label' => 'Batch #',
            'value' => $processHeating->batchProcessHeader->getCodeNumber(BatchProcessHeader::CN_CONSTANT),
        ),
//        array(
//            'label' => 'Jenis Proses',
//            'value' => $processHeating->batchProcessHeader->processType->name,
//        ),
        array(
            'label' => 'Berat',
            'value' => $processHeating->batchProcessHeader->weight,
        ),
        array(
            'label' => 'Note',
            'value' => $processHeating->note,
        ),        
    ),
));
?>

<hr />

<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center" colspan="2">Preheat 1</th>
        <th style="text-align: center" colspan="2">Preheat 2</th>
        <th style="text-align: center" colspan="2">Austenitizing</th>
    </tr>
    <tr style="background-color: azure">
        <td>Temp</td>
        <td style="border-right: 1px solid">
            <?php echo CHtml::encode(CHtml::value($processHeating, 'preheat_1_temperature')); ?>
        </td>
        <td>Temp</td>            
        <td style="border-right: 1px solid">
            <?php echo CHtml::encode(CHtml::value($processHeating, 'preheat_2_temperature')); ?>
        </td>
        <td>Temp</td> 
        <td>
            <?php echo CHtml::encode(CHtml::value($processHeating, 'austenitizing_temperature')); ?>
        </td>                 
    </tr>
    <tr style="background-color: azure">
        <td>Holding Time</td>
        <td style="border-right: 1px solid">
            <?php echo CHtml::encode(CHtml::value($processHeating, 'preheat_1_holding_time')); ?>
        </td>
        <td>Holding Time</td>            
        <td style="border-right: 1px solid">
            <?php echo CHtml::encode(CHtml::value($processHeating, 'preheat_2_holding_time')); ?>
        </td>
        <td>Holding Time</td> 
        <td>
            <?php echo CHtml::encode(CHtml::value($processHeating, 'austenitizing_holding_time')); ?>
        </td>                 
    </tr>
    <tr style="background-color: azure">
        <td>Machine</td>
        <td style="border-right: 1px solid">  
            <?php echo CHtml::encode(CHtml::value($processHeating, "preheat_1_machine_id")); ?>
        </td>
        <td>Machine</td>            
        <td style="border-right: 1px solid">  
            <?php echo CHtml::encode(CHtml::value($processHeating, "preheat_2_machine_id")); ?>
        </td>
        <td>Machine</td> 
        <td>  
            <?php echo CHtml::encode(CHtml::value($processHeating, "austenitizing_machine_id")); ?>
        </td>                 
    </tr>
    <tr style="background-color: azure">
        <td>Time Start</td>
        <td style="border-right: 1px solid">
            <?php echo CHtml::encode(CHtml::value($processHeating, 'preheat_1_start_time')); ?>
        </td>
        <td>Time Start</td>            
        <td style="border-right: 1px solid">
            <?php echo CHtml::encode(CHtml::value($processHeating, 'preheat_2_start_time')); ?>
        </td>
        <td>Time Start</td> 
        <td>
            <?php echo CHtml::encode(CHtml::value($processHeating, 'austenitizing_start_time')); ?>
        </td>                 
    </tr>
    <tr style="background-color: azure">
        <td>Time Finish</td>
        <td style="border-right: 1px solid">
            <?php echo CHtml::encode(CHtml::value($processHeating, 'preheat_1_finish_time')); ?>
        </td>
        <td>Time Finish</td>            
        <td style="border-right: 1px solid">
            <?php echo CHtml::encode(CHtml::value($processHeating, 'preheat_2_finish_time')); ?>
        </td>
        <td>Time Finish</td> 
        <td>
            <?php echo CHtml::encode(CHtml::value($processHeating, 'austenitizing_finish_time')); ?>
        </td>                 
    </tr>
    <tr style="background-color: azure">
        <td>Date</td>
        <td style="border-right: 1px solid">
            <?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::value($processHeating, 'preheat_1_date'))); ?>
        </td>
        <td>Date</td>            
        <td style="border-right: 1px solid">
            <?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::value($processHeating, 'preheat_2_date'))); ?>
        </td>
        <td>Date</td> 
        <td>
            <?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::value($processHeating, 'austenitizing_date'))); ?>
        </td>                 
    </tr>
    <tr style="background-color: azure">
        <td>Operator</td>
        <td style="border-right: 1px solid">  
            <?php echo CHtml::encode(CHtml::value($processHeating, "preheat1Employee.name")); ?>
        </td>
        <td>Operator</td>            
        <td style="border-right: 1px solid">  
            <?php echo CHtml::encode(CHtml::value($processHeating, "preheat2Employee.name")); ?>
        </td>
        <td>Operator</td> 
        <td>  
            <?php echo CHtml::encode(CHtml::value($processHeating, "austenitizingEmployee.name")); ?>
        </td>                 
    </tr>
</table>
    
<br />

<div id="link">
    <?php echo CHtml::link('Create', array('batchProcessList')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Edit', array('update', 'id' => $processHeating->id)); ?>
    <?php //echo CHtml::link('Print', array('memo', 'id' => $processHeating->id), array('target' => '_blank')); ?>
</div>

