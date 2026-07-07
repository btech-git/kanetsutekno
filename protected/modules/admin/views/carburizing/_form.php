<div class="form">

    <?php
    $form = $this->beginWidget('CActiveForm', array(
        'id' => 'material-form',
        'enableAjaxValidation' => false,
	));
    ?>

    <p class="note">Fields with <span class="required">*</span> are required.</p>

	<div class="row">
		<?php echo CHtml::error($material->header, 'error'); ?>
	</div>
	
    <div class="row">
        <?php echo $form->labelEx($material->header, 'name'); ?>
		<?php echo $form->textField($material->header, 'name', array('size' => 60, 'maxlength' => 60)); ?>
		<?php echo $form->error($material->header, 'name'); ?>
    </div>

    <div class="row">
        <?php echo $form->labelEx($material->header, 'austenite_temperature'); ?>
		<?php echo $form->textField($material->header, 'austenite_temperature'); ?>
		<?php echo $form->error($material->header, 'austenite_temperature'); ?>
    </div>

    <div class="row">
        <?php echo $form->labelEx($material->header, 'diffusion_temperature'); ?>
		<?php echo $form->textField($material->header, 'diffusion_temperature'); ?>
		<?php echo $form->error($material->header, 'diffusion_temperature'); ?>
    </div>    

	<?php if (!$material->header->isNewRecord): ?>
		<div class="row">
			<?php echo $form->labelEx($material->header, 'Status'); ?>
			<?php
			echo $form->dropDownList($material->header, 'is_inactive', array(
				ActiveRecord::ACTIVE => ActiveRecord::ACTIVE_LITERAL,
				ActiveRecord::INACTIVE => ActiveRecord::INACTIVE_LITERAL
			));
			?>
			<?php echo $form->error($material->header, 'is_inactive'); ?>
		</div>
	<?php endif; ?>

	<hr/>
	
	<div>
		<?php echo CHtml::button('Tambah Nama Alias', array(
			'name' => 'material-equivalent',
			'onclick' => CHtml::ajax(array(
				'type' => 'POST',
				'url' => CController::createUrl('ajaxAddEquivalent', array('id' => $material->header->id)),
				'success' => 'function(html){
					$("#equivalent_div").html(html);
				}'
			))
		)); ?>
		
		<?php echo CHtml::button('Tambah Ketebalan', array(
			'name' => 'material-thickness',
			'onclick' => CHtml::ajax(array(
				'type' => 'POST',
				'url' => CController::createUrl('ajaxAddThickness', array('id' => $material->header->id)),
				'success' => 'function(html){
					$("#thickness_div").html(html);
				}'
			))
		)); ?>
		
		<?php echo CHtml::button('Tambah Hardness', array(
			'name' => 'material-hardness',
			'onclick' => CHtml::ajax(array(
				'type' => 'POST',
				'url' => CController::createUrl('ajaxAddHardness', array('id' => $material->header->id)),
				'success' => 'function(html){
					$("#hardness_div").html(html);
				}'
			))
		)); ?>
	</div>
	
	<div id="equivalent_div">
		<?php $this->renderPartial('_detailEquivalent', array(
				'material' => $material,
		)); ?>
	</div>
	
	<hr/>
	
	<div id="thickness_div">
		<?php $this->renderPartial('_detailThickness', array(
				'material' => $material,
		)); ?>
	</div>
	
	<hr/>
	
	<div id="hardness_div">
		<?php $this->renderPartial('_detailHardness', array(
				'material' => $material,
		)); ?>
	</div>
	
    <div class="row buttons">
		<?php echo CHtml::submitButton('Submit', array(
			'name' => 'Submit', 
			'confirm' => 'Are you sure you want to save?'
		)); ?>
    </div>

<?php $this->endWidget(); ?>

</div><!-- form -->