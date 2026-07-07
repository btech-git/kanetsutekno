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
        <div style="display: inline-block; width: 40%; text-align: left"><?php echo CHtml::image(Yii::app()->baseUrl . '/images/logo.png', "logo"); ?></div>     
        <div style="display: inline-block; width: 59%; text-align: left"><?php echo CHtml::image(Yii::app()->baseUrl . '/images/logo2.png', "logo"); ?></div>
    </div>
    <div style="margin-left: 2%">
        <table class="table-border">
            <tr>
                <td class="td-border">Bill To:</td>
                <td class="td-border"><?php echo CHtml::encode(CHtml::value($deliveryHeader, 'orderTransactionHeader.customerIdBilling.company')); ?></td>
            </tr>
            <tr>
                <td class="td-border"></td>
                <td class="td-border"><?php echo nl2br(CHtml::encode(CHtml::value($deliveryHeader, 'orderTransactionHeader.customerIdBilling.address'))); ?></td>
            </tr>
            <tr>
                <td class="td-border">Ship To:</td>
                <td class="td-border"><?php echo CHtml::encode(CHtml::value($deliveryHeader, 'orderTransactionHeader.customerIdShipping.company')); ?></td>
            </tr>
            <tr>
                <td class="td-border"></td>
                <td class="td-border"><?php echo nl2br(CHtml::encode(CHtml::value($deliveryHeader, 'orderTransactionHeader.customerIdShipping.address'))); ?></td>
            </tr>
        </table>
    </div>                
</div>
<div style="display: inline-block; width: 39%; vertical-align: top;">
    <div>
        <table class="table-border">
            <tr>
                <td class="td-border">Surat Jalan No.</td>
                <td class="td-border"><?php echo CHtml::encode($deliveryHeader->getCodeNumber(DeliveryHeader::CN_CONSTANT)); ?></td>
            </tr>
            <tr>
                <td class="td-border">Tanggal Delivery</td>
                <td class="td-border"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($deliveryHeader, 'date')))); ?></td>
            </tr>
            <tr>
                <td class="td-border">Terms</td>
                <td class="td-border"><?php echo CHtml::encode($deliveryHeader->orderTransactionHeader->customerIdBilling->paymentTerm->name); ?></td>
            </tr>
            <tr>
                <td class="td-border">PO No.</td>
                <td class="td-border"><?php echo CHtml::encode(CHtml::value($deliveryHeader, 'orderTransactionHeader.reference_number')); ?></td>
            </tr>
            <tr>
                <td class="td-border">Penerimaan #.</td>
                <td class="td-border"><?php echo CHtml::encode($deliveryHeader->orderTransactionHeader->orderReceiveHeader->getCodeNumber(OrderReceiveHeader::CN_CONSTANT)); ?></td>
            </tr>
        </table>    
    </div>
</div>

<br /><br />

<table class="memo" style="margin-right: 1%;">
    <tr id="theader">
        <th style="width: 5%">No</th>
        <th style="text-align: center">Nama Barang</th>
        <th style="text-align: center; width:15%">Material</th>
        <th style="text-align: center; width:10%">Proses HT</th>
        <th style="text-align: center; width:10%">HRC</th>
        <th style="text-align: center; width:10%">Certificate #</th>
        <th style="text-align: center; width:10%">Qty (Pcs)</th>
        <th style="text-align: center; width:10%">Berat (Kg)</th>
        <th style="text-align: center; width:5%">Satuan</th>
    </tr>
    <?php foreach ($deliveryHeader->deliveryDetails as $i => $detail): ?>
        <?php $nomor = $i + 1; ?>
        <tr class="titems">
            <td style="text-align: center"><?php echo $nomor; ?></td>
            <td>  
                <?php echo CHtml::encode(CHtml::value($detail, 'orderTransactionDetail.orderReceiveDetail.item_name')); ?>                   
            </td>    
            
            <td>
                <?php echo CHtml::encode(CHtml::value($detail, 'orderTransactionDetail.orderReceiveDetail.material_name')); ?>
            </td>
            
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($detail, 'orderTransactionDetail.orderReceiveDetail.processType.name')); ?>
            </td>   
            
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($detail, 'orderTransactionDetail.orderReceiveDetail.material_hardness')); ?>
            </td>   
            
            <td style="text-align: center">
                <?php echo CHtml::encode($detail->certificateHeader->getCodeNumber(CertificateHeader::CN_CONSTANT)); ?>
            </td>   
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($detail, 'quantity')); ?>
            </td>            
            
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($detail, 'weight')); ?>
            </td>     
            
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($detail, 'orderTransactionDetail.orderReceiveDetail.unit.name')); ?>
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
        </tr>
    <?php endfor; ?>
</table>

<br /><br />

<div style="display: inline-block; width: 40%; vertical-align: top;">
    <div style="font-weight:bold; font-style: italic;" class="divtable">
        <div  class="divtablecell sig1">
            <div>Prepared By,</div>
            <div style="height: 80px;"></div>
            <div>Date:</div>
        </div>
        <div  class="divtablecell sig2">
            <div>Approved By,</div>
            <div style="height: 80px;"></div>
            <div>Date:</div>
        </div>
        <div  class="divtablecell sig3">
            <div>Shipped By,</div>
            <div style="height: 80px;"></div>
            <div>Date:</div>
        </div>
        <div class="divtablecell sig4">
            <div >Received By,</div>
            <div style="height: 80px;"></div>
            <div>Date:</div>
        </div>
    </div>
</div>
<div style="display: inline-block; width: 59%; vertical-align: top;">
    <div>
        <table class="table-border">
            <tr>
                <td class="td-border" style="font-weight: bold; text-decoration: underline">Description</td>
            </tr>
            <tr>
                <td class="td-border"><?php echo nl2br(CHtml::encode(CHtml::value($deliveryHeader, 'note'))); ?></td>
            </tr>
            <tr>
                <td class="td-border">Jika terjadi kesalahan proses, maka kami hanya akan mengganti kerugian seharga material</td>
            </tr>
        </table>    
    </div>
</div>