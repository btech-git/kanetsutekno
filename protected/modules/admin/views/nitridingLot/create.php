<?php
$this->breadcrumbs = array(
	'Nitriding Lots'=>array('admin'),
	'Create',
);

$this->menu = array(
	array('label'=>'Manage NitridingLot', 'url'=>array('admin')),
);
?>

<h1>Create NitridingLot</h1>

<?php echo $this->renderPartial('_form', array('model'=>$model)); ?>