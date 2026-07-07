<div class="form">
    <?php $form = $this->beginWidget('CActiveForm', array(
        'id' => 'customer-form',
        'enableAjaxValidation' => false,
    )); ?>

    <p class="note">Fields with <span class="required">*</span> are required.</p>

    <?php echo $form->errorSummary($customerPricingTypeTransaction->customer); ?>

    <div class="row">
        <?php echo $form->labelEx($customerPricingTypeTransaction->customer, 'code'); ?>
        <?php echo $form->textField($customerPricingTypeTransaction->customer, 'code', array('size' => 60, 'maxlength' => 60)); ?>
        <?php echo $form->error($customerPricingTypeTransaction->customer, 'code'); ?>
    </div>

    <div class="row">
        <?php echo $form->labelEx($customerPricingTypeTransaction->customer, 'name'); ?>
        <?php echo $form->textField($customerPricingTypeTransaction->customer, 'name', array('size' => 60, 'maxlength' => 60)); ?>
        <?php echo $form->error($customerPricingTypeTransaction->customer, 'name'); ?>
    </div>

    <div class="row">
        <?php echo $form->labelEx($customerPricingTypeTransaction->customer, 'company'); ?>
        <?php echo $form->textField($customerPricingTypeTransaction->customer, 'company', array('size' => 60, 'maxlength' => 60)); ?>
        <?php echo $form->error($customerPricingTypeTransaction->customer, 'company'); ?>
    </div>

    <div class="row">
        <?php echo $form->labelEx($customerPricingTypeTransaction->customer, 'address'); ?>
        <?php echo $form->textArea($customerPricingTypeTransaction->customer, 'address', array('rows' => 6, 'cols' => 50)); ?>
        <?php echo $form->error($customerPricingTypeTransaction->customer, 'address'); ?>
    </div>

    <div class="row">
        <?php echo $form->labelEx($customerPricingTypeTransaction->customer, 'phone'); ?>
        <?php echo $form->textField($customerPricingTypeTransaction->customer, 'phone', array('size' => 20, 'maxlength' => 20)); ?>
        <?php echo $form->error($customerPricingTypeTransaction->customer, 'phone'); ?>
    </div>

    <div class="row">
        <?php echo $form->labelEx($customerPricingTypeTransaction->customer, 'fax'); ?>
        <?php echo $form->textField($customerPricingTypeTransaction->customer, 'fax', array('size' => 20, 'maxlength' => 20)); ?>
        <?php echo $form->error($customerPricingTypeTransaction->customer, 'fax'); ?>
    </div>

    <div class="row">
        <?php echo $form->labelEx($customerPricingTypeTransaction->customer, 'email'); ?>
        <?php echo $form->textField($customerPricingTypeTransaction->customer, 'email', array('size' => 60, 'maxlength' => 60)); ?>
        <?php echo $form->error($customerPricingTypeTransaction->customer, 'email'); ?>
    </div>

    <div class="row">
        <?php echo $form->labelEx($customerPricingTypeTransaction->customer, 'N P W P'); ?>
        <?php echo $form->textField($customerPricingTypeTransaction->customer, 'tax_registration_number', array('size' => 60, 'maxlength' => 60)); ?>
        <?php echo $form->error($customerPricingTypeTransaction->customer, 'tax_registration_number'); ?>
    </div>

    <div class="row">
        <?php echo $form->label($customerPricingTypeTransaction->customer, 'Salesman'); ?>
        <?php echo $form->dropDownList($customerPricingTypeTransaction->customer, 'employee_id_salesman', 
            CHtml::listData(Employee::model()->findAllByAttributes(array(
                'type' => Employee::SALESMAN, 
                'is_inactive' => ActiveRecord::ACTIVE
            )), 'id', 'name')
        ); ?>
        <?php echo $form->error($customerPricingTypeTransaction->customer, 'employee_id_salesman'); ?>
    </div>

    <div class="row">
        <?php echo $form->labelEx($customerPricingTypeTransaction->customer, 'payment_term_id'); ?>
        <?php echo $form->dropDownList($customerPricingTypeTransaction->customer,'payment_term_id', 
            CHtml::listData(PaymentTerm::model()->findAll(), 'id', 'name')
        ); ?>
        <?php echo $form->error($customerPricingTypeTransaction->customer, 'payment_term_id'); ?>
    </div>

    <div class="row">
        <?php echo $form->labelEx($customerPricingTypeTransaction->customer, 'Suspend / Clear'); ?>
        <?php echo $form->dropDownList($customerPricingTypeTransaction->customer, 'is_suspended', array(
            Customer::CLEAR => Customer::CLEAR_LITERAL,
            Customer::SUSPEND => Customer::SUSPEND_LITERAL
        )); ?>
        <?php echo $form->error($customerPricingTypeTransaction->customer, 'is_suspended'); ?>
    </div>
    
    <?php if (!$customerPricingTypeTransaction->customer->isNewRecord): ?>
        <div class="row">
            <?php echo $form->labelEx($customerPricingTypeTransaction->customer, 'Status'); ?>
            <?php echo $form->dropDownList($customerPricingTypeTransaction->customer, 'is_inactive', array(
                ActiveRecord::ACTIVE => ActiveRecord::ACTIVE_LITERAL,
                ActiveRecord::INACTIVE => ActiveRecord::INACTIVE_LITERAL
            )); ?>
            <?php echo $form->error($customerPricingTypeTransaction->customer, 'is_inactive'); ?>
        </div>
    <?php endif; ?>

    <hr />

	<div class="row">
		<?php echo CHtml::button('Add Jenis Proses', array(
			'onclick' => '$("#pricing-type-dialog").dialog("open");'
		)); ?>
		<?php echo CHtml::hiddenField('PricingTypeId'); ?>
	</div>
	
	<div id="material_div">
		<?php $this->renderPartial('_material', array('customerPricingTypeTransaction' => $customerPricingTypeTransaction)); ?>
	</div>
	
    <div class="row buttons">
        <?php echo CHtml::submitButton($customerPricingTypeTransaction->customer->isNewRecord ? 'Create' : 'Save', array('name' => 'Submit')); ?>
    </div>

    <?php $this->endWidget(); ?>

</div><!-- form -->

<?php $this->beginWidget('zii.widgets.jui.CJuiDialog', array(
	'id' => 'pricing-type-dialog',
	'options' => array(
		'title' => 'Jenis Proses',
		'autoOpen' => false,
		'width' => 'auto',
		'modal' => true
	)
)); ?>

	<?php $this->widget('zii.widgets.grid.CGridView', array(
		'id' => 'pricing-type-grid',
		'dataProvider' => $pricingTypeDataProvider,
		'filter' => $pricingType,
		'selectionChanged' => 'function(id){
			$("#PricingTypeId").val($.fn.yiiGridView.getSelection(id));
			$("#pricing-type-dialog").dialog("close");
			$.ajax({
				type: "POST",
				data: $("form").serialize(),
				url: "' .CController::createUrl('ajaxHtmlAddPricingType', array('id' => $customerPricingTypeTransaction->customer->id)). '",
				success: function (html){
					$("#material_div").html(html);
				}
			})
		}',
		'columns' => array(
			'processType.name',
            'name',
		)
	)); ?>

<?php $this->endWidget('zii.widget.jui.CJuiDialog'); ?>
