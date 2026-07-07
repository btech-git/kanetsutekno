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

<div style="display: inline-block; width: 60%; vertical-align: top;">
    <div>
        <div style="display: inline-block; width: 25%; text-align: left">
            <?php echo CHtml::image(Yii::app()->baseUrl . '/images/logo.png', "logo"); ?>
        </div>     
        <div style="display: inline-block; width: 74%; text-align: left">
            <?php echo CHtml::image(Yii::app()->baseUrl . '/images/logo2.png', "logo"); ?>
        </div>
    </div>
    <div style="margin-left: 2%">
        <table class="table-border">
            <tr>
                <td class="td-border">Batch # :</td>
                <td class="td-border"><?php echo CHtml::encode($batchProcess->getCodeNumber(BatchProcessHeader::CN_CONSTANT)); ?></td>
            </tr>
            <tr>
                <td class="td-border">Tanggal</td>
                <td class="td-border"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($batchProcess, 'date')))); ?></td>
            </tr>
        </table>
    </div>                
</div>
<div style="display: inline-block; width: 39%; vertical-align: top;">
    <div style="text-align: right; padding-right: 10px;">
        <h1>Batch</h1>
    </div>
    <div>
        <table class="table-border">
            <tr>
                <td class="td-border">Catatan</td>
                <td class="td-border"><?php echo CHtml::encode(CHtml::value($batchProcess, 'note')); ?></td>
            </tr>
        </table>    
    </div>
</div>

<table class="memo">
    <tr id="theader">
        <th style="width: 5%">No</th>
        <th style="width: 15%">Perintah Kerja #</th>
        <th style="width: 15%">Tanggal</th>
        <th style="width: 15%">Material</th>
        <th>Customer</th>      
        <th style="width: 15%; border-right: 1px solid; text-align: center; border-bottom: 1px solid">Proses</th>  
        <th style="width: 10%">Berat</th>
    </tr>
    <?php $nomor = 1; ?>
    <?php foreach ($batchProcess->batchProcessDetails as $i => $detail): ?>
        <?php if ($detail->is_inactive == 0): ?>
            <tr class="titems">
                <td style="text-align: center"><?php echo $nomor; ?></td> 
                <td>
                    <?php echo CHtml::encode($detail->workOrderHeader->getCodeNumber(WorkOrderHeader::CN_CONSTANT)); ?>
                </td>
                <td style="text-align: center">
                    <?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::value($detail, 'workOrderHeader.date'))); ?>
                </td>
                <td style="text-align: center; font-size: 12px">
                    <?php echo CHtml::encode(CHtml::value($detail, 'material.name')); ?>
                </td>
                <td>
                    <?php echo CHtml::encode(CHtml::value($detail, 'workOrderHeader.saleOrder.customer.company')); ?>
                </td>
                <td style="border-right: 1px solid">
                    <?php echo CHtml::encode(CHtml::value($detail, 'processType.name')); ?>
                </td>
                <td style="text-align: right">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'weight'))); ?>
                </td>        
            </tr>
            <?php $nomor++; ?>
        <?php endif; ?>
    <?php endforeach; ?>
    <?php for ($j = 10, $i = $i % $j + 1; $j > $i; $j--): ?>
        <tr class="titems">
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
        </tr>
    <?php endfor; ?>
</table>

<table class="memo">
    <tr id="theader">
        <th style="width: 70%">Proses</th>
        <th style="width: 30%">Berat</th>
    </tr>
    <?php $lastId = '';?>
    <?php foreach ($batchProcess->batchProcessDetails(array('order' => 'process_type_id')) as $i => $detail): ?>
        <?php $processTypeId = CHtml::value($detail, 'process_type_id'); ?>
        <?php if ($lastId !== $processTypeId && !$detail->is_inactive): ?>
            <tr class="titems">
                <td style="border-right: 1px solid">
                    <?php echo CHtml::encode(CHtml::value($detail, 'processType.name')); ?>
                </td>
                <td style="text-align: right">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $batchProcess->getTotalWeightByProcessType($processTypeId))); ?>
                </td>
            </tr>
        <?php endif; ?>
        <?php $lastId = $processTypeId; ?>
    <?php endforeach; ?>
</table>

<table class="memo">
    <tr id="theader">
        <th style="width: 70%">Material</th>
        <th style="width: 30%">Berat</th>
    </tr>
    <?php $lastId = '';?>
    <?php foreach ($batchProcess->batchProcessDetails(array('order' => 'material_id')) as $i => $detail): ?>
        <?php $materialId = CHtml::value($detail, 'material_id'); ?>
        <?php if ($lastId !== $materialId && !$detail->is_inactive): ?>
            <tr class="titems">
                <td>
                    <?php echo CHtml::encode(CHtml::value($detail, 'material.name')); ?>
                </td>
                <td style="text-align: right">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $batchProcess->getTotalWeightByMaterial($materialId))); ?>
                </td>
            </tr>
        <?php endif; ?>
        <?php $lastId = $materialId; ?>
    <?php endforeach; ?>
</table>

<table class="memo">
    <tr id="theader">
        <td style="text-align: right; font-weight: bold; width: 70%">Total KG</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($batchProcess, 'weight'))); ?>
        </td>
    </tr>
</table>

<div style="text-align: center">
    Drawing / Photo
    <?php echo CHtml::image(Yii::app()->baseUrl . '/images/batchProcess/' . $batchProcess->filename, "image", array('width' => '30%')); ?>  
</div>