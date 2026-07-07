<?php
    Yii::app()->clientScript->registerScript('upload_diffusion', "
        function PreviewImage_Diffusion() {
            var oFReader = new FileReader();
            oFReader.readAsDataURL(document.getElementById('upload_diffusion').files[0]);

            oFReader.onload = function (oFREvent) {
                document.getElementById('preview_diffusion').src = oFREvent.target.result;
            };
        }
    ", CClientScript::POS_END);

    Yii::app()->clientScript->registerScript('upload_compound_layer', "
        function PreviewImage_CompoundLayer() {
            var oFReader = new FileReader();
            oFReader.readAsDataURL(document.getElementById('upload_compound_layer').files[0]);

            oFReader.onload = function (oFREvent) {
                document.getElementById('preview_compound_layer').src = oFREvent.target.result;
            };
        }
    ", CClientScript::POS_END);
?>
 <div class="form">
<?php $form = $this->beginWidget('CActiveForm', array(
	'id'=>'nitriding-lot-form',
	'enableAjaxValidation'=>false,
    'htmlOptions'=>array('enctype'=>'multipart/form-data'),
)); ?>

	<p class="note">Fields with <span class="required">*</span> are required.</p>

	<?php echo $form->errorSummary($model); ?>

	<div class="row">
		<?php echo $form->labelEx($model, 'temperature'); ?>
		<?php echo $form->textField($model, 'temperature'); ?>
		<?php echo $form->error($model, 'temperature'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'lead_time'); ?>
		<?php echo $form->textField($model, 'lead_time'); ?>
		<?php echo $form->error($model, 'lead_time'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'filename_diffusion'); ?>
		<?php //echo $form->textField($model, 'filename_diffusion', array('size'=>60, 'maxlength'=>60)); ?>

        <?php if (isset($model->filename_diffusion)): ?>
            <img id="preview_diffusion" style="width: 100px;" alt="image preview" src="<?php echo Yii::app()->baseUrl . '/images/nitridingLot/' . $model->filename_diffusion; ?>" />
        <?php else: ?>
            <img id="preview_diffusion" style="width: 100px;" alt="image preview" />
        <?php endif; ?>

        <input id="upload_diffusion" type="file" name="upload_diffusion" onchange="PreviewImage_Diffusion()" />
        <?php echo $form->error($model, 'filename_diffusion'); ?>
	</div>

	<div class="row">
		<?php echo $form->labelEx($model, 'filename_compound_layer'); ?>
		<?php //echo $form->textField($model, 'filename_compound_layer', array('size'=>60, 'maxlength'=>60)); ?>
        
        <?php if (isset($model->filename_compound_layer)): ?>
            <img id="preview_compound_layer" style="width: 100px;" alt="image preview" src="<?php echo Yii::app()->baseUrl . '/images/nitridingLot/' . $model->filename_compound_layer; ?>" />
        <?php else: ?>
            <img id="preview_compound_layer" style="width: 100px;" alt="image preview" />
        <?php endif; ?>

        <input id="upload_compound_layer" type="file" name="upload_compound_layer" onchange="PreviewImage_CompoundLayer()" />
        <?php echo $form->error($model, 'filename_compound_layer'); ?>
	</div>

    <br />
    
    <table style="background-color: azure;border: 1px solid">
        <tr style="background-color: skyblue">
            <th style="border-bottom: 1px solid">Depth</th>
            <th style="border-bottom: 1px solid">HV 0,1 Kgf</th>
            <th style="border-bottom: 1px solid">Depth</th>
            <th style="border-bottom: 1px solid">HV 0,1 Kgf</th>
        </tr>
        <tr>
            <td>0.00</td>
            <td>
                <?php echo $form->textField($model, 'depth_000', array('size'=>5, 'maxlength'=>10)); ?>
                <?php echo $form->error($model, 'depth_000'); ?>
            </td>
            <td>0.15</td>
            <td>
                <?php echo $form->textField($model, 'depth_015', array('size'=>5, 'maxlength'=>10)); ?>
                <?php echo $form->error($model, 'depth_015'); ?>
            </td>
        </tr>
        <tr>
            <td>0.02</td>
            <td>
                <?php echo $form->textField($model, 'depth_002', array('size'=>5, 'maxlength'=>10)); ?>
                <?php echo $form->error($model, 'depth_002'); ?>
            </td>
            <td>0.16</td>
            <td>
                <?php echo $form->textField($model, 'depth_016', array('size'=>5, 'maxlength'=>10)); ?>
                <?php echo $form->error($model, 'depth_016'); ?>
            </td>
        </tr>
        <tr>
            <td>0.04</td>
            <td>
                <?php echo $form->textField($model, 'depth_004', array('size'=>5, 'maxlength'=>10)); ?>
                <?php echo $form->error($model, 'depth_004'); ?>
            </td>
            <td>0.17</td>
            <td>
                <?php echo $form->textField($model, 'depth_017', array('size'=>5, 'maxlength'=>10)); ?>
                <?php echo $form->error($model, 'depth_017'); ?>
            </td>
        </tr>
        <tr>
            <td>0.06</td>
            <td>
                <?php echo $form->textField($model, 'depth_006', array('size'=>5, 'maxlength'=>10)); ?>
                <?php echo $form->error($model, 'depth_006'); ?>
            </td>
            <td>0.18</td>
            <td>
                <?php echo $form->textField($model, 'depth_018', array('size'=>5, 'maxlength'=>10)); ?>
                <?php echo $form->error($model, 'depth_018'); ?>
            </td>
        </tr>
        <tr>
            <td>0.08</td>
            <td>
                <?php echo $form->textField($model, 'depth_008', array('size'=>5, 'maxlength'=>10)); ?>
                <?php echo $form->error($model, 'depth_008'); ?>
            </td>
            <td>0.19</td>
            <td>
                <?php echo $form->textField($model, 'depth_019', array('size'=>5, 'maxlength'=>10)); ?>
                <?php echo $form->error($model, 'depth_019'); ?>
            </td>
        </tr>
        <tr>
            <td>0.10</td>
            <td>
                <?php echo $form->textField($model, 'depth_010', array('size'=>5, 'maxlength'=>10)); ?>
                <?php echo $form->error($model, 'depth_010'); ?>
            </td>
            <td>0.20</td>
            <td>
                <?php echo $form->textField($model, 'depth_020', array('size'=>5, 'maxlength'=>10)); ?>
                <?php echo $form->error($model, 'depth_020'); ?>
            </td>
        </tr>
        <tr>
            <td>0.11</td>
            <td>
                <?php echo $form->textField($model, 'depth_011', array('size'=>5, 'maxlength'=>10)); ?>
                <?php echo $form->error($model, 'depth_011'); ?>
            </td>
            <td>0.25</td>
            <td>
                <?php echo $form->textField($model, 'depth_025', array('size'=>5, 'maxlength'=>10)); ?>
                <?php echo $form->error($model, 'depth_025'); ?>
            </td>
        </tr>
        <tr>
            <td>0.12</td>
            <td>
                <?php echo $form->textField($model, 'depth_012', array('size'=>5, 'maxlength'=>10)); ?>
                <?php echo $form->error($model, 'depth_012'); ?>
            </td>
            <td>0.30</td>
            <td>
                <?php echo $form->textField($model, 'depth_030', array('size'=>5, 'maxlength'=>10)); ?>
                <?php echo $form->error($model, 'depth_030'); ?>
            </td>
        </tr>
        <tr>
            <td>0.13</td>
            <td>
                <?php echo $form->textField($model, 'depth_013', array('size'=>5, 'maxlength'=>10)); ?>
                <?php echo $form->error($model, 'depth_013'); ?>
            </td>
            <td>0.35</td>
            <td>
                <?php echo $form->textField($model, 'depth_035', array('size'=>5, 'maxlength'=>10)); ?>
                <?php echo $form->error($model, 'depth_035'); ?>
            </td>
        </tr>
        <tr>
            <td>0.14</td>
            <td>
                <?php echo $form->textField($model, 'depth_014', array('size'=>5, 'maxlength'=>10)); ?>
                <?php echo $form->error($model, 'depth_014'); ?>
            </td>
            <td>0.40</td>
            <td>
                <?php echo $form->textField($model, 'depth_040', array('size'=>5, 'maxlength'=>10)); ?>
                <?php echo $form->error($model, 'depth_040'); ?>
            </td>
        </tr>
    </table>
    <table style="background-color: azure; border: 1px solid">
        <tr style="background-color: skyblue">
            <th style="border-bottom: 1px solid"></th>
            <th style="border-bottom: 1px solid">Standard</th>
            <th style="border-bottom: 1px solid">Result</th>
        </tr>
        <tr>
            <td>Surface Hardness</td>
            <td>
                <?php echo $form->textField($model, 'surface_hardness_standard', array('size'=>20, 'maxlength'=>30)); ?>
                <?php echo $form->error($model, 'surface_hardness_standard'); ?>
            </td>
            <td>
                <?php echo $form->textField($model, 'surface_hardness_result', array('size'=>20, 'maxlength'=>30)); ?>
                <?php echo $form->error($model, 'surface_hardness_result'); ?>
            </td>              
        </tr>
        <tr>
            <td>Diffusion</td>
            <td>
                <?php echo $form->textField($model, 'diffusion_standard', array('size'=>10, 'maxlength'=>10)) . 'mm'; ?>
                <?php echo $form->error($model, 'diffusion_standard'); ?>
            </td>
            <td>
                <?php echo $form->textField($model, 'diffusion_result', array('size'=>10, 'maxlength'=>10)) . 'mm'; ?>
                <?php echo $form->error($model, 'diffusion_result'); ?>
            </td>              
        </tr>
        <tr>
            <td>Compound Layer</td>
            <td>
                <?php echo $form->textField($model, 'compound_layer_standard', array('size'=>10, 'maxlength'=>10)) . 'micron'; ?>
                <?php echo $form->error($model, 'compound_layer_standard'); ?>
            </td>
            <td>
                <?php echo $form->textField($model, 'compound_layer_result', array('size'=>10, 'maxlength'=>10)) . 'micron'; ?>
                <?php echo $form->error($model, 'compound_layer_result'); ?>
            </td>              
        </tr>
        <tr>
            <td>Case Depth</td>
            <td>
                <?php echo $form->textField($model, 'case_depth_standard', array('size'=>10, 'maxlength'=>10)) . 'mm'; ?>
                <?php echo $form->error($model, 'case_depth_standard'); ?>
            </td>
            <td>
                <?php echo $form->textField($model, 'case_depth_result', array('size'=>10, 'maxlength'=>10)) . 'mm'; ?>
                <?php echo $form->error($model, 'case_depth_result'); ?>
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