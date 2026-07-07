<div class="form">

    <?php
    $form = $this->beginWidget('CActiveForm', array(
        'id' => 'material-hardness-form',
        'enableAjaxValidation' => false,
            ));
    ?>

    <p class="note">Fields with <span class="required">*</span> are required.</p>

    <?php echo $form->errorSummary($model); ?>

    <div class="row">
        <?php echo $form->labelEx($model, 'hardness'); ?>
        <?php echo $form->textField($model, 'hardness'); ?>
        <?php echo $form->error($model, 'hardness'); ?>
    </div>

    <div class="row">
        <?php echo $form->labelEx($model, 'tempering_1'); ?>
        <?php echo $form->textField($model, 'tempering_1'); ?>
        <?php echo $form->error($model, 'tempering_1'); ?>
    </div>

    <div class="row">
        <?php echo $form->labelEx($model, 'tempering_2'); ?>
        <?php echo $form->textField($model, 'tempering_2'); ?>
        <?php echo $form->error($model, 'tempering_2'); ?>
    </div>

    <div class="row">
        <?php echo $form->labelEx($model, 'material_id'); ?>
        <?php echo $form->textField($model, 'material_id'); ?>
        <?php echo $form->error($model, 'material_id'); ?>
    </div>

    <?php if (!$model->isNewRecord): ?>
        <div class="row">
            <?php echo $form->labelEx($model, 'Status'); ?>
            <?php
            echo $form->dropDownList($model, 'is_inactive', array(
                ActiveRecord::ACTIVE => ActiveRecord::ACTIVE_LITERAL,
                ActiveRecord::INACTIVE => ActiveRecord::INACTIVE_LITERAL
            ));
            ?>
            <?php echo $form->error($model, 'is_inactive'); ?>
        </div>
    <?php endif; ?>

    <div class="row buttons">
        <?php echo CHtml::submitButton($model->isNewRecord ? 'Create' : 'Save'); ?>
    </div>

    <?php $this->endWidget(); ?>

</div><!-- form -->