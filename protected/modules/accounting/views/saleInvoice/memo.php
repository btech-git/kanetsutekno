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
        <div style="display: inline-block; width: 25%; text-align: left"><?php echo CHtml::image(Yii::app()->baseUrl . '/images/logo.png', "logo"); ?></div>     
        <div style="display: inline-block; width: 74%; text-align: left"><?php echo CHtml::image(Yii::app()->baseUrl . '/images/logo2.png', "logo"); ?></div>
    </div>
    <div style="margin-left: 2%">
        <table class="table-border">
            <tr>
                <td class="td-border">Kepada Yth :</td>
                <td class="td-border"><?php echo CHtml::encode(CHtml::value($saleInvoice, 'customer.company')); ?></td>
            </tr>
            <tr>
                <td class="td-border"></td>
                <td class="td-border"><?php echo CHtml::encode(CHtml::value($saleInvoice, 'customer.address')); ?></td>
            </tr>
        </table>
    </div>                
</div>
<div style="display: inline-block; width: 39%; vertical-align: top;">
    <div style="text-align: right; padding-right: 10px;">
        <h1>Invoice</h1>
    </div>
    <div>
        <table class="table-border">
            <tr>
                <td class="td-border">Tanggal Invoice</td>
                <td class="td-border"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($saleInvoice, 'date')))); ?></td>
            </tr>
        </table>    
    </div>
</div>

<table class="memo">
    <tr id="theader">
        <th style="width: 5%">No</th>
        <th style="text-align: center">Nama Barang</th>
        <th style="text-align: center; width:10%">Material</th>
        <th style="text-align: center; width:10%">Proses HT</th>
        <th style="text-align: center; width:10%">HRC</th>
        <th style="text-align: center; width:10%">Pricing Type</th>
        <th style="text-align: center; width:10%">Berat(kg)</th>
        <th style="text-align: center; width:5%">Qty</th>
        <th style="text-align: center; width:5%">Satuan</th>    
        <th style="text-align: center; width:10%">Harga</th>
        <th style="text-align: center; width:5%">Disc(%)</th>
        <th style="text-align: center; width:10%">Total</th>    
    </tr>
    <?php $nomor = 1; ?>
    <?php foreach ($saleInvoice->saleInvoiceDetails as $i => $detail): ?>
        <?php if ($detail->is_inactive == 0): ?>
            <tr class="titems">
                <td style="text-align: center"><?php echo $nomor; ?></td> 
                <td>
                    <?php echo CHtml::encode(CHtml::value($detail, 'deliveryDetail.orderTransactionDetail.orderReceiveDetail.item_name')); ?>
                </td>

                <td>
                    <?php echo CHtml::encode(CHtml::value($detail, 'deliveryDetail.orderTransactionDetail.orderReceiveDetail.materialEquivalent.material.name')); ?>
                </td>

                <td>
                    <?php echo CHtml::encode(CHtml::value($detail, 'deliveryDetail.orderTransactionDetail.orderReceiveDetail.processType.name')); ?>
                </td>

                <td style="text-align: center">
                    <?php echo CHtml::encode(CHtml::value($detail, 'deliveryDetail.orderTransactionDetail.orderReceiveDetail.material_hardness')); ?>
                </td>

                <td style="text-align: center">
                    <?php echo CHtml::encode(CHtml::value($detail, 'deliveryDetail.orderTransactionDetail.customerPricingType.pricingType.name')); ?>
                </td>

                <td style="text-align: right">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'weight'))); ?>
                </td>

                <td style="text-align: center">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'quantity'))); ?>
                </td>

                <td style="text-align: center">
                    <?php echo CHtml::encode(CHtml::value($detail, 'deliveryDetail.orderTransactionDetail.orderReceiveDetail.unit.name')); ?>
                </td>

                <td style="text-align:right;">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'unit_price'))); ?>
                </td>
                <td style="text-align:right;">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'discount'))); ?>
                </td>
                <td style="text-align: right;">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'total'))); ?>
                </td>                  
            </tr>
            <?php $nomor++; ?>
        <?php endif; ?>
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
            <td>&nbsp;</td>           
        </tr>
    <?php endfor; ?>
</table>

<div style="display: inline-block; width: 60%; vertical-align: top;">
    <div>
        <div style="display: inline-block; width: 5%; text-align: left">Say:</div>              
        <div style="border: 1px solid;  display: inline-block; width: 94%; text-align: left">
            <?php echo CHtml::encode(NumberWord::numberName(floor(CHtml::value($saleInvoice, 'grandTotal')))); ?>
            rupiah
        </div>        
    </div>
    <br/>
    <div style="border: 1px solid;">
        Description:
        <div style="line-height: 50px;">
            <?php echo CHtml::encode(CHtml::value($saleInvoice, 'note')); ?>
        </div>
    </div>
    <br/>
    <div style="border: 1px solid;">
        Note: <br/>
        Pembayaran dapat ditransfer ke rekening <br/>
        BCA KCU Cikarang <br/>
        A/C 5220693777 <br/>
        &nbsp; <br/>
        Mohon bukti transfer difax ke 021-2961 7753 / Email ke <br/>
        account@kanetsutekno.com
    </div>
</div>
<div style="display: inline-block; width: 39%; vertical-align: top;">
    <div style="border: 1px solid; padding: 0 7px;">
        <div>
            <div style="display: inline-block; width: 50%; text-align: left; font-weight: bold;">Sub Total:</div>              
            <div style="display: inline-block; width: 49%; text-align: right">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', floor(CHtml::value($saleInvoice, 'subTotal')))); ?>
            </div>        
        </div>
        <div>
            <div style="display: inline-block; width: 50%; text-align: left; font-weight: bold;">Discount:</div>              
            <div style="display: inline-block; width: 49%; text-align: right">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', floor(CHtml::value($saleInvoice, 'discount')))); ?>
            </div>        
        </div>
        <?php if ($saleInvoice->is_tax): ?>       
            <div>
                <div style="display: inline-block; width: 50%; text-align: left; font-weight: bold;">
                    PPN <?php echo ((int) $saleInvoice->is_tax === 0) ? 0 : 10; ?>%
                </div>
                <div style="display: inline-block; width: 49%; text-align: right">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', floor(CHtml::value($saleInvoice, 'calculatedTax')))); ?>
                </div>                     
            </div>
        <?php endif; ?>
        <div>
            <div style="display: inline-block; width: 50%; text-align: left; font-weight: bold;">Ongkos Kirim:</div>              
            <div style="display: inline-block; width: 49%; text-align: right">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', floor(CHtml::value($saleInvoice, 'shipping_fee')))); ?>
            </div>        
        </div>
        <div>
            <div style="display: inline-block; width: 50%; text-align: left; font-weight: bold;">Grand Total:</div>              
            <div style="display: inline-block; width: 49%; text-align: right">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', floor(CHtml::value($saleInvoice, 'grandTotal')))); ?>
            </div>        
        </div>        
    </div>
    <br/>
    <br/>
    <div>
        PT KANETSU TEKNO INDONESIA
        <br/>
        <br/>
        <br/>
        <br/>
        <br/>
        <br/>        
        Vicky Setiawan
    </div>
</div>



