<?php
$this->breadcrumbs = array(
	'Tax Numbers'=>array('index'),
	$model->id,
);

$this->menu = array(
	array('label'=>'Update TaxNumber', 'url'=>array('update', 'id'=>$model->id)),
	array('label'=>'Manage TaxNumber', 'url'=>array('admin')),
);
?>

<h1>View TaxNumber #<?php echo $model->id; ?></h1>

<?php $this->widget('zii.widgets.CDetailView', array(
	'data'=>$model,
	'attributes'=>array(
		'id',
		'code_number',
	),
)); ?>
