<?php
$this->breadcrumbs = array(
	'Pricing Types'=>array('index'),
	$model->name=>array('view', 'id'=>$model->id),
	'Update',
);

$this->menu = array(
	array('label'=>'List PricingType', 'url'=>array('index')),
	array('label'=>'Create PricingType', 'url'=>array('create')),
	array('label'=>'View PricingType', 'url'=>array('view', 'id'=>$model->id)),
	array('label'=>'Manage PricingType', 'url'=>array('admin')),
);
?>

<h1>Update PricingType <?php echo $model->id; ?></h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>