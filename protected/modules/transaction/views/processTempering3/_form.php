<style>
    table {
        border-collapse: collapse;
    }

    table, tr, td {border: 1px solid;}
</style>
<div class="form">

    <?php echo CHtml::beginForm(); ?>

    <?php echo CHtml::errorSummary($processTempering3->header); ?>
    <div class="container">
        <div class="span-12">
            <?php if ($processTempering3->header->isNewRecord) : ?>
                <div class="row">
                    <?php echo CHtml::label('Tempering 3 #', false); ?>
                    <?php echo CHtml::activeTextField($processTempering3->header, 'cn_ordinal'); ?>
                    <?php echo CHtml::error($processTempering3->header, 'cn_ordinal'); ?>
                </div>
            <?php endif; ?>

            <div class="row">
                <?php echo CHtml::label("Tanggal", false); ?>
                <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $processTempering3->header,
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
                <?php echo CHtml::error($processTempering3->header, 'date');?>
            </div>
        </div>
        <div class="span-12 last">
            <div class="row">
                <?php echo CHtml::label('Catatan', ''); ?>
                <?php echo CHtml::activeTextArea($processTempering3->header, 'note', array(
                    'rows' => 7, 'cols' => 50
                )); ?>
                <?php echo CHtml::error($processTempering3->header, 'note'); ?>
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
		<?php $this->renderPartial('_detail',array('processTempering3' => $processTempering3));?>
	</div>
	
    <table style="border: 1px solid">
        <tr style="background-color: skyblue">
            <th style="text-align: center" colspan="2">Preheat 1</th>
        </tr>
        <tr style="background-color: azure">
            <td>Temp</td>
            <td style="border-right: 1px solid">
                <?php echo CHtml::activeTextField($processTempering3->header, 'temperature', array('size' => 15, 'maxLength' => 20)); ?>
                <?php echo CHtml::error($processTempering3->header, 'temperature'); ?>
            </td>                
        </tr>
        <tr style="background-color: azure">
            <td>Holding Time</td>
            <td style="border-right: 1px solid">
                <?php echo CHtml::activeTextField($processTempering3->header, 'holding_time', array('size' => 15, 'maxLength' => 20)); ?>
                <?php echo CHtml::error($processTempering3->header, 'holding_time'); ?>
            </td>               
        </tr>
        <tr style="background-color: azure">
            <td>Machine</td>
            <td style="border-right: 1px solid">  
                <?php echo CHtml::activeDropDownList($processTempering3->header, "machine_id", CHtml::listData(Machine::model()->findAll(), 'id', 'name'), array(
                    'empty' => '-Pilih Mesin-'
                )); ?>
                <?php echo CHtml::error($processTempering3->header, 'machine_id'); ?>
            </td>
        </tr>
        <tr style="background-color: azure">
            <td>Time Start</td>
            <td style="border-right: 1px solid">
                <?php echo CHtml::activeTextField($processTempering3->header, 'start_time', array('size' => 15, 'maxLength' => 20)); ?>
                <?php echo CHtml::error($processTempering3->header, 'start_time'); ?>
            </td>              
        </tr>
        <tr style="background-color: azure">
            <td>Time Finish</td>
            <td style="border-right: 1px solid">
                <?php echo CHtml::activeTextField($processTempering3->header, 'finish_time', array('size' => 15, 'maxLength' => 20)); ?>
                <?php echo CHtml::error($processTempering3->header, 'finish_time'); ?>
            </td>
        </tr>
        <tr style="background-color: azure">
            <td>Date</td>
            <td style="border-right: 1px solid">
                <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $processTempering3->header,
                    'attribute' => 'date_processing',
                    'options' => array(
                        'dateFormat'=>'yy-mm-dd'
                    ),
                    'htmlOptions' => array(
                        'readonly' => true,
                        'placeholder'=>'-Tanggal Proses-',
                        'class' => 'picker',
                    )
                )); ?>
                <?php echo CHtml::error($processTempering3->header, 'date_processing'); ?>
            </td>
        </tr>
        <tr style="background-color: azure">
            <td>Operator</td>
            <td style="border-right: 1px solid">  
                <?php echo CHtml::activeDropDownList($processTempering3->header, "employee_id", 
                    CHtml::listData(Employee::model()->findAllByAttributes(array(
                        'type' => Employee::PRODUCTION_OPERATOR, 
                        'is_inactive' => ActiveRecord::ACTIVE
                    )), 'id', 'name'), array(
                        'empty' => '-Pilih Operator-'
                    )
                ); ?>
                <?php echo CHtml::error($processTempering3->header, 'employee_id'); ?>
            </td>
        </tr>
    </table>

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
        )
    )); ?>
    <?php echo CHtml::ajaxSubmitButton('Add Perintah Kerja', CController::createUrl('ajaxHtmlAddDetail', array(
        'id' => $processTempering3->header->id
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