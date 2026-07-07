<div class="form">

    <?php echo CHtml::beginForm(); ?>
    
    <?php echo CHtml::errorSummary($certificate->header); ?>
    <div class="container">
        <div class="span-12">
            <?php echo CHtml::errorSummary($certificate->header); ?>
			<?php if (!$certificate->header->isNewRecord) : ?>
				<div class="row">
					<?php echo CHtml::label('Certificate #', false); ?>
                    <?php echo CHtml::activeHiddenField($certificate->header, 'cn_ordinal'); ?>
                    <?php echo CHtml::encode($certificate->header->getCodeNumber(CertificateHeader::CN_CONSTANT)); ?>
				</div>
			<?php endif; ?>

            <div class="row">
                <?php echo CHtml::label('Tanggal', false); ?>
                <?php
                $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $certificate->header,
                    'attribute' => 'date',
                    // additional javascript options for the date picker plugin

                    'options' => array(
                        'dateFormat' => 'yy-mm-dd',
                    ),
                ));
                ?>
                <?php echo CHtml::error($certificate->header, 'date'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('SO #', false); ?>
                <?php echo $certificate->header->workOrderHeader->saleOrder->getCodeNumber(SaleOrder::CN_CONSTANT); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Tanggal SO', ''); ?>
                <?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::value($certificate->header, 'workOrderHeader.saleOrder.date'))); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('PK #', false); ?>
                <?php echo $certificate->header->workOrderHeader->getCodeNumber(WorkOrderHeader::CN_CONSTANT); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Customer', ''); ?>
                <?php echo CHtml::encode(CHtml::value($certificate->header, 'workOrderHeader.saleOrder.customer.company')); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Customer SJ#', ''); ?>
                <?php echo CHtml::encode(CHtml::value($certificate->header, 'workOrderHeader.saleOrder.delivery_number_reference')); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Jenis Proses', ''); ?>
                <?php echo CHtml::encode(CHtml::value($certificate->header, 'workOrderHeader.saleOrder.processType.name')); ?>
            </div>
        </div>

        <div class="span-12 last">
            <?php if ($certificate->header->workOrderHeader->nitriding_depth_id === null): ?>
                <div class="row">
                    <?php echo CHtml::label('Kekerasan', ''); ?>
                    <?php
                    echo CHtml::activeRadioButtonList($certificate->header, 'hardness', array(
                        1 => 'Ya',
                        0 => 'Tidak'
                    ), array(
                        'labelOptions' => array('style' => 'display:inline'),
                        'separator' => '&nbsp;&nbsp;&nbsp;',
                    ));
                    ?>
                </div>

                <div class="row">
                    <?php echo CHtml::label('Deformasi masih dalam toleransi', ''); ?>
                    <?php
                    echo CHtml::activeRadioButtonList($certificate->header, 'deformation', array(
                        1 => 'Ya',
                        0 => 'Tidak'
                    ), array(
                        'labelOptions' => array('style' => 'display:inline'),
                        'separator' => '&nbsp;&nbsp;&nbsp;',
                    ));
                    ?>
                </div>

                <div class="row">
                    <?php echo CHtml::label('Tidak terjadi retak', ''); ?>
                    <?php
                    echo CHtml::activeRadioButtonList($certificate->header, 'cracked', array(
                        1 => 'Ya',
                        0 => 'Tidak'
                    ), array(
                        'labelOptions' => array('style' => 'display:inline'),
                        'separator' => '&nbsp;&nbsp;&nbsp;',
                    ));
                    ?>
                </div>

                <div class="row">
                    <?php echo CHtml::label('Final Judgement', ''); ?>
                    <?php
                    echo CHtml::activeRadioButtonList($certificate->header, 'is_not_good', array(
                        0 => 'OK',
                        1 => 'NG'
                    ), array(
                        'labelOptions' => array('style' => 'display:inline'), 
                        'separator' => '&nbsp;&nbsp;&nbsp;',
                    ));
                    ?>
                </div>

                <div class="row">
                    <?php echo CHtml::label('Sampling Status', ''); ?>
                    <?php echo CHtml::activeRadioButtonList($certificate->header, 'is_random_sampling', array(
                        CertificateHeader::TOTAL_CHECK => CertificateHeader::TOTAL_CHECK_LITERAL,
                        CertificateHeader::RANDOM_CHECK => CertificateHeader::RANDOM_CHECK_LITERAL
                    ), array(
                        'labelOptions' => array('style' => 'display:inline'), 
                        'separator' => '&nbsp;&nbsp;&nbsp;',
                    )); ?>
                </div>
            <?php else: ?>
                <div class="row">
                    <?php echo CHtml::label('LOT #', ''); ?>
                    <?php echo CHtml::activeDropDownList($certificate->header, 'nitriding_lot_id', CHtml::listData(NitridingLot::model()->findAll(), 'id', 'numberAndDate'), array(
                        'empty' => '-Select Lot #-',
                        'onchange' => CHtml::ajax(array(
                            'type' => 'POST',
                            'dataType' => 'JSON',
                            'url' => CController::createUrl('ajaxJsonLotNumber', array('id' => $certificate->header->id)),
                            'success' => 'function(data) {
                                $("#surface_hardness_standard").html(data.surface_hardness_standard);
                                $("#diffusion_standard").html(data.diffusion_standard);
                                $("#compound_layer_standard").html(data.compound_layer_standard);
                                $("#case_depth_standard").html(data.case_depth_standard);
                                
                                $("#surface_hardness_result").html(data.surface_hardness_result);
                                $("#diffusion_result").html(data.diffusion_result);
                                $("#compound_layer_result").html(data.compound_layer_result);
                                $("#case_depth_result").html(data.case_depth_result);
                                
                            }',
                        )),
                    )); ?>
                    <?php echo CHtml::error($certificate->header, 'nitriding_lot_id'); ?>
                </div>

                <div class="row">
                    <?php echo CHtml::label('Depth Request', ''); ?>
                    <?php echo CHtml::encode(CHtml::value($certificate->header, 'workOrderHeader.saleOrder.nitridingDepth.value')) . ' mm'; ?>
                </div>
			<?php endif; ?>
            
            <div class="row">
                <?php echo CHtml::label('Dibuat Oleh', false); ?>
                <?php
                echo CHtml::activeDropDownList($certificate->header, 'admin_id', CHtml::listData(Admin::model()->findAll(), 'id', 'name'), array(
                        'empty' => '-Select User-',
                    ));
                ?>
                <?php echo CHtml::error($certificate->header, 'admin_id'); ?>
            </div>
            
            <div class="row">
                <?php echo CHtml::label('Catatan', ''); ?>
                <?php echo CHtml::activeTextArea($certificate->header, 'note', array('rows' => 5, 'cols' => 50)); ?>
            </div>
        </div>
    </div>

    <hr />
    
    <?php if ($certificate->header->workOrderHeader->nitriding_depth_id === null): ?> 
        <div>
            <?php echo CHtml::button('Tambah Hardness',array(
                'name'=>'Search',
                'onclick' => CHtml::ajax(array(
                    'type' => 'POST',
                    'url' => CController::createUrl('ajaxAddDetail', array('id' => $certificate->header->id)),
                    'success' => 'function(html){
                        $("#detail_div").html(html);
                    }'
                ))
            ));?>
        </div>

        <div id="detail_div">
            <?php $this->renderPartial('_inspection', array('certificate' => $certificate)); ?>
        </div>
    <?php endif; ?>
    
    <div>
        <?php $this->renderPartial('_detail', array('certificate' => $certificate)); ?>
    </div>

    <div class="row buttons">
        <?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?')); ?>
    </div>

    <?php echo CHtml::endForm(); ?>

</div><!-- form -->

