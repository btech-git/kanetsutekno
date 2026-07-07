<?php Yii::app()->clientScript->registerCss('main', '
	.ui-dialog {
        width: 85% !important;
     }
'); ?>
<div class="form">
    <?php echo CHtml::beginForm(); ?>
    <?php echo CHtml::errorSummary($salePayment->header); ?>
    <div class="container">
        <div class="span-12">
            <div class="row">
                <?php echo CHtml::label('Tanggal', false); ?>
                <?php
                $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $salePayment->header,
                    'attribute' => 'date',
                    // additional javascript options for the date picker plugin

                    'options' => array(
                        'dateFormat' => 'yy-mm-dd',
                    ),
                ));
                ?>

                <?php echo CHtml::error($salePayment->header, 'date'); ?>   
            </div>

            <div class="row">
                <?php echo CHtml::label('Catatan', false); ?>
                <?php echo CHtml::activeTextArea($salePayment->header, 'note', array('rows' => 5, 'cols' => 30)); ?>
                <?php echo CHtml::error($salePayment->header, 'note'); ?>
            </div>
        </div>
        <div class="span-12">
<!--            Customer-->
            <?php if ($salePayment->header->isNewRecord): ?>
                <div class="row">
                    <?php echo CHtml::label('Customer', ''); ?>
                    <?php echo CHtml::activeTextField($salePayment->header, 'customer_id', array(
                        'readonly' => true,
                        'onclick' => '$("#customer-dialog").dialog("open"); return false;',
                        'onkeypress' => 'if (event.keyCode == 13) { $("#customer-dialog").dialog("open"); return false; }'
                    )); ?>
                    <?php echo CHtml::error($salePayment->header, 'customer_id'); ?>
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
                            $("#' . CHtml::activeId($salePayment->header, 'customer_id') . '").val($.fn.yiiGridView.getSelection(id));
                            $("#customer-dialog").dialog("close");
                            if ($.fn.yiiGridView.getSelection(id) == "")
                            {
                                $("#customer_name").html("");
                                $("#customer_company").html("");
                                $("#customer_address").html("");

                            }
                            else
                            {
                                $.ajax({
                                    type: "POST",
                                    dataType: "JSON",
                                    url: "' . CController::createUrl('ajaxJsonCustomer', array('id' => $salePayment->header->id)) . '",
                                    data: $("form").serialize(),
                                    success: function(data) {
                                        $("#customer_name").html(data.customer_name);
                                        $("#customer_company").html(data.customer_company);
                                        $("#customer_address").html(data.customer_address);

                                    },
                                });
                            }

                            //reset detail
                            $.ajax({
                                type: "POST",
                                url: "' . CController::createUrl('ajaxHtmlResetDetail', array('id' => $salePayment->header->id)) . '",
                                success: function(html) {
                                    $("#detail_div").html(html);
                                },
                            });

                            //refresh sale invoice
                            $.fn.yiiGridView.update("sale-invoice-grid", {
                                data: $("form").serialize()
                            });
                        }',
                        'columns' => array(
                            'code',
                            'name',
                            'company',
                        ),
                    )); ?>
                    <?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>
                </div>
            <?php endif; ?>
            <div class="row">
                <?php echo CHtml::label('Nama', ''); ?>
                <?php echo CHtml::openTag('span', array('id' => 'customer_name')); ?>
                <?php echo CHtml::encode(CHtml::value($salePayment->header, 'customer.name')); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Perusahaan', ''); ?>
                <?php echo CHtml::openTag('span', array('id' => 'customer_company')); ?>
                <?php echo CHtml::encode(CHtml::value($salePayment->header, 'customer.company')); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div> 

            <div class="row">
                <?php echo CHtml::label('Jenis Pembayaran', false); ?>
                <?php echo CHtml::activeDropDownList($salePayment->header, "payment_type_id", CHtml::listData(PaymentType::model()->findAll(), 'id', 'name'), array('empty' => '-- Pilih --')); ?>
                <?php echo CHtml::error($salePayment->header, 'payment_type_id'); ?>
            </div>
        </div>
    </div>

    <hr />

    <div class="row">
        <?php echo CHtml::button('Tambah Faktur', array('name' => 'Search', 'onclick' => '$("#sale-invoice-dialog").dialog("open"); return false;', 'onkeypress' => 'if (event.keyCode == 13) { $("#sale-invoice-dialog").dialog("open"); return false; }')); ?>
        <?php echo CHtml::hiddenField('SaleInvoiceId'); ?>
    </div>

    <br/>
    
    <div id="detail_div">
        <?php $this->renderPartial('_detail', array('salePayment' => $salePayment)); ?>
    </div>

    <div class="row buttons">
        <?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?')); ?>
    </div>


    <?php echo CHtml::endForm(); ?>

</div><!-- form -->


<div>
    <?php $this->beginWidget('zii.widgets.jui.CJuiDialog', array(
        'id' => 'sale-invoice-dialog',
        // additional javascript options for the dialog plugin
        'options' => array(
            'title' => 'Sale Invoice',
            'autoOpen' => false,
            'width' => 'auto',
            'modal' => true,
        ),
    )); ?>
    <?php echo CHtml::beginForm('', 'post'); ?>
    <?php $this->widget('zii.widgets.grid.CGridView', array(
        'id' => 'sale-invoice-grid',
        'dataProvider' => $orderTransactionDataProvider,
        'filter' => $orderTransaction,
        'selectionChanged' => 'js:function(id) {
			$("#SaleInvoiceId").val($.fn.yiiGridView.getSelection(id));
            var id="sale-invoice-grid";
            var inputSelector="#"+id+" .filters input, "+"#"+id+" .filters select";
            $(inputSelector).each(function(i,o) {
                $(o).val("");
            });
            var data=$.param($(inputSelector));
            $.fn.yiiGridView.update(id, {data: data});
			$("#sale-invoice-dialog").dialog("close");
			$.ajax({
				type: "POST",
				url: "' . CController::createUrl('ajaxHtmlAddInvoices', array('id' => $salePayment->header->id)) . '",
				data: $("form").serialize(),
				success: function(html) { $("#detail_div").html(html); },
			});
		}',
        'columns' => array(
            array(
                'id' => 'selectedIds',
                'class' => 'CCheckBoxColumn',
                'selectableRows' => '50',
            ),            
            array(
                'name' => 'cn_ordinal',
                'header' => 'Faktur Penjualan #',
                'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($orderTransaction, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
                '<div style="display: inline-block"> &nbsp; /' . OrderTransactionHeader::CN_CONSTANT . '/ &nbsp; </div>' .
                '<div style="display: inline-block">' . CHtml::activeDropDownList($orderTransaction, 'cn_month', array(1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'), array('empty' => '')) . '</div>' .
                '<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
                '<div style="display: inline-block">' . CHtml::activeTextField($orderTransaction, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
                'value' => 'CHtml::encode($data->getCodeNumber(OrderTransactionHeader::CN_CONSTANT))',
                'htmlOptions' => array('style' => 'width: 300px'),
            ),
            array(
                'header' => 'Tanggal',
                'name' => 'date',
                'filter' => false,
                'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", $data->date)',
                'htmlOptions' => array('style' => 'width: 150px'),
            ),
            array(
                'name' => 'customer_id_billing',
                'header' => 'Customer',
                'filter' => false,
                'value' => 'CHtml::value($data, "customerIdBilling.company")',
                'htmlOptions' => array('style' => 'width: 300px'),
            ),
            'customer_invoice',
            'tax_invoice_number: Faktur Pajak',
            array(
                'header' => 'Total',
                'filter' => false,
                'value' => 'number_format($data->grand_total, 2)',
                'htmlOptions' => array('style' => 'text-align: right'),
            ),
            array(
                'header' => 'Lunas',
                'filter' => false,
                'value' => 'number_format($data->total_payment, 2)',
                'htmlOptions' => array('style' => 'text-align: right'),
            ),
        ),
    ));
    ?>
    <?php echo CHtml::ajaxSubmitButton('Add Invoice', CController::createUrl('ajaxHtmlAddInvoices', array('id' => $salePayment->header->id)), array(
        'type' => 'POST',
        'data' => 'js:$("form").serialize()',
        'success' => 'js:function(html) {
            $("#detail_div").html(html);
            $("#sale-invoice-dialog").dialog("close");
        }'
    )); ?>
    <?php echo CHtml::endForm(); ?>
    <?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>
</div>
