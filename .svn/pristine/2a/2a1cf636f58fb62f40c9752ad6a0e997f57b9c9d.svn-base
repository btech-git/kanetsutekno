<style>
    table {
        border-collapse: collapse;
    }

    table, tr, td {border: 1px solid;}
</style>
<div class="form" >

    <?php echo CHtml::beginForm('', 'post', array('enctype' => 'multipart/form-data')); ?>

    <?php echo CHtml::errorSummary($saleOrder->header); ?>
    <div class="container">
        <div class="span-12">
			<?php /*if ($saleOrder->header->isNewRecord) : ?>
				<div class="row">
					<?php echo CHtml::label('SO #', false); ?>
					<?php echo CHtml::activeTextField($saleOrder->header, 'cn_ordinal'); ?>
					<?php echo CHtml::error($saleOrder->header, 'cn_ordinal'); ?>
				</div>
			<?php endif;*/ ?>

            <div class="row">
                <?php echo CHtml::label('Tanggal', false); ?>
                <?php $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $saleOrder->header,
                    'attribute' => 'date',
                    // additional javascript options for the date picker plugin

                    'options' => array(
                        'dateFormat' => 'yy-mm-dd',
                    ),
                )); ?>
                <?php echo CHtml::error($saleOrder->header, 'date'); ?>

            </div>

            <div class="row">
                <?php echo CHtml::label('Order Receive #', ''); ?>
                <?php echo CHtml::encode($saleOrder->header->orderReceiveHeader->getCodeNumber(OrderReceiveHeader::CN_CONSTANT)); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Customer', ''); ?>
                <?php echo CHtml::activeHiddenField($saleOrder->header, 'customer_id'); ?>
                <?php echo CHtml::encode(CHtml::value($saleOrder->header, 'customer.company')); ?>
                <?php echo CHtml::error($saleOrder->header, 'customer_id'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::encode(CHtml::value($saleOrder->header, 'customer.name')); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Salesman', ''); ?>
                <?php echo CHtml::encode(CHtml::value($saleOrder->header, 'customer.employeeIdSalesman.name')); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Suspension Status', ''); ?>
                <?php echo CHtml::encode(CHtml::value($saleOrder->header, 'customer.suspensionStatus')); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Customer SJ #', ''); ?>
                <?php echo CHtml::activeHiddenField($saleOrder->header, 'delivery_number_reference'); ?>
                <?php echo CHtml::encode(CHtml::value($saleOrder->header, 'delivery_number_reference')); ?>
                <?php echo CHtml::error($saleOrder->header, 'delivery_number_reference'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Engineering History', ''); ?>
                <?php echo CHtml::activeTextArea($saleOrder->header, 'engineering_history', array('rows' => 7, 'cols' => 50)); ?>
                <?php echo CHtml::error($saleOrder->header, 'engineering_history'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Catatan', ''); ?>
                <?php echo CHtml::activeTextArea($saleOrder->header, 'note', array('rows' => 7, 'cols' => 50)); ?>
                <?php echo CHtml::error($saleOrder->header, 'note'); ?>
            </div>

        </div>
        <div class="span-12 last">
            <div class="row">
                <?php echo CHtml::label('Process HT', false); ?>
                <?php echo CHtml::activeDropDownList($saleOrder->header, 'process_type_id', CHtml::listData(ProcessType::model()->findAll(array('order' => 'name ASC')), 'id', 'name'), array(
                    'empty' => '-Select Process-',
                        'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonProcessType', array('id' => $saleOrder->header->id)),
                        'success' => 'function(data) {
							$("#depth").html(data.depth);
							$("#material_thickness").html(data.material_thickness);
                            $("#tblChecklist").html(data.tblChecklist);
                            $.fn.yiiGridView.update("material-grid", {
                                data: $("form").serialize()
                            });  
						}',
                    )),
                )); ?>
                <?php echo CHtml::error($saleOrder->header, 'process_type_id'); ?>
            </div>

			<div class="row">
                <?php echo CHtml::label('Depth', ''); ?>
                <?php echo CHtml::openTag('span', array('id' => 'depth')); ?>
                <?php /*
                    if (!$saleOrder->header->isNewRecord) :
                        if ($saleOrder->header->processType->is_using_depth == 1){
                            echo CHtml::activeDropDownList($saleOrder->header, 'nitriding_depth_id', CHtml::listData(NitridingDepth::model()->findAll(), 'id', 'value'), array('empty' => '-Select Depth-'));
                        }
                    endif;
                */?>
                <?php echo CHtml::encode(CHtml::value($saleOrder->header, 'depth')); ?>
                <?php echo CHtml::closeTag('span'); ?>
                <?php echo CHtml::error($saleOrder->header, 'depth'); ?>
            </div>
			
			<?php //if ($saleOrder->header->isNewRecord): ?>
				<div class="row">
					<?php echo CHtml::label('Material', ''); ?>
					<?php echo CHtml::activeTextField($saleOrder->header, 'material_equivalent_id', array(
						'readonly' => true,
						'onclick' => '$("#material-dialog").dialog("open"); return false;',
						'onkeypress' => 'if (event.keyCode == 13) { $("#material-dialog").dialog("open"); return false; }'
					)); ?>
					<?php echo CHtml::error($saleOrder->header, 'material_equivalent_id'); ?>

					<?php $this->beginWidget('zii.widgets.jui.CJuiDialog', array(
						'id' => 'material-dialog',
						// additional javascript options for the dialog plugin
						'options' => array(
							'title' => 'Material',
							'autoOpen' => false,
							'width' => 'auto',
							'modal' => true,
						),
					)); ?>
					<?php $this->widget('zii.widgets.grid.CGridView', array(
						'id' => 'material-grid',
						'dataProvider' => $materialEquivalentDataProvider,
						'filter' => $materialEquivalent,
						'selectionChanged' => 'js:function(id) {
							$("#' . CHtml::activeId($saleOrder->header, 'material_equivalent_id') . '").val($.fn.yiiGridView.getSelection(id));
							$("#material-dialog").dialog("close");
							if ($.fn.yiiGridView.getSelection(id) == "")
							{
								$("#material_name").html("");
								$("#material_thickness").html("");
							}
							else
							{
								$.ajax({
									type: "POST",
									dataType: "JSON",
									url: "' . CController::createUrl('ajaxJsonMaterial', array('id' => $saleOrder->header->id)) . '",
									data: $("form").serialize(),
									success: function(data) {
										$("#material_name").html(data.material_name);
										$("#material_thickness").html(data.material_thickness);
									},
								});
							}
						}',
						'columns' => array(
							array(
								'name' => 'name',
								'header' => 'External',
								'value' => 'CHtml::encode(CHtml::value($data, "name"))',
							),
							array(
								'name' => 'material_id',
								'filter' => CHtml::listData(Material::model()->findAll(array('order' => 't.name')), 'id', 'name'),
								'value' => 'CHtml::encode(CHtml::value($data, "material.name"))',
							),
						),
					)); ?>
					<?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>
				</div>
			<?php //endif; ?>

            <div class="row">
                <?php echo CHtml::label('Nama Material', ''); ?>
                <?php echo CHtml::openTag('span', array('id' => 'material_name')); ?>
                <?php echo CHtml::encode(CHtml::value($saleOrder->header, 'materialEquivalent.name')); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div>

<!--            <div class="row">
                <?php /*echo CHtml::label('Kekerasan', ''); ?>
                <?php echo CHtml::activeTextField($saleOrder->header, 'material_hardness'); ?>
                <?php echo CHtml::error($saleOrder->header, 'material_hardness'); */?>
            </div>-->
			
            <div class="row">
                <?php echo CHtml::label('Ketebalan', false); ?>
                <?php echo CHtml::openTag('span', array('id' => 'material_thickness')); ?>
				<?php echo CHtml::encode(CHtml::value($saleOrder->header, 'materialThickness.thickness')); ?>
                <?php echo CHtml::closeTag('span'); ?>
            </div>
			
            <br/>

            <table id="tblChecklist">
            <?php if (!$saleOrder->header->isNewRecord) :
                    if ($saleOrder->header->processType->name == 'Nitriding'){
                        echo "
                        <tr>
                            <td colspan='2' style='font-weight: bold'>Check list sebelum nitriding</td>
                        </tr>
                        <tr>
                            <td width='40%''>Material diragukan</td>
                            <td>".
                                CHtml::activeRadioButtonList($saleOrder->header, 'material_doubtful', array(
                                    1 => 'Ya',
                                    0 => 'Tidak'), array('labelOptions' => array('style' => 'display:inline'), 'separator' => " "
                                ))."
                            </td>
                        </tr>
                        <tr>
                            <td>Design kritis</td>
                            <td>".
                                CHtml::activeRadioButtonList($saleOrder->header, 'design', array(
                                    1 => 'Ya',
                                    0 => 'Tidak'), array('labelOptions' => array('style' => 'display:inline'), 'separator' => " "
                                ))."
                            </td>
                        </tr>
                        <tr>
                            <td>Sudah pernah di Nitriding</td>
                            <td>".
                                CHtml::activeRadioButtonList($saleOrder->header, 'nitriding_processed', array(
                                    1 => 'Ya',
                                    0 => 'Tidak'), array('labelOptions' => array('style' => 'display:inline'), 'separator' => " "
                                ))."
                            </td>
                        </tr>
                        <tr>
                            <td>Resiko deformasi</td>
                            <td>".
                                CHtml::activeRadioButtonList($saleOrder->header, 'risk', array(
                                    1 => 'Ya',
                                    0 => 'Tidak'), array('labelOptions' => array('style' => 'display:inline'), 'separator' => " "
                                ))."
                            </td>
                        </tr>";
                    } else {
                        echo "
                        <tr>
                            <td colspan='2' style='font-weight: bold'>Check list sebelum harden</td>
                        </tr>
                        <tr>
                            <td width='40%''>Jenis material diragukan</td>
                            <td>".
                                CHtml::activeRadioButtonList($saleOrder->header, 'material_doubtful', array(
                                    1 => 'Ya',
                                    0 => 'Tidak'), array('labelOptions' => array('style' => 'display:inline'), 'separator' => " "
                                ))."
                            </td>
                        </tr>
                        <tr>
                            <td>Design kritis</td>
                            <td>".
                                CHtml::activeRadioButtonList($saleOrder->header, 'design', array(
                                    1 => 'Ya',
                                    0 => 'Tidak'), array('labelOptions' => array('style' => 'display:inline'), 'separator' => " "
                                ))."
                            </td>
                        </tr>
                        <tr>
                            <td>Wire Cut</td>
                            <td>".
                                CHtml::activeRadioButtonList($saleOrder->header, 'wire_cut', array(
                                    1 => 'Ya',
                                    0 => 'Tidak'), array('labelOptions' => array('style' => 'display:inline'), 'separator' => " "
                                ))."
                            </td>
                        </tr>
                        <tr>
                            <td>Design tidak simetris</td>
                            <td>".
                                CHtml::activeRadioButtonList($saleOrder->header, 'asymmetrical_design', array(
                                    1 => 'Ya',
                                    0 => 'Tidak'), array('labelOptions' => array('style' => 'display:inline'), 'separator' => " "
                                ))."
                            </td>
                        </tr>
                        <tr>
                            <td>Resiko deformasi</td>
                            <td>".
                                CHtml::activeRadioButtonList($saleOrder->header, 'risk', array(
                                    1 => 'Ya',
                                    0 => 'Tidak'), array('labelOptions' => array('style' => 'display:inline'), 'separator' => " "
                                ))."
                            </td>
                        </tr>
                        <tr>
                            <td>Sudah pernah dikeraskan</td>
                            <td>".
                                CHtml::activeRadioButtonList($saleOrder->header, 'is_hardness', array(
                                    1 => 'Ya',
                                    0 => 'Tidak'), array('labelOptions' => array('style' => 'display:inline'), 'separator' => " "
                                ))."
                            </td>
                        </tr>
                        <tr>
                            <td>Sudah flame harden</td>
                            <td>".
                                CHtml::activeRadioButtonList($saleOrder->header, 'is_flame_harden', array(
                                    1 => 'Ya',
                                    0 => 'Tidak'), array('labelOptions' => array('style' => 'display:inline'), 'separator' => " "
                                ))."
                            </td>
                        </tr>";
                    }
                endif; 
            ?>
            </table>
        </div>
    </div>
	<br /> <hr />
    
    <div id="detail_receive_div">
        <?php $this->renderPartial('_detailReceive',array('saleOrder' => $saleOrder));?>
    </div>
    <br /> 
    <hr />
    <div class="row buttons">
        <?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?')); ?>
    </div>

<?php echo CHtml::endForm(); ?>

<!--    
	<div>
		<table>
			<tr style="background-color: skyblue">
				<th style="width: 5%">No.</th>
				<th>Nama Barang</th>
				<th style="width: 15%">Quantity</th>
				<th style="width: 15%">Berat</th>
			</tr>
			<tr style="background-color: azure">
				<td style="text-align: center">1</td>
				<td>
					<?php /*echo CHtml::activeTextField($saleOrder->header, 'part_name_1', array('size' => 50, 'maxLength' => 100)); ?>
					<?php echo CHtml::error($saleOrder->header, 'part_name_1'); ?>
				</td>
				<td>
					<?php echo CHtml::activeTextField($saleOrder->header, 'quantity_1'); ?>
					<?php echo CHtml::error($saleOrder->header, 'quantity_1'); ?>
				</td>
				<td>
					<?php echo CHtml::activeTextField($saleOrder->header, 'weight_1'); ?>
					<?php echo CHtml::error($saleOrder->header, 'weight_1'); ?>
				</td>
			</tr>
			<tr style="background-color: azure">
				<td style="text-align: center">2</td>
				<td>
					<?php echo CHtml::activeTextField($saleOrder->header, 'part_name_2', array('size' => 50, 'maxLength' => 100)); ?>
					<?php echo CHtml::error($saleOrder->header, 'part_name_2'); ?>
				</td>
				<td>
					<?php echo CHtml::activeTextField($saleOrder->header, 'quantity_2'); ?>
					<?php echo CHtml::error($saleOrder->header, 'quantity_2'); ?>
				</td>
				<td>
					<?php echo CHtml::activeTextField($saleOrder->header, 'weight_2'); ?>
					<?php echo CHtml::error($saleOrder->header, 'weight_2'); ?>
				</td>
			</tr>
			<tr style="background-color: azure">
				<td style="text-align: center">3</td>
				<td>
					<?php echo CHtml::activeTextField($saleOrder->header, 'part_name_3', array('size' => 50, 'maxLength' => 100)); ?>
					<?php echo CHtml::error($saleOrder->header, 'part_name_3'); ?>
				</td>
				<td>
					<?php echo CHtml::activeTextField($saleOrder->header, 'quantity_3'); ?>
					<?php echo CHtml::error($saleOrder->header, 'quantity_3'); ?>
				</td>
				<td>
					<?php echo CHtml::activeTextField($saleOrder->header, 'weight_3'); ?>
					<?php echo CHtml::error($saleOrder->header, 'weight_3'); ?>
				</td>
			</tr>
			<tr style="background-color: azure">
				<td style="text-align: center">4</td>
				<td>
					<?php echo CHtml::activeTextField($saleOrder->header, 'part_name_4', array('size' => 50, 'maxLength' => 100)); ?>
					<?php echo CHtml::error($saleOrder->header, 'part_name_4'); ?>
				</td>
				<td>
					<?php echo CHtml::activeTextField($saleOrder->header, 'quantity_4'); ?>
					<?php echo CHtml::error($saleOrder->header, 'quantity_4'); ?>
				</td>
				<td>
					<?php echo CHtml::activeTextField($saleOrder->header, 'weight_4'); ?>
					<?php echo CHtml::error($saleOrder->header, 'weight_4'); ?>
				</td>
			</tr>
			<tr style="background-color: azure">
				<td style="text-align: center">5</td>
				<td>
					<?php echo CHtml::activeTextField($saleOrder->header, 'part_name_5', array('size' => 50, 'maxLength' => 100)); ?>
					<?php echo CHtml::error($saleOrder->header, 'part_name_5'); ?>
				</td>
				<td>
					<?php echo CHtml::activeTextField($saleOrder->header, 'quantity_5'); ?>
					<?php echo CHtml::error($saleOrder->header, 'quantity_5'); ?>
				</td>
				<td>
					<?php echo CHtml::activeTextField($saleOrder->header, 'weight_5'); ?>
					<?php echo CHtml::error($saleOrder->header, 'weight_5'); ?>
				</td>
			</tr>
			<tr style="background-color: azure">
				<td style="text-align: center">6</td>
				<td>
					<?php echo CHtml::activeTextField($saleOrder->header, 'part_name_6', array('size' => 50, 'maxLength' => 100)); ?>
					<?php echo CHtml::error($saleOrder->header, 'part_name_6'); ?>
				</td>
				<td>
					<?php echo CHtml::activeTextField($saleOrder->header, 'quantity_6'); ?>
					<?php echo CHtml::error($saleOrder->header, 'quantity_6'); ?>
				</td>
				<td>
					<?php echo CHtml::activeTextField($saleOrder->header, 'weight_6'); ?>
					<?php echo CHtml::error($saleOrder->header, 'weight_6'); ?>
				</td>
			</tr>
			<tr style="background-color: azure">
				<td style="text-align: center">7</td>
				<td>
					<?php echo CHtml::activeTextField($saleOrder->header, 'part_name_7', array('size' => 50, 'maxLength' => 100)); ?>
					<?php echo CHtml::error($saleOrder->header, 'part_name_7'); ?>
				</td>
				<td>
					<?php echo CHtml::activeTextField($saleOrder->header, 'quantity_7'); ?>
					<?php echo CHtml::error($saleOrder->header, 'quantity_7'); ?>
				</td>
				<td>
					<?php echo CHtml::activeTextField($saleOrder->header, 'weight_7'); ?>
					<?php echo CHtml::error($saleOrder->header, 'weight_7'); ?>
				</td>
			</tr>
		</table>
	</div>

	<div>
		<?php echo CHtml::button('Tambah Dimensi',array(
			'name'=>'Search',
			'onclick' => CHtml::ajax(array(
				'type' => 'POST',
				'url' => CController::createUrl('ajaxAddDetail', array('id' => $saleOrder->header->id)),
				'success' => 'function(html){
					$("#detail_div").html(html);
				}'
			))
		));?>
	</div>
		
	<div id="detail_div">
		<?php $this->renderPartial('_dimension',array('saleOrder' => $saleOrder)); */?>
	</div>-->
	
    <?php /*
    <div>
        <form action="<?php echo Yii::app()->request->baseUrl; ?>/index.php?r=transaction/saleOrder/create" method="post" enctype="multipart/form-data">
            <input type="file" name="uploadedfile" accept="image/*" capture>
            <input type="submit" value="Upload">
        </form>
    </div> */ ?>

</div><!-- form -->
