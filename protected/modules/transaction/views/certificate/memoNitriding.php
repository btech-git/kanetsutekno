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

Yii::app()->clientScript->registerScriptFile('https://www.gstatic.com/charts/loader.js');
Yii::app()->clientScript->registerScript('chart', "
    google.charts.load('current', {'packages':['corechart']});
    google.charts.setOnLoadCallback(drawChart);

        function drawChart() {
            var data = google.visualization.arrayToDataTable([
                ['Depth', 'HV', 'Lower Benchmark', 'Upper Benchmark'],
                ['0.00', ".CHtml::encode(CHtml::value($certificate->nitridingLot, 'depth_000')).", 513, 650],
                ['0.02', ".CHtml::encode(CHtml::value($certificate->nitridingLot, 'depth_002')).", 513, 650],
                ['0.04', ".CHtml::encode(CHtml::value($certificate->nitridingLot, 'depth_004')).", 513, 650],
                ['0.06', ".CHtml::encode(CHtml::value($certificate->nitridingLot, 'depth_006')).", 513, 650],
                ['0.08', ".CHtml::encode(CHtml::value($certificate->nitridingLot, 'depth_008')).", 513, 650],
                ['0.10', ".CHtml::encode(CHtml::value($certificate->nitridingLot, 'depth_010')).", 513, 650],
                ['0.11', ".CHtml::encode(CHtml::value($certificate->nitridingLot, 'depth_011')).", 513, 650],
                ['0.12', ".CHtml::encode(CHtml::value($certificate->nitridingLot, 'depth_012')).", 513, 650],
                ['0.13', ".CHtml::encode(CHtml::value($certificate->nitridingLot, 'depth_013')).", 513, 650],
                ['0.14', ".CHtml::encode(CHtml::value($certificate->nitridingLot, 'depth_014')).", 513, 650],
                ['0.15', ".CHtml::encode(CHtml::value($certificate->nitridingLot, 'depth_015')).", 513, 650],
                ['0.16', ".CHtml::encode(CHtml::value($certificate->nitridingLot, 'depth_016')).", 513, 650],
                ['0.17', ".CHtml::encode(CHtml::value($certificate->nitridingLot, 'depth_017')).", 513, 650],
                ['0.18', ".CHtml::encode(CHtml::value($certificate->nitridingLot, 'depth_018')).", 513, 650],
                ['0.19', ".CHtml::encode(CHtml::value($certificate->nitridingLot, 'depth_019')).", 513, 650],
                ['0.20', ".CHtml::encode(CHtml::value($certificate->nitridingLot, 'depth_020')).", 513, 650],
                ['0.25', ".CHtml::encode(CHtml::value($certificate->nitridingLot, 'depth_025')).", 513, 650],
                ['0.30', ".CHtml::encode(CHtml::value($certificate->nitridingLot, 'depth_030')).", 513, 650],
                ['0.35', ".CHtml::encode(CHtml::value($certificate->nitridingLot, 'depth_035')).", 513, 650],
                ['0.40', ".CHtml::encode(CHtml::value($certificate->nitridingLot, 'depth_040')).", 513, 650]
            ]);

            var options = {
              backgroundColor: 'transparent',
              legend: 'none',
              chartArea: {width: 600, height: 150},
              title: 'Nitriding Graph',
              pointSize: 5,
              hAxis: {
                title: 'Depth', 
                minValue: 0.00, 
                maxValue: 0.50, 
                titleTextStyle: {color: '#333'}
              },
              vAxis: {
                title: 'HV', 
                viewWindow: {
                    min: 0,
                    max: 1300,
                },
                ticks: [0, 100, 200, 300, 400, 500, 600, 700, 800, 900, 1000, 1100, 1200, 1300]
              }
            };

            var chart = new google.visualization.LineChart(document.getElementById('chart_div'));
            chart.draw(data, options);
        }
", 2);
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
    <h3>NITRIDING CERTIFICATE</h3>
</div>

<table class="table-border">
    <tr>
        <td class="td-border" style="width: 15%; vertical-align:center; font-weight:bold;">Customer</td>
        <td class="td-border"><?php echo CHtml::encode(CHtml::value($certificate, 'workOrderHeader.saleOrder.customer.company')); ?></td>
        <td class="td-border" style="text-align: left; font-weight: bold; width: 50%" rowspan="8">
            Drawing / Photo
            <center>
                <?php echo CHtml::image(Yii::app()->baseUrl . '/images/saleOrder/' . $certificate->workOrderHeader->saleOrder->filename, "image", array('width' => '65%')); ?>  
            </center>
        </td>
    </tr>
    <tr>
        <td class="td-border" style="vertical-align:center; font-weight:bold;">Date</td>
        <td class="td-border"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($certificate, 'date')))); ?></td>
    </tr>
    <tr>
        <td class="td-border" style="vertical-align:center; font-weight:bold;">Doc No.</td>
        <td class="td-border"><?php echo CHtml::encode(CHtml::value($certificate, 'workOrderHeader.saleOrder.delivery_number_reference')); ?></td>
    </tr>
    <tr>
        <td class="td-border" style="vertical-align:center; font-weight:bold;">No. TTP</td>
        <td class="td-border"><?php echo CHtml::encode($certificate->workOrderHeader->saleOrder->getCodeNumber(SaleOrder::CN_CONSTANT)); ?></td>
    </tr>
    <tr>
        <td class="td-border" style="vertical-align:center; font-weight:bold;">No. PK</td>
        <td class="td-border"><?php echo CHtml::encode($certificate->workOrderHeader->getCodeNumber(WorkOrderHeader::CN_CONSTANT)); ?></td>
    </tr>
    <tr>
        <td class="td-border" style="vertical-align:center; font-weight:bold;">Material</td>
        <td class="td-border"><?php echo CHtml::encode(CHtml::value($certificate, 'workOrderHeader.saleOrder.materialEquivalent.name')); ?></td>
    </tr>
<!--    <tr>
        <td class="td-border" style="vertical-align:center; font-weight:bold;">Hardness Request</td>
        <td class="td-border">
            <?php //$saleOrder = $certificate->workOrderHeader->saleOrder; ?>
            <?php //echo empty($saleOrder->saleOrderReceives) ? CHtml::encode($saleOrder->material_hardness) : CHtml::encode($saleOrder->materialHardness); ?>
        </td>
    </tr>-->
    <tr>
        <td class="td-border" style="vertical-align:center; font-weight:bold;">Depth Request</td>
        <td class="td-border"><?php echo CHtml::encode(CHtml::value($certificate, 'workOrderHeader.nitridingDepth.value')); ?></td>
    </tr>
</table>

<br/>

<table class="table-border">
    <?php $workOrder = $certificate->workOrderHeader; ?>
    <tr>
        <td class="td-border" style="width: 15%; text-align:center; font-weight:bold;">Part Name</td>
        <td class="td-border" style="text-align: center; font-weight: bold; width: 20%">Dimensi</td>
        <td class="td-border" style="text-align: center; font-weight: bold; width: 11%">HRC</td>
        <td class="td-border" style="width: 7%; text-align:center; font-weight:bold;">Qty</td>
        <td class="td-border" style="width: 7%;  text-align:center; font-weight:bold;">Weight</td>
        <td class="td-border" style="vertical-align: top; width: 40%; text-align: center;" rowspan="8" colspan="2">
            <?php echo CHtml::image(Yii::app()->baseUrl . '/images/cert_nitriding.png', "graph", array('width' => '65%')); ?>  
        </td>
    </tr>
    <?php if (empty($workOrder->saleOrder->saleOrderReceives)): ?>
        <tr>
            <td ><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.part_name_1')); ?></td>
            <td><?php echo (empty($workOrder->saleOrder->saleOrderDimensions[0])) ? "" : CHtml::encode($workOrder->saleOrder->saleOrderDimensions[0]->measurement); ?></td>
            <td><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.material_hardness')); ?></td>
            <td style="text-align: center;">
                <?php echo ($workOrder->saleOrder->quantity_1 == 0) ? '&nbsp;' : CHtml::encode(CHtml::value($workOrder, 'saleOrder.quantity_1')); ?>
            </td>
            <td style="text-align: center;">
                <?php echo ($workOrder->saleOrder->weight_1 == 0) ? '&nbsp;' : CHtml::encode(CHtml::value($workOrder, 'saleOrder.weight_1')); ?>
            </td>
        </tr>
        <tr>
            <td ><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.part_name_2')); ?></td>
            <td><?php echo (empty($workOrder->saleOrder->saleOrderDimensions[1])) ? "" : CHtml::encode($workOrder->saleOrder->saleOrderDimensions[0]->measurement); ?></td>
            <td><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.material_hardness')); ?></td>
            <td style="text-align: center;">
                <?php echo ($workOrder->saleOrder->quantity_2 == 0) ? '&nbsp;' : CHtml::encode(CHtml::value($workOrder, 'saleOrder.quantity_2')); ?>
            </td>
            <td style="text-align: center;">
                <?php echo ($workOrder->saleOrder->weight_2 == 0) ? '&nbsp;' : CHtml::encode(CHtml::value($workOrder, 'saleOrder.weight_2')); ?>
            </td>
        </tr>
        <tr>
            <td ><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.part_name_3')); ?></td>
            <td><?php echo (empty($workOrder->saleOrder->saleOrderDimensions[2])) ? "" : CHtml::encode($workOrder->saleOrder->saleOrderDimensions[0]->measurement); ?></td>
            <td><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.material_hardness')); ?></td>
            <td style="text-align: center;">
                <?php echo ($workOrder->saleOrder->quantity_3 == 0) ? '&nbsp;' : CHtml::encode(CHtml::value($workOrder, 'saleOrder.quantity_3')); ?>
            </td>
            <td style="text-align: center;">
                <?php echo ($workOrder->saleOrder->weight_3 == 0) ? '&nbsp;' : CHtml::encode(CHtml::value($workOrder, 'saleOrder.weight_3')); ?>
            </td>
        </tr>
        <tr>
            <td><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.part_name_4')); ?></td>
            <td><?php echo (empty($workOrder->saleOrder->saleOrderDimensions[3])) ? "" : CHtml::encode($workOrder->saleOrder->saleOrderDimensions[0]->measurement); ?></td>
            <td><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.material_hardness')); ?></td>
            <td style="text-align: center;">
                <?php echo ($workOrder->saleOrder->quantity_4 == 0) ? '&nbsp;' : CHtml::encode(CHtml::value($workOrder, 'saleOrder.quantity_4')); ?>
            </td>
            <td style="text-align: center;">
                <?php echo ($workOrder->saleOrder->weight_4 == 0) ? '&nbsp;' : CHtml::encode(CHtml::value($workOrder, 'saleOrder.weight_4')); ?>
            </td>
        </tr>
        <tr>
            <td><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.part_name_5')); ?></td>
            <td><?php echo (empty($workOrder->saleOrder->saleOrderDimensions[4])) ? "" : CHtml::encode($workOrder->saleOrder->saleOrderDimensions[0]->measurement); ?></td>
            <td><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.material_hardness')); ?></td>
            <td style="text-align: center;">
                <?php echo ($workOrder->saleOrder->quantity_5 == 0) ? '&nbsp;' : CHtml::encode(CHtml::value($workOrder, 'saleOrder.quantity_5')); ?>
            </td>
            <td style="text-align: center;">
                <?php echo ($workOrder->saleOrder->weight_5 == 0) ? '&nbsp;' : CHtml::encode(CHtml::value($workOrder, 'saleOrder.weight_5')); ?>
            </td>
        </tr>
        <tr>
            <td><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.part_name_6')); ?></td>
            <td><?php echo (empty($workOrder->saleOrder->saleOrderDimensions[5])) ? "" : CHtml::encode($workOrder->saleOrder->saleOrderDimensions[0]->measurement); ?></td>
            <td><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.material_hardness')); ?></td>
            <td style="text-align: center;">
                <?php echo ($workOrder->saleOrder->quantity_6 == 0) ? '&nbsp;' : CHtml::encode(CHtml::value($workOrder, 'saleOrder.quantity_6')); ?>
            </td>
            <td style="text-align: center;">
                <?php echo ($workOrder->saleOrder->weight_6 == 0) ? '&nbsp;' : CHtml::encode(CHtml::value($workOrder, 'saleOrder.weight_6')); ?>
            </td>
        </tr>
        <tr>
            <td><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.part_name_7')); ?></td>
            <td><?php echo (empty($workOrder->saleOrder->saleOrderDimensions[6])) ? "" : CHtml::encode($workOrder->saleOrder->saleOrderDimensions[0]->measurement); ?></td>
            <td><?php echo CHtml::encode(CHtml::value($workOrder, 'saleOrder.material_hardness')); ?></td>
            <td style="text-align: center;">
                <?php echo ($workOrder->saleOrder->quantity_7 == 0) ? '&nbsp;' : CHtml::encode(CHtml::value($workOrder, 'saleOrder.quantity_7')); ?>
            </td>
            <td style="text-align: center;">
                <?php echo ($workOrder->saleOrder->weight_7 == 0) ? '&nbsp;' : CHtml::encode(CHtml::value($workOrder, 'saleOrder.weight_7')); ?>
            </td>
        </tr>
    <?php else: ?>
        <?php foreach ($certificate->workOrderHeader->saleOrder->saleOrderReceives as $i => $saleOrderReceive): ?>
            <tr>
                <td class="td-border" style="text-align: center">
                    <?php echo CHtml::encode(CHtml::value($saleOrderReceive, 'orderReceiveDetail.item_name')); ?>
                </td>
                <td class="td-border" style="text-align: center">
                    <?php echo CHtml::encode(CHtml::value($saleOrderReceive, 'orderReceiveDetail.dimension')); ?>
                </td>
                <td class="td-border" style="text-align: center">
                    <?php echo CHtml::encode(CHtml::value($saleOrderReceive, 'orderReceiveDetail.material_hardness')); ?>
                </td>
                <td class="td-border" style="text-align: center">
                    <?php echo CHtml::encode(CHtml::value($saleOrderReceive, 'orderReceiveDetail.quantity')); ?>
                </td>
                <td class="td-border" style="text-align: center">
                    <?php echo CHtml::encode(CHtml::value($saleOrderReceive, 'orderReceiveDetail.weight')); ?>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php for ($j = 8, $i = $i % $j + 1; $j > $i; $j--): ?>
            <tr class="titems">
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
            </tr>
        <?php endfor; ?>
    <?php endif; ?>
</table>

<br/>

<table class="table-border">
	<tr>
        <td style="text-align: center;font-weight: bold; border: none" colspan="21">
            FINAL INSPECTION
        </td>
	</tr>
	<tr>
        <td class="td-border" colspan="21">
            <div class="completed-left" id="chart_div" style="width: 75%; height: 260px;"></div>
        </td>                            
	</tr>
    <tr style="font-size: smaller">
        <td>&nbsp;</td>
        <td style="text-align: center; border-left: 1px solid">0.00</td>
        <td style="text-align: center; border-left: 1px solid">0.02</td>
        <td style="text-align: center; border-left: 1px solid">0.04</td>
        <td style="text-align: center; border-left: 1px solid">0.06</td>
        <td style="text-align: center; border-left: 1px solid">0.08</td>
        <td style="text-align: center; border-left: 1px solid">0.10</td>
        <td style="text-align: center; border-left: 1px solid">0.11</td>
        <td style="text-align: center; border-left: 1px solid">0.12</td>
        <td style="text-align: center; border-left: 1px solid">0.13</td>
        <td style="text-align: center; border-left: 1px solid">0.14</td>
        <td style="text-align: center; border-left: 1px solid">0.15</td>
        <td style="text-align: center; border-left: 1px solid">0.16</td>
        <td style="text-align: center; border-left: 1px solid">0.17</td>
        <td style="text-align: center; border-left: 1px solid">0.18</td>
        <td style="text-align: center; border-left: 1px solid">0.19</td>
        <td style="text-align: center; border-left: 1px solid">0.20</td>
        <td style="text-align: center; border-left: 1px solid">0.25</td>
        <td style="text-align: center; border-left: 1px solid">0.30</td>
        <td style="text-align: center; border-left: 1px solid">0.35</td>
        <td style="text-align: center; border-left: 1px solid">0.40</td>
    </tr>
    <tr style="font-size: smaller">
        <td style="border-top: 1px solid; border-bottom: 1px solid">HV (0.05 kgf)</td>
        <td style="text-align: center; border-left: 1px solid; border-top: 1px solid; border-bottom: 1px solid">0</td>
        <td style="text-align: center; border-left: 1px solid; border-top: 1px solid; border-bottom: 1px solid">0</td>
        <td style="text-align: center; border-left: 1px solid; border-top: 1px solid; border-bottom: 1px solid">0</td>
        <td style="text-align: center; border-left: 1px solid; border-top: 1px solid; border-bottom: 1px solid">0</td>
        <td style="text-align: center; border-left: 1px solid; border-top: 1px solid; border-bottom: 1px solid">0</td>
        <td style="text-align: center; border-left: 1px solid; border-top: 1px solid; border-bottom: 1px solid; background-color: red">&nbsp;</td>
        <td style="text-align: center; border-left: 1px solid; border-top: 1px solid; border-bottom: 1px solid; background-color: red">&nbsp;</td>
        <td style="text-align: center; border-left: 1px solid; border-top: 1px solid; border-bottom: 1px solid; background-color: red">&nbsp;</td>
        <td style="text-align: center; border-left: 1px solid; border-top: 1px solid; border-bottom: 1px solid; background-color: red">&nbsp;</td>
        <td style="text-align: center; border-left: 1px solid; border-top: 1px solid; border-bottom: 1px solid; background-color: red">&nbsp;</td>
        <td style="text-align: center; border-left: 1px solid; border-top: 1px solid; border-bottom: 1px solid; background-color: red">&nbsp;</td>
        <td style="text-align: center; border-left: 1px solid; border-top: 1px solid; border-bottom: 1px solid; background-color: red">&nbsp;</td>
        <td style="text-align: center; border-left: 1px solid; border-top: 1px solid; border-bottom: 1px solid; background-color: red">&nbsp;</td>
        <td style="text-align: center; border-left: 1px solid; border-top: 1px solid; border-bottom: 1px solid; background-color: red">&nbsp;</td>
        <td style="text-align: center; border-left: 1px solid; border-top: 1px solid; border-bottom: 1px solid; background-color: red">&nbsp;</td>
        <td style="text-align: center; border-left: 1px solid; border-top: 1px solid; border-bottom: 1px solid; background-color: red">&nbsp;</td>
        <td style="text-align: center; border-left: 1px solid; border-top: 1px solid; border-bottom: 1px solid; background-color: red">&nbsp;</td>
        <td style="text-align: center; border-left: 1px solid; border-top: 1px solid; border-bottom: 1px solid; background-color: red">&nbsp;</td>
        <td style="text-align: center; border-left: 1px solid; border-top: 1px solid; border-bottom: 1px solid; background-color: red">&nbsp;</td>
        <td style="text-align: center; border-left: 1px solid; border-top: 1px solid; border-bottom: 1px solid; background-color: red">&nbsp;</td>
    </tr>
    <tr style="font-size: smaller">
        <td>HV (0.1 kgf)</td>
        <td style="text-align: center; border-left: 1px solid"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($certificate->nitridingLot, 'depth_000'))); ?></td>
        <td style="text-align: center; border-left: 1px solid"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($certificate->nitridingLot, 'depth_002'))); ?></td>
        <td style="text-align: center; border-left: 1px solid"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($certificate->nitridingLot, 'depth_004'))); ?></td>
        <td style="text-align: center; border-left: 1px solid"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($certificate->nitridingLot, 'depth_006'))); ?></td>
        <td style="text-align: center; border-left: 1px solid"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($certificate->nitridingLot, 'depth_008'))); ?></td>
        <td style="text-align: center; border-left: 1px solid"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($certificate->nitridingLot, 'depth_010'))); ?></td>
        <td style="text-align: center; border-left: 1px solid"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($certificate->nitridingLot, 'depth_011'))); ?></td>
        <td style="text-align: center; border-left: 1px solid"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($certificate->nitridingLot, 'depth_012'))); ?></td>
        <td style="text-align: center; border-left: 1px solid"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($certificate->nitridingLot, 'depth_013'))); ?></td>
        <td style="text-align: center; border-left: 1px solid"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($certificate->nitridingLot, 'depth_014'))); ?></td>
        <td style="text-align: center; border-left: 1px solid"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($certificate->nitridingLot, 'depth_015'))); ?></td>
        <td style="text-align: center; border-left: 1px solid"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($certificate->nitridingLot, 'depth_016'))); ?></td>
        <td style="text-align: center; border-left: 1px solid"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($certificate->nitridingLot, 'depth_017'))); ?></td>
        <td style="text-align: center; border-left: 1px solid"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($certificate->nitridingLot, 'depth_018'))); ?></td>
        <td style="text-align: center; border-left: 1px solid"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($certificate->nitridingLot, 'depth_019'))); ?></td>
        <td style="text-align: center; border-left: 1px solid"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($certificate->nitridingLot, 'depth_020'))); ?></td>
        <td style="text-align: center; border-left: 1px solid"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($certificate->nitridingLot, 'depth_025'))); ?></td>
        <td style="text-align: center; border-left: 1px solid"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($certificate->nitridingLot, 'depth_030'))); ?></td>
        <td style="text-align: center; border-left: 1px solid"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($certificate->nitridingLot, 'depth_035'))); ?></td>
        <td style="text-align: center; border-left: 1px solid"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($certificate->nitridingLot, 'depth_040'))); ?></td>
    </tr>
</table>

<br />

<table class="table-border">
    <tr>
        <td style="width: 25%; text-align: center;" class="td-border" rowspan="5" colspan="2">
            <?php if (isset($certificate->nitridingLot->filename_diffusion)): ?>
                <?php echo CHtml::image(Yii::app()->baseUrl . '/images/nitridingLot/' . $certificate->nitridingLot->filename_diffusion, '', array('width' => '88%')); ?>
            <?php endif; ?>
        </td>
        <td style="width: 25%; text-align: center;" class="td-border" rowspan="5" colspan="2">
            <?php if (isset($certificate->nitridingLot->filename_compound_layer)): ?>
                <?php echo CHtml::image(Yii::app()->baseUrl . '/images/nitridingLot/' . $certificate->nitridingLot->filename_compound_layer, '', array('width' => '88%')); ?>
            <?php endif; ?>
        </td>
        <td class="td-border" style="width: 15%; text-align:center; font-weight:bold;">Descriptions</td>
        <td class="td-border" style="text-align:center; font-weight:bold;">Standard</td>
        <td class="td-border" style="text-align:center; font-weight:bold;">Result</td>
    </tr>
    <tr>
        <td class="td-border" style="text-align:center; font-weight:bold;">Surface Hardness</td>
        <td class="td-border" style="text-align:center;">
            <?php echo ($certificate->nitridingLot->surface_hardness_standard == 0) ? '' : CHtml::encode(CHtml::value($certificate, 'nitridingLot.surface_hardness_standard')); ?>
        </td>
        <td class="td-border" style="text-align:center;">
            <?php echo ($certificate->nitridingLot->surface_hardness_result == 0) ? '' : CHtml::encode(CHtml::value($certificate, 'nitridingLot.surface_hardness_result')); ?>
        </td>
    </tr>
    <tr>
        <td class="td-border" style="text-align:center; font-weight:bold;">Case Depth</td>
        <td class="td-border" style="text-align:center;">
            <?php echo ($certificate->nitridingLot->diffusion_standard == 0) ? '' : CHtml::encode(CHtml::value($certificate, 'nitridingLot.diffusion_standard')); ?> mm 
        </td>
        <td class="td-border" style="text-align:center;">
            <?php echo ($certificate->nitridingLot->diffusion_result == 0) ? '' : CHtml::encode(CHtml::value($certificate, 'nitridingLot.diffusion_result')); ?> mm
        </td>
    </tr>
    <tr>
        <td class="td-border" style="text-align:center; font-weight:bold;">Compound Layer</td>
        <td class="td-border" style="text-align:center;">
            <?php echo (empty($certificate->nitridingLot->compound_layer_standard)) ? '' : CHtml::encode(CHtml::value($certificate, 'nitridingLot.compound_layer_standard')); ?> micron
        </td>
        <td class="td-border" style="text-align:center;">
            <?php echo ($certificate->nitridingLot->compound_layer_result == 0) ? '' : CHtml::encode(CHtml::value($certificate, 'nitridingLot.compound_layer_result')); ?> micron
        </td>
    </tr>
    <tr>
        <td class="td-border" style="text-align:center; font-weight:bold;">Visual Check</td>
        <td class="td-border" style="text-align:center;">
            <?php echo 'CLEAN, NO DEFECT & NO RUST'; ?>
            <?php //echo ($certificate->nitridingLot->case_depth_standard == 0) ? '' : CHtml::encode(CHtml::value($certificate, 'nitridingLot.case_depth_standard')); ?>
        </td>
        <td class="td-border" style="text-align:center;">
            <?php echo 'CLEAN, NO DEFECT & NO RUST'; ?>
            <?php //echo ($certificate->nitridingLot->case_depth_result == 0) ? '' : CHtml::encode(CHtml::value($certificate, 'nitridingLot.case_depth_result')); ?>
        </td>
    </tr>
    <tr>
        <td style="width: 12%; text-align:center; font-weight:bold;" class="td-border">Diffusion</td>
        <td class="td-border" style="text-align:center;">
            <?php echo ($certificate->nitridingLot->diffusion_result == 0) ? '' : CHtml::encode(CHtml::value($certificate, 'nitridingLot.diffusion_result')); ?> mm
        </td>
        <td style="width: 12%; text-align:center; font-weight:bold;" class="td-border">Compound Layer</td>
        <td class="td-border" style="text-align:center;">
            <?php echo ($certificate->nitridingLot->compound_layer_result == 0) ? '' : CHtml::encode(CHtml::value($certificate, 'nitridingLot.compound_layer_result')); ?> micron
        </td>

        <td class="td-border" style="text-align:center; font-weight:bold;">Lot #</td>
        <td colspan="2" class="td-border" style="text-align:center;">
            <?php echo $certificate->nitridingLot->getCodeNumber(NitridingLot::CN_CONSTANT) ?>
        </td>
    </tr>
</table>
<br/>
<table class="table-border" style="width: 90%; margin-left: 5%">
    <tr>
        <td class="td-border" style="width: 50%">Notes:</td>
        <td class="td-border">Dicheck & dibuat oleh</td>
        <td class="td-border" colspan="2">
            <!-- user id yang login -->
            <?php echo CHtml::encode(CHtml::value($certificate, 'admin.name')); ?>
        </td>
    </tr>
    <tr>
        <td class="td-border" style="width: 0%; height: 80px;" rowspan="2"><?php echo nl2br(CHtml::encode(CHtml::value($certificate, 'note'))); ?></td>
        <td class="td-border" style="text-align: center;font-weight: bold;">Approved By</td>
        <td class="td-border" style="text-align: center;font-weight: bold;">Quality Inspector</td>
    </tr>
    <tr>
         <td class="td-border" style="text-align: center; height: 50px;"></td>
        <td class="td-border" style="text-align: center; height: 50px;"></td>
    </tr>
</table>
