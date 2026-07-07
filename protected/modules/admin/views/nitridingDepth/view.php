<?php
$this->breadcrumbs = array(
	'Nitriding Depths'=>array('admin'),
	$model->id,
);

$this->menu = array(
	array('label'=>'Create NitridingDepth', 'url'=>array('create')),
	array('label'=>'Update NitridingDepth', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Manage NitridingDepth', 'url'=>array('admin')),
);
?>

<h1>View NitridingDepth #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		array(
			'label' => 'Depth',
			'value' => $model->value . ' mm'
		),
		'status',
	),
)); ?>

<div>
    <table style="border: 1px solid">
        <tr>
            <th style="border-bottom: 1px solid; text-align: center">Step</th>
            <th style="border-bottom: 1px solid; text-align: center">Temperature</th>
            <th style="border-bottom: 1px solid; text-align: center">Time</th>
            <th style="border-bottom: 1px solid; text-align: center">N2</th>
            <th style="border-bottom: 1px solid; text-align: center">CO2</th>
            <th style="border-bottom: 1px solid; text-align: center">NH3</th>
        </tr>
        <tr>
            <td>Pre-heating</td>
            <td>
                <?php echo CHtml::value($model, 'preheating_temperature') . ' &#8451;'; ?>
            </td>
            <td>
                <?php echo CHtml::value($model, 'preheating_time') . ' hr'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($model, 'preheating_nitrogen') . ' 1/mm'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($model, 'preheating_carbon_dioxide') . ' 1/mm'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($model, 'preheating_ammonia') . ' 1/mm'; ?>
            </td>
        </tr>
        <tr>
            <td>Purging</td>
            <td>
                <?php echo CHtml::value($model, 'purging_beginning_temperature') . ' &#8451;'; ?>
            </td>
            <td>
                <?php echo CHtml::value($model, 'purging_beginning_time') . ' hr'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($model, 'purging_beginning_nitrogen') . ' 1/mm'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($model, 'purging_beginning_carbon_dioxide') . ' 1/mm'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($model, 'purging_beginning_ammonia') . ' 1/mm'; ?>
            </td>
        </tr>
        <tr>
            <td>Nitriding</td>
            <td>
                <?php echo CHtml::value($model, 'nitriding_beginning_temperature') . ' &#8451;'; ?>
            </td>
            <td>
                <?php echo CHtml::value($model, 'nitriding_beginning_time') . ' hr'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($model, 'nitriding_beginning_nitrogen') . ' 1/mm'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($model, 'nitriding_beginning_carbon_dioxide') . ' 1/mm'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($model, 'nitriding_beginning_ammonia') . ' 1/mm'; ?>
            </td>
        </tr>
        <tr>
            <td>Diffusion</td>
            <td>
                <?php echo CHtml::value($model, 'diffusion_temperature') . ' &#8451;'; ?>
            </td>
            <td>
                <?php echo CHtml::value($model, 'diffusion_time') . ' hr'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($model, 'diffusion_nitrogen') . ' 1/mm'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($model, 'diffusion_carbon_dioxide') . ' 1/mm'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($model, 'diffusion_ammonia') . ' 1/mm'; ?>
            </td>
        </tr>
        <tr>
            <td>Nitriding</td>
            <td>
                <?php echo CHtml::value($model, 'nitriding_ending_temperature') . ' &#8451;'; ?>
            </td>
            <td>
                <?php echo CHtml::value($model, 'nitriding_ending_time') . ' hr'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($model, 'nitriding_ending_nitrogen') . ' 1/mm'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($model, 'nitriding_ending_carbon_dioxide') . ' 1/mm'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($model, 'nitriding_ending_ammonia') . ' 1/mm'; ?>
            </td>
        </tr>
        <tr>
            <td>Purging</td>
            <td>
                <?php echo CHtml::value($model, 'purging_ending_temperature') . ' &#8451;'; ?>
            </td>
            <td>
                <?php echo CHtml::value($model, 'purging_ending_time') . ' hr'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($model, 'purging_ending_nitrogen') . ' 1/mm'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($model, 'purging_ending_carbon_dioxide') . ' 1/mm'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($model, 'purging_ending_ammonia') . ' 1/mm'; ?>
            </td>
        </tr>
        <tr>
            <td>Cooling</td>
            <td>
                <?php echo CHtml::value($model, 'cooling_temperature') . ' &#8451;'; ?>
            </td>
            <td>
                <?php echo CHtml::value($model, 'cooling_time') . ' hr'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($model, 'cooling_nitrogen') . ' 1/mm'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($model, 'cooling_carbon_dioxide') . ' 1/mm'; ?>
            </td>
            <td style="text-align: right">
                <?php echo CHtml::value($model, 'cooling_ammonia') . ' 1/mm'; ?>
            </td>
        </tr>
    </table>
</div>
    