<div class="form">

    <?php echo CHtml::beginForm(); ?>
    <?php echo CHtml::errorSummary($workOrder->header); ?>
    <div class="container">
        <div class="span-12">
            <?php if (!$workOrder->header->isNewRecord) : ?>
                <div class="row">
                    <?php echo CHtml::label('PK #', false); ?>
                    <?php echo CHtml::encode($workOrder->header->getCodeNumber(WorkOrderHeader::CN_CONSTANT)); ?>
                </div>
            <?php endif; ?>

            <div class="row">
                <?php echo CHtml::label('Re-Process / New', ''); ?>
                <?php echo CHtml::activeRadioButtonList($workOrder->header, 'is_reprocess', array(
                    WorkOrderHeader::NEW_ORDER => WorkOrderHeader::NEW_ORDER_LITERAL,
                    WorkOrderHeader::REPROCESS => WorkOrderHeader::REPROCESS_LITERAL
                ), array(
                    'labelOptions' => array('style' => 'display:inline'),
                    'separator' => '&nbsp;&nbsp;&nbsp;',
                ));
                ?>
                <?php echo CHtml::error($workOrder->header, 'is_reprocess'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Tanggal', false); ?>
                <?php
                $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $workOrder->header,
                    'attribute' => 'date',
                    // additional javascript options for the date picker plugin

                    'options' => array(
                        'dateFormat' => 'yy-mm-dd',
                    ),
                ));
                ?>
                <?php echo CHtml::error($workOrder->header, 'date'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Target Finish', false); ?>
                <?php
                $this->widget('zii.widgets.jui.CJuiDatePicker', array(
                    'model' => $workOrder->header,
                    'attribute' => 'date_finish',
                    // additional javascript options for the date picker plugin

                    'options' => array(
                        'dateFormat' => 'yy-mm-dd',
                    ),
                ));
                ?>
                <?php echo CHtml::error($workOrder->header, 'date_finish'); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Catatan', ''); ?>
                <?php echo CHtml::activeTextArea($workOrder->header, 'note', array('rows' => 7, 'cols' => 50)); ?>
                <?php echo CHtml::error($workOrder->header, 'note'); ?>
            </div>
        </div>

        <div class="span-12 last">
            <div class="row">
                <?php echo CHtml::label('SO #', false); ?>
                <?php echo $workOrder->header->saleOrder->getCodeNumber(SaleOrder::CN_CONSTANT); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Tanggal SO', ''); ?>
                <?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMMM yyyy", CHtml::value($workOrder->header, 'saleOrder.date'))); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Customer', ''); ?>
                <?php echo CHtml::encode(CHtml::value($workOrder->header, 'saleOrder.customer.company')); ?>
            </div>

            <div class="row">
                <?php echo CHtml::label('Customer SJ #', ''); ?>
                <?php echo CHtml::encode(CHtml::value($workOrder->header, 'saleOrder.delivery_number_reference')); ?>
            </div>
            
            <div class="row">
                <?php echo CHtml::label('Jenis Proses', ''); ?>
                <?php echo CHtml::encode(CHtml::value($workOrder->header, 'saleOrder.processType.name')); ?>
            </div>
            
            <?php if ((int)$workOrder->header->saleOrder->processType->is_using_depth === 0): ?>
            <div class="row">
                <?php echo CHtml::label('Kekerasan', false); ?>
                <?php echo CHtml::activeDropDownList($workOrder->header, 'material_hardness_id', CHtml::listData(MaterialHardness::model()->findAllByAttributes(array(
                    'material_id' => $workOrder->header->saleOrder->materialEquivalent->material_id
                ), array('order' => 'hardness DESC')), 'id', 'hardness'), array(
                    'empty' => '-Pilih Kekerasan-',
                    'onchange' => CHtml::ajax(array(
                        'type' => 'POST',
                        'dataType' => 'JSON',
                        'url' => CController::createUrl('ajaxJsonMaterialHardness', array('id' => $workOrder->header->id)), //index is any number
                        'success' => 'function(data) {
                            $("#hardness_tempering_1").html(data.tempering_1);
                            $("#hardness_tempering_2").html(data.tempering_2);
                        }',
                    )),
                )); ?>
                <?php echo CHtml::error($workOrder->header, 'material_hardness_id'); ?>
            </div>
            <?php endif; ?>
            
            <?php if ((int)$workOrder->header->saleOrder->processType->is_using_depth === 1): ?>
                <div class="row">
                    <?php echo CHtml::label('Depth', false); ?>
                    <?php echo CHtml::activeDropDownList($workOrder->header, 'nitriding_depth_id', CHtml::listData(NitridingDepth::model()->findAll(), 'id', 'value'), array(
                        'empty' => '-Select Depth-',
                        'onchange' => CHtml::ajax(array(
                            'type' => 'POST',
                            'dataType' => 'JSON',
                            'url' => CController::createUrl('ajaxJsonNitridingDepth', array('id' => $workOrder->header->id)), //index is any number
                            'success' => 'function(data) {
                                $("#preheating_temperature").html(data.preheating_temperature);
                                $("#preheating_time").html(data.preheating_time);
                                $("#preheating_nitrogen").html(data.preheating_nitrogen);
                                $("#preheating_carbon_dioxide").html(data.preheating_carbon_dioxide);
                                $("#preheating_ammonia").html(data.preheating_ammonia);

                                $("#purging_beginning_temperature").html(data.purging_beginning_temperature);
                                $("#purging_beginning_time").html(data.purging_beginning_time);
                                $("#purging_beginning_nitrogen").html(data.purging_beginning_nitrogen);
                                $("#purging_beginning_carbon_dioxide").html(data.purging_beginning_carbon_dioxide);
                                $("#purging_beginning_ammonia").html(data.purging_beginning_ammonia);

                                $("#nitriding_beginning_temperature").html(data.nitriding_beginning_temperature);
                                $("#nitriding_beginning_time").html(data.nitriding_beginning_time);
                                $("#nitriding_beginning_nitrogen").html(data.nitriding_beginning_nitrogen);
                                $("#nitriding_beginning_carbon_dioxide").html(data.nitriding_beginning_carbon_dioxide);
                                $("#nitriding_beginning_ammonia").html(data.nitriding_beginning_ammonia);

                                $("#diffusion_temperature").html(data.diffusion_temperature);
                                $("#diffusion_time").html(data.diffusion_time);
                                $("#diffusion_nitrogen").html(data.diffusion_nitrogen);
                                $("#diffusion_carbon_dioxide").html(data.diffusion_carbon_dioxide);
                                $("#diffusion_ammonia").html(data.diffusion_ammonia);

                                $("#nitriding_ending_temperature").html(data.nitriding_ending_temperature);
                                $("#nitriding_ending_time").html(data.nitriding_ending_time);
                                $("#nitriding_ending_nitrogen").html(data.nitriding_ending_nitrogen);
                                $("#nitriding_ending_carbon_dioxide").html(data.nitriding_ending_carbon_dioxide);
                                $("#nitriding_ending_ammonia").html(data.nitriding_ending_ammonia);

                                $("#purging_ending_temperature").html(data.purging_ending_temperature);
                                $("#purging_ending_time").html(data.purging_ending_time);
                                $("#purging_ending_nitrogen").html(data.purging_ending_nitrogen);
                                $("#purging_ending_carbon_dioxide").html(data.purging_ending_carbon_dioxide);
                                $("#purging_ending_ammonia").html(data.purging_ending_ammonia);

                                $("#cooling_temperature").html(data.cooling_temperature);
                                $("#cooling_time").html(data.cooling_time);
                                $("#cooling_nitrogen").html(data.cooling_nitrogen);
                                $("#cooling_carbon_dioxide").html(data.cooling_carbon_dioxide);
                                $("#cooling_ammonia").html(data.cooling_ammonia);
                            }',
                        )),
                    )); ?>
                    <?php echo CHtml::error($workOrder->header, 'nitriding_depth_id'); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <hr />

    <div id="detail_div">
        <?php $this->renderPartial('_detail', array('workOrder' => $workOrder)); ?>
    </div>

    <div class="row buttons">
        <?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?')); ?>
    </div>

    <?php echo CHtml::endForm(); ?>
</div><!-- form -->

