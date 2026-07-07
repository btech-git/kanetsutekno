<div class="form">

<?php $form = $this->beginWidget('CActiveForm', array(
	'id'=>'nitriding-depth-form',
	'enableAjaxValidation'=>false,
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row">
		<?php echo $form->labelEx($model, 'depth'); ?>
		<?php echo $form->textField($model, 'value', array('size'=>10, 'maxlength'=>10)) . 'mm'; ?>
		<?php echo $form->error($model, 'value'); ?>
	</div>

    <table style="border: 1px solid">
        <tr>
            <th style="border-bottom: 1px solid">Step</th>
            <th style="border-bottom: 1px solid">Temperature</th>
            <th style="border-bottom: 1px solid">Time</th>
            <th style="border-bottom: 1px solid">N2</th>
            <th style="border-bottom: 1px solid">CO2</th>
            <th style="border-bottom: 1px solid">NH3</th>
        </tr>
        <tr>
            <td>Pre-heating</td>
            <td>
                <?php echo $form->textField($model, 'preheating_temperature', array('size'=>20, 'maxlength'=>20)) . '&#8451;'; ?>
                <?php echo $form->error($model, 'preheating_temperature'); ?>
            </td>
            <td>
                <?php echo $form->textField($model, 'preheating_time') . 'hr'; ?>
                <?php echo $form->error($model, 'preheating_time'); ?>
            </td>
            <td>
                <?php echo $form->textField($model, 'preheating_nitrogen') . '1/mm'; ?>
                <?php echo $form->error($model, 'preheating_nitrogen'); ?>
            </td>
            <td>
                <?php echo $form->textField($model, 'preheating_carbon_dioxide') . '1/mm'; ?>
                <?php echo $form->error($model, 'preheating_carbon_dioxide'); ?>
            </td>
            <td>
                <?php echo $form->textField($model, 'preheating_ammonia') . '1/mm'; ?>
                <?php echo $form->error($model, 'preheating_ammonia'); ?>
            </td>
        </tr>
        <tr>
            <td>Purging</td>
            <td>
                <?php echo $form->textField($model, 'purging_beginning_temperature', array('size'=>20, 'maxlength'=>20)) . '&#8451;'; ?>
                <?php echo $form->error($model, 'purging_beginning_temperature'); ?>
            </td>
            <td>
                <?php echo $form->textField($model, 'purging_beginning_time') . 'hr'; ?>
                <?php echo $form->error($model, 'purging_beginning_time'); ?>
            </td>
            <td>
                <?php echo $form->textField($model, 'purging_beginning_nitrogen') . '1/mm'; ?>
                <?php echo $form->error($model, 'purging_beginning_nitrogen'); ?>
            </td>
            <td>
                <?php echo $form->textField($model, 'purging_beginning_carbon_dioxide') . '1/mm'; ?>
                <?php echo $form->error($model, 'purging_beginning_carbon_dioxide'); ?>
            </td>
            <td>
                <?php echo $form->textField($model, 'purging_beginning_ammonia') . '1/mm'; ?>
                <?php echo $form->error($model, 'purging_beginning_ammonia'); ?>
            </td>
        </tr>
        <tr>
            <td>Nitriding</td>
            <td>
                <?php echo $form->textField($model, 'nitriding_beginning_temperature', array('size'=>20, 'maxlength'=>20)) . '&#8451;'; ?>
                <?php echo $form->error($model, 'nitriding_beginning_temperature'); ?>
            </td>
            <td>
                <?php echo $form->textField($model, 'nitriding_beginning_time') . 'hr'; ?>
                <?php echo $form->error($model, 'nitriding_beginning_time'); ?>
            </td>
            <td>
                <?php echo $form->textField($model, 'nitriding_beginning_nitrogen') . '1/mm'; ?>
                <?php echo $form->error($model, 'nitriding_beginning_nitrogen'); ?>
            </td>
            <td>
                <?php echo $form->textField($model, 'nitriding_beginning_carbon_dioxide') . '1/mm'; ?>
                <?php echo $form->error($model, 'nitriding_beginning_carbon_dioxide'); ?>
            </td>
            <td>
                <?php echo $form->textField($model, 'nitriding_beginning_ammonia') . '1/mm'; ?>
                <?php echo $form->error($model, 'nitriding_beginning_ammonia'); ?>
            </td>
        </tr>
        <tr>
            <td>Diffusion</td>
            <td>
                <?php echo $form->textField($model, 'diffusion_temperature', array('size'=>20, 'maxlength'=>20)) . '&#8451;'; ?>
                <?php echo $form->error($model, 'diffusion_temperature'); ?>
            </td>
            <td>
                <?php echo $form->textField($model, 'diffusion_time') . 'hr'; ?>
                <?php echo $form->error($model, 'diffusion_time'); ?>
            </td>
            <td>
                <?php echo $form->textField($model, 'diffusion_nitrogen') . '1/mm'; ?>
                <?php echo $form->error($model, 'diffusion_nitrogen'); ?>
            </td>
            <td>
                <?php echo $form->textField($model, 'diffusion_carbon_dioxide') . '1/mm'; ?>
                <?php echo $form->error($model, 'diffusion_carbon_dioxide'); ?>
            </td>
            <td>
                <?php echo $form->textField($model, 'diffusion_ammonia') . '1/mm'; ?>
                <?php echo $form->error($model, 'diffusion_ammonia'); ?>
            </td>
        </tr>
        <tr>
            <td>Nitriding</td>
            <td>
                <?php echo $form->textField($model, 'nitriding_ending_temperature', array('size'=>20, 'maxlength'=>20)) . '&#8451;'; ?>
                <?php echo $form->error($model, 'nitriding_ending_temperature'); ?>
            </td>
            <td>
                <?php echo $form->textField($model, 'nitriding_ending_time') . 'hr'; ?>
                <?php echo $form->error($model, 'nitriding_ending_time'); ?>
            </td>
            <td>
                <?php echo $form->textField($model, 'nitriding_ending_nitrogen') . '1/mm'; ?>
                <?php echo $form->error($model, 'nitriding_ending_nitrogen'); ?>
            </td>
            <td>
                <?php echo $form->textField($model, 'nitriding_ending_carbon_dioxide') . '1/mm'; ?>
                <?php echo $form->error($model, 'nitriding_ending_carbon_dioxide'); ?>
            </td>
            <td>
                <?php echo $form->textField($model, 'nitriding_ending_ammonia') . '1/mm'; ?>
                <?php echo $form->error($model, 'nitriding_ending_ammonia'); ?>
            </td>
        </tr>
        <tr>
            <td>Purging</td>
            <td>
                <?php echo $form->textField($model, 'purging_ending_temperature', array('size'=>20, 'maxlength'=>20)) . '&#8451;'; ?>
                <?php echo $form->error($model, 'purging_ending_temperature'); ?>
            </td>
            <td>
                <?php echo $form->textField($model, 'purging_ending_time') . 'hr'; ?>
                <?php echo $form->error($model, 'purging_ending_time'); ?>
            </td>
            <td>
                <?php echo $form->textField($model, 'purging_ending_nitrogen') . '1/mm'; ?>
                <?php echo $form->error($model, 'purging_ending_nitrogen'); ?>
            </td>
            <td>
                <?php echo $form->textField($model, 'purging_ending_carbon_dioxide') . '1/mm'; ?>
                <?php echo $form->error($model, 'purging_ending_carbon_dioxide'); ?>
            </td>
            <td>
                <?php echo $form->textField($model, 'purging_ending_ammonia') . '1/mm'; ?>
                <?php echo $form->error($model, 'purging_ending_ammonia'); ?>
            </td>
        </tr>
        <tr>
            <td>Cooling</td>
            <td>
                <?php echo $form->textField($model, 'cooling_temperature', array('size'=>20, 'maxlength'=>20)) . '&#8451;'; ?>
                <?php echo $form->error($model, 'cooling_temperature'); ?>
            </td>
            <td>
                <?php echo $form->textField($model, 'cooling_time') . 'hr'; ?>
                <?php echo $form->error($model, 'cooling_time'); ?>
            </td>
            <td>
                <?php echo $form->textField($model, 'cooling_nitrogen') . '1/mm'; ?>
                <?php echo $form->error($model, 'cooling_nitrogen'); ?>
            </td>
            <td>
                <?php echo $form->textField($model, 'cooling_carbon_dioxide') . '1/mm'; ?>
                <?php echo $form->error($model, 'cooling_carbon_dioxide'); ?>
            </td>
            <td>
                <?php echo $form->textField($model, 'cooling_ammonia') . '1/mm'; ?>
                <?php echo $form->error($model, 'cooling_ammonia'); ?>
            </td>
        </tr>
    </table>
    
	<?php if (!$model->isNewRecord): ?>
        <div class="row">
            <?php echo $form->labelEx($model, 'Status'); ?>
            <?php echo $form->dropDownList($model, 'is_inactive', array(
                ActiveRecord::ACTIVE => ActiveRecord::ACTIVE_LITERAL,
                ActiveRecord::INACTIVE => ActiveRecord::INACTIVE_LITERAL
            )); ?>
            <?php echo $form->error($model, 'is_inactive'); ?>
        </div>
    <?php endif; ?>

	<div class="row buttons">
		<?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save'); ?>
	</div>

<?php $this->endWidget(); ?>

</div><!-- form -->