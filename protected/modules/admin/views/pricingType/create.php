<?php
$this->breadcrumbs = array(
	'Pricing Types'=>array('index'),
	'Create',
);

$this->menu = array(
	array('label'=>'List PricingType', 'url'=>array('index')),
	array('label'=>'Manage PricingType', 'url'=>array('admin')),
);
?>

<h1>Create PricingType</h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>