<div class="form">

    <?php
    $form = $this->beginWidget('CActiveForm', array(
        'id' => 'material-thickness-form',
        'enableAjaxValidation' => false,
            ));
    ?>

    <p class="note">Fields with <span class="required">*</span> are required.</p>

    <?php echo $form->errorSummary($model); ?>

    <div class="row">
        <?php echo $form->labelEx($model, 'thickness'); ?>
        <?php echo $form->textField($model, 'thickness'); ?>
        <?php echo $form->error($model, 'thickness'); ?>
    </div>

    <div class="row">
        <?php echo $form->labelEx($model, 'preheat_650'); ?>
        <?php echo $form->textField($model, 'preheat_650'); ?>
        <?php echo $form->error($model, 'preheat_650'); ?>
    </div>

    <div class="row">
        <?php echo $form->labelEx($model, 'preheat_850'); ?>
        <?php echo $form->textField($model, 'preheat_850'); ?>
        <?php echo $form->error($model, 'preheat_850'); ?>
    </div>

    <div class="row">
        <?php echo $form->labelEx($model, 'austenite'); ?>
        <?php echo $form->textField($model, 'austenite'); ?>
        <?php echo $form->error($model, 'austenite'); ?>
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