<style>
    table {
        border-collapse: collapse;
    }

    table, tr, td {border: 1px solid;}
</style>
<div class="form">

    <?php echo CHtml::beginForm(); ?>

    <?php echo CHtml::errorSummary($batchProcess->header); ?>
    <div class="container">
        <div class="span-12">
            <?php /*if ($batchProcess->header->isNewRecord) : ?>
                <div class="row">
                    <?php echo CHtml::label('Batch #', false); ?>
                    <?php echo CHtml::activeTextField($batchProcess->header, 'cn_ordinal'); ?>
                    <?php echo CHtml::error($batchProcess->header, 'cn_ordinal'); ?>
                </div>
            <?php endif;*/ ?>

            <div class="row">
                <?php echo CHtml::label("Tanggal", false); ?>
                <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $batchProcess->header,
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
                <?php echo CHtml::error($batchProcess->header, 'date');?>
            </div>
<!--            
            <div class="row">
                <?php /*echo CHtml::label('Process HT', false); ?>
                <?php echo CHtml::activeDropDownList($batchProcess->header, 'process_type_id', 
                    CHtml::listData(ProcessType::model()->findAllByAttributes(array(
                        'is_using_depth' => 0
                    ), array(
                        'order' => 'name ASC'
                    )), 'id', 'name'), array(
                        'empty' => '-Select Process-',
                        'onchange' => CHtml::ajax(array(
                            'type' => 'POST',
                            'url' => CController::createUrl('ajaxHtmlResetDetail', array(
                                'id' => $batchProcess->header->id
                            )),
                            'success' => 'function(html) {
                                $("#detail_div").html(html); 
                                $.fn.yiiGridView.update("order-sheet-grid", {
                                    data: $("form").serialize()
                                });
                            }',
                            
                        )),
                    )
                ); ?>
                <?php echo CHtml::error($batchProcess->header, 'process_type_id'); */?>
            </div>-->
        </div>
        <div class="span-12 last">
            <div class="row">
                <?php echo CHtml::label('Catatan', ''); ?>
                <?php echo CHtml::activeTextArea($batchProcess->header, 'note', array('rows' => 7, 'cols' => 50)); ?>
                <?php echo CHtml::error($batchProcess->header, 'note'); ?>
            </div>
        </div>
    </div>

	<hr />

	<div>
		<?php echo CHtml::button('Add Perintah Kerja',array(
			'name'=>'Search',
			'onclick'=>'$("#order-sheet-dialog").dialog("open"); return false;'
		));?>
	</div>
		
	<div id="detail_div">
		<?php $this->renderPartial('_detail',array('batchProcess' => $batchProcess));?>
	</div>
	
    <div class="row buttons">
        <?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?')); ?>
    </div>

    <?php echo CHtml::endForm(); ?>

</div><!-- form -->

<?php $this->beginWidget('zii.widgets.jui.CJuiDialog', array(
	'id' => 'order-sheet-dialog',
	'options' => array(
		'title' => 'Perintah Kerja',
		'autoOpen' => false,
		'width' => 'auto',
		'modal' => true
	)
)); ?>
<?php echo CHtml::beginForm('', 'post'); ?>
    <?php $this->widget('zii.widgets.grid.CGridView', array(
        'id' => 'order-sheet-grid',
        'dataProvider' => $workOrderHeaderDataProvider,
        'filter' => $workOrderHeader,
        'columns' => array(
            array(
                'id' => 'selectedIds',
                'class' => 'CCheckBoxColumn',
                'selectableRows' => '50',
            ),
            array(
                'header' => 'Perintah Kerja #',
                'value' => '$data->getCodeNumber(WorkOrderHeader::CN_CONSTANT)',
                'filter' => '<div style="display: inline-block">' . CHtml::activeTextField($workOrderHeader, 'cn_ordinal', array('maxLength' => 4, 'size' => 2)) . '</div>' .
                '<div style="display: inline-block"> &nbsp; /' . WorkOrderHeader::CN_CONSTANT . '/ &nbsp; </div>' .
                '<div style="display: inline-block">' . CHtml::activeDropDownList($workOrderHeader, 'cn_month', array(1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'), array('empty' => '')) . '</div>' .
                '<div style="display: inline-block"> &nbsp; / &nbsp; </div>' .
                '<div style="display: inline-block">' . CHtml::activeTextField($workOrderHeader, 'cn_year', array('maxLength' => 2, 'size' => 2)) . '</div>',
                'htmlOptions' => array('style' => 'width: 300px'),
            ),                            
            array(
                'header' => 'Tanggal',
                'value' => 'Yii::app()->dateFormatter->format("d MMMM yyyy", $data->date)'
            ),
            array(
                'header' => 'Customer',
                'filter' => CHtml::textField('CustomerCompany', $customerCompany),
                'value' => 'CHtml::value($data, "saleOrder.customer.company")',
            ),
            array(
                'header' => 'Quantity',
                'filter' => false,
                'value' => 'CHtml::value($data, "saleOrder.totalQuantity")',
            ),
            array(
                'header' => 'Berat',
                'filter' => false,
                'value' => 'CHtml::value($data, "saleOrder.totalWeight")',
            ),
            array(
                'header' => 'Jenis Proses',
                'filter' => false,
                'value' => 'CHtml::value($data, "saleOrder.processType.name")',
            ),
        )
    )); ?>
    <?php echo CHtml::ajaxSubmitButton('Add Perintah Kerja', CController::createUrl('ajaxHtmlAddDetail', array(
        'id' => $batchProcess->header->id
    )), array(
        'type' => 'POST',
        'data' => 'js:$("form").serialize()',
        'success' => 'js:function(html) {
            $("#detail_div").html(html);
            $("#order-sheet-dialog").dialog("close");
        }'
    )); ?>
<?php echo CHtml::endForm(); ?>
<?php $this->endWidget('zii.widgets.jui.CJuiDialog');?>