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
    
    .pink {color: darksalmon; font-weight:bold;}
    
    .table-border{
        border-collapse: collapse;
        width:95%;
        margin-left: 3%;
    }

    .table-border, .td-border, .th-border, .table-border td, .table-border th {
        border: 1px solid black;
        padding:5px;
        vertical-align:top;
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
    <h3>PERINTAH KERJA</h3>
</div>

<div style="width: 49%; float: left; margin-left: 2%">
    <div style="width:45%; float: left;">&nbsp;</div>
    <div style="width:45%; float: right;">
        <table style="width:100%; border: 1px solid">
            <tr>
                <td style="text-align: center;">IN</td>
                <td style="border-left: 1px solid; font-size: 18px; color: darksalmon; font-weight: bold; text-align: center;">
                    <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d', strtotime(CHtml::value($workOrder, 'date_start')))); ?>
                </td>
                <td style="border-left: 0px solid; border-right: 0px solid;text-align: center">
                    <?php echo CHtml::encode(Yii::app()->dateFormatter->format('MM', strtotime(CHtml::value($workOrder, 'date_start')))); ?>
                </td>
                <td style="border-left: 0px solid; text-align: center">
                    <?php echo CHtml::encode(Yii::app()->dateFormatter->format('yy', strtotime(CHtml::value($workOrder, 'date_start')))); ?>
                </td>
            </tr>
        </table>
    </div>
    <div class="clear"></div>

    <table class="table-border" style="width: 97%;">
        <tr>
            <td class="td-border">Pelanggan</td>
            <td class="td-border"><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.customer.company')); ?></td>
        </tr>
        <tr>
            <td class="td-border">Tanggal</td>
            <td class="td-border"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($workOrder, 'date')))); ?></td>
        </tr>
        <tr>
            <td class="td-border">No. Doc</td>
            <td class="td-border"><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.delivery_number_reference')); ?></td>
        </tr>
        <tr>
            <td class="td-border">No. SO</td>
            <td class="td-border"><?php echo CHtml::encode($workOrder->saleOrder->getCodeNumber(SaleOrder::CN_CONSTANT)); ?></td>
        </tr>
        <tr>
            <td class="td-border">No. PK</td>
            <td class="td-border"><?php echo CHtml::encode($workOrder->getCodeNumber(WorkOrderHeader::CN_CONSTANT)); ?></td>
        </tr>
        <tr>
            <td class="td-border">Jenis HT</td>
            <td class="td-border"><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.processType.name')); ?></td>
        </tr>
        <tr>
            <td class="td-border">Material</td>
            <td class="td-border"><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.materialEquivalent.name')); ?></td>
        </tr>
        <tr>
            <?php if ($workOrder->nitriding_depth_id === null): ?>
                <td class="td-border">HRC diminta</td>
                <td class="td-border">
                    <?php $saleOrder = $workOrder->saleOrder; ?>
                    <?php echo empty($saleOrder->saleOrderReceives) ? CHtml::encode($saleOrder->material_hardness) : CHtml::encode($saleOrder->materialHardness); ?>
                </td>
            <?php else: ?>
                <td class="td-border">Depth</td>
                <td class="td-border">
                    <?php echo CHtml::encode(CHtml::value($workOrder, 'nitridingDepth.value')); ?>
                </td>
            <?php endif; ?>
        </tr>
    </table>
</div>

<div style="width: 47%; float: left; margin-left: 0%;">
    <div style="width:45%; float: left; margin-left: 3%">
        <table style="width: 100%; border: 1px solid">
            <tr>
                <td style="text-align: center;">FINISH</td>
                <td style="border-left: 1px solid; font-size: 18px; color: darksalmon; font-weight: bold; text-align: center;">
                    <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d', strtotime(CHtml::value($workOrder, 'date_finish')))); ?>
                </td>
                <td style="border-left: 0px solid; border-right: 0px solid;text-align: center">
                    <?php echo CHtml::encode(Yii::app()->dateFormatter->format('MM', strtotime(CHtml::value($workOrder, 'date_finish')))); ?>
                </td>
                <td style="border-left: 0px solid; text-align: center">
                    <?php echo CHtml::encode(Yii::app()->dateFormatter->format('yy', strtotime(CHtml::value($workOrder, 'date_finish')))); ?>
                </td>
            </tr>
        </table>
    </div>
    <div style="width:30%; float: left;">&nbsp;</div>
    <div style="width:20%; float: left;">
        <table class="table-border" style="width: 100%;">
            <tr>
                <td style="text-align: center;" class="<?php echo (!$workOrder->is_reprocess) ? 'pink' : "" ?>">N</td>
                <td style="text-align: center;" class="<?php echo ($workOrder->is_reprocess) ? 'pink' : "" ?>">R</td>
            </tr>
        </table>
    </div>
    <div class="clear"></div>
    <table class="table-border" style="width: 96%;">
        <tr>
            <td class="td-border" style="text-align: center; width: 40%;">Part Name</td>
            <td class="td-border" style="text-align: center; width: 20%">Dimensi</td>
            <td class="td-border" style="text-align: center; width: 20%">Qty</td>
            <td class="td-border" style="text-align: center; width: 20%">Berat</td>
        </tr>
        <?php if (!empty($workOrder->saleOrder->saleOrderReceives)): ?>
            <?php foreach ($workOrder->saleOrder->saleOrderReceives as $saleOrderReceive): ?>
                <tr>
                    <td><?php echo CHtml::encode(CHtml::value($saleOrderReceive, 'orderReceiveDetail.item_name')); ?></td>
                    <td style="text-align: center"><?php echo CHtml::encode(CHtml::value($saleOrderReceive, 'orderReceiveDetail.dimension')); ?></td>
                    <td style="text-align: center;"><?php echo CHtml::encode(CHtml::value($saleOrderReceive, 'orderReceiveDetail.quantity')); ?></td>
                    <td style="text-align: right;"><?php echo CHtml::encode(CHtml::value($saleOrderReceive, 'orderReceiveDetail.weight')); ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td ><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.part_name_1')); ?></td>
                        <td><?php echo (empty($workOrder->saleOrder->saleOrderDimensions[0])) ? "" : CHtml::encode($workOrder->saleOrder->saleOrderDimensions[0]->measurement); ?></td>
                <td style="text-align: center;">
                    <?php echo ($workOrder->saleOrder->quantity_1 == 0) ? '&nbsp;' : CHtml::encode(CHtml::value($workOrder, 'saleOrder.quantity_1')); ?>
                </td>
                <td style="text-align: center;">
                    <?php echo ($workOrder->saleOrder->weight_1 == 0) ? '&nbsp;' : CHtml::encode(CHtml::value($workOrder, 'saleOrder.weight_1')); ?>
                </td>
            </tr>
            <tr>
                <td ><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.part_name_2')); ?></td>
                <td><?php echo (empty($workOrder->saleOrder->saleOrderDimensions[1])) ? "" : CHtml::encode($workOrder->saleOrder->saleOrderDimensions[1]->measurement); ?></td>
                <td style="text-align: center;">
                    <?php echo ($workOrder->saleOrder->quantity_2 == 0) ? '&nbsp;' : CHtml::encode(CHtml::value($workOrder, 'saleOrder.quantity_2')); ?>
                </td>
                <td style="text-align: center;">
                    <?php echo ($workOrder->saleOrder->weight_2 == 0) ? '&nbsp;' : CHtml::encode(CHtml::value($workOrder, 'saleOrder.weight_2')); ?>
                </td>
            </tr>
            <tr>
                <td ><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.part_name_3')); ?></td>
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
        <?php endif; ?>
    </table>
</div>

<div class="clear"></div>    
<br/>
<br/>

<table class="table-border">
    <tr>
        <td colspan="10" style="text-align: center;font-weight: bold; border: none">
            STANDARD PROCESS
        </td>
    </tr>
    <tr>
        <td class="td-border" colspan="10" style="text-align: right;font-weight: bold">
            <?php if ((int)$workOrder->saleOrder->processType->is_using_depth == 0): ?>
                <?php if ((int)$workOrder->saleOrder->process_type_id == 4): ?>
                    <?php echo CHtml::image(Yii::app()->baseUrl . '/images/graph_carburizing.png', "graph", array('width' => '90%')); ?>
                <?php else: ?>
                    <?php echo CHtml::image(Yii::app()->baseUrl . '/images/graph_hardening.png', "graph", array('width' => '90%')); ?>
                <?php endif; ?>
            <?php elseif ((int)$workOrder->saleOrder->processType->is_using_depth == 1): ?>
                <?php echo CHtml::image(Yii::app()->baseUrl . '/images/graph_nitriding.png', "graph", array('width' => '90%')); ?>
            <?php elseif ((int)$workOrder->saleOrder->processType->is_using_depth == 2): ?>
                <?php if ((int)$workOrder->saleOrder->process_type_id == 7): ?>
                    <?php echo CHtml::image(Yii::app()->baseUrl . '/images/graph_annealing.png', "graph", array('width' => '90%')); ?>
                <?php elseif ((int)$workOrder->saleOrder->process_type_id == 8): ?>
                    <?php echo CHtml::image(Yii::app()->baseUrl . '/images/graph_normalizing.png', "graph", array('width' => '90%')); ?>
                <?php elseif ((int)$workOrder->saleOrder->process_type_id == 9): ?>
                    <?php echo CHtml::image(Yii::app()->baseUrl . '/images/graph_stress_temp.png', "graph", array('width' => '90%')); ?>
                <?php elseif ((int)$workOrder->saleOrder->process_type_id == 10): ?>
                    <?php echo CHtml::image(Yii::app()->baseUrl . '/images/graph_stress_relieving.png', "graph", array('width' => '90%')); ?>
                <?php endif; ?>
            <?php endif; ?>
        </td>
    </tr>
    <tr>
        <td colspan="10">
            <?php if ((int)$workOrder->saleOrder->processType->is_using_depth == 0 || (int)$workOrder->saleOrder->processType->is_using_depth == 2): ?>
                <table style="border: none; width: 100%">
                    <?php $materialThickness = $workOrder->saleOrder->materialThickness; ?>
                    <?php $processType = $workOrder->saleOrder->process_type_id; ?>
                    <?php if ((int)$processType == 4): ?>
                        <tr>
                            <td style="border: none">&nbsp;</td>
                            <td style="border: none; width: 20%; text-align: center; font-weight: bold">Diffusion</td>
                            <td style="border: none; width: 9%; text-align: center; font-weight: bold">Aust</td>
                            <td style="border: none; width: 5%; text-align: center; font-weight: bold">Quenching</td>
                            <td style="border: none; width: 12%; text-align: center; font-weight: bold">Temp. 1</td>
                            <td style="border: none; width: 20%; text-align: center; font-weight: bold">Temp. 2</td>
                            <td style="border: none; width: 14%; text-align: center; font-weight: bold">Temp. 3</td>
                        </tr>
                        <tr>
                            <td style="border: none; font-weight: bold">Temp. (Celcius)</td>
        <!--                            <td style="border: none; text-align: center">650</td>-->
                            <td style="border: none; text-align: center; font-size: 16px">
                                <?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.materialEquivalent.material.diffusion_temperature')); ?>
                            </td>
                            <td style="border: none; text-align: center; font-size: 16px">
                                <?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.materialEquivalent.material.austenite_temperature')); ?>
                            </td>
                            <td style="border: none; text-align: center">
                                <?php echo CHtml::encode(CHtml::value($materialThickness, 'hardeningString')); ?> - <?php echo CHtml::encode(CHtml::value($materialThickness, 'vacuumString')); ?>
                            </td>
                            <td style="border: none; text-align: center; font-size: 16px">
                                <?php echo CHtml::encode(CHtml::value($workOrder, 'materialHardness.tempering_1')); ?>
                            </td>
                            <td style="border: none; text-align: center; font-size: 16px">
                                <?php echo CHtml::encode(CHtml::value($workOrder, 'materialHardness.tempering_2')); ?>
                            </td>
                            <td style="border: none; text-align: center">&nbsp;</td>
                        </tr>
                        <tr>
                            <td style="border: none; font-weight: bold">Time (menit)</td>
                            <td style="border: none; text-align: center">
                                <?php echo CHtml::encode(CHtml::value($materialThickness, 'diffusion')); ?>
                            </td>
        <!--                            <td style="border: none; text-align: center"><?php //echo CHtml::encode(CHtml::value($materialThickness, 'preheat_850'));  ?></td>-->
                            <td style="border: none; text-align: center; font-size: 16px">
                                <?php echo CHtml::encode(CHtml::value($materialThickness, 'austenite')); ?>
                            </td>
                            <td style="border: none">&nbsp;</td>
                            <td style="border: none; text-align: center; font-size: 16px">
                                <?php echo CHtml::encode(CHtml::value($materialThickness, 'tempering_1')); ?>
                            </td>
                            <td style="border: none; text-align: center; font-size: 16px">
                                <?php echo CHtml::encode(CHtml::value($materialThickness, 'tempering_2')); ?>
                            </td>
                            <td style="border: none">&nbsp;</td>
                        </tr>
                    <?php elseif ((int)$processType == 7): ?>
                        <tr>
                            <td style="border: none">&nbsp;</td>
                            <td style="border: none">Annealing</td>
                            <td style="border: none">Cooling 1</td>
                            <td style="border: none">Cooling 2</td>
                            <td style="border: none">Slow Cooling</td>
                        </tr>
                        <tr>
                            <td style="border: none">Temp. (Celcius)</td>
                            <td style="border: none; font-size: 16px"><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.materialEquivalent.material.process_temperature')); ?> &#8451;</td>
                            <td style="border: none; font-size: 16px"><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.materialEquivalent.material.cooling_temperature_1')); ?> &#8451;</td>
                            <td style="border: none; font-size: 16px"><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.materialEquivalent.material.cooling_temperature_2')); ?> &#8451;</td>
                            <td style="border: none"></td>
                        </tr>
                        <tr>
                            <td style="border: none">Time (Menit)</td>
                            <td style="border: none; font-size: 16px"><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.materialEquivalent.material.process_time')); ?></td>
                            <td style="border: none; font-size: 16px"><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.materialEquivalent.material.cooling_time_1')); ?></td>
                            <td style="border: none; font-size: 16px"><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.materialEquivalent.material.cooling_time_2')); ?></td>
                            <td style="border: none"></td>
                        </tr>
                    <?php elseif ((int)$processType == 8 || (int)$processType == 10): ?>
                        <tr>
                            <td style="border: none">&nbsp;</td>
                            <td style="border: none"><?php echo ((int)$processType == 8) ? 'Normalizing' : 'Stress Relieving'; ?></td>
                            <td style="border: none">Cooling 1</td>
                            <td style="border: none">Slow Cooling</td>
                        </tr>
                        <tr>
                            <td style="border: none">Temp. (Celcius)</td>
                            <td style="border: none; font-size: 16px"><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.materialEquivalent.material.process_temperature')); ?> &#8451;</td>
                            <td style="border: none; font-size: 16px"><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.materialEquivalent.material.cooling_temperature_1')); ?> &#8451;</td>
                            <td style="border: none"></td>
                        </tr>
                        <tr>
                            <td style="border: none">Time (Menit)</td>
                            <td style="border: none; font-size: 16px"><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.materialEquivalent.material.process_time')); ?></td>
                            <td style="border: none; font-size: 16px"><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.materialEquivalent.material.cooling_time_1')); ?></td>
                            <td style="border: none"></td>
                        </tr>
                    <?php elseif ((int)$processType == 9): ?>
                        <tr>
                            <td style="border: none">&nbsp;</td>
                            <td style="border: none">Tempering</td>
                            <td style="border: none">Slow Cooling</td>
                        </tr>
                        <tr>
                            <td style="border: none">Temp. (Celcius)</td>
                            <td style="border: none; font-size: 16px"><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.materialEquivalent.material.process_temperature')); ?></td>
                            <td style="border: none"></td>
                        </tr>
                        <tr>
                            <td style="border: none">Time (Menit)</td>
                            <td style="border: none; font-size: 16px"><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.materialEquivalent.material.process_time')); ?></td>
                            <td style="border: none"></td>
                        </tr>
                    <?php else: ?>
                        <tr>
                            <td style="border: none">&nbsp;</td>
                            <td style="border: none; width: 10%; text-align: center; font-weight: bold">Preheat 1</td>
                            <td style="border: none; width: 10%; text-align: center; font-weight: bold">Preheat 2</td>
                            <td style="border: none; width: 10%; text-align: center; font-weight: bold">Aust</td>
                            <td style="border: none; width: 15%; text-align: center; font-weight: bold">Quenching</td>
                            <td style="border: none; width: 13%; text-align: center; font-weight: bold">Temp. 1</td>
                            <td style="border: none; width: 14%; text-align: center; font-weight: bold">Temp. 2</td>
                            <td style="border: none; width: 14%; text-align: center; font-weight: bold">Temp. 3</td>
                        </tr>
                        <tr>
                            <td style="border: none; font-weight: bold">Temp. (Celcius)</td>
                            <td style="border: none; text-align: center; font-size: 16px">650</td>
                            <td style="border: none; text-align: center; font-size: 16px">850</td>
                            <td style="border: none; text-align: center; font-size: 16px"><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.materialEquivalent.material.austenite_temperature')); ?></td>
                            <td style="border: none; text-align: center"><?php echo CHtml::encode(CHtml::value($materialThickness, 'hardeningString')); ?> - <?php echo CHtml::encode(CHtml::value($materialThickness, 'vacuumString')); ?></td>
                            <td style="border: none; text-align: center; font-size: 16px"><?php echo CHtml::encode(CHtml::value($workOrder, 'materialHardness.tempering_1')); ?></td>
                            <td style="border: none; text-align: center; font-size: 16px"><?php echo CHtml::encode(CHtml::value($workOrder, 'materialHardness.tempering_2')); ?></td>
                            <td style="border: none; text-align: center">&nbsp;</td>
                        </tr>
                        <tr>
                            <td style="border: none; font-weight: bold">Time (menit)</td>
                            <td style="border: none; text-align: center; font-size: 16px"><?php echo CHtml::encode(CHtml::value($materialThickness, 'preheat_650')); ?></td>
                            <td style="border: none; text-align: center; font-size: 16px"><?php echo CHtml::encode(CHtml::value($materialThickness, 'preheat_850')); ?></td>
                            <td style="border: none; text-align: center; font-size: 16px"><?php echo CHtml::encode(CHtml::value($materialThickness, 'austenite')); ?></td>
                            <td style="border: none">&nbsp;</td>
                            <td style="border: none; text-align: center; font-size: 16px"><?php echo CHtml::encode(CHtml::value($materialThickness, 'tempering_1')); ?></td>
                            <td style="border: none; text-align: center; font-size: 16px"><?php echo CHtml::encode(CHtml::value($materialThickness, 'tempering_2')); ?></td>
                            <td style="border: none">&nbsp;</td>
                        </tr>                                       
                    <?php endif; ?>
                </table>
                <table style="border: none; width: 100%"> 
                    <td colspan="10" style="text-align: center;font-weight: bold">ACTUAL</td>
                    <!--                        </tr>-->
                    <tr>
                        <td style="width: 20%">Temp.C</td>
                        <td>&nbsp;</td>
    <!--                            <td></td>-->
                        <td></td>
                        <td rowspan="9" style="width: 1%"></td>
                        <td></td>
                        <td rowspan="9" style="width: 1%"></td>
                        <td></td>
                        <td rowspan="9" style="width: 1%"></td>
                        <td></td>
    <!--                            <td></td>                            -->
                    </tr>
                    <tr>
                        <td>Waktu</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
    <!--                            <td></td>
                        <td></td>                            -->
                    </tr>
                    <tr>
                        <td>Setting</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
    <!--                            <td></td>
                        <td></td>                            -->
                    </tr>
                    <tr>
                        <td>Tercapai</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
    <!--                            <td></td>
                        <td></td>                            -->
                    </tr>
                    <tr>
                        <td>Selesai</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
    <!--                            <td></td>
                        <td></td>                            -->
                    </tr>
                    <tr>
                        <td>Mesin</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
    <!--                            <td></td>
                        <td></td>                            -->
                    </tr>
                    <tr>
                        <td>Tanggal</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
    <!--                            <td></td>
                        <td></td>                            -->
                    </tr>
                    <tr>
                        <td><?php echo ((int)$processType == 4) ? 'BaCO3' : 'Nitrogen'; ?></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
    <!--                            <td></td>
                        <td></td>                            -->
                    </tr>
                    <tr>
                        <td>Opr</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
    <!--                            <td></td>
                        <td></td>                            -->
                    </tr>
                </table>                            
            <?php else: ?>                    
                <table style="border: 1px solid; width: 100%">
                    <tr>
                        <td style="font-weight: bold">Temp (&#8451;)</td>
                        <td style="text-align: center">
                            <?php echo CHtml::value($workOrder, 'nitridingDepth.preheating_temperature'); ?>
                        </td>
                        <td style="text-align: center">
                            <?php echo CHtml::value($workOrder, 'nitridingDepth.purging_beginning_temperature'); ?>
                        </td>
                        <td style="text-align: center">
                            <?php echo CHtml::value($workOrder, 'nitridingDepth.nitriding_beginning_temperature'); ?>
                        </td>
                        <td style="text-align: center">
                            <?php echo CHtml::value($workOrder, 'nitridingDepth.diffusion_temperature'); ?>

                        </td>
                        <td style="text-align: center">
                            <?php echo CHtml::value($workOrder, 'nitridingDepth.nitriding_ending_temperature'); ?>
                        </td>
                        <td style="text-align: center">
                            <?php echo CHtml::value($workOrder, 'nitridingDepth.purging_ending_temperature'); ?>
                        </td>
                        <td style="text-align: center">
                            <?php echo CHtml::value($workOrder, 'nitridingDepth.cooling_temperature'); ?>
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold">Time (hour)</td>
                        <td style="text-align: center">
                            <?php echo CHtml::value($workOrder, 'nitridingDepth.preheating_time') . ' hr'; ?>
                        </td>
                        <td style="text-align: center">
                            <?php echo CHtml::value($workOrder, 'nitridingDepth.purging_beginning_time') . ' hr'; ?>
                        </td>
                        <td style="text-align: center">
                            <?php echo CHtml::value($workOrder, 'nitridingDepth.nitriding_beginning_time') . ' hr'; ?>
                        </td>
                        <td style="text-align: center">
                            <?php echo CHtml::value($workOrder, 'nitridingDepth.diffusion_time') . ' hr'; ?>
                        </td>
                        <td style="text-align: center">
                            <?php echo CHtml::value($workOrder, 'nitridingDepth.nitriding_ending_time') . ' hr'; ?>
                            x
                        </td>
                        <td style="text-align: center">
                            <?php echo CHtml::value($workOrder, 'nitridingDepth.purging_ending_time') . ' hr'; ?>
                        </td>
                        <td style="text-align: center">
                            <?php echo CHtml::value($workOrder, 'nitridingDepth.cooling_time') . ' hr'; ?>
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold">N2</td>
                        <td style="text-align: center">
                            <?php echo CHtml::value($workOrder, 'nitridingDepth.preheating_nitrogen') . ' lt/min'; ?>
                        </td>
                        <td style="text-align: center">
                            <?php echo CHtml::value($workOrder, 'nitridingDepth.purging_beginning_nitrogen') . ' lt/min'; ?>
                        </td>
                        <td style="text-align: center">
                            <?php echo CHtml::value($workOrder, 'nitridingDepth.nitriding_beginning_nitrogen') . ' lt/min'; ?>
                        </td>
                        <td style="text-align: center">
                            <?php echo CHtml::value($workOrder, 'nitridingDepth.diffusion_nitrogen') . ' lt/min'; ?>
                        </td>
                        <td style="text-align: center">
                            <?php echo CHtml::value($workOrder, 'nitridingDepth.nitriding_ending_nitrogen') . ' lt/min'; ?>
                        </td>
                        <td style="text-align: center">
                            <?php echo CHtml::value($workOrder, 'nitridingDepth.purging_ending_nitrogen') . ' lt/min'; ?>
                        </td>
                        <td style="text-align: center">
                            <?php echo CHtml::value($workOrder, 'nitridingDepth.cooling_nitrogen') . ' lt/min'; ?>
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold">CO2</td>
                        <td style="text-align: center">
                            <?php echo CHtml::value($workOrder, 'nitridingDepth.preheating_carbon_dioxide') . ' lt/min'; ?>
                        </td>
                        <td style="text-align: center">
                            <?php echo CHtml::value($workOrder, 'nitridingDepth.purging_beginning_carbon_dioxide') . ' lt/min'; ?>
                        </td>
                        <td style="text-align: center">
                            <?php echo CHtml::value($workOrder, 'nitridingDepth.nitriding_beginning_carbon_dioxide') . ' lt/min'; ?>
                        </td>
                        <td style="text-align: center">
                            <?php echo CHtml::value($workOrder, 'nitridingDepth.diffusion_carbon_dioxide') . ' lt/min'; ?>
                        </td>
                        <td style="text-align: center">
                            <?php echo CHtml::value($workOrder, 'nitridingDepth.nitriding_ending_carbon_dioxide') . ' lt/min'; ?>
                        </td>
                        <td style="text-align: center">
                            <?php echo CHtml::value($workOrder, 'nitridingDepth.purging_ending_carbon_dioxide') . ' lt/min'; ?>
                        </td>
                        <td style="text-align: center">
                            <?php echo CHtml::value($workOrder, 'nitridingDepth.cooling_carbon_dioxide') . ' lt/min'; ?>
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold">NH3</td>
                        <td style="text-align: center">
                            <?php echo CHtml::value($workOrder, 'nitridingDepth.preheating_ammonia') . ' lt/min'; ?>
                        </td>
                        <td style="text-align: center">
                            <?php echo CHtml::value($workOrder, 'nitridingDepth.purging_beginning_ammonia') . ' lt/min'; ?>
                        </td>
                        <td style="text-align: center">
                            <?php echo CHtml::value($workOrder, 'nitridingDepth.nitriding_beginning_ammonia') . ' lt/min'; ?>
                        </td>
                        <td style="text-align: center">
                            <?php echo CHtml::value($workOrder, 'nitridingDepth.diffusion_ammonia') . ' lt/min'; ?>
                        </td>
                        <td style="text-align: center">
                            <?php echo CHtml::value($workOrder, 'nitridingDepth.nitriding_ending_ammonia') . ' lt/min'; ?>
                        </td>
                        <td style="text-align: center">
                            <?php echo CHtml::value($workOrder, 'nitridingDepth.purging_ending_ammonia') . ' lt/min'; ?>
                        </td>
                        <td style="text-align: center">
                            <?php echo CHtml::value($workOrder, 'nitridingDepth.cooling_ammonia') . ' lt/min'; ?>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="8" style="text-align: center;font-weight: bold">ACTUAL</td>
                    </tr>
                    <tr>
                        <td style="width: 10%">Temp.C</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>        
                    </tr>
                    <tr>
                        <td>Mesin</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>        
                    </tr>
                    <tr>
                        <td>Tanggal</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>        
                    </tr>
                    <tr>
                        <td>Mulai Jam</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>        
                    </tr>
                    <tr>
                        <td>Selesai Jam</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>        
                    </tr>
                    <tr>
                        <td>Operator</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>        
                    </tr>
                </table>
            <?php endif; ?>
        </td>
    </tr>
</table>

<br/>

<?php if ((int)$workOrder->saleOrder->processType->is_using_depth == 0): ?>
    <table class="table-border">
        <tr>
            <td colspan="10" style="text-align: center;font-weight: bold">INSPECTION RECORD</td>
        </tr>
        <tr>
            <td colspan="8" style="text-align: center;font-weight: bold">Result </td>
            <td style="text-align: center;font-weight: bold" width="10%"> QC</td>
            <td style="text-align: center;font-weight: bold" width="10%">Leader Produksi</td>
        </tr>
        <tr>
            <td colspan="6" style="text-align: center;font-weight: bold"> Tempering 1</td>
            <td style="text-align: center;font-weight: bold" width="10%">Tgl</td>
            <td style="text-align: center;font-weight: bold" width="10%">Operator</td>
            <td rowspan="4">&nbsp;</td>
            <td rowspan="4">&nbsp;</td>
        </tr>
        <tr>
            <td width="2%">1</td>
            <td width="15%"></td>
            <td width="2%">4</td>
            <td width="15%"></td>
            <td width="2%">7</td>
            <td width="15%"></td>
            <td rowspan="4"></td>
            <td rowspan="4"></td>
        </tr>
        <tr>
            <td>2</td>
            <td></td>
            <td>5</td>
            <td></td>
            <td>8</td>
            <td></td>
        </tr>
        <tr>
            <td>3</td>
            <td></td>
            <td>6</td>
            <td></td>
            <td>9</td>
            <td></td>
        </tr>
        <tr>
            <td colspan="6" style="text-align: center;font-weight: bold"> Tempering 2</td>
            <td colspan="2" style="text-align: center;font-weight: bold"> Final Judgement</td>
        </tr>
        <tr>
            <td>1</td>
            <td></td>
            <td>4</td>
            <td></td>
            <td>7</td>
            <td></td>
            <td rowspan="4"></td>
            <td rowspan="4"></td>
            <td rowspan="6" style="vertical-align: middle">
                <div style="font-size: 40px; text-align: center;">
                    <?php echo "OK"; ?>
                </div>
            </td>
            <td rowspan="6" style="vertical-align: middle">
                <div style="font-size: 40px; text-align: center;">
                    <?php echo "NG"; ?>
                </div>
            </td>
        </tr>
        <tr>
            <td>2</td>
            <td></td>
            <td>5</td>
            <td></td>
            <td>8</td>
            <td></td>
        </tr>
        <tr>
            <td>3</td>
            <td></td>
            <td>6</td>
            <td></td>
            <td>9</td>
            <td></td>
        </tr>
        <tr>
            <td colspan="6" style="text-align: center;font-weight: bold"> Tempering 3</td>
        </tr>
        <tr>
            <td>1</td>
            <td></td>
            <td>3</td>
            <td></td>
            <td>5</td>
            <td></td>
            <td rowspan="2"></td>
            <td rowspan="2"></td>
        </tr>
        <tr>
            <td>2</td>
            <td></td>
            <td>4</td>
            <td></td>
            <td>6</td>
            <td></td>
        </tr>
    </table>
<?php elseif ((int)$workOrder->saleOrder->processType->is_using_depth == 1): ?>
    <table class="table-border">
        <tr>
            <td colspan="7" style="text-align: center;font-weight: bold">INSPECTION RECORD</td>
        </tr>
        <tr>
            <td style="text-align: center; font-weight: bold; width: 10%">No. Lot</td>
            <td style="text-align: center; font-weight: bold; width: 15%">Posisi Sample</td>
            <td style="text-align: center; font-weight: bold; width: 15%">Surface Hardness</td>
            <td style="text-align: center; font-weight: bold; width: 15%">Diffusi</td>
            <td style="text-align: center; font-weight: bold; width: 15%">Compound</td>
            <td style="text-align: center; font-weight: bold; width: 15%">QC</td>
            <td style="text-align: center; font-weight: bold; width: 15%">Leader</td>
        </tr>
        <tr>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
        </tr>
    </table>
<?php elseif ((int)$workOrder->saleOrder->processType->is_using_depth == 2): ?>
    <table class="table-border">
        <tr>
            <td colspan="8" style="text-align: center;font-weight: bold">INSPECTION RECORD</td>
        </tr>
        <tr>
            <td colspan="4" style="text-align: center;font-weight: bold">Check Hardness</td>
            <td width="10%" style="text-align: center;font-weight: bold">Tanggal</td>
            <td width="10%" style="text-align: center;font-weight: bold">Operator</td>            
            <td style="text-align: center;font-weight: bold" width="10%"> QC</td>
            <td style="text-align: center;font-weight: bold" width="10%">Leader Produksi</td>
        </tr>
        <tr>
            <td width="2%">1</td>
            <td width="15%"></td>
            <td width="2%">7</td>
            <td width="15%"></td>
            <td rowspan="6">&nbsp;</td>
            <td rowspan="6">&nbsp;</td>
            <td rowspan="3">&nbsp;</td>
            <td rowspan="3">&nbsp;</td>
        </tr>
        <tr>
            <td>2</td>
            <td></td>
            <td>8</td>
            <td></td>
        </tr>
        <tr>
            <td>3</td>
            <td></td>
            <td>9</td>
            <td></td>
        </tr>
        <tr>
            <td>4</td>
            <td></td>
            <td>10</td>
            <td></td>
            <td colspan="2" style="font-weight: bold; text-align: center">Final Judgment</td>
        </tr>
        <tr>
            <td>5</td>
            <td></td>
            <td>11</td>
            <td></td>
            <td rowspan="2" style="vertical-align: middle">
                <div style="font-size: 40px; text-align: center;">
                    <?php echo "OK"; ?>
                </div>
            </td>
            <td rowspan="2" style="vertical-align: middle">
                <div style="font-size: 40px; text-align: center;">
                    <?php echo "NG"; ?>
                </div>
            </td>
        </tr>
        <tr>
            <td>6</td>
            <td></td>
            <td>12</td>
            <td></td>
        </tr>
    </table>
<?php endif; ?>

<table style="width:95%; margin-left: 3%;">
    <tr>
        <td style="color: red; width: 10%">Keterangan :</td>
        <td><?php echo CHtml::encode(CHtml::value($workOrder, 'note')); ?></td>
    </tr>
</table>

<table class="table-border">
    <tr>
        <td rowspan="9" width="50%">Drawing / Photo
            <br/>
            <?php echo CHtml::image(Yii::app()->baseUrl . '/images/saleOrder/' . $workOrder->saleOrder->filename, "image"/* , array("width"=>200) */, array('width' => '75%')); ?>  
        </td>
    </tr>
    <?php if ((int) $workOrder->saleOrder->process_type_id == 4): ?>
        <tr>
            <td width="40%" style="text-align: center;font-weight: bold">Check list Sebelum Proses</td>
            <td width="5%" style="text-align: center;font-weight: bold">Ya</td>
            <td width="5%" style="text-align: center;font-weight: bold">Tdk</td>
        </tr>
        <tr>
            <td>Jenis material diragukan</td>
            <td style="text-align: center;"><?php echo $workOrder->saleOrder->material_doubtful ? "X" : "" ?></td>
            <td style="text-align: center;"><?php echo!$workOrder->saleOrder->material_doubtful ? "X" : "" ?></td>
        </tr>
        <tr>
            <td>Design Kritis</td>
            <td style="text-align: center;"><?php echo $workOrder->saleOrder->design ? "X" : "" ?></td>
            <td style="text-align: center;"><?php echo!$workOrder->saleOrder->design ? "X" : "" ?></td>
        </tr>
        <tr>
            <td>Wire cut</td>
            <td style="text-align: center;"><?php echo $workOrder->saleOrder->wire_cut ? "X" : "" ?></td>
            <td style="text-align: center;"><?php echo!$workOrder->saleOrder->wire_cut ? "X" : "" ?></td>
        </tr>
        <tr>
            <td>Design tidak simetris</td>
            <td style="text-align: center;"><?php echo $workOrder->saleOrder->asymmetrical_design ? "X" : "" ?></td>
            <td style="text-align: center;"><?php echo!$workOrder->saleOrder->asymmetrical_design ? "X" : "" ?></td>
        </tr>      
        <tr>
            <td>Resiko deformasi</td>
            <td style="text-align: center;"><?php echo $workOrder->saleOrder->risk ? "X" : "" ?></td>
            <td style="text-align: center;"><?php echo!$workOrder->saleOrder->risk ? "X" : "" ?></td>
        </tr>    
        <tr>
            <td>Sudah pernah dikeraskan</td>
            <td style="text-align: center;"><?php echo $workOrder->saleOrder->is_hardness ? "X" : "" ?></td>
            <td style="text-align: center;"><?php echo!$workOrder->saleOrder->is_hardness ? "X" : "" ?></td>
        </tr>
        <tr>
            <td >Sudah Flame harden</td>
            <td style="text-align: center;"><?php echo $workOrder->saleOrder->is_flame_harden ? "X" : "" ?></td>
            <td style="text-align: center;"><?php echo!$workOrder->saleOrder->is_flame_harden ? "X" : "" ?></td>
        </tr>    
    <?php else: ?>
        <tr>
            <td width="40%" style="text-align: center;font-weight: bold">Check list Sebelum Proses</td>
            <td width="5%" style="text-align: center;font-weight: bold">Ya</td>
            <td width="5%" style="text-align: center;font-weight: bold">Tdk</td>
        </tr>
        <tr>
            <td>Jenis material diragukan</td>
            <td style="text-align: center;"><?php echo $workOrder->saleOrder->material_doubtful ? "X" : "" ?></td>
            <td style="text-align: center;"><?php echo!$workOrder->saleOrder->material_doubtful ? "X" : "" ?></td>
        </tr>
        <tr>
            <td>Design Kritis</td>
            <td style="text-align: center;"><?php echo $workOrder->saleOrder->design ? "X" : "" ?></td>
            <td style="text-align: center;"><?php echo!$workOrder->saleOrder->design ? "X" : "" ?></td>
        </tr>
        <?php if ($workOrder->nitriding_depth_id === null): ?>
            <tr>
                <td>Wire cut</td>
                <td style="text-align: center;"><?php echo $workOrder->saleOrder->wire_cut ? "X" : "" ?></td>
                <td style="text-align: center;"><?php echo!$workOrder->saleOrder->wire_cut ? "X" : "" ?></td>
            </tr>
            <tr>
                <td>Design tidak simetris</td>
                <td style="text-align: center;"><?php echo $workOrder->saleOrder->asymmetrical_design ? "X" : "" ?></td>
                <td style="text-align: center;"><?php echo!$workOrder->saleOrder->asymmetrical_design ? "X" : "" ?></td>
            </tr>
        <?php else: ?>
            <tr>
                <td>Sudah pernah di Nitriding</td>
                <td style="text-align: center;"><?php echo $workOrder->saleOrder->asymmetrical_design ? "X" : "" ?></td>
                <td style="text-align: center;"><?php echo!$workOrder->saleOrder->asymmetrical_design ? "X" : "" ?></td>
            </tr>
        <?php endif; ?>
        <tr>
            <td>Resiko deformasi</td>
            <td style="text-align: center;"><?php echo $workOrder->saleOrder->risk ? "X" : "" ?></td>
            <td style="text-align: center;"><?php echo!$workOrder->saleOrder->risk ? "X" : "" ?></td>
        </tr>
        <?php if ($workOrder->nitriding_depth_id === null): ?>
            <tr>
                <td>Sudah pernah dikeraskan</td>
                <td style="text-align: center;"><?php echo $workOrder->saleOrder->is_hardness ? "X" : "" ?></td>
                <td style="text-align: center;"><?php echo!$workOrder->saleOrder->is_hardness ? "X" : "" ?></td>
            </tr>
            <tr>
                <td >Sudah Flame harden</td>
                <td style="text-align: center;"><?php echo $workOrder->saleOrder->is_flame_harden ? "X" : "" ?></td>
                <td style="text-align: center;"><?php echo!$workOrder->saleOrder->is_flame_harden ? "X" : "" ?></td>
            </tr>
        <?php endif; ?>
    <?php endif; ?>
    <tr>
        <td>Dibuat oleh: </td>
        <td colspan="2"> <?php echo CHtml::encode(CHtml::value($workOrder, 'admin.name')); ?></td>
    </tr>
</table>