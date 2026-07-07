<?php
$this->breadcrumbs = array(
	'Pricing Types',
);

$this->menu = array(
	array('label'=>'Create PricingType', 'url'=>array('create')),
	array('label'=>'Manage PricingType', 'url'=>array('admin')),
);
?>

<h1>Pricing Types</h1>

<?php $this->widget('zii.widgets.CListView', array(
	'dataProvider'=>$dataProvider,
	'itemView'=>'_view',
)); ?>
