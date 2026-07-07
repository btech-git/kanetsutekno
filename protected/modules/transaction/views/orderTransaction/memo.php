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

    .sig1 { width: 30% }
    .sig2 { width: 30% }
    .sig3 { width: 30% }
');
?>

<div style="display: inline-block; width: 60%; vertical-align: top;">
    <div>
        <div style="display: inline-block; width: 40%; text-align: left; padding-left: 40px">
            <?php echo CHtml::image(Yii::app()->baseUrl . '/images/logo.png', "logo"); ?>
        </div>     
        <div style="display: inline-block; width: 45%; text-align: left">
            <?php echo CHtml::image(Yii::app()->baseUrl . '/images/logo2.png', "logo"); ?>
        </div>
    </div>
    <div style="margin-left: 5%">
        <table class="table-border">
            <tr>
                <td class="td-border">Customer:</td>
                <td class="td-border"><?php echo CHtml::encode(CHtml::value($orderTransaction, 'customerIdBilling.company')); ?></td>
            </tr>
            <tr>
                <td class="td-border">Alamat:</td>
                <td class="td-border"><?php echo nl2br(CHtml::encode(CHtml::value($orderTransaction, 'customerIdBilling.address'))); ?></td>
            </tr>
        </table>
    </div>                
</div>
<div style="display: inline-block; width: 39%; vertical-align: top;">
    <div>
        <table class="table-border">
            <tr>
                <td class="td-border">SALES ORDER</td>
                <td class="td-border"><?php echo CHtml::encode($orderTransaction->getCodeNumber(OrderTransactionHeader::CN_CONSTANT)); ?></td>
            </tr>
            <tr>
                <td class="td-border">Tanggal</td>
                <td class="td-border"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($orderTransaction, 'date')))); ?></td>
            </tr>
            <tr>
                <td class="td-border">SJ Customer #</td>
                <td class="td-border"><?php echo CHtml::encode($orderTransaction->orderReceiveHeader->customer_delivery_number); ?></td>
            </tr>
            <tr>
                <td class="td-border">Order Receive #</td>
                <td class="td-border"><?php echo CHtml::encode($orderTransaction->orderReceiveHeader->getCodeNumber(OrderReceiveHeader::CN_CONSTANT)); ?></td>
            </tr>
            <tr>
                <td class="td-border">PO Customer #</td>
                <td class="td-border"><?php echo CHtml::encode($orderTransaction->reference_number); ?></td>
            </tr>
        </table>    
    </div>
</div>

<br /><br />

<table class="memo" style="margin-right: 1%;">
    <tr id="theader">
        <th style="width: 5%">No</th>
        <th style="text-align: center">Nama Barang</th>
        <th style="text-align: center; width:10%">Material</th>
        <th style="text-align: center; width:10%">HRC</th>
        <th style="text-align: center; width:15%">Dimensi</th>
        <th style="text-align: center; width:5%">Berat (Kg)</th>
        <th style="text-align: center; width:5%">Qty</th>  
        <th style="text-align: center; width:5%">Satuan</th> 
        <th style="text-align: center; width:10%">Harga</th>
        <th style="text-align: center; width:5%">Disc (%)</th>  
        <th style="text-align: center; width:15%">Total</th> 
    </tr>
    <?php foreach ($orderTransaction->orderTransactionDetails as $i => $detail): ?>
        <?php $nomor = $i + 1; ?>
        <tr class="titems">
            <td style="text-align: center"><?php echo $nomor; ?></td> 
            <td>  
                <?php echo CHtml::encode(CHtml::value($detail, 'orderReceiveDetail.item_name')); ?>                   
            </td>    
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($detail, 'orderReceiveDetail.material_name')); ?>
            </td>
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($detail, 'orderReceiveDetail.material_hardness')); ?>
            </td>   
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($detail, 'orderReceiveDetail.dimension')); ?>
            </td>   
            <td style="text-align: right;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'weight'))); ?>
            </td>  
            <td style="text-align: center;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'quantity'))); ?>
            </td> 
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($detail, 'orderReceiveDetail.unit.name')); ?>
            </td>   
            <td style="text-align: right;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'unit_price'))); ?>
            </td>  
            <td style="text-align: right;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'discount'))); ?>
            </td> 
            <td style="text-align: right;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'total'))); ?>
            </td>             
        </tr>
        <?php $nomor++; ?>
    <?php endforeach; ?>
    <?php for ($j = 12, $i = $i % $j + 1; $j > $i; $j--): ?>
        <tr class="titems">
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>
            <td>&nbsp;</td>  
            <td>&nbsp;</td>
            <td>&nbsp;</td>    
            <td>&nbsp;</td>
            <td>&nbsp;</td>   
            <td>&nbsp;</td>    
            <td>&nbsp;</td>
            <td>&nbsp;</td>            
        </tr>
    <?php endfor; ?>
    <tr>
        <td colspan="5" style="text-align: right; border-top: 2px solid; font-weight: bold">Total:</td>
        <td style="text-align: right; border-top: 2px solid; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($orderTransaction, 'totalWeight'))); ?>
        </td>  
        <td style="text-align: center; border-top: 2px solid; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($orderTransaction, 'totalQuantity'))); ?>
        </td> 
        <td style="border-top: 2px solid; text-align:right; font-weight: bold" colspan="3">Sub Total</td>
        <td style="border-top: 2px solid; text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $orderTransaction->subTotal)); ?>
        </td>
    </tr>           
    <tr>
        <td colspan="10" style="text-align:right">Discount</td>
        <td style="text-align: right">
            - <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $orderTransaction->discount)); ?>
        </td>
    </tr>           
    <!--Tax-->
    <tr>
        <td colspan="10" style="text-align:right">
            PPN 10%           
        </td>
        <td style="text-align: right">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $orderTransaction->calculatedTax)); ?>
        </td>
    </tr>

    <tr>
        <td colspan="10" style="font-weight: bold; text-align:right">Grand Total</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $orderTransaction->grandTotal)); ?>
        </td>
    </tr>
</table>

<br />

<div style="display: inline-block; width: 59%; vertical-align: top;">
    <div>
        <table>
            <tr>
                <td style="font-weight: bold; text-decoration: underline">Catatan</td>
            </tr>
            <tr>
                <td>
                    <?php echo nl2br(CHtml::encode(CHtml::value($orderTransaction, 'note'))); ?>
                </td>
            </tr>
        </table>    
    </div>
</div>

<br />

<div style="display: inline-block; width: 40%; vertical-align: top; padding-left: 40px">
    <div style="font-weight:bold; font-style: italic;" class="divtable">
        <div class="divtablecell sig1">
            <div>Sales Admin,</div>
            <div style="height: 80px;"></div>
            <div>Date:</div>
        </div>
        <div class="divtablecell sig2">
            <div>Marketing,</div>
            <div style="height: 80px;"></div>
            <div>Date:</div>
        </div>
        <div class="divtablecell sig3">
            <div >Approved by,</div>
            <div style="height: 80px;"></div>
            <div>Date:</div>
        </div>
    </div>
</div>