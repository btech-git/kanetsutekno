<div class="form">
    
	<?php echo CHtml::beginForm(); ?>
    
    <div class="container">
        <?php if (!$orderReceive->header->isNewRecord): ?>
            <div class="row">
                <?php echo CHtml::label('Order Receive #', false);?>
                <?php echo CHtml::activeTextField($orderReceive->header, 'cn_ordinal')?>
                <?php echo CHtml::error($orderReceive->header,'cn_ordinal');?>
            </div>
        <?php endif; ?>
            
        <div class="span-12">
            <?php echo CHtml::errorSummary($orderReceive->header); ?>
            <div class="row">
                <?php echo CHtml::label("Tanggal", false); ?>
                <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $orderReceive->header,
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
                <?php echo CHtml::error($orderReceive->header, 'date');?>
            </div>

            <div class="row">
                <?php echo CHtml::label('SJ Customer #', false);?>
                <?php echo CHtml::activeTextField($orderReceive->header, 'customer_delivery_number')?>
                <?php echo CHtml::error($orderReceive->header,'customer_delivery_number');?>
            </div>
            
            <div class="row">
                <?php echo CHtml::label('Catatan', false);?>
                <?php echo CHtml::activeTextArea($orderReceive->header, 'note', array('rows'=>3, 'cols'=>30, 'placeholder' => '-Catatan-'))?>
                <?php echo CHtml::error($orderReceive->header,'note');?>
            </div>
            
        </div> <!--End Span12-->
        
        <div class="span-12 last">
            <div class="row">
                <?php echo CHtml::label('Customer','');?>
                <?php echo CHtml::activeTextField($orderReceive->header,'customer_id',array(
                    'readonly'=>'true',
                    'onclick'=>'$("#customer_popup").dialog("open");return false',
                    'placeholder' => '-Pilih Customer-',
                    'class' => 'picker',
                )); ?>
                <?php echo CHtml::error($orderReceive->header,'customer_id');?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Nama Kontak', ''); ?>
                <?php echo CHtml::openTag('span', array('id' => 'customer_name')); ?>
                <?php echo CHtml::encode(CHtml::value($orderReceive->header, 'customer.name')); ?>&nbsp;
                <?php echo CHtml::closeTag('span'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Nama Perusahaan', ''); ?>
                <?php echo CHtml::openTag('span', array('id' => 'customer_company')); ?>
                <?php echo CHtml::encode(CHtml::value($orderReceive->header, 'customer.company')); ?>&nbsp;
                <?php echo CHtml::closeTag('span'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Alamat', ''); ?>
                <?php echo CHtml::openTag('span', array('id' => 'customer_address')); ?>
                <?php echo CHtml::encode(CHtml::value($orderReceive->header, 'customer.address')); ?>&nbsp;
                <?php echo CHtml::closeTag('span'); ?>
            </div>
        </div>
    </div>
    
    <div class="row">
        <?php echo CHtml::button('Add Row', array('name' => 'Search', 
            'onclick' => CHtml::ajax(array(
                'type' => 'POST',
                'url' => CController::createUrl('ajaxHtmlAddDetail', array('id' => $orderReceive->header->id)),
                'update' => '#detail_div',
            )),
        )); ?>
    </div>
    
    <hr/>    
    
	<div id="detail_div">
		<?php $this->renderPartial('_detail',array('orderReceive' => $orderReceive));?>
	</div>
		
	<div class="row buttons">
		<?php echo CHtml::submitButton('Proses',array('name'=>'Submit', 'confirm' => 'Anda Yakin Akan Menyimpan Transaksi?', 'class' => 'btn_blue')); ?>
	</div>
	
	<?php echo CHtml::endForm(); ?>
</div>

<?php //show customer table
	$this->beginWidget('zii.widgets.jui.CJuiDialog', array(
		'id'=>'customer_popup',
		// additional javascript options for the dialog plugin
		'options'=>array(
			'title'=>'Customer',
			'autoOpen'=>false,
			'width'=>'auto',
			'modal'=>true,
		),
	));
?>

<?php
$this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'customer-grid',
	'dataProvider'=>$customerDataProvider,
	'filter'=>$customer,
	'selectionChanged'=>'js:function(id){
		$("#'.CHtml::activeId($orderReceive->header, 'customer_id').'").val($.fn.yiiGridView.getSelection(id));
		$("#customer_popup").dialog("close");
		if ($.fn.yiiGridView.getSelection(id) == "")
		{
			$("#customer_name").html("testing");
			$("#customer_company").html("");
			$("#customer_address").html("");

		}
		else
		{
			$.ajax({
				type: "POST",
				dataType: "JSON",
				url: "'.CController::createUrl('ajaxJsoncustomer', array('id'=>$orderReceive->header->id)).'",
				data: $("#'.CHtml::activeId($orderReceive->header, 'customer_id').'").serialize(),
				success: function(data) {
					$("#customer_name").html(data.customer_name);
					$("#customer_company").html(data.customer_company);
					$("#customer_address").html(data.customer_address);
				},
			});
		}
	}',
	'columns' => array(
		'name',
		'company',
		'address',
	),
));?>

<?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>
