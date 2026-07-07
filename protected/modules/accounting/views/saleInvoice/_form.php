<style>
    table {
        border-collapse: collapse;
    }

    table, tr, td {border: 1px solid;}
</style>
<div class="form" >

    <?php echo CHtml::beginForm(); ?>

    <?php echo CHtml::errorSummary($saleInvoice->header); ?>
    <div class="container">
        <div class="span-12">
            <div class="row">
                <?php echo CHtml::label('Faktur Pajak #', false); ?>
                <?php echo CHtml::activeTextField($saleInvoice->header, 'tax_invoice_constant'); ?>
                <?php echo CHtml::error($saleInvoice->header, 'tax_invoice_constant'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label("Tanggal", false); ?>
                <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $saleInvoice->header,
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
                <?php echo CHtml::error($saleInvoice->header, 'date');?>
            </div>
            <div class="row">
                <?php echo CHtml::label('Catatan', ''); ?>
                <?php echo CHtml::activeTextArea($saleInvoice->header, 'note', array('rows' => 5, 'cols' => 50)); ?>
                <?php echo CHtml::error($saleInvoice->header, 'note'); ?>
            </div>
        </div>

        <div class="span-12 last">
            <div class="row">
                <?php echo CHtml::label('Customer', ''); ?>
                <?php echo CHtml::encode(CHtml::value($saleInvoice->header, 'customer.name')); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Perusahaan', ''); ?>
                <?php echo CHtml::encode(CHtml::value($saleInvoice->header, 'customer.company')); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Salesman', ''); ?>
                <?php echo CHtml::encode(CHtml::value($saleInvoice->header, 'employeeIdSalesman.name')); ?>
            </div>
            
            <div class="row">
                <?php echo CHtml::label('SJ Customer', ''); ?>
                <?php echo CHtml::encode(CHtml::value($deliveryHeader, 'orderTransactionHeader.orderReceiveHeader.customer_delivery_number')); ?>
            </div>
            
            <div class="row">
                <?php echo CHtml::label('Customer PO', ''); ?>
                <?php echo CHtml::encode(CHtml::value($deliveryHeader, 'orderTransactionHeader.reference_number')); ?>
            </div>
            
            <div class="row">
                <?php echo CHtml::label('Payment Term', ''); ?>
                <?php echo CHtml::encode(CHtml::value($deliveryHeader, 'orderTransactionHeader.customerIdBilling.paymentTerm.name')); ?>
            </div>
        </div>
			
    </div>

	<div id="detail_div">
		<?php $this->renderPartial('_detail',array(
            'saleInvoice' => $saleInvoice,
            'deliveryHeader' => $deliveryHeader,
        ));?>
	</div>
	
	<hr />

    <div class="row buttons">
        <?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?')); ?>
    </div>

    <?php echo CHtml::endForm(); ?>

</div><!-- form -->