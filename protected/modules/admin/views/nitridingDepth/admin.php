<?php
$this->breadcrumbs = array(
	'Nitriding Depths'=>array('create'),
	'Manage',
);

$this->menu = array(
	array('label'=>'Create NitridingDepth', 'url'=>array('create')),
);

Yii::app()->clientScript->registerScript('search', "
$('.search-button').click(function(){
	$('.search-form').toggle();
	return false;
});
$('.search-form form').submit(function(){
	$.fn.yiiGridView.update('nitriding-depth-grid', {
		data: $(this).serialize()
	});
	return false;
});
");
?>

<h1>Manage Nitriding Depths</h1>

<p>
You may optionally enter a comparison operator (<b>&lt;</b>, <b>&lt;=</b>, <b>&gt;</b>, <b>&gt;=</b>, <b>&lt;&gt;</b>
or <b>=</b>) at the beginning of each of your search values to specify how the comparison should be done.
</p>

<?php $this->widget('zii.widgets.grid.CGridView', array(
	'id'=>'nitriding-depth-grid',
	'dataProvider'=>$model->search(),
	'filter'=>$model,
	'columns'=>array(
		'id',
		'value',
		'preheating_temperature',
		'preheating_time',
		'preheating_nitrogen',
		'preheating_carbon_dioxide',
		/*
		'preheating_ammonia',
		'purging_beginning_temperature',
		'purging_beginning_time',
		'purging_beginning_nitrogen',
		'purging_beginning_carbon_dioxide',
		'purging_beginning_ammonia',
		'nitriding_beginning_temperature',
		'nitriding_beginning_time',
		'nitriding_beginning_nitrogen',
		'nitriding_beginning_carbon_dioxide',
		'nitriding_beginning_ammonia',
		'diffusion_temperature',
		'diffusion_time',
		'diffusion_nitrogen',
		'diffusion_carbon_dioxide',
		'diffusion_ammonia',
		'nitriding_ending_temperature',
		'nitriding_ending_time',
		'nitriding_ending_nitrogen',
		'nitriding_ending_carbon_dioxide',
		'nitriding_ending_ammonia',
		'purging_ending_temperature',
		'purging_ending_time',
		'purging_ending_nitrogen',
		'purging_ending_carbon_dioxide',
		'purging_ending_ammonia',
		'cooling_temperature',
		'cooling_time',
		'cooling_nitrogen',
		'cooling_carbon_dioxide',
		'cooling_ammonia',
		'is_inactive',
		*/
		array(
			'class'=>'CButtonColumn',
		),
	),
)); ?>
