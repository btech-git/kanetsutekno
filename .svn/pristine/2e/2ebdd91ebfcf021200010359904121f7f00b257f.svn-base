<?php
Yii::app()->clientScript->registerScript('memo', '
    $("#header").addClass("hide");
    $("#mainmenu").addClass("hide");
    $(".breadcrumbs").addClass("hide");
    $("#footer").addClass("hide");
');
Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/transaction/memo.css');
Yii::app()->clientScript->registerCss('memo', '
     @page {
        size:auto;
        margin: 5px 0px 0px 0px;
        font-size: 10px;
    }
        
    .div-left {width : 65%; float:left;}
    .div-right {width : 30%; float:left;}
    .separator {width:5%; float:left;}
    
    .div-left-footer {width : 69%; float:left;}
    .div-right-footer {width : 30%; float:left;}
    .separator-footer {width:1%; float:left;}
    
    .table-border{
        border-collapse: collapse;
        width:90%;
        margin-left: 5%;
    }

    .table-border, .td-border, .th-border {
        border: 1px solid black;
        padding:5px;
        vertical-align:top;
        font-size: 10px;
    }
    
    .border-top: 1px solid;

    .sig1 { width: 25% }
    .sig2 { width: 25% }
    .sig3 { width: 25% }
    .sig4 { width: 25% }
');
?>

<div style="width: 90%; text-align: center">
    <div style="display: inline-block; width: 49%; text-align: left">
        <?php echo CHtml::image(Yii::app()->baseUrl . '/images/logo.png', "logo"); ?>
    </div>
    <div style="display: inline-block; width: 49%; text-align: right">
        <?php echo CHtml::image(Yii::app()->baseUrl . '/images/logo2.png', "logo"); ?>
    </div>
</div>

<div style="width: 100%; text-align: center">
    <h3>HEAT TREATMENT CERTIFICATE</h3>
</div>

<table class="table-border">
    <tr>
        <td class="td-border" style="width: 15%">Customer</td>
        <td class="td-border"><?php echo CHtml::encode(CHtml::value($certificate, 'workOrderHeader.saleOrder.customer.company')); ?></td>
        <td rowspan="8" style="vertical-align: top">
            <table class="table-border">
                <?php $workOrder = $certificate->workOrderHeader; ?>
                <tr>
                    <th class="td-border" style="text-align: center; font-weight: bold">Part Name</th>
                    <th class="td-border" style="text-align: center; font-weight: bold; width: 20%">Dimensi</th>
                    <th class="td-border" style="text-align: center; font-weight: bold; width: 10%">Quantity</th>
                    <th class="td-border" style="text-align: center; font-weight: bold; width: 10%">Weight (Kg)</th>
                </tr>
                <?php if (empty($workOrder->saleOrder->saleOrderReceives)): ?>
                    <tr>
                        <td><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.part_name_1')); ?></td>
                        <td><?php echo (empty($workOrder->saleOrder->saleOrderDimensions[0])) ? "" : CHtml::encode($workOrder->saleOrder->saleOrderDimensions[0]->measurement); ?></td>
                        <td style="text-align: center;">
                            <?php echo ($workOrder->saleOrder->quantity_1 == 0) ? '&nbsp;' : CHtml::encode(CHtml::value($workOrder, 'saleOrder.quantity_1')); ?>
                        </td>
                        <td style="text-align: center;">
                            <?php echo ($workOrder->saleOrder->weight_1 == 0) ? '&nbsp;' : CHtml::encode(CHtml::value($workOrder, 'saleOrder.weight_1')); ?>
                        </td>
                    </tr>
                    <tr>
                        <td><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.part_name_2')); ?></td>
                        <td><?php echo (empty($workOrder->saleOrder->saleOrderDimensions[1])) ? "" : CHtml::encode($workOrder->saleOrder->saleOrderDimensions[1]->measurement); ?></td>
                        <td style="text-align: center;">
                            <?php echo ($workOrder->saleOrder->quantity_2 == 0) ? '&nbsp;' : CHtml::encode(CHtml::value($workOrder, 'saleOrder.quantity_2')); ?>
                        </td>
                        <td style="text-align: center;">
                            <?php echo ($workOrder->saleOrder->weight_2 == 0) ? '&nbsp;' : CHtml::encode(CHtml::value($workOrder, 'saleOrder.weight_2')); ?>
                        </td>
                    </tr>
                    <tr>
                        <td><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.part_name_3')); ?></td>
                        <td><?php echo (empty($workOrder->saleOrder->saleOrderDimensions[2])) ? "" : CHtml::encode($workOrder->saleOrder->saleOrderDimensions[2]->measurement); ?></td>
                        <td style="text-align: center;">
                            <?php echo ($workOrder->saleOrder->quantity_3 == 0) ? '&nbsp;' : CHtml::encode(CHtml::value($workOrder, 'saleOrder.quantity_3')); ?>
                        </td>
                        <td style="text-align: center;">
                            <?php echo ($workOrder->saleOrder->weight_3 == 0) ? '&nbsp;' : CHtml::encode(CHtml::value($workOrder, 'saleOrder.weight_3')); ?>
                        </td>
                    </tr>
                    <tr>
                        <td><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.part_name_4')); ?></td>
                        <td><?php echo (empty($workOrder->saleOrder->saleOrderDimensions[3])) ? "" : CHtml::encode($workOrder->saleOrder->saleOrderDimensions[3]->measurement); ?></td>
                        <td style="text-align: center;">
                            <?php echo ($workOrder->saleOrder->quantity_4 == 0) ? '&nbsp;' : CHtml::encode(CHtml::value($workOrder, 'saleOrder.quantity_4')); ?>
                        </td>
                        <td style="text-align: center;">
                            <?php echo ($workOrder->saleOrder->weight_4 == 0) ? '&nbsp;' : CHtml::encode(CHtml::value($workOrder, 'saleOrder.weight_4')); ?>
                        </td>
                    </tr>
                    <tr>
                        <td><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.part_name_5')); ?></td>
                        <td><?php echo (empty($workOrder->saleOrder->saleOrderDimensions[4])) ? "" : CHtml::encode($workOrder->saleOrder->saleOrderDimensions[4]->measurement); ?></td>
                        <td style="text-align: center;">
                            <?php echo ($workOrder->saleOrder->quantity_5 == 0) ? '&nbsp;' : CHtml::encode(CHtml::value($workOrder, 'saleOrder.quantity_5')); ?>
                        </td>
                        <td style="text-align: center;">
                            <?php echo ($workOrder->saleOrder->weight_5 == 0) ? '&nbsp;' : CHtml::encode(CHtml::value($workOrder, 'saleOrder.weight_5')); ?>
                        </td>
                    </tr>
                    <tr>
                        <td><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.part_name_6')); ?></td>
                        <td><?php echo (empty($workOrder->saleOrder->saleOrderDimensions[5])) ? "" : CHtml::encode($workOrder->saleOrder->saleOrderDimensions[5]->measurement); ?></td>
                        <td style="text-align: center;">
                            <?php echo ($workOrder->saleOrder->quantity_6 == 0) ? '&nbsp;' : CHtml::encode(CHtml::value($workOrder, 'saleOrder.quantity_6')); ?>
                        </td>
                        <td style="text-align: center;">
                            <?php echo ($workOrder->saleOrder->weight_6 == 0) ? '&nbsp;' : CHtml::encode(CHtml::value($workOrder, 'saleOrder.weight_6')); ?>
                        </td>
                    </tr>
                    <tr>
                        <td><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.part_name_7')); ?></td>
                        <td><?php echo (empty($workOrder->saleOrder->saleOrderDimensions[6])) ? "" : CHtml::encode($workOrder->saleOrder->saleOrderDimensions[6]->measurement); ?></td>
                        <td style="text-align: center;">
                            <?php echo ($workOrder->saleOrder->quantity_7 == 0) ? '&nbsp;' : CHtml::encode(CHtml::value($workOrder, 'saleOrder.quantity_7')); ?>
                        </td>
                        <td style="text-align: center;">
                            <?php echo ($workOrder->saleOrder->weight_7 == 0) ? '&nbsp;' : CHtml::encode(CHtml::value($workOrder, 'saleOrder.weight_7')); ?>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($certificate->workOrderHeader->saleOrder->saleOrderReceives as $saleOrderReceive): ?>
                        <tr>
                            <td class="td-border" style="text-align: center">
                                <?php echo CHtml::encode(CHtml::value($saleOrderReceive, 'orderReceiveDetail.item_name')); ?>
                            </td>
                            <td class="td-border" style="text-align: center">
                                <?php echo CHtml::encode(CHtml::value($saleOrderReceive, 'orderReceiveDetail.dimension')); ?>
                            </td>
                            <td class="td-border" style="text-align: center">
                                <?php echo CHtml::encode(CHtml::value($saleOrderReceive, 'orderReceiveDetail.quantity')); ?>
                            </td>
                            <td class="td-border" style="text-align: center">
                                <?php echo CHtml::encode(CHtml::value($saleOrderReceive, 'orderReceiveDetail.weight')); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </table>
        </td>

    </tr>
    <tr>
        <td class="td-border">Date</td>
        <td class="td-border"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($certificate, 'date')))); ?></td>
    </tr>
    <tr>
        <td class="td-border">Doc No.</td>
        <td class="td-border"><?php echo CHtml::encode(CHtml::value($certificate, 'workOrderHeader.saleOrder.delivery_number_reference')); ?></td>
    </tr>
    <tr>
        <td class="td-border">No. TTP</td>
        <td class="td-border"><?php echo CHtml::encode($certificate->workOrderHeader->saleOrder->getCodeNumber(SaleOrder::CN_CONSTANT)); ?></td>
    </tr>
    <tr>
        <td class="td-border">No. PK</td>
        <td class="td-border"><?php echo CHtml::encode($certificate->workOrderHeader->getCodeNumber(WorkOrderHeader::CN_CONSTANT)); ?></td>
    </tr>
    <tr>
        <td class="td-border">Material</td>
        <td class="td-border"><?php echo CHtml::encode(CHtml::value($certificate, 'workOrderHeader.saleOrder.materialEquivalent.name')); ?></td>
    </tr>
    <tr>
        <td class="td-border">Hardness Request</td>
        <td class="td-border">
            <?php $saleOrder = $certificate->workOrderHeader->saleOrder; ?>
            <?php echo empty($saleOrder->saleOrderReceives) ? CHtml::encode($saleOrder->material_hardness) : CHtml::encode($saleOrder->materialHardness); ?>
        </td>
    </tr>

    <tr>
        <td class="td-border">Type of Process</td>
        <td class="td-border"><?php echo CHtml::encode(CHtml::value($certificate, 'workOrderHeader.saleOrder.processType.name')); ?></td>
    </tr>
</table>

<br/>

<table class="table-border">
    <tr>
        <td class="td-border" style="width: 60%">
            Drawing / Photo
            <br/>
            <center>
                <?php echo CHtml::image(Yii::app()->baseUrl . '/images/saleOrder/' . $certificate->workOrderHeader->saleOrder->filename, "image", array('width' => '65%')); ?>  
            </center>
        </td>
        <td style="vertical-align: top">
            <table class="table-border">
                <tr>
                    <th class="th-border" colspan="4" style="text-align: center; font-weight: bold">Quantity Check</th>
                </tr>
                <tr>
                    <td class="td-border" style="width:5%; font-weight: bold; font-size: larger">
                        <?php echo ($certificate->is_random_sampling == 0) ? '&#10004;' : ''; ?>
                    </td>
                    <td class="td-border">100% Check</td>
                    <td class="td-border" style="width:5%; font-weight: bold; font-size: larger">
                        <?php echo ($certificate->is_random_sampling == 1) ? '&#10004;' : ''; ?>
                    </td>
                    <td class="td-border">Sample Random</td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<br/>

<table class="table-border">
    <?php $processTypeId = $certificate->workOrderHeader->saleOrder->process_type_id; ?>
	<tr>
        <td colspan="8" style="text-align: center;font-weight: bold; border: none">
            ACTUAL PROCESS
        </td>
	</tr>
	<tr>
        <td class="td-border" colspan="8" style="text-align: right;font-weight: bold">
            <?php if ((int)$certificate->workOrderHeader->saleOrder->processType->is_using_depth == 0): ?>
                <?php if ((int)$processTypeId == 4): ?>
                    <?php echo CHtml::image(Yii::app()->baseUrl . '/images/graph_carburizing.png', "graph", array('width' => '90%')); ?>
                <?php else: ?>
                    <?php echo CHtml::image(Yii::app()->baseUrl . '/images/graph_hardening.png', "graph", array('width' => '90%')); ?>
                <?php endif; ?>
            <?php elseif ((int)$certificate->workOrderHeader->saleOrder->processType->is_using_depth == 2): ?>
                <?php if ((int)$processTypeId == 7): ?>
                    <?php echo CHtml::image(Yii::app()->baseUrl . '/images/graph_annealing.png', "graph", array('width' => '90%')); ?>
                <?php elseif ((int)$processTypeId == 8): ?>
                    <?php echo CHtml::image(Yii::app()->baseUrl . '/images/graph_normalizing.png', "graph", array('width' => '90%')); ?>
                <?php elseif ((int)$processTypeId == 9): ?>
                    <?php echo CHtml::image(Yii::app()->baseUrl . '/images/graph_stress_temp.png', "graph", array('width' => '90%')); ?>
                <?php elseif ((int)$processTypeId == 10): ?>
                    <?php echo CHtml::image(Yii::app()->baseUrl . '/images/graph_stress_relieving.png', "graph", array('width' => '90%')); ?>
                <?php endif; ?>
            <?php endif; ?>
        </td>
	</tr>
    <?php if((int)$processTypeId === 4): ?>
        <tr>
            <td>&nbsp;</td>
            <td style="width: 18%; text-align: center; font-weight: bold">Diffusion</td>
            <td style="width: 9%; text-align: center; font-weight: bold">Aust</td>
            <td style="border: none; width: 8%; text-align: center; font-weight: bold">Quenching</td>
            <td style="border: none; width: 10%; text-align: center; font-weight: bold">Temp. 1</td>
            <td style="border: none; width: 18%; text-align: center; font-weight: bold">Temp. 2</td>
            <td style="border: none; width: 14%; text-align: center; font-weight: bold">Temp. 3</td>
        </tr>
        <tr>
            <td>Temp.</td>
            <td style="text-align: center"><?php echo CHtml::encode(CHtml::value($certificate, 'diffusion_temperature')); ?> &#8451;</td>
            <td style="text-align: center"><?php echo CHtml::encode(CHtml::value($certificate, 'austenite_temperature')); ?> &#8451;</td>
            <td style="text-align: center"><?php echo CHtml::encode(CHtml::value($certificate, 'hardeningString')); ?> - <?php echo CHtml::encode(CHtml::value($certificate, 'vacuumString')); ?></td>
            <td style="text-align: center"><?php echo CHtml::encode(CHtml::value($certificate, 'tempering_1_temperature')); ?> &#8451;</td>
            <td style="text-align: center"><?php echo CHtml::encode(CHtml::value($certificate, 'tempering_2_temperature')); ?> &#8451;</td>
            <td style="text-align: center"><?php echo CHtml::encode(CHtml::value($certificate, 'tempering_3_temperature')); ?> &#8451;</td>
        </tr>
        <tr>
            <td>Time</td>
            <td style="text-align: center"><?php echo CHtml::encode(CHtml::value($certificate, 'diffusion_time')); ?> menit</td>
            <td style="text-align: center"><?php echo CHtml::encode(CHtml::value($certificate, 'austenite_time')); ?> menit</td>
            <td></td>
            <td style="text-align: center"><?php echo CHtml::encode(CHtml::value($certificate, 'tempering_1_time')); ?> menit</td>
            <td style="text-align: center"><?php echo CHtml::encode(CHtml::value($certificate, 'tempering_2_time')); ?> menit</td>
            <td style="text-align: center"><?php echo CHtml::encode(CHtml::value($certificate, 'tempering_3_time')); ?> menit</td>
        </tr>
    <?php elseif ((int)$processTypeId == 7): ?>
        <tr>
            <td style="border: none">&nbsp;</td>
            <td style="border: none">Annealing</td>
            <td style="border: none">Cooling 1</td>
            <td style="border: none">Cooling 2</td>
            <td style="border: none">Slow Cooling</td>
        </tr>
        <tr>
            <td style="border: none">Temp. (Celcius)</td>
            <td style="border: none"><?php echo CHtml::encode(CHtml::value($certificate, 'process_temperature')); ?> &#8451;</td>
            <td style="border: none"><?php echo CHtml::encode(CHtml::value($certificate, 'cooling_temperature_1')); ?> &#8451;</td>
            <td style="border: none"><?php echo CHtml::encode(CHtml::value($certificate, 'cooling_temperature_2')); ?> &#8451;</td>
            <td style="border: none"></td>
        </tr>
        <tr>
            <td style="border: none">Time (Menit)</td>
            <td style="border: none"><?php echo CHtml::encode(CHtml::value($certificate, 'process_time')); ?></td>
            <td style="border: none"><?php echo CHtml::encode(CHtml::value($certificate, 'cooling_time_1')); ?></td>
            <td style="border: none"><?php echo CHtml::encode(CHtml::value($certificate, 'cooling_time_2')); ?></td>
            <td style="border: none"></td>
        </tr>
    <?php elseif ((int)$processTypeId == 8 || (int)$processTypeId == 10): ?>
        <tr>
            <td style="border: none">&nbsp;</td>
            <td style="border: none"><?php echo ((int)$processTypeId == 8) ? 'Normalizing' : 'Stress Relieving'; ?></td>
            <td style="border: none">Cooling 1</td>
            <td style="border: none">Slow Cooling</td>
        </tr>
        <tr>
            <td style="border: none">Temp. (Celcius)</td>
            <td style="border: none"><?php echo CHtml::encode(CHtml::value($certificate, 'process_temperature')); ?> &#8451;</td>
            <td style="border: none"><?php echo CHtml::encode(CHtml::value($certificate, 'cooling_temperature_1')); ?> &#8451;</td>
            <td style="border: none"></td>
        </tr>
        <tr>
            <td style="border: none">Time (Menit)</td>
            <td style="border: none"><?php echo CHtml::encode(CHtml::value($certificate, 'process_time')); ?></td>
            <td style="border: none"><?php echo CHtml::encode(CHtml::value($certificate, 'cooling_time_1')); ?></td>
            <td style="border: none"></td>
        </tr>
    <?php elseif ((int)$processTypeId == 9): ?>
        <tr>
            <td style="border: none">&nbsp;</td>
            <td style="border: none">Tempering</td>
            <td style="border: none">Slow Cooling</td>
        </tr>
        <tr>
            <td style="border: none">Temp. (Celcius)</td>
            <td style="border: none"><?php echo CHtml::encode(CHtml::value($certificate, 'process_temperature')); ?></td>
            <td style="border: none"></td>
        </tr>
        <tr>
            <td style="border: none">Time (Menit)</td>
            <td style="border: none"><?php echo CHtml::encode(CHtml::value($certificate, 'process_time')); ?></td>
            <td style="border: none"></td>
        </tr>   
    <?php else: ?>
        <tr>
            <td>&nbsp;</td>
            <td style="width: 10%; text-align: center; font-weight: bold">Preheat 1</td>
            <td style="width: 10%; text-align: center; font-weight: bold">Preheat 2</td>
            <td style="width: 10%; text-align: center; font-weight: bold">Aust</td>
            <td style="border: none; width: 11%; text-align: center; font-weight: bold">Quenching</td>
            <td style="border: none; width: 13%; text-align: center; font-weight: bold">Temp. 1</td>
            <td style="border: none; width: 14%; text-align: center; font-weight: bold">Temp. 2</td>
            <td style="border: none; width: 14%; text-align: center; font-weight: bold">Temp. 3</td>
        </tr>
        <tr>
            <td>Temp.</td>
            <td style="text-align: center"><?php echo CHtml::encode(CHtml::value($certificate, 'preheat_1_temperature')); ?> &#8451;</td>
            <td style="text-align: center"><?php echo CHtml::encode(CHtml::value($certificate, 'preheat_2_temperature')); ?> &#8451;</td>
            <td style="text-align: center"><?php echo CHtml::encode(CHtml::value($certificate, 'austenite_temperature')); ?> &#8451;</td>
            <td style="text-align: center"><?php echo CHtml::encode(CHtml::value($certificate, 'hardeningString')); ?> - <?php echo CHtml::encode(CHtml::value($certificate, 'vacuumString')); ?></td>
            <td style="text-align: center"><?php echo CHtml::encode(CHtml::value($certificate, 'tempering_1_temperature')); ?> &#8451;</td>
            <td style="text-align: center"><?php echo CHtml::encode(CHtml::value($certificate, 'tempering_2_temperature')); ?> &#8451;</td>
            <td style="text-align: center"><?php echo CHtml::encode(CHtml::value($certificate, 'tempering_3_temperature')); ?> &#8451;</td>
        </tr>
        <tr>
            <td>Time</td>
            <td style="text-align: center"><?php echo CHtml::encode(CHtml::value($certificate, 'preheat_1_time')); ?> menit</td>
            <td style="text-align: center"><?php echo CHtml::encode(CHtml::value($certificate, 'preheat_2_time')); ?> menit</td>
            <td style="text-align: center"><?php echo CHtml::encode(CHtml::value($certificate, 'austenite_time')); ?> menit</td>
            <td></td>
            <td style="text-align: center"><?php echo CHtml::encode(CHtml::value($certificate, 'tempering_1_time')); ?> menit</td>
            <td style="text-align: center"><?php echo CHtml::encode(CHtml::value($certificate, 'tempering_2_time')); ?> menit</td>
            <td style="text-align: center"><?php echo CHtml::encode(CHtml::value($certificate, 'tempering_3_time')); ?> menit</td>
        </tr>     
    <?php endif; ?>     
</table>

<br />

<table class="table-border">
    <tr>
        <td class="td-border" colspan="6" style="text-align: center; font-weight: bold">Final Inspection</td>
    </tr>
    <tr>
        <td class="td-border" style="text-align: center" width="5%">Item</td>
        <td class="td-border" style="text-align: center">Hardness</td>
        <td class="td-border" style="text-align: center" width="5%">Item</td>
        <td class="td-border" style="text-align: center">Hardness</td>
        <td class="td-border" style="text-align: center" width="5%">Item</td>
        <td class="td-border" style="text-align: center">Hardness</td>
    </tr>
    <tr>
        <td class="td-border" style="text-align: center">1</td>
        <td class="td-border">
            <?php echo (empty($certificateInspections[0])) ? '' : CHtml::encode($certificateInspections[0]->hardness); ?>
        </td>
        <td class="td-border" style="text-align: center">5</td>
        <td class="td-border">
            <?php echo (empty($certificateInspections[4])) ? '' : CHtml::encode($certificateInspections[4]->hardness); ?>
        </td>
        <td class="td-border" style="text-align: center">9</td>
        <td class="td-border">
            <?php echo (empty($certificateInspections[8])) ? '' : CHtml::encode($certificateInspections[8]->hardness); ?>
        </td>
    </tr>
    <tr>
        <td class="td-border" style="text-align: center">2</td>
        <td class="td-border">
            <?php echo (empty($certificateInspections[1])) ? '' : CHtml::encode($certificateInspections[1]->hardness); ?>
        </td>
        <td class="td-border" style="text-align: center">6</td>
        <td class="td-border">
            <?php echo (empty($certificateInspections[5])) ? '' : CHtml::encode($certificateInspections[5]->hardness); ?>
        </td>
        <td class="td-border" style="text-align: center">10</td>
        <td class="td-border">
            <?php echo (empty($certificateInspections[9])) ? '' : CHtml::encode($certificateInspections[9]->hardness); ?>
        </td>
    </tr>
    <tr>
        <td class="td-border" style="text-align: center">3</td>
        <td class="td-border">
            <?php echo (empty($certificateInspections[2])) ? '' : CHtml::encode($certificateInspections[2]->hardness); ?>
        </td>
        <td class="td-border" style="text-align: center">7</td>
        <td class="td-border">
            <?php echo (empty($certificateInspections[6])) ? '' : CHtml::encode($certificateInspections[6]->hardness); ?>
        </td>
        <td class="td-border" style="text-align: center">11</td>
        <td class="td-border">
            <?php echo (empty($certificateInspections[10])) ? '' : CHtml::encode($certificateInspections[10]->hardness); ?>
        </td>
    </tr>
    <tr>
        <td class="td-border" style="text-align: center">4</td>
        <td class="td-border">
            <?php echo (empty($certificateInspections[3])) ? '' : CHtml::encode($certificateInspections[3]->hardness); ?>
        </td>
        <td class="td-border" style="text-align: center">8</td>
        <td class="td-border">
            <?php echo (empty($certificateInspections[7])) ? '' : CHtml::encode($certificateInspections[7]->hardness); ?>
        </td>
        <td class="td-border" style="text-align: center">12</td>
        <td class="td-border">
            <?php echo (empty($certificateInspections[11])) ? '' : CHtml::encode($certificateInspections[11]->hardness); ?>
        </td>
    </tr>
</table>
<br/>
<table class="table-border" style="width: 90%; margin-left: 5%">
    <?php if((int)$certificate->workOrderHeader->saleOrder->process_type_id === 4): ?>    
        <tr>
            <td class="td-border" style="width: 50%">Notes:</td>
            <td class="td-border" style="text-align: center;font-weight: bold; width: 30%">Check list Sesudah Proses</td>
            <td class="td-border" style="text-align: center;font-weight: bold; width: 10%">ya</td>
            <td class="td-border" style="text-align: center;font-weight: bold; width: 10%">tidak</td>
        </tr>
        <tr>
            <td class="td-border" style="width: 50%" rowspan="5"><?php echo nl2br(CHtml::encode(CHtml::value($certificate, 'note'))); ?></td>
            <td class="td-border">Kekerasan</td>
            <td class="td-border" style="text-align: center;"><?php echo $certificate->hardness ? "X" : "" ?></td>
            <td class="td-border" style="text-align: center;"><?php echo!$certificate->hardness ? "X" : "" ?></td>
        </tr>
        <tr>
            <td class="td-border">Deformasi masih dalam toleransi</td>
            <td class="td-border" style="text-align: center;"><?php echo $certificate->deformation ? "X" : "" ?></td>
            <td class="td-border" style="text-align: center;"><?php echo!$certificate->deformation ? "X" : "" ?></td>
        </tr>
        <tr>
            <td class="td-border">Tidak terjadi retak</td>
            <td class="td-border" style="text-align: center;"><?php echo $certificate->cracked ? "X" : "" ?></td>
            <td class="td-border" style="text-align: center;"><?php echo!$certificate->cracked ? "X" : "" ?></td>
        </tr>
        <tr>
            <td class="td-border" style="text-align: center;font-weight: bold;">Approved By</td>
            <td class="td-border" style="text-align: center;font-weight: bold" colspan="2">Quality Inspector</td>
        </tr>
        <tr>
            <td class="td-border" style="text-align: center;font-weight: bold; height: 80px">&nbsp;</td>
            <td class="td-border" style="text-align: center;font-weight: bold; height: 80px" colspan="2">&nbsp;</td>
        </tr>
    <?php else: ?>
        <tr>
            <td class="td-border" style="width: 50%">Notes:</td>
            <td class="td-border" style="text-align: center;font-weight: bold; width: 30%">Check list Sesudah Proses</td>
            <td class="td-border" style="text-align: center;font-weight: bold; width: 10%">ya</td>
            <td class="td-border" style="text-align: center;font-weight: bold; width: 10%">tidak</td>
        </tr>
        <tr>
            <td class="td-border" style="width: 50%" rowspan="5"><?php echo nl2br(CHtml::encode(CHtml::value($certificate, 'note'))); ?></td>
            <td class="td-border">Kekerasan</td>
            <td class="td-border" style="text-align: center;"><?php echo $certificate->hardness ? "X" : "" ?></td>
            <td class="td-border" style="text-align: center;"><?php echo!$certificate->hardness ? "X" : "" ?></td>
        </tr>
        <tr>
            <td class="td-border">Deformasi masih dalam toleransi</td>
            <td class="td-border" style="text-align: center;"><?php echo $certificate->deformation ? "X" : "" ?></td>
            <td class="td-border" style="text-align: center;"><?php echo!$certificate->deformation ? "X" : "" ?></td>
        </tr>
        <tr>
            <td class="td-border">Tidak terjadi retak</td>
            <td class="td-border" style="text-align: center;"><?php echo $certificate->cracked ? "X" : "" ?></td>
            <td class="td-border" style="text-align: center;"><?php echo!$certificate->cracked ? "X" : "" ?></td>
        </tr>
        <tr>
            <td class="td-border" style="text-align: center;font-weight: bold;">Approved By</td>
            <td class="td-border" style="text-align: center;font-weight: bold" colspan="2">Quality Inspector</td>
        </tr>
        <tr>
            <td class="td-border" style="text-align: center;font-weight: bold; height: 80px">&nbsp;</td>
            <td class="td-border" style="text-align: center;font-weight: bold; height: 80px" colspan="2">&nbsp;</td>
        </tr>
    <?php endif ?>
</table>
