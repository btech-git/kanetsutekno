<div class="form">

    <?php echo CHtml::beginForm(); ?>
    <?php echo CHtml::errorSummary($transactionOrder->header); ?>
    <div class="container">
        <div class="span-12">
            <?php if (!$transactionOrder->header->isNewRecord) : ?>
                <div class="row">
                    <?php echo CHtml::label('Sales Order #', false); ?>
                    <?php echo CHtml::encode($transactionOrder->header->getCodeNumber(TransactionOrder::CN_CONSTANT)); ?>
                    <?php echo CHtml::error($transactionOrder->header, 'cn_ordinal'); ?>
                </div>
            <?php endif; ?>

            <div class="row">
                <?php echo CHtml::label('Tanggal', false); ?>
                <?php
                $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $transactionOrder->header,
                    'attribute' => 'date',
                    // additional javascript options for the date picker plugin

                    'options' => array(
                        'dateFormat' => 'yy-mm-dd',
                    ),
                ));
                ?>
                <?php echo CHtml::error($transactionOrder->header, 'date'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Order Sheet #', false); ?>
                <?php echo $transactionOrder->header->saleOrder->getCodeNumber(SaleOrder::CN_CONSTANT); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Customer SJ #', ''); ?>
                <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.delivery_number_reference')); ?>
            </div>   
            
            <div class="row">
                <?php echo CHtml::label('Material', ''); ?>
                <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.materialEquivalent.material.name')); ?>
            </div>
            
            <div class="row">
                <?php echo CHtml::label('HRC', ''); ?>
                <?php echo CHtml::activeTextField($transactionOrder->header, 'material_hardness'); ?>
                <?php echo CHtml::error($transactionOrder->header, 'material_hardness'); ?>
            </div>  
            
            <div class="row">
                <?php echo CHtml::label('Catatan', ''); ?>
                <?php echo CHtml::activeTextArea($transactionOrder->header, 'note', array('rows' => 3, 'cols' => 30)); ?>
                <?php echo CHtml::error($transactionOrder->header, 'note'); ?>
            </div>     
        </div>

        <div class="span-12 last">
            <div class="row">
                <?php echo CHtml::label('Customer Pricing', ''); ?>
                <?php echo CHtml::activeTextField($transactionOrder->header, 'customer_id_shipping', array(
                    'readonly' => true,
                    'onclick' => '$("#customer-dialog").dialog("open"); return false;',
                    'onkeypress' => 'if (event.keyCode == 13) { $("#customer-dialog").dialog("open"); return false; }'
                )); ?>
                <?php echo CHtml::error($transactionOrder->header, 'customer_id_shipping'); ?>

                <?php $this->beginWidget('zii.widgets.jui.CJuiDialog', array(
                    'id' => 'customer-dialog',
                    // additional javascript options for the dialog plugin
                    'options' => array(
                        'title' => 'Customer',
                        'autoOpen' => false,
                        'width' => 'auto',
                        'modal' => true,
                    ),
                )); ?>
                <?php $this->widget('zii.widgets.grid.CGridView', array(
                    'id' => 'customer-grid',
                    'dataProvider' => $customerDataProvider,
                    'filter' => $customer,
                    'selectionChanged' => 'js:function(id) {
						$("#' . CHtml::activeId($transactionOrder->header, 'customer_id_shipping') . '").val($.fn.yiiGridView.getSelection(id));
						$("#customer-dialog").dialog("close");
						if ($.fn.yiiGridView.getSelection(id) == "")
						{
							$("#customer_name").html("");
							$("#customer_company").html("");
							$("#customer_salesman").html("");
                            $("#pricing_type_1").html("");
						}
						else
						{
							$.ajax({
								type: "POST",
								dataType: "JSON",
								url: "' . CController::createUrl('ajaxJsonCustomer', array(
                                    'id' => $transactionOrder->header->id,
                                    'saleOrderId' => $transactionOrder->header->sale_order_id
                                )) . '",
								data: $("form").serialize(),
								success: function(data) {
									$("#customer_name").html(data.customer_name);
									$("#customer_company").html(data.customer_company);
									$("#customer_salesman").html(data.customer_salesman);
                                    $("#pricing_type_1").html(data.pricing_type_1);
                                    $.fn.yiiGridView.update("detail_div", {
                                        data: $("form").serialize()
                                    }); 
								},
							});
						}
					}',
                    'columns' => array(
                        'name',
                        'company',
                        'employeeIdSalesman.name: Salesman',
                    ),
                )); ?>
                <?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Nama', ''); ?>
                <?php echo CHtml::openTag('span', array('id' => 'customer_name')); ?>
                <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'customerIdBilling.name')); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Perusahaan', ''); ?>
                <?php echo CHtml::openTag('span', array('id' => 'customer_company')); ?>
                <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'customerIdBilling.company')); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Payment Term', ''); ?>
                <?php echo CHtml::openTag('span', array('id' => 'customer_payment_term')); ?>
                <?php echo CHtml::encode(CHtml::value($transactionOrder->header, 'customerIdBilling.paymentTerm.name')); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Salesman', ''); ?>
                <?php echo CHtml::openTag('span', array('id' => 'customer_salesman')); ?>
                <?php echo nl2br(CHtml::encode(CHtml::value($transactionOrder->header, 'customerIdBilling.employeeIdSalesman.name'))); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Penagihan Customer ke', false); ?>
                <?php echo CHtml::activeDropDownList($transactionOrder->header, 'customer_id_billing', CHtml::listData(Customer::model()->findAll(array(
                    'order' => 'company ASC'
                )), 'id', 'company'), array(
                    'empty' => '-Select Customer-')); ?>
                <?php echo CHtml::error($transactionOrder->header, 'customer_id_billing'); ?>
            </div>
            
            <div class="row">
                <?php echo CHtml::label('PO Customer #', ''); ?>
                <?php echo CHtml::activeTextField($transactionOrder->header, 'reference_number'); ?>
                <?php echo CHtml::error($transactionOrder->header, 'reference_number'); ?>
            </div>  
            
        </div>
    </div>

    <hr />
    <table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center">Nama Barang</th>
        <th style="text-align: center; width:10%">Proses HT</th>
        <th style="text-align: center; width:10%">Pricing Type</th>
<!--        <th style="text-align: center; width:10%">HRC</th>-->
        <th style="text-align: center; width:10%">Quantity</th>
        <th style="text-align: center; width:10%">Berat</th>
        <th style="text-align: center; width:10%">Price</th>
        <th style="text-align: center; width:10%">Disc (%)</th>
        <th style="text-align: center; width:15%">Total</th>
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
                <?php echo CHtml::activeDropDownList($transactionOrder->header, "customer_pricing_type_id_1", CHtml::listData(CustomerPricingType::model()->findAllByAttributes(array(
                    'customer_id' => $transactionOrder->header->customer_id_shipping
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
                            $("#unit_price_1").html(data.unit_price_1);
                            $("#' . CHtml::activeId($transactionOrder->header, 'discount_1') . '").val(data.discount_1);
                            $("#total_1").html(data.total_1);
                            $("#sub_total").html(data.sub_total);
                            $("#grand_total").html(data.grand_total);
                            $("#tax_value").html(data.tax_value);
                        }',
                    )),
                )); ?>
            <?php echo CHtml::closeTag('span'); ?>
            <?php echo CHtml::error($transactionOrder->header, 'customer_pricing_type_id_1'); ?>
        </td>                
<!--        HRC-->
<!--        <td style="text-align: center;">
            <?php //echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.material_hardness')); ?>
        </td>-->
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
                    'customer_id' => $transactionOrder->header->customer_id_shipping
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
<!--            <td style="text-align: center;">
                <?php //echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.material_hardness')); ?>
            </td>       -->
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
                    'customer_id' => $transactionOrder->header->customer_id_shipping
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
<!--            <td style="text-align: center;">
                <?php //echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.material_hardness')); ?>
            </td>-->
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
                    'customer_id' => $transactionOrder->header->customer_id_shipping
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
<!--            <td style="text-align: center;">
                <?php //echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.material_hardness')); ?>
            </td>-->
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
                    'customer_id' => $transactionOrder->header->customer_id_shipping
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
<!--            <td style="text-align: center;">
                <?php //echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.material_hardness')); ?>
            </td>-->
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
                    'customer_id' => $transactionOrder->header->customer_id_shipping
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
<!--            <td style="text-align: center;">
                <?php //echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.material_hardness')); ?>
            </td>  -->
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
                    'customer_id' => $transactionOrder->header->customer_id_shipping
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
<!--            <td style="text-align: center;">
                <?php //echo CHtml::encode(CHtml::value($transactionOrder->header, 'saleOrder.material_hardness')); ?>
            </td>-->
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
        <td colspan="7" style="text-align:right">Sub Total</td>
        <td style="text-align: right">
            <span id="sub_total">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $transactionOrder->header->subTotal)); ?>
            </span>
        </td>
    </tr>           
    <tr style="background-color: aquamarine">
        <td colspan="7" style="text-align:right">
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
        <td colspan="7" style="text-align:right">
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
        <td colspan="7" style="font-weight: bold; text-align:right">Grand Total:</td>
        <td style="text-align: right; font-weight: bold">
            <span id="grand_total">
                <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $transactionOrder->header->grandTotal)); ?>
            </span>
        </td>
    </tr>     
</table>
<!--
    <div id="detail_div">
        <?php //$this->renderPartial('_detail', array('transactionOrder' => $transactionOrder)); ?>
    </div>-->

    <div class="row buttons">
        <?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?')); ?>
    </div>

    <?php echo CHtml::endForm(); ?>
</div><!-- form -->

