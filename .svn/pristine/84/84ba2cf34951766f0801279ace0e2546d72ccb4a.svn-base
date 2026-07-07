<?php
$this->breadcrumbs = array(
    'Work Order' => array('/transaction/workOrder/create'),
    'View',
);
?>

<style>
    table
    {
        margin-bottom: 0px;
    }
</style>

<h1>Perintah Kerja View<?php //echo $this->id . '/' . $this->action->id;        ?></h1>
<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $workOrder,
    'attributes' => array(
        array(
            'label' => 'SPK #',
            'value' => $workOrder->getCodeNumber(WorkOrderHeader::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($workOrder, 'date'))),
        ),
        array(
            'label' => 'Target Finish',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($workOrder, 'date_finish'))),
        ),
        array(
            'label' => 'SO #',
            'value' => $workOrder->saleOrder->getCodeNumber(SaleOrder::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal SO',
            'value' => CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::value($workOrder, 'saleOrder.date'))),
        ),
        array(
            'label' => 'Customer',
            'value' => $workOrder->saleOrder->customer->company,
        ),
        array(
            'label' => 'Customer SJ #',
            'value' => $workOrder->saleOrder->delivery_number_reference,
        ),
        array(
            'label' => 'Kekerasan',
            'value' => ($workOrder->materialHardness === null) ? 'N/A' : $workOrder->materialHardness->hardness,
        ),
        array(
            'label' => 'Depth',
            'value' => ($workOrder->nitridingDepth === null) ? 'N/A' : $workOrder->nitridingDepth->value,
        ),
        array(
            'label' => 'Reproses / New',
            'value' => $workOrder->processingStatus,
        ),
    ),
));
?>

<br />

<table>
    <tr style="background-color: skyblue">
        <th style="text-align: center; width: 15%">Item</th>
        <th style="text-align: center">Item Description</th>
        <th style="text-align: center; width: 15%">HRC</th>
        <th style="text-align: center; width: 15%">Dimensi</th>
        <th style="text-align: center; width: 10%">Quantity</th>
        <th style="text-align: center; width: 10%">Weight (Kg)</th>
    </tr>

    <?php foreach ($workOrder->saleOrder->saleOrderReceives as $saleOrderReceive): ?>
        <tr>
            <td><?php echo CHtml::encode(CHtml::value($saleOrderReceive, 'orderReceiveDetail.item_name')); ?></td>
            <td><?php echo CHtml::encode(CHtml::value($saleOrderReceive, 'orderReceiveDetail.material_name')); ?></td>
            <td><?php echo CHtml::encode(CHtml::value($saleOrderReceive, 'orderReceiveDetail.material_hardness')); ?></td>
            <td><?php echo CHtml::encode(CHtml::value($saleOrderReceive, 'orderReceiveDetail.dimension')); ?></td>
            <td style="text-align: center;"><?php echo CHtml::encode(CHtml::value($saleOrderReceive, 'orderReceiveDetail.quantity')); ?></td>
            <td style="text-align: right;"><?php echo CHtml::encode(CHtml::value($saleOrderReceive, 'orderReceiveDetail.weight')); ?></td>
        </tr>
    <?php endforeach; ?>
<!--    <tr style="background-color: azure">
        <td style="text-align: center">
            <?php /*echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.delivery_number_reference')); ?>
        </td>
        <td style="text-align: center">
            <?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.materialEquivalent.material.name')); ?>
        </td>

        <td style="text-align: center">
            <?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.material_hardness')); ?>
        </td>

        <td style="text-align: center">
            <?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.materialThickness.thickness')); ?>
        </td>

        <td style="text-align: center">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0',CHtml::value($workOrder, 'saleOrder.weight_1'))); ?>
        </td>

        <td style="text-align: center">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($workOrder, 'saleOrder.quantity_1')));*/ ?>
        </td>
    </tr>-->
</table>

<br />

<?php if ((int)$workOrder->saleOrder->processType->is_using_depth === 0): ?>
    <table style="border: 1px solid">
      <?php if ((int)$workOrder->saleOrder->process_type_id == 4): ?>
        <tr>
            <td style="font-weight: bold">  
                <?php echo CHtml::label('Diffusion', false); ?>
            </td>
            <td style="border-right: 1px solid">  
                <?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.materialThickness.diffusion')); ?>
            </td>        
                       
            <td style="font-weight: bold">
                <?php echo CHtml::label('Austenisasi', false); ?>
            </td>
            <td>
                <?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.materialThickness.austenite')); ?>
            </td>
        </tr>   
       <?php else: ?>
        <tr>
            <td style="font-weight: bold">  
                <?php echo CHtml::label('Preheat 650', false); ?>
            </td>
            <td style="border-right: 1px solid">  
                <?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.materialThickness.preheat_650')); ?>
            </td>
            <td style="font-weight: bold"> 
                <?php echo CHtml::label('Preheat 850', false); ?>
            </td>
            <td style="border-right: 1px solid"> 
                <?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.materialThickness.preheat_850')); ?>
            </td>
                       
            <td style="font-weight: bold">
                <?php echo CHtml::label('Austenisasi', false); ?>
            </td>
            <td>
                <?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.materialThickness.austenite')); ?>
            </td>
        </tr>             
      <?php endif; ?>
        <tr>
            <td style="font-weight: bold">
                <?php echo CHtml::label('Hardening', false); ?>
            </td>
            <td style="border-right: 1px solid">
                <?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.materialThickness.hardeningString')); ?>
            </td>
            <td style="font-weight: bold">
                <?php echo CHtml::label('Vacuum', false); ?>
            </td>
            <td style="border-right: 1px solid">
                <?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.materialThickness.vacuumString')); ?>
            </td>
<!--            <td colspan="2"></td>-->
        </tr>
        <tr>
            <td style="font-weight: bold">
                <?php echo CHtml::label('Temp 1', false); ?>
            </td>
            <td style="border-right: 1px solid">
                <?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.materialThickness.tempering_1')); ?>
            </td>
            <td style="font-weight: bold">
                <?php echo CHtml::label('Temp 2', false); ?>
            </td>
            <td style="border-right: 1px solid">
                <?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.materialThickness.tempering_2')); ?>
            </td>
<!--            <td colspan="2"></td>-->
        </tr>
    </table>

    <br />

    <table style="border: 1px solid">
        <tr>
            <td style="font-weight: bold">
                <?php echo CHtml::label('Temp 1', false); ?>
            </td>
            <td style="border-right: 1px solid">
                <?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.materialThickness.tempering_1')); ?>
            </td>
            <td style="font-weight: bold">
                <?php echo CHtml::label('Temp 2', false); ?>
            </td>
            <td>
                <?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.materialThickness.tempering_2')); ?>
            </td>
        </tr>
    </table>
<?php elseif ((int)$workOrder->saleOrder->processType->is_using_depth === 1): ?>
    <table style="border: 1px solid">
        <tr style="background-color: skyblue">
            <th style="border-bottom: 1px solid; text-align: center">Step</th>
            <th style="border-bottom: 1px solid; text-align: center">Temperature</th>
            <th style="border-bottom: 1px solid; text-align: center">Time</th>
            <th style="border-bottom: 1px solid; text-align: center">N2</th>
            <th style="border-bottom: 1px solid; text-align: center">CO2</th>
            <th style="border-bottom: 1px solid; text-align: center">NH3</th>
        </tr>
        <tr style="background-color: azure">
            <td>Pre-heating</td>
            <td style="text-align: right">
                <?php echo CHtml::value($workOrder, 'nitridingDepth.preheating_temperature') . ' &#8451;'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($workOrder, 'nitridingDepth.preheating_time') . ' hr'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($workOrder, 'nitridingDepth.preheating_nitrogen') . ' lt/mnt'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($workOrder, 'nitridingDepth.preheating_carbon_dioxide') . ' lt/mnt'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($workOrder, 'nitridingDepth.preheating_ammonia') . ' lt/mnt'; ?>
            </td>
        </tr>
        <tr>
            <td>Purging</td>
            <td style="text-align: right">
                <?php echo CHtml::value($workOrder, 'nitridingDepth.purging_beginning_temperature') . ' &#8451;'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($workOrder, 'nitridingDepth.purging_beginning_time') . ' hr'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($workOrder, 'nitridingDepth.purging_beginning_nitrogen') . ' lt/mnt'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($workOrder, 'nitridingDepth.purging_beginning_carbon_dioxide') . ' lt/mnt'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($workOrder, 'nitridingDepth.purging_beginning_ammonia') . ' lt/mnt'; ?>
            </td>
        </tr>
        <tr>
            <td>Nitriding</td>
            <td style="text-align: right">
                <?php echo CHtml::value($workOrder, 'nitridingDepth.nitriding_beginning_temperature') . ' &#8451;'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($workOrder, 'nitridingDepth.nitriding_beginning_time') . ' hr'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($workOrder, 'nitridingDepth.nitriding_beginning_nitrogen') . ' lt/mnt'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($workOrder, 'nitridingDepth.nitriding_beginning_carbon_dioxide') . ' lt/mnt'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($workOrder, 'nitridingDepth.nitriding_beginning_ammonia') . ' lt/mnt'; ?>
            </td>
        </tr>
        <tr>
            <td>Diffusion</td>
            <td style="text-align: right">
                <?php echo CHtml::value($workOrder, 'nitridingDepth.diffusion_temperature') . ' &#8451;'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($workOrder, 'nitridingDepth.diffusion_time') . ' hr'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($workOrder, 'nitridingDepth.diffusion_nitrogen') . ' lt/mnt'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($workOrder, 'nitridingDepth.diffusion_carbon_dioxide') . ' lt/mnt'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($workOrder, 'nitridingDepth.diffusion_ammonia') . ' lt/mnt'; ?>
            </td>
        </tr>
        <tr>
            <td>Nitriding</td>
            <td style="text-align: right">
                <?php echo CHtml::value($workOrder, 'nitridingDepth.nitriding_ending_temperature') . ' &#8451;'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($workOrder, 'nitridingDepth.nitriding_ending_time') . ' hr'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($workOrder, 'nitridingDepth.nitriding_ending_nitrogen') . ' lt/mnt'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($workOrder, 'nitridingDepth.nitriding_ending_carbon_dioxide') . ' lt/mnt'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($workOrder, 'nitridingDepth.nitriding_ending_ammonia') . ' lt/mnt'; ?>
            </td>
        </tr>
        <tr>
            <td>Purging</td>
            <td style="text-align: right">
                <?php echo CHtml::value($workOrder, 'nitridingDepth.purging_ending_temperature') . ' &#8451;'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($workOrder, 'nitridingDepth.purging_ending_time') . ' hr'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($workOrder, 'nitridingDepth.purging_ending_nitrogen') . ' lt/mnt'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($workOrder, 'nitridingDepth.purging_ending_carbon_dioxide') . ' lt/mnt'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($workOrder, 'nitridingDepth.purging_ending_ammonia') . ' lt/mnt'; ?>
            </td>
        </tr>
        <tr>
            <td>Cooling</td>
            <td style="text-align: right">
                <?php echo CHtml::value($workOrder, 'nitridingDepth.cooling_temperature') . ' &#8451;'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($workOrder, 'nitridingDepth.cooling_time') . ' hr'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($workOrder, 'nitridingDepth.cooling_nitrogen') . ' lt/mnt'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($workOrder, 'nitridingDepth.cooling_carbon_dioxide') . ' lt/mnt'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($workOrder, 'nitridingDepth.cooling_ammonia') . ' lt/mnt'; ?>
            </td>
        </tr>
    </table>
<?php else: ?>
    <?php $processTypeId = (int)$workOrder->saleOrder->process_type_id; ?>
    <table style="border: 1px solid">
        <tr style="background-color: skyblue">
            <th colspan="4" style="text-align: center">Standard Process</th>
        </tr>
        <tr>
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.processType.name')); ?>
            </td>
            <td style="text-align: center">            
                <?php if ($processTypeId == 7 || $processTypeId == 8 || $processTypeId == 10): ?>
                        Cooling 1
                <?php endif; ?>
            </td>
            <td style="text-align: center">                
                <?php if ($processTypeId == 7): ?>
                        Cooling 2
                <?php endif; ?>
            </td>
            <td style="text-align: center">
                Slow Cooling
            </td>
        </tr>
        
        <tr>
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.materialEquivalent.material.process_temperature')); ?> &#8451;
            </td>   
            <td style="text-align: center">
                <?php if ($processTypeId == 7 || $processTypeId == 8 || $processTypeId == 10): ?>
                        <?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.materialEquivalent.material.cooling_temperature_1')); ?> &#8451;
                <?php endif; ?>
            </td>
            <td style="text-align: center">
                <?php if ($processTypeId == 7): ?>
                        <?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.materialEquivalent.material.cooling_temperature_2')); ?>  &#8451;
                <?php endif; ?>
            </td>
            <td>&nbsp;</td>
        </tr>
    </table>
<?php endif; ?>

<br />

<div id="link">
    <?php echo CHtml::link('Create', array('saleOrderList')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Edit', array('update', 'id' => $workOrder->id)); ?>
    <?php echo CHtml::link('Print', array('memo', 'id' => $workOrder->id), array('target' => '_blank')); ?>
</div>

