<?php
$this->breadcrumbs = array(
    'Transaction Order' => array('/transaction/transactionOrder/saleOrderList'),
    'View',
);
?>

<style>
    table
    {
        margin-bottom: 0px;
    }
</style>

<h1>Sales Order View<?php //echo $this->id . '/' . $this->action->id;        ?></h1>
<?php
$this->widget('zii.widgets.CDetailView', array(
    'data' => $transactionOrder,
    'attributes' => array(
        array(
            'label' => 'Sales Order #',
            'value' => $transactionOrder->getCodeNumber(TransactionOrder::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal',
            'value' => Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::encode(CHtml::value($transactionOrder, 'date'))),
        ),
        array(
            'label' => 'Order Sheet #',
            'value' => $transactionOrder->saleOrder->getCodeNumber(SaleOrder::CN_CONSTANT),
        ),
        array(
            'label' => 'Tanggal Order Sheet',
            'value' => CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::value($transactionOrder, 'saleOrder.date'))),
        ),
        array(
            'label' => 'Customer Pengiriman',
            'value' => $transactionOrder->customerIdShipping->company,
        ),
        array(
            'label' => 'Customer Penagihan',
            'value' => $transactionOrder->customerIdBilling->company,
        ),
        array(
            'label' => 'Customer SJ #',
            'value' => $transactionOrder->saleOrder->delivery_number_reference,
        ),
        array(
            'label' => 'HRC', 
            'value' => $transactionOrder->material_hardness,
        ),
        array(
            'label' => 'Note',
            'value' => $transactionOrder->note,
        ),        
    ),
));
?>

<br />

<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center; width:10%">Material</th>
        <th style="text-align: center">Proses Type</th>
<!--            <th style="text-align: center">HRC</th>-->
        <th style="text-align: center">Quantity</th>
        <th style="text-align: center">Berat</th>
        <th style="text-align: center">Price</th>
        <th style="text-align: center">Disc</th>
        <th style="text-align: center">Total</th>
    </tr>
    <!-- Part 1           -->
    <tr style="background-color: azure">
<!--        Product-->
        <td style="text-align: center; width:10%">
            <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.part_name_1')); ?>
        </td>            
        <td style="text-align: center;">
            <?php echo CHtml::encode(CHtml::value($transactionOrder, 'customerPricingTypeId1.processTypeName')); ?>
        </td> 
<!--            HRC
        <td style="text-align: center;">
            <?php //echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.material_hardness')); ?>
        </td>          -->
<!--        quantity-->
        <td style="text-align: center;">
            <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.quantity_1')); ?>
        </td> 
<!--        Weight-->
        <td style="text-align: center;">
            <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.weight_1')); ?>
        </td>          
        <td style="text-align: right;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($transactionOrder, 'unit_price_1'))); ?>
        </td>  
        <td style="text-align: right;">
            <?php echo CHtml::encode(CHtml::value($transactionOrder, 'discount_1')); ?>
        </td>   
            <!--         Total-->
        <td style="text-align: right;">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($transactionOrder, 'total1'))); ?>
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
<!--            HRC
            <td style="text-align: center;">
                <?php //echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.material_hardness')); ?>
            </td>          -->
<!--        quantity-->
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.quantity_2')); ?>
            </td> 
<!--        Weight-->
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.weight_2')); ?>
            </td>             
            <td style="text-align: right;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($transactionOrder, 'unit_price_2'))); ?>
            </td>  
            <td style="text-align: right;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'discount_2')); ?>
            </td>   
                <!--         Total-->
            <td style="text-align: right;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($transactionOrder, 'total2'))); ?>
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
<!--            HRC
            <td style="text-align: center;">
                <?php //echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.material_hardness')); ?>
            </td>          -->
<!--        quantity-->
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.quantity_3')); ?>
            </td> 
<!--        Weight-->
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.weight_3')); ?>
            </td>               
            <td style="text-align: right;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($transactionOrder, 'unit_price_3'))); ?>
            </td>  
            <td style="text-align: right;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'discount_3')); ?>
            </td>   
                <!--         Total-->
            <td style="text-align: right;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($transactionOrder, 'total3'))); ?>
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
<!--            HRC
            <td style="text-align: center;">
                <?php //echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.material_hardness')); ?>
            </td>          -->
<!--        quantity-->
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.quantity_4')); ?>
            </td> 
<!--        Weight-->
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.weight_4')); ?>
            </td>          
            <td style="text-align: right;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($transactionOrder, 'unit_price_4'))); ?>
            </td>  
            <td style="text-align: right;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'discount_4')); ?>
            </td>   
                <!--         Total-->
            <td style="text-align: right;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($transactionOrder, 'total4'))); ?>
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
<!--            HRC
            <td style="text-align: center;">
                <?php //echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.material_hardness')); ?>
            </td>          -->
<!--        quantity-->
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.quantity_5')); ?>
            </td> 
<!--        Weight-->
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.weight_5')); ?>
            </td>           
            <td style="text-align: right;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($transactionOrder, 'unit_price_5'))); ?>
            </td>  
            <td style="text-align: right;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'discount_5')); ?>
            </td>   
                <!--         Total-->
            <td style="text-align: right;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($transactionOrder, 'total5'))); ?>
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
<!--            HRC
            <td style="text-align: center;">
                <?php //echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.material_hardness')); ?>
            </td>          -->
<!--        quantity-->
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.quantity_6')); ?>
            </td> 
<!--        Weight-->
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.weight_6')); ?>
            </td>           
            <td style="text-align: right;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($transactionOrder, 'unit_price_6'))); ?>
            </td>  
            <td style="text-align: right;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'discount_6')); ?>
            </td>   
                <!--         Total-->
            <td style="text-align: right;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($transactionOrder, 'total6'))); ?>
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
<!--            HRC
            <td style="text-align: center;">
                <?php //echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.material_hardness')); ?>
            </td>          -->
<!--        quantity-->
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.quantity_7')); ?>
            </td> 
<!--        Weight-->
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'saleOrder.weight_7')); ?>
            </td>      
            <td style="text-align: right;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($transactionOrder, 'unit_price_7'))); ?>
            </td>  
            <td style="text-align: right;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder, 'discount_7')); ?>
            </td>   
                <!--         Total-->
            <td style="text-align: right;">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($transactionOrder, 'total7'))); ?>
            </td>           
        </tr>   
    <?php endif; ?>  

    <tr style="background-color: aquamarine">
        <td colspan="6" style="font-weight: bold; text-align:right">
            Sub Total 
        </td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $transactionOrder->subTotal)); ?>
        </td>
    </tr>  

    <tr style="background-color: aquamarine">
        <td colspan="6" style="font-weight: bold; text-align:right">
            Diskon 
            <?php echo CHtml::encode(CHtml::value($transactionOrder, 'discount')); ?>%
        </td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $transactionOrder->discountAmount)); ?>
        </td>
    </tr>  

    <?php if ($transactionOrder->is_tax): ?>
        <tr style="background-color: aquamarine">
            <td colspan="6" style="text-align: right; width: 80%; font-weight: bold">PPN 10%</td>
            <td style="text-align: right; font-weight: bold">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::encode(CHtml::value($transactionOrder, 'taxValue')))); ?>
            </td>
        </tr>
    <?php endif; ?>
        
    <tr style="background-color: aquamarine">
        <td colspan="6" style="font-weight: bold; text-align:right">Grand Total:</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $transactionOrder->grandTotal)); ?>
        </td>
    </tr>     
</table>    

<br />

<div id="link">
    <?php echo CHtml::link('Create', array('saleOrderList')); ?>
    <?php echo CHtml::link('Manage', array('admin')); ?>
    <?php echo CHtml::link('Edit', array('update', 'id' => $transactionOrder->id)); ?>
    <?php echo CHtml::link('Print', array('memo', 'id' => $transactionOrder->id), array('target' => '_blank')); ?>
</div>

