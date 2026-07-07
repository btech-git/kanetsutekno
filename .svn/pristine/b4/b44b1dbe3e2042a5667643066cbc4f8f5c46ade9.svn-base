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

<?php foreach (range(1, 2) as $num): ?>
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
                    <td class="td-border">Customer:</td>
                    <td class="td-border"><?php echo CHtml::encode(CHtml::value($orderReceive, 'customer.company')); ?></td>
                </tr>
                <tr>
                    <td class="td-border">Alamat:</td>
                    <td class="td-border"><?php echo nl2br(CHtml::encode(CHtml::value($orderReceive, 'customer.address'))); ?></td>
                </tr>
            </table>
        </div>                
    </div>
    <div style="display: inline-block; width: 39%; vertical-align: top;">
        <div>
            <table class="table-border">
                <tr>
                    <td class="td-border">ORDER RECEIVE</td>
                    <td class="td-border"><?php echo CHtml::encode($orderReceive->getCodeNumber(OrderReceiveHeader::CN_CONSTANT)); ?></td>
                </tr>
                <tr>
                    <td class="td-border">Tanggal</td>
                    <td class="td-border"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($orderReceive, 'date')))); ?></td>
                </tr>
                <tr>
                    <td class="td-border">SJ Customer #</td>
                    <td class="td-border"><?php echo CHtml::encode($orderReceive->customer_delivery_number); ?></td>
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
            <th style="text-align: center; width:10%">Jenis Proses</th>
            <th style="text-align: center; width:10%">HRC</th>
            <th style="text-align: center; width:15%">Dimensi</th>
            <th style="text-align: center; width:10%">Berat (Kg)</th>
            <th style="text-align: center; width:10%">Qty</th>  
            <th style="text-align: center; width:5%">Satuan</th> 
        </tr>
        <?php foreach ($orderReceive->orderReceiveDetails as $i => $detail): ?>
            <?php $nomor = $i + 1; ?>
            <tr class="titems">
                <td style="text-align: center"><?php echo $nomor; ?></td> 
                <td>  
                    <?php echo CHtml::encode(CHtml::value($detail, 'item_name')); ?>                   
                </td>    

                <td style="text-align: center">
                    <?php echo CHtml::encode(CHtml::value($detail, 'material_name')); ?>
                </td>

                <td style="text-align: center;">
                    <?php echo CHtml::encode(CHtml::value($detail, 'processType.name')); ?>
                </td>   

                <td style="text-align: center;">
                    <?php echo CHtml::encode(CHtml::value($detail, 'material_hardness')); ?>
                </td>   

                <td style="text-align: center;">
                    <?php echo CHtml::encode(CHtml::value($detail, 'dimension')); ?>
                </td>   

                <td style="text-align: right;">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, 'weight'))); ?>
                </td>  

                <td style="text-align: center;">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($detail, 'quantity'))); ?>
                </td> 

                <td style="text-align: center;">
                    <?php echo CHtml::encode(CHtml::value($detail, 'unit.name')); ?>
                </td>   
            </tr>
            <?php $nomor++; ?>
        <?php endforeach; ?>
        <?php for ($j = 7, $i = $i % $j + 1; $j > $i; $j--): ?>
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
        <tr>
            <td colspan="6" style="text-align: right; border-top: 2px solid">Total:</td>
            <td style="text-align: right; border-top: 2px solid">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($orderReceive, 'totalWeight'))); ?>
            </td>  
            <td style="text-align: center; border-top: 2px solid">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($orderReceive, 'totalQuantity'))); ?>
            </td> 
            <td style="border-top: 2px solid">&nbsp;</td>
        </tr>
    </table>

    <br /><br />

    <div style="display: inline-block; width: 40%; vertical-align: top;">
        <div style="font-weight:bold; font-style: italic;" class="divtable">
            <div  class="divtablecell sig1">
                <div>Pengirim,</div>
                <div style="height: 50px;"></div>
                <div>Date:</div>
            </div>
            <div  class="divtablecell sig2">
                <div>Security</div>
                <div style="height: 50px;"></div>
                <div>Date:</div>
            </div>
            <div  class="divtablecell sig3">
                <div>Penerima,</div>
                <div style="height: 50px;"></div>
                <div>Date:</div>
            </div>
        </div>
    </div>
    <div style="display: inline-block; width: 59%; vertical-align: top;">
        <div>
            <table>
                <tr>
                    <td style="font-weight: bold; text-decoration: underline">Catatan</td>
                </tr>
                <tr>
                    <td>
                        <?php echo nl2br(CHtml::encode(CHtml::value($orderReceive, 'note'))); ?>
                    </td>
                </tr>
            </table>    
        </div>
    </div>  
<br /><br /><br /><br /><br />
<?php endforeach; ?>  