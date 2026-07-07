<div class="form">
    
	<?php echo CHtml::beginForm(); ?>
    <?php echo CHtml::errorSummary($orderTransaction->header); ?>
    
    <div class="container">
        <div class="span-12">
            <div class="row">
                <?php echo CHtml::label('F. Pajak # (4 digit akhir)', false);?>
                <?php echo CHtml::activeTextField($orderTransaction->header, 'cn_ordinal')?>
                <?php echo CHtml::error($orderTransaction->header,'cn_ordinal');?>
            </div>
            
            <div class="row">
                <?php echo CHtml::label("Tanggal Invoice", false); ?>
                <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $orderTransaction->header,
                    'attribute' => 'date',
                    'options' => array(
                        'dateFormat'=>'yy-mm-dd'
                    ),
                    'htmlOptions' => array(
                        'readonly' => true,
                        'placeholder'=>'-Pilihan-',
                        'class' => 'picker',
                    )
                )); ?>
                <?php echo CHtml::error($orderTransaction->header, 'date');?>
            </div>

            <div class="row">
                <?php echo CHtml::label("Tanggal Pengiriman", false); ?>
                <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $orderTransaction->header,
                    'attribute' => 'date_shipment',
                    'options' => array(
                        'dateFormat'=>'yy-mm-dd'
                    ),
                    'htmlOptions' => array(
                        'readonly' => true,
                        'placeholder'=>'-Pilihan-',
                        'class' => 'picker',
                    )
                )); ?>
                <?php echo CHtml::error($orderTransaction->header, 'date_shipment');?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Penerimaan #', false); ?>
                <?php echo $orderTransaction->header->orderReceiveHeader->getCodeNumber(OrderReceiveHeader::CN_CONSTANT); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Tanggal Terima', ''); ?>
                <?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::value($orderTransaction->header, 'orderReceiveHeader.date'))); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('SJ Customer #', ''); ?>
                <?php echo CHtml::encode(CHtml::value($orderTransaction->header, 'orderReceiveHeader.customer_delivery_number')); ?>
            </div>
            
            <div class="row">
                <?php echo CHtml::label('Catatan', false);?>
                <?php echo CHtml::activeTextArea($orderTransaction->header, 'note', array('rows'=>3, 'cols'=>30, 'placeholder' => '-Catatan-'))?>
                <?php echo CHtml::error($orderTransaction->header,'note');?>
            </div>
            
        </div> <!--End Span12-->
        
        <div class="span-12 last">
            <div class="row">
                <?php echo CHtml::label('Customer Shipping to', ''); ?>
                <?php echo CHtml::activeTextField($orderTransaction->header, 'customer_id_shipping', array(
                    'readonly' => true,
                    'onclick' => '$("#customer-dialog").dialog("open"); return false;',
                    'onkeypress' => 'if (event.keyCode == 13) { $("#customer-dialog").dialog("open"); return false; }'
                )); ?>
                <?php echo CHtml::error($orderTransaction->header, 'customer_id_shipping'); ?>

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
						$("#' . CHtml::activeId($orderTransaction->header, 'customer_id_shipping') . '").val($.fn.yiiGridView.getSelection(id));
						$("#customer-dialog").dialog("close");
						if ($.fn.yiiGridView.getSelection(id) == "")
						{
							$("#customer_name").html("");
							$("#customer_company").html("");
							$("#customer_salesman").html("");
                            $("#customer_payment_term").html("");
						}
						else
						{
							$.ajax({
								type: "POST",
								dataType: "JSON",
								url: "' . CController::createUrl('ajaxJsonCustomer', array(
                                    'id' => $orderTransaction->header->id,
                                    'orderReceiveHeaderId' => $orderTransaction->header->order_receive_header_id
                                )) . '",
								data: $("form").serialize(),
								success: function(data) {
									$("#customer_name").html(data.customer_name);
									$("#customer_company").html(data.customer_company);
									$("#customer_salesman").html(data.customer_salesman);
                                    $("#customer_payment_term").html(data.customer_payment_term);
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
                <?php echo CHtml::encode(CHtml::value($orderTransaction->header, 'customerIdBilling.name')); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Perusahaan', ''); ?>
                <?php echo CHtml::openTag('span', array('id' => 'customer_company')); ?>
                <?php echo CHtml::encode(CHtml::value($orderTransaction->header, 'customerIdBilling.company')); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Payment Term', ''); ?>
                <?php echo CHtml::openTag('span', array('id' => 'customer_payment_term')); ?>
                <?php echo CHtml::encode(CHtml::value($orderTransaction->header, 'customerIdBilling.paymentTerm.name')); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Salesman', ''); ?>
                <?php echo CHtml::openTag('span', array('id' => 'customer_salesman')); ?>
                <?php echo nl2br(CHtml::encode(CHtml::value($orderTransaction->header, 'customerIdBilling.employeeIdSalesman.name'))); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Customer Billing to', false); ?>
                <?php echo CHtml::activeDropDownList($orderTransaction->header, 'customer_id_billing', CHtml::listData(Customer::model()->findAll(array(
                    'order' => 'company ASC'
                )), 'id', 'company'), array(
                    'empty' => '-Select Customer-',
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'url' => CController::createUrl('ajaxHtmlUpdateDetail', array(
                            'id' => $orderTransaction->header->id
                        )),
                        'success' => 'function(data) {
                            $("#detail_div").html(data);
                        }',
                    )),
                )); ?>
                <?php echo CHtml::error($orderTransaction->header, 'customer_id_billing'); ?>
            </div>
<!--            <div class="row">
                <?php /*echo CHtml::label('Customer Invoice #', false);?>
                <?php echo CHtml::activeTextField($orderTransaction->header, 'customer_invoice')?>
                <?php echo CHtml::error($orderTransaction->header,'customer_invoice'); */?>
            </div>-->
            <div class="row">
                <?php echo CHtml::label('Customer PO #', false);?>
                <?php echo CHtml::activeTextField($orderTransaction->header, 'reference_number')?>
                <?php echo CHtml::error($orderTransaction->header,'reference_number');?>
            </div>
        </div>
    </div>
    <hr/>    
    
	<div id="detail_div">
		<?php $this->renderPartial('_detail',array('orderTransaction' => $orderTransaction));?>
	</div>
		
	<div class="row buttons">
		<?php echo CHtml::submitButton('Proses',array('name'=>'Submit', 'confirm' => 'Anda Yakin Akan Menyimpan Transaksi?', 'class' => 'btn_blue')); ?>
	</div>
	
	<?php echo CHtml::endForm(); ?>
</div>