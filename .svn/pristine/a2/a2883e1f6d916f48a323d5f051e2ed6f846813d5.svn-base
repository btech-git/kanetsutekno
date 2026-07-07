<?php
$this->breadcrumbs = array(
	'Pricing Types'=>array('index'),
	$model->name,
);

$this->menu = array(
	array('label'=>'List PricingType', 'url'=>array('index')),
	array('label'=>'Create PricingType', 'url'=>array('create')),
	array('label'=>'Update PricingType', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Delete PricingType', 'url'=>'#', 'linkOptions'=>array('submit'=>array('delete', 'id'=>$model->id), 'confirm'=>'Are you sure you want to delete this item?')),
	array('label'=>'Manage PricingType', 'url'=>array('admin')),
);
?>

<h1>View PricingType #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'name',
		'process_type_id',
		'is_by_weight',
		'is_inactive',
	),
)); ?>
