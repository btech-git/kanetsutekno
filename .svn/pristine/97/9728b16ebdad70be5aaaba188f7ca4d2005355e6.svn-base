<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center; width: 15%">Item</th>
        <th style="text-align: center">Item Description</th>
        <th style="text-align: center; width: 15%">HRC</th>
		<th style="text-align: center; width: 15%">Dimensi</th>
        <th style="text-align: center; width: 10%">Quantity</th>
        <th style="text-align: center; width: 15%">Weight (Kg)</th>
    </tr>

    <?php foreach ($workOrder->header->saleOrder->saleOrderReceives as $saleOrderReceive): ?>
        <tr>
            <td><?php echo CHtml::encode(CHtml::value($saleOrderReceive, 'orderReceiveDetail.item_name')); ?></td>
            <td><?php echo CHtml::encode(CHtml::value($saleOrderReceive, 'orderReceiveDetail.material_name')); ?></td>
            <td><?php echo CHtml::encode(CHtml::value($saleOrderReceive, 'orderReceiveDetail.material_hardness')); ?></td>
            <td><?php echo CHtml::encode(CHtml::value($saleOrderReceive, 'orderReceiveDetail.dimension')); ?></td>
            <td style="text-align: center;"><?php echo CHtml::encode(CHtml::value($saleOrderReceive, 'orderReceiveDetail.quantity')); ?></td>
            <td style="text-align: right;"><?php echo CHtml::encode(CHtml::value($saleOrderReceive, 'orderReceiveDetail.weight')); ?></td>
        </tr>
    <?php endforeach; ?>
<!--
        <tr style="background-color: azure">
            <td style="text-align: center">
                <?php /*echo CHtml::encode(CHtml::value($workOrder->header, 'saleOrder.delivery_number_reference')); ?>
            </td>

            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($workOrder->header, 'saleOrder.materialEquivalent.material.name')); ?>
            </td>

            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($workOrder->header, 'saleOrder.material_hardness')); ?>
            </td>

            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($workOrder->header, 'saleOrder.materialThickness.thickness')); ?>
            </td>

            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($workOrder->header, 'saleOrder.totalWeight')); ?>
            </td>

            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($workOrder->header, 'saleOrder.totalQuantity'));*/ ?>
            </td>
        </tr>-->
</table>

<?php if ((int)$workOrder->header->saleOrder->processType->is_using_depth === 0): ?>
    <table style="border: 1px solid">
        <?php if ((int)$workOrder->header->saleOrder->process_type_id == 4): ?>        
        <tr>
            <td>  
                <div class="row">
                    <?php echo CHtml::label('Diffusion', false); ?>
                    <?php echo CHtml::encode(CHtml::value($workOrder->header, 'saleOrder.materialThickness.diffusion')); ?>
                </div>
            </td>
           
            <td>
                <div class="row">
                    <?php echo CHtml::label('Austenisasi', false); ?>
                    <?php echo CHtml::encode(CHtml::value($workOrder->header, 'saleOrder.materialThickness.austenite')); ?>
                </div>
            </td>
        </tr>     
        <?php else: ?>
        <tr>
            <td>  
                <div class="row">
                    <?php echo CHtml::label('Preheat 650', false); ?>
                    <?php echo CHtml::encode(CHtml::value($workOrder->header, 'saleOrder.materialThickness.preheat_650')); ?>
                </div>
            </td>
            <td> 
                <div class="row">
                    <?php echo CHtml::label('Preheat 850', false); ?>
                    <?php echo CHtml::encode(CHtml::value($workOrder->header, 'saleOrder.materialThickness.preheat_850')); ?>
                </div>
            </td>
            <td>
                <div class="row">
                    <?php echo CHtml::label('Austenisasi', false); ?>
                    <?php echo CHtml::encode(CHtml::value($workOrder->header, 'saleOrder.materialThickness.austenite')); ?>
                </div>
            </td>
        </tr>               
        <?php endif; ?>
        <tr>
            <td>
                <div class="row">
                    <?php echo CHtml::label('Hardening', false); ?>
                    <?php echo CHtml::encode(CHtml::value($workOrder->header, 'saleOrder.materialThickness.hardeningString')); ?>
                </div>
            </td>
            <td colspan="2">
                <div class="row">
                    <?php echo CHtml::label('Vacuum', false); ?>
                    <?php echo CHtml::encode(CHtml::value($workOrder->header, 'saleOrder.materialThickness.vacuumString')); ?>
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="row">
                    <?php echo CHtml::label('Temp 1', false); ?>
                    <?php echo CHtml::encode(CHtml::value($workOrder->header, 'saleOrder.materialThickness.tempering_1')); ?>
                </div>
            </td>
            <td colspan="2">
                <div class="row">
                    <?php echo CHtml::label('Temp 2', false); ?>
                    <?php echo CHtml::encode(CHtml::value($workOrder->header, 'saleOrder.materialThickness.tempering_2')); ?>
                </div>
            </td>
        </tr>
    </table>

    <table style="border: 1px solid">
        <tr>
            <td>
                <div class="row">
                    <?php echo CHtml::label('Temp 1', false); ?>
                    <span id="hardness_tempering_1">
                        <?php echo CHtml::encode(CHtml::value($workOrder->header, 'materialHardness.tempering_1')); ?>
                    </span>
                </div>
            </td>
            <td>
                <div class="row">
                    <?php echo CHtml::label('Temp 2', false); ?>
                    <span id="hardness_tempering_2">
                        <?php echo CHtml::encode(CHtml::value($workOrder->header, 'materialHardness.tempering_2')); ?>
                    </span>
                </div>
            </td>
        </tr>
    </table>
<?php elseif ((int)$workOrder->header->saleOrder->processType->is_using_depth === 1): ?>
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
            <td id="preheating_temperature" style="text-align: right">
                <?php echo CHtml::value($workOrder->header, 'nitridingDepth.preheating_temperature') . ' &#8451;'; ?>
            </td>
            <td id="preheating_time" style="text-align: right">
                <?php echo CHtml::value($workOrder->header, 'nitridingDepth.preheating_time') . ' hr'; ?>
            </td>
            <td id="preheating_nitrogen" style="text-align: right">
                <?php echo CHtml::value($workOrder->header, 'nitridingDepth.preheating_nitrogen') . ' lt/mnt'; ?>
            </td>
            <td id="preheating_carbon_dioxide" style="text-align: right">
                <?php echo CHtml::value($workOrder->header, 'nitridingDepth.preheating_carbon_dioxide') . ' lt/mnt'; ?>
            </td>
            <td id="preheating_ammonia" style="text-align: right">
                <?php echo CHtml::value($workOrder->header, 'nitridingDepth.preheating_ammonia') . ' lt/mnt'; ?>
            </td>
        </tr>
        <tr>
            <td>Purging</td>
            <td id="purging_beginning_temperature" style="text-align: right">
                <?php echo CHtml::value($workOrder->header, 'nitridingDepth.purging_beginning_temperature') . ' &#8451;'; ?>
            </td>
            <td id="purging_beginning_time" style="text-align: right">
                <?php echo CHtml::value($workOrder->header, 'nitridingDepth.purging_beginning_time') . ' hr'; ?>
            </td>
            <td id="purging_beginning_nitrogen" style="text-align: right">
                <?php echo CHtml::value($workOrder->header, 'nitridingDepth.purging_beginning_nitrogen') . ' lt/mnt'; ?>
            </td>
            <td id="purging_beginning_carbon_dioxide" style="text-align: right">
                <?php echo CHtml::value($workOrder->header, 'nitridingDepth.purging_beginning_carbon_dioxide') . ' lt/mnt'; ?>
            </td>
            <td id="purging_beginning_ammonia" style="text-align: right">
                <?php echo CHtml::value($workOrder->header, 'nitridingDepth.purging_beginning_ammonia') . ' lt/mnt'; ?>
            </td>
        </tr>
        <tr>
            <td>Nitriding</td>
            <td id="nitriding_beginning_temperature" style="text-align: right">
                <?php echo CHtml::value($workOrder->header, 'nitridingDepth.nitriding_beginning_temperature') . ' &#8451;'; ?>
            </td>
            <td id="nitriding_beginning_time" style="text-align: right">
                <?php echo CHtml::value($workOrder->header, 'nitridingDepth.nitriding_beginning_time') . ' hr'; ?>
            </td>
            <td id="nitriding_beginning_nitrogen" style="text-align: right">
                <?php echo CHtml::value($workOrder->header, 'nitridingDepth.nitriding_beginning_nitrogen') . ' lt/mnt'; ?>
            </td>
            <td id="nitriding_beginning_carbon_dioxide" style="text-align: right">
                <?php echo CHtml::value($workOrder->header, 'nitridingDepth.nitriding_beginning_carbon_dioxide') . ' lt/mnt'; ?>
            </td>
            <td id="nitriding_beginning_ammonia" style="text-align: right">
                <?php echo CHtml::value($workOrder->header, 'nitridingDepth.nitriding_beginning_ammonia') . ' lt/mnt'; ?>
            </td>
        </tr>
        <tr>
            <td>Diffusion</td>
            <td id="diffusion_temperature" style="text-align: right">
                <?php echo CHtml::value($workOrder->header, 'nitridingDepth.diffusion_temperature') . ' &#8451;'; ?>
            </td>
            <td id="diffusion_time" style="text-align: right">
                <?php echo CHtml::value($workOrder->header, 'nitridingDepth.diffusion_time') . ' hr'; ?>
            </td>
            <td id="diffusion_nitrogen" style="text-align: right">
                <?php echo CHtml::value($workOrder->header, 'nitridingDepth.diffusion_nitrogen') . ' lt/mnt'; ?>
            </td>
            <td id="diffusion_carbon_dioxide" style="text-align: right">
                <?php echo CHtml::value($workOrder->header, 'nitridingDepth.diffusion_carbon_dioxide') . ' lt/mnt'; ?>
            </td>
            <td id="diffusion_ammonia" style="text-align: right">
                <?php echo CHtml::value($workOrder->header, 'nitridingDepth.diffusion_ammonia') . ' lt/mnt'; ?>
            </td>
        </tr>
        <tr>
            <td>Nitriding</td>
            <td id="nitriding_ending_temperature" style="text-align: right">
                <?php echo CHtml::value($workOrder->header, 'nitridingDepth.nitriding_ending_temperature') . ' &#8451;'; ?>
            </td>
            <td id="nitriding_ending_time" style="text-align: right">
                <?php echo CHtml::value($workOrder->header, 'nitridingDepth.nitriding_ending_time') . ' hr'; ?>
            </td>
            <td id="nitriding_ending_nitrogen" style="text-align: right">
                <?php echo CHtml::value($workOrder->header, 'nitridingDepth.nitriding_ending_nitrogen') . ' lt/mnt'; ?>
            </td>
            <td id="nitriding_ending_carbon_dioxide" style="text-align: right">
                <?php echo CHtml::value($workOrder->header, 'nitridingDepth.nitriding_ending_carbon_dioxide') . ' lt/mnt'; ?>
            </td>
            <td id="nitriding_ending_ammonia" style="text-align: right">
                <?php echo CHtml::value($workOrder->header, 'nitridingDepth.nitriding_ending_ammonia') . ' lt/mnt'; ?>
            </td>
        </tr>
        <tr>
            <td>Purging</td>
            <td id="purging_ending_temperature" style="text-align: right">
                <?php echo CHtml::value($workOrder->header, 'nitridingDepth.purging_ending_temperature') . ' &#8451;'; ?>
            </td>
            <td id="purging_ending_time" style="text-align: right">
                <?php echo CHtml::value($workOrder->header, 'nitridingDepth.purging_ending_time') . ' hr'; ?>
            </td>
            <td id="purging_ending_nitrogen" style="text-align: right">
                <?php echo CHtml::value($workOrder->header, 'nitridingDepth.purging_ending_nitrogen') . ' lt/mnt'; ?>
            </td>
            <td id="purging_ending_carbon_dioxide" style="text-align: right">
                <?php echo CHtml::value($workOrder->header, 'nitridingDepth.purging_ending_carbon_dioxide') . ' lt/mnt'; ?>
            </td>
            <td id="purging_ending_ammonia" style="text-align: right">
                <?php echo CHtml::value($workOrder->header, 'nitridingDepth.purging_ending_ammonia') . ' lt/mnt'; ?>
            </td>
        </tr>
        <tr>
            <td>Cooling</td>
            <td id="cooling_temperature" style="text-align: right">
                <?php echo CHtml::value($workOrder->header, 'nitridingDepth.cooling_temperature') . ' &#8451;'; ?>
            </td>
            <td id="cooling_time" style="text-align: right">
                <?php echo CHtml::value($workOrder->header, 'nitridingDepth.cooling_time') . ' hr'; ?>
            </td>
            <td id="cooling_nitrogen" style="text-align: right">
                <?php echo CHtml::value($workOrder->header, 'nitridingDepth.cooling_nitrogen') . ' lt/mnt'; ?>
            </td>
            <td id="cooling_carbon_dioxide" style="text-align: right">
                <?php echo CHtml::value($workOrder->header, 'nitridingDepth.cooling_carbon_dioxide') . ' lt/mnt'; ?>
            </td>
            <td id="cooling_ammonia" style="text-align: right">
                <?php echo CHtml::value($workOrder->header, 'nitridingDepth.cooling_ammonia') . ' lt/mnt'; ?>
            </td>
        </tr>
    </table>
<?php else: ?>

    <?php $processTypeId = (int)$workOrder->header->saleOrder->process_type_id; ?>
    <table style="border: 1px solid">
        <tr style="background-color: skyblue">
            <th colspan="4" style="text-align: center">Standard Process</th>
        </tr>
        <tr>
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($workOrder->header, 'saleOrder.processType.name')); ?>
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
                <?php echo CHtml::encode(CHtml::value($workOrder->header, 'saleOrder.materialEquivalent.material.process_temperature')); ?> &#8451;
            </td>   
            <td style="text-align: center">
                <?php if ($processTypeId == 7 || $processTypeId == 8 || $processTypeId == 10): ?>
                    <?php echo CHtml::encode(CHtml::value($workOrder->header, 'saleOrder.materialEquivalent.material.cooling_temperature_1')); ?> &#8451;
                <?php endif; ?>
            </td>
            <td style="text-align: center">
                <?php if ($processTypeId == 7): ?>
                    <?php echo CHtml::encode(CHtml::value($workOrder->header, 'saleOrder.materialEquivalent.material.cooling_temperature_2')); ?>  &#8451;
                <?php endif; ?>
            </td>
            <td>&nbsp;</td>
        </tr>
    </table>
<?php endif; ?>
