<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center">Nama Barang</th>
        <th style="text-align: center; width:10%">Proses HT</th>
        <th style="text-align: center; width:10%">Pricing Type</th>
        <th style="text-align: center; width:10%">HRC</th>
        <th style="text-align: center; width:10%">Quantity</th>
        <th style="text-align: center; width:10%">Berat</th>
        <th style="text-align: center; width:10%">Price</th>
        <th style="text-align: center; width:10%">Disc (%)</th>
        <th style="text-align: center; width:10%">Total</th>
    </tr>
    
    <tr style="background-color: azure">
        <td>
            <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.part_name_1')); ?>
        </td>
        <td style="text-align: center">
            <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.processType.name')); ?>
        </td>           
        <td style="text-align: center">  
            <?php echo CHtml::openTag('span', array('id' => 'pricing_type_1')); ?>
                <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'materialThickness.thickness')); ?>
            <?php echo CHtml::closeTag('span'); ?>
            <?php echo CHtml::error($transactionOrder->header, 'customer_pricing_type_id_1'); ?>
        </td>                
<!--        HRC-->
        <td style="text-align: center;">
            <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.material_hardness')); ?>
        </td>
        <td style="text-align: center;">
            <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.quantity_1')); ?>
        </td> 
<!--        Weight-->
        <td style="text-align: center;">
            <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.weight_1')); ?>
        </td>
        <td style="text-align:right;">
            <span id="unit_price_1">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($transactionOrder->header, 'unit_price_1'))); ?>
            </span>
        </td>
        <td style="text-align:right;">
            <span id="discount_1">
                <?php echo CHtml::activeTextField($transactionOrder->header, 'discount_1', array('maxLength' => 5, 'size' => 5)); ?>
            </span>
        </td>
        <td style="text-align: right;">
            <span id="total_1">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($transactionOrder->header, 'total1'))); ?>
            </span>
        </td>     
    </tr>

    <?php if ($transactionOrder->header->saleOrder->part_name_2 !== ''): ?>
        <tr style="background-color: azure">
            <td>
                <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.part_name_2')); ?>
            </td>
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.processType.name')); ?>
            </td>        
            <td style="text-align: center">  
                <?php echo CHtml::activeDropDownList($transactionOrder->header, "customer_pricing_type_id_2", CHtml::listData(CustomerPricingType::model()->findAllByAttributes(array(
                    'customer_id' => $transactionOrder->header->customer_id
                )), 'id', 'processTypeName'), array(
                    'empty' => '-Pilih Tipe-',
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonSaleProcessType', array(
                            'id' => $transactionOrder->header->id, 
                            'saleOrderId' => $transactionOrder->header->sale_order_id
                        )),
                        'success' => 'function(data) {
                            $("#unit_price_2").html(data.unit_price_2);
                            $("#' . CHtml::activeId($transactionOrder->header, 'discount_2') . '").val(data.discount_2);
                            $("#total_2").html(data.total_2);
                            $("#sub_total").html(data.sub_total);
                            $("#grand_total").html(data.grand_total);
                            $("#tax_value").html(data.tax_value);
                        }',
                    )),
                )); ?>
                <?php echo CHtml::error($transactionOrder->header, 'customer_pricing_type_id_2'); ?>
            </td>                    
<!--        HRC-->
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.material_hardness')); ?>
            </td>       
<!--        quantity-->
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.quantity_2')); ?>
            </td> 
<!--        Weight-->
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.weight_2')); ?>
            </td>    
            <td style="text-align:right;">
                <span id="unit_price_2">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($transactionOrder->header, 'unit_price_2'))); ?>
                </span>
            </td>
            <td style="text-align:right;">
                <span id="discount_2">
                    <?php echo CHtml::activeTextField($transactionOrder->header, 'discount_2', array('maxLength' => 5, 'size' => 5)); ?>
                </span>
            </td>
<!--        Total-->
            <td style="text-align: right;">
                <span id="total_2">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($transactionOrder->header, 'total2'))); ?>
                </span>
            </td>     
        </tr>   
    <?php endif; ?>

    <?php if ($transactionOrder->header->saleOrder->part_name_3 !== ''): ?>
    <!-- Part 3           -->
        <tr style="background-color: azure">
<!--        Product-->
            <td>
                <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.part_name_3')); ?>
            </td>            
<!--        quantity-->
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.processType.name')); ?>
            </td>       
            <td style="text-align: center">  
                <?php echo CHtml::activeDropDownList($transactionOrder->header, "customer_pricing_type_id_3", CHtml::listData(CustomerPricingType::model()->findAllByAttributes(array(
                    'customer_id' => $transactionOrder->header->customer_id
                )), 'id', 'processTypeName'), array(
                    'empty' => '-Pilih Tipe-',
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonSaleProcessType', array(
                            'id' => $transactionOrder->header->id, 
                            'saleOrderId' => $transactionOrder->header->sale_order_id
                        )),
                        'success' => 'function(data) {
                            $("#unit_price_3").html(data.unit_price_3);
                            $("#' . CHtml::activeId($transactionOrder->header, 'discount_3') . '").val(data.discount_3);
                            $("#total_3").html(data.total_3);
                            $("#sub_total").html(data.sub_total);
                            $("#grand_total").html(data.grand_total);
                            $("#tax_value").html(data.tax_value);
                        }',
                    )),
                )); ?>
                <?php echo CHtml::error($transactionOrder->header, 'customer_pricing_type_id_3'); ?>
            </td>            
<!--        HRC-->
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.material_hardness')); ?>
            </td>
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.quantity_3')); ?>
            </td> 
<!--        Weight-->
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.weight_3')); ?>
            </td>        
            <td style="text-align:right;">
                <span id="unit_price_3">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($transactionOrder->header, 'unit_price_3'))); ?>
                </span>
            </td>
            <td style="text-align:right;">
                <span id="discount_3">
                    <?php echo CHtml::activeTextField($transactionOrder->header, 'discount_3', array('maxLength' => 5, 'size' => 5)); ?>
                </span>
            </td>
<!--        Total-->
            <td style="text-align: right;">
                <span id="total_3">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($transactionOrder->header, 'total3'))); ?>
                </span>
            </td>     
        </tr> 
    <?php endif; ?>  

    <?php if ($transactionOrder->header->saleOrder->part_name_4 !== ''): ?>
    <!-- Part 4           -->
        <tr style="background-color: azure">
<!--        Product-->
            <td>
                <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.part_name_4')); ?>
            </td>            
<!--        quantity-->
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.processType.name')); ?>
            </td> 
            <td style="text-align: center">  
                <?php echo CHtml::activeDropDownList($transactionOrder->header, "customer_pricing_type_id_4", CHtml::listData(CustomerPricingType::model()->findAllByAttributes(array(
                    'customer_id' => $transactionOrder->header->customer_id
                )), 'id', 'processTypeName'), array(
                    'empty' => '-Pilih Tipe-',
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonSaleProcessType', array(
                            'id' => $transactionOrder->header->id, 
                            'saleOrderId' => $transactionOrder->header->sale_order_id
                        )),
                        'success' => 'function(data) {
                            $("#unit_price_4").html(data.unit_price_4);
                            $("#' . CHtml::activeId($transactionOrder->header, 'discount_4') . '").val(data.discount_4);
                            $("#total_4").html(data.total_4);
                            $("#sub_total").html(data.sub_total);
                            $("#grand_total").html(data.grand_total);
                            $("#tax_value").html(data.tax_value);
                        }',
                    )),
                )); ?>
                <?php echo CHtml::error($transactionOrder->header, 'customer_pricing_type_id_4'); ?>
            </td>                    
<!--        HRC-->
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.material_hardness')); ?>
            </td>
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.quantity_4')); ?>
            </td> 
<!--        Weight-->
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.weight_4')); ?>
            </td>      
            <td style="text-align:right;">
                <span id="unit_price_4">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($transactionOrder->header, 'unit_price_4'))); ?>
                </span>
            </td>
            <td style="text-align:right;">
                <span id="discount_4">
                    <?php echo CHtml::activeTextField($transactionOrder->header, 'discount_4', array('maxLength' => 5, 'size' => 5)); ?>
                </span>
            </td>
<!--        Total-->
            <td style="text-align: right;">
                <span id="total_4">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($transactionOrder->header, 'total4'))); ?>
                </span>
            </td>     
        </tr>
    <?php endif; ?>

    <?php if ($transactionOrder->header->saleOrder->part_name_5 !== ''): ?>
    <!-- Part 5           -->
        <tr style="background-color: azure">
<!--        Product-->
            <td>
                <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.part_name_5')); ?>
            </td>            
<!--        quantity-->
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.processType.name')); ?>
            </td> 
            <td style="text-align: center">  
                <?php echo CHtml::activeDropDownList($transactionOrder->header, "customer_pricing_type_id_5", CHtml::listData(CustomerPricingType::model()->findAllByAttributes(array(
                    'customer_id' => $transactionOrder->header->customer_id
                )), 'id', 'processTypeName'), array(
                    'empty' => '-Pilih Tipe-',
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonSaleProcessType', array(
                            'id' => $transactionOrder->header->id, 
                            'saleOrderId' => $transactionOrder->header->sale_order_id
                        )),
                        'success' => 'function(data) {
                            $("#unit_price_5").html(data.unit_price_5);
                            $("#' . CHtml::activeId($transactionOrder->header, 'discount_5') . '").val(data.discount_5);
                            $("#total_5").html(data.total_5);
                            $("#sub_total").html(data.sub_total);
                            $("#grand_total").html(data.grand_total);
                            $("#tax_value").html(data.tax_value);
                        }',
                    )),
                )); ?>
                <?php echo CHtml::error($transactionOrder->header, 'customer_pricing_type_id_5'); ?>
            </td>                    
<!--        HRC-->
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.material_hardness')); ?>
            </td>
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.quantity_5')); ?>
            </td> 
<!--        Weight-->
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.weight_5')); ?>
            </td>      
            <td style="text-align:right;">
                <span id="unit_price_5">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($transactionOrder->header, 'unit_price_5'))); ?>
                </span>
            </td>
            <td style="text-align:right;">
                <span id="discount_5">
                    <?php echo CHtml::activeTextField($transactionOrder->header, 'discount_5', array('maxLength' => 5, 'size' => 5)); ?>
                </span>
            </td>
<!--        Total-->
            <td style="text-align: right;">
                <span id="total_5">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($transactionOrder->header, 'total5'))); ?>
                </span>
            </td>     
        </tr>  
    <?php endif; ?>

    <?php if ($transactionOrder->header->saleOrder->part_name_6 !== ''): ?>
    <!-- Part 6           -->
        <tr style="background-color: azure">
<!--        Product-->
            <td>
                <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.part_name_6')); ?>
            </td>            
<!--        quantity-->
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.processType.name')); ?>
            </td> 
            <td style="text-align: center">  
                <?php echo CHtml::activeDropDownList($transactionOrder->header, "customer_pricing_type_id_6", CHtml::listData(CustomerPricingType::model()->findAllByAttributes(array(
                    'customer_id' => $transactionOrder->header->customer_id
                )), 'id', 'processTypeName'), array(
                    'empty' => '-Pilih Tipe-',
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonSaleProcessType', array(
                            'id' => $transactionOrder->header->id, 
                            'saleOrderId' => $transactionOrder->header->sale_order_id
                        )),
                        'success' => 'function(data) {
                            $("#unit_price_6").html(data.unit_price_6);
                            $("#' . CHtml::activeId($transactionOrder->header, 'discount_6') . '").val(data.discount_6);
                            $("#total_6").html(data.total_6);
                            $("#sub_total").html(data.sub_total);
                            $("#grand_total").html(data.grand_total);
                            $("#tax_value").html(data.tax_value);
                        }',
                    )),
                )); ?>
                <?php echo CHtml::error($transactionOrder->header, 'customer_pricing_type_id_6'); ?>
            </td>                
<!--        HRC-->
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.material_hardness')); ?>
            </td>  
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.quantity_6')); ?>
            </td> 
<!--        Weight-->
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.weight_6')); ?>
            </td>        
            <td style="text-align:right;">
                <span id="unit_price_6">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($transactionOrder->header, 'unit_price_6'))); ?>
                </span>
            </td>
            <td style="text-align:right;">
                <span id="discount_6">
                    <?php echo CHtml::activeTextField($transactionOrder->header, 'discount_6', array('maxLength' => 5, 'size' => 5)); ?>
                </span>
            </td>
<!--        Total-->
            <td style="text-align: right;">
                <span id="total_6">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($transactionOrder->header, 'total6'))); ?>
                </span>
            </td>     
        </tr>
    <?php endif; ?>

    <?php if ($transactionOrder->header->saleOrder->part_name_7 !== ''): ?>
    <!-- Part 7           -->
        <tr style="background-color: azure">
<!--        Product-->
            <td>
                <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.part_name_7')); ?>
            </td>            
<!--        quantity-->
            <td style="text-align: center">
                <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.processType.name')); ?>
            </td> 
            <td style="text-align: center">  
                <?php echo CHtml::activeDropDownList($transactionOrder->header, "customer_pricing_type_id_7", CHtml::listData(CustomerPricingType::model()->findAllByAttributes(array(
                    'customer_id' => $transactionOrder->header->customer_id
                )), 'id', 'processTypeName'), array(
                    'empty' => '-Pilih Tipe-',
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonSaleProcessType', array(
                            'id' => $transactionOrder->header->id, 
                            'saleOrderId' => $transactionOrder->header->sale_order_id
                        )),
                        'success' => 'function(data) {
                            $("#unit_price_7").html(data.unit_price_7);
                            $("#' . CHtml::activeId($transactionOrder->header, 'discount_7') . '").val(data.discount_7);
                            $("#total_7").html(data.total_7);
                            $("#sub_total").html(data.sub_total);
                            $("#grand_total").html(data.grand_total);
                            $("#tax_value").html(data.tax_value);
                        }',
                    )),
                )); ?>
                <?php echo CHtml::error($transactionOrder->header, 'customer_pricing_type_id_7'); ?>
            </td>                  
<!--        HRC-->
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.material_hardness')); ?>
            </td>
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.quantity_7')); ?>
            </td> 
<!--        Weight-->
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.weight_7')); ?>
            </td>        
            <td style="text-align:right;">
                <span id="unit_price_7">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($transactionOrder->header, 'unit_price_7'))); ?>
                </span>
            </td>
            <td style="text-align:right;">
                <span id="discount_7">
                    <?php echo CHtml::activeTextField($transactionOrder->header, 'discount_7', array('maxLength' => 5, 'size' => 5)); ?>
                </span>
            </td>
<!--        Total-->
            <td style="text-align: right;">
                <span id="total_7">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($transactionOrder->header, 'total7'))); ?>
                </span>
            </td>     
        </tr>  
    <?php endif; ?>
    <tr style="background-color: aquamarine">
        <td colspan="8" style="text-align:right">Sub Total</td>
        <td style="text-align: right">
            <span id="sub_total">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $transactionOrder->header->subTotal)); ?>
            </span>
        </td>
    </tr>           
    <tr style="background-color: aquamarine">
        <td colspan="8" style="text-align:right">
            Discount
            <?php echo CHtml::activeTextField($transactionOrder->header, "discount_global", array('size' => 1, 'maxLength' => 20,
                'onchange' => CHtml::ajax(array(
                    'type' => 'POST',
                    'dataType' => 'JSON',
                    'url' => CController::createUrl('ajaxJsonSaleProcessType', array(
                        'id' => $transactionOrder->header->id, 
                        'saleOrderId' => $transactionOrder->header->sale_order_id
                    )),
                    'success' => 'function(data) {
                        $("#grand_total").html(data.grand_total);
                        $("#tax_value").html(data.tax_value);
                        $("#discount_amount").html(data.discountAmount);
                    }',
                )),
            )); ?> %
        </td>
        <td style="text-align: right">
            <span id="discount_amount">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $transactionOrder->header->discountAmount)); ?>
            </span>
        </td>
    </tr>           
    <!--Tax-->
    <tr id="tax_tr" style="background-color: aquamarine">
        <td colspan="8" style="text-align:right">
            PPN 10% &nbsp;
            <?php echo CHtml::activeCheckBox($transactionOrder->header, 'is_tax', array(
                'onchange' => CHtml::ajax(array(
                    'type' => 'POST',
                    'dataType' => 'JSON',
                    'url' => CController::createUrl('ajaxJsonSaleProcessType', array(
                        'id' => $transactionOrder->header->id, 
                        'saleOrderId' => $transactionOrder->header->sale_order_id
                    )),
                    'success' => 'function(data) {
                        $("#grand_total").html(data.grand_total);
                        $("#tax_value").html(data.tax_value);
                    }',
                )),
            )); ?>            
        </td>
        <td style="text-align: right">
            <span id="tax_value">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $transactionOrder->header->taxValue)); ?>
            </span>
        </td>
    </tr>

    <tr style="background-color: aquamarine">
        <td colspan="8" style="font-weight: bold; text-align:right">Grand Total:</td>
        <td style="text-align: right; font-weight: bold">
            <span id="grand_total">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $transactionOrder->header->grandTotal)); ?>
            </span>
        </td>
    </tr>     
</table>