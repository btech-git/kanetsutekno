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
        padding: 5px;
        vertical-align:top;
    }
    
    .border-top: 1px solid;

    .sig1 { width: 25% }
    .sig2 { width: 25% }
');
?>

<div style="display: inline-block; width: 55%; vertical-align: top;">
    <div>
        <div style="display: inline-block; width: 45%; text-align: left">
            <?php echo CHtml::image(Yii::app()->baseUrl . '/images/logo.png', "logo"); ?>
        </div>     
        <div style="display: inline-block; width: 54%; text-align: left">
            <?php echo CHtml::image(Yii::app()->baseUrl . '/images/logo2.png', "logo"); ?>
        </div>
    </div>
    <div style="margin-left: 2%">
        <table class="table-border">
            <tr>
                <td class="td-border" style="width:7%">Bill to :</td>
                <td class="td-border"><?php echo CHtml::encode(CHtml::value($transactionOrder, 'customerIdBilling.company')); ?></td>
            </tr>
            <tr>
                <td class="td-border"></td>
                <td class="td-border"><?php echo nl2br(CHtml::encode(CHtml::value($transactionOrder, 'customerIdBilling.address'))); ?></td>
            </tr>
            <tr>
                <td class="td-border">Ship to :</td>
                <td class="td-border"><?php echo CHtml::encode(CHtml::value($transactionOrder, 'customerIdShipping.company')); ?></td>
            </tr>
            <tr>
                <td class="td-border"></td>
                <td class="td-border"><?php echo nl2br(CHtml::encode(CHtml::value($transactionOrder, 'customerIdShipping.address'))); ?></td>
            </tr>
        </table>
    </div>                
</div>
<div style="display: inline-block; width: 43%; vertical-align: top;">
    <div style="text-align: right; padding-right: 10px;">
        <h1>Sales Order</h1>
    </div>
    <div>
        <table class="table-border">
            <tr>
                <td class="td-border">Sales Order #</td>
                <td class="td-border"><?php echo CHtml::encode($transactionOrder->getCodeNumber(TransactionOrder::CN_CONSTANT)); ?></td>
            </tr>
            <tr>
                <td class="td-border">Tanggal SO</td>
                <td class="td-border"><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($transactionOrder, 'date')))); ?></td>
            </tr>
            <tr>
                <td class="td-border">Order Sheet #</td>
                <td class="td-border"><?php echo CHtml::encode($transactionOrder->saleOrder->getCodeNumber(SaleOrder::CN_CONSTANT)); ?></td>
            </tr>
            <tr>
                <td class="td-border">PO #</td>
                <td class="td-border"><?php echo CHtml::encode($transactionOrder->reference_number); ?></td>
            </tr>
            <tr>
                <td class="td-border">Salesman</td>
                <td class="td-border"><?php echo CHtml::encode($transactionOrder->customerIdBilling->employeeIdSalesman->name); ?></td>
            </tr>
            <tr>
                <td class="td-border">Payment Term</td>
                <td class="td-border"><?php echo CHtml::encode($transactionOrder->customerIdBilling->paymentTerm->name); ?></td>
            </tr>
        </table>    
    </div>
</div>

<table class="memo">
    <tr id="theader">
        <th>Material</th>
        <th style="width: 10%">Jenis Proses</th>
        <th style="width: 10%">HRC</th>
        <th style="width: 10%">Quantity</th>        
        <th style="width: 10%">Berat</th>
        <th style="width: 15%">Price</th>
        <th style="width: 10%">Disc</th>
        <th style="width: 15%">Total</th>        
    </tr>
    <?php $nomor = 1; ?>
    <!-- Part 1           -->
    <tr style="background-color: azure">
<!--        Product-->
        <td style="text-align: center; width:10%">
            <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.part_name_1')); ?>
        </td>   

        <td style="text-align: center;">
            <?php echo CHtml::encode(CHtml::value($transactionOrder, 'customerPricingTypeId1.processTypeName')); ?>
        </td> 
            
        <td style="text-align: center;">
            <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.material_hardness')); ?>
        </td>
<!--        quantity-->
        <td style="text-align: center;">
            <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.quantity_1')); ?>
        </td> 
<!--        Weight-->
        <td style="text-align: center;">
            <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.weight_1')); ?>
        </td>          
        <td style="text-align: right;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($transactionOrder, 'unit_price_1'))); ?>
        </td>  
        <td style="text-align: right;">
            <?php echo CHtml::encode(CHtml::value($transactionOrder, 'discount_1')); ?>
        </td>   
            <!--         Total-->
        <td style="text-align: right;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($transactionOrder, 'total1'))); ?>
        </td>       
    </tr>

    <?php if ($transactionOrder->saleOrder->quantity_2 > 0): ?>
    <!-- Part 2           -->
        <tr style="background-color: azure">
<!--        Product-->
            <td style="text-align: center; width:10%">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.part_name_2')); ?>
            </td>      
            
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'customerPricingTypeId2.processTypeName')); ?>
            </td> 
            
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.material_hardness')); ?>
            </td>          
<!--        quantity-->
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.quantity_2')); ?>
            </td> 
<!--        Weight-->
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.weight_2')); ?>
            </td>             
            <td style="text-align: right;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($transactionOrder, 'unit_price_2'))); ?>
            </td>  
            <td style="text-align: right;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'discount_2')); ?>
            </td>   
                <!--         Total-->
            <td style="text-align: right;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($transactionOrder, 'total2'))); ?>
            </td>    
        </tr>   
    <?php endif; ?>

    <?php if ($transactionOrder->saleOrder->quantity_3 > 0): ?>
    <!-- Part 3           -->
        <tr style="background-color: azure">
<!--        Product-->
            <td style="text-align: center; width:10%">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.part_name_3')); ?>
            </td>            
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'customerPricingTypeId3.processTypeName')); ?>
            </td> 
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.material_hardness')); ?>
            </td>          
<!--        quantity-->
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.quantity_3')); ?>
            </td> 
<!--        Weight-->
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.weight_3')); ?>
            </td>               
            <td style="text-align: right;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($transactionOrder, 'unit_price_3'))); ?>
            </td>  
            <td style="text-align: right;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'discount_3')); ?>
            </td>   
                <!--         Total-->
            <td style="text-align: right;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($transactionOrder, 'total3'))); ?>
            </td>  
        </tr>     
    <?php endif; ?> 

    <?php if ($transactionOrder->saleOrder->quantity_4 > 0): ?>
    <!-- Part 4           -->
        <tr style="background-color: azure">
<!--        Product-->
            <td style="text-align: center; width:10%">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.part_name_4')); ?>
            </td>            
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'customerPricingTypeId4.processTypeName')); ?>
            </td> 
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.material_hardness')); ?>
            </td>          
<!--        quantity-->
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.quantity_4')); ?>
            </td> 
<!--        Weight-->
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.weight_4')); ?>
            </td>          
            <td style="text-align: right;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($transactionOrder, 'unit_price_4'))); ?>
            </td>  
            <td style="text-align: right;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'discount_4')); ?>
            </td>   
                <!--         Total-->
            <td style="text-align: right;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($transactionOrder, 'total4'))); ?>
            </td>       
        </tr>   
    <?php endif; ?>

    <?php if ($transactionOrder->saleOrder->quantity_5 > 0): ?>
    <!-- Part 5           -->
        <tr style="background-color: azure">
<!--        Product-->
            <td style="text-align: center; width:10%">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.part_name_5')); ?>
            </td>            
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'customerPricingTypeId5.processTypeName')); ?>
            </td> 
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.material_hardness')); ?>
            </td>         
<!--        quantity-->
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.quantity_5')); ?>
            </td> 
<!--        Weight-->
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.weight_5')); ?>
            </td>           
            <td style="text-align: right;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($transactionOrder, 'unit_price_5'))); ?>
            </td>  
            <td style="text-align: right;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'discount_5')); ?>
            </td>   
                <!--         Total-->
            <td style="text-align: right;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($transactionOrder, 'total5'))); ?>
            </td>      
        </tr>   
    <?php endif; ?>  

    <?php if ($transactionOrder->saleOrder->quantity_6 > 0): ?>
    <!-- Part 6           -->
        <tr style="background-color: azure">
<!--        Product-->
            <td style="text-align: center; width:10%">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.part_name_6')); ?>
            </td>            
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'customerPricingTypeId6.processTypeName')); ?>
            </td> 
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.material_hardness')); ?>
            </td>        
<!--        quantity-->
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.quantity_6')); ?>
            </td> 
<!--        Weight-->
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.weight_6')); ?>
            </td>           
            <td style="text-align: right;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($transactionOrder, 'unit_price_6'))); ?>
            </td>  
            <td style="text-align: right;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'discount_6')); ?>
            </td>   
                <!--         Total-->
            <td style="text-align: right;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($transactionOrder, 'total6'))); ?>
            </td>      
        </tr>   
    <?php endif; ?>

    <?php if ($transactionOrder->saleOrder->quantity_7 > 0): ?>
    <!-- Part 7           -->
        <tr style="background-color: azure">
<!--        Product-->
            <td style="text-align: center; width:10%">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.part_name_7')); ?>
            </td>            
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'customerPricingTypeId7.processTypeName')); ?>
            </td> 
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.material_hardness')); ?>
            </td>         
<!--        quantity-->
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.quantity_7')); ?>
            </td> 
<!--        Weight-->
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.weight_7')); ?>
            </td>      
            <td style="text-align: right;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($transactionOrder, 'unit_price_7'))); ?>
            </td>  
            <td style="text-align: right;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'discount_7')); ?>
            </td>   
                <!--         Total-->
            <td style="text-align: right;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', CHtml::value($transactionOrder, 'total7'))); ?>
            </td>           
        </tr>   
    <?php endif; ?>  
    <tr>
        <td style="border-top: 2px solid" colspan="5">Terbilang:</td>
        <td style="border-top: 2px solid; text-align: right" colspan="2">Sub Total:</td>
        <td style="border-top: 2px solid; text-align: right">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', floor(CHtml::value($transactionOrder, 'subTotal')))); ?>
        </td>
    </tr>  
    <tr>
        <td colspan="5">
            <?php echo CHtml::encode(NumberWord::numberName(floor(CHtml::value($transactionOrder, 'grandTotal')))); ?>
        </td>
        <td style="text-align: right" colspan="2">Disc:</td>
        <td>&nbsp;</td>
    </tr>  
    <tr>
        <td colspan="5">Description:</td>
        <td style="text-align: right" colspan="2">
            PPn <?php echo ((int) $transactionOrder->is_tax === 0) ? 0 : 10; ?>%:
        </td>
        <td style="text-align: right">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', floor(CHtml::value($transactionOrder, 'taxValue')))); ?>
        </td>
    </tr>  
    <tr>
        <td colspan="5" rowspan="2">
            <?php echo nl2br(CHtml::encode(CHtml::value($transactionOrder, 'note'))); ?>
        </td>
        <td style="text-align: right" colspan="2">Est. Freight:</td>
        <td>&nbsp;</td>
    </tr>  
    <tr>
        <td style="text-align: right" colspan="2">Total Order:</td>
        <td style="text-align: right">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', floor(CHtml::value($transactionOrder, 'grandTotal')))); ?>
        </td>
    </tr>
</table>

<div class="memosig">
    <div class="divtable">
        <div class="divtablecell sig1">
            <div>Prepared by,</div>
            <br /><br /><br /><br /><br /><br /><br />
            <div>Date</div>
        </div>
        <div class="divtablecell sig2">
            <div>Approved by,</div>
            <br /><br /><br /><br /><br /><br /><br />
            <div>Date</div>
        </div>
    </div>
</div>

<?php /*
<div style="display: inline-block; width: 60%; vertical-align: top;">
    <div>
        <div style="display: inline-block; width: 5%; text-align: left">Terbilang:</div>              
        <div style="border: 1px solid;  display: inline-block; width: 94%; text-align: left">
            <?php echo CHtml::encode(NumberWord::numberName(floor(CHtml::value($transactionOrder, 'grandTotal')))); ?>
        </div>        
    </div>
    <br/>
    <div style="border: 1px solid;">
        Description:
        <div style="line-height: 50px;">
            <?php echo CHtml::encode(CHtml::value($transactionOrder, 'note')); ?>
        </div>
    </div>
    <br/>
    <div style="border: 1px solid;">
        Prepared By &nbsp;&nbsp;&nbsp; Approved By 
        <br/><br/><br/><br/><br/>
        Date &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Date
    </div>
</div>
<div style="display: inline-block; width: 39%; vertical-align: top;">
    <div style="border: 1px solid; padding: 0 7px;">
        <div>
            <div style="display: inline-block; width: 50%; text-align: left; font-weight: bold;">Sub Total:</div>              
            <div style="display: inline-block; width: 49%; text-align: right">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', floor(CHtml::value($transactionOrder, 'subTotal')))); ?>
            </div>        
        </div>
        <div>
            <div style="display: inline-block; width: 50%; text-align: left; font-weight: bold;">Diskon:</div>              
            <div style="display: inline-block; width: 49%; text-align: right">
                <?php //echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', floor(CHtml::value($transactionOrder, 'subTotal')))); ?>
            </div>        
        </div>
        <?php if ($transactionOrder->is_tax): ?>       
            <div>
                <div style="display: inline-block; width: 50%; text-align: left; font-weight: bold;">
                    PPN <?php echo ((int) $transactionOrder->is_tax === 0) ? 0 : 10; ?>%
                </div>
                <div style="display: inline-block; width: 49%; text-align: right">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', floor(CHtml::value($transactionOrder, 'taxValue')))); ?>
                </div>                     
            </div>
        <?php endif; ?>
        <div>
            <div style="display: inline-block; width: 50%; text-align: left; font-weight: bold;">Estimated Freight:</div>              
            <div style="display: inline-block; width: 49%; text-align: right">
                <?php //echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', floor(CHtml::value($transactionOrder, 'subTotal')))); ?>
            </div>        
        </div>
        <div>
            <div style="display: inline-block; width: 50%; text-align: left; font-weight: bold;">Total Order:</div>              
            <div style="display: inline-block; width: 49%; text-align: right">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', floor(CHtml::value($transactionOrder, 'grandTotal')))); ?>
            </div>        
        </div>        
    </div>
</div>



