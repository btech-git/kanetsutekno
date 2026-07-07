<?php
$this->breadcrumbs = array(
	'Customers'=>array('admin'),
//	$customerPricingTypeTransaction->name=>array('view', 'id'=>$customerPricingTypeTransaction->id),
	'Update',
);

$this->menu = array(
//	array('label'=>'List Customer', 'url'=>array('index')),
	array('label'=>'Create Customer', 'url'=>array('create')),
//	array('label'=>'View Customer', 'url'=>array('view', 'id'=>$customerPricingTypeTransaction->id)),
	array('label'=>'Manage Customer', 'url'=>array('admin')),
);
?>

<h1>Update Customer <?php //echo $model->id; ?></h1>

<?php echo $this->renderPartial('_form', array(
    'customerPricingTypeTransaction'=>$customerPricingTypeTransaction,
    'pricingType' => $pricingType,
    'pricingTypeDataProvider' => $pricingTypeDataProvider
)); ?>