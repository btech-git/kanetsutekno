<?php
$this->breadcrumbs = array(
    'Tempering 1' => array('admin'),
    'Create',
);
?>

<h1>Tempering 1</h1>

<?php echo $this->renderPartial('_form', array(
    'processTempering1' => $processTempering1,
    'workOrderHeader' => $workOrderHeader,
    'workOrderHeaderDataProvider' => $workOrderHeaderDataProvider,
    'customerCompany' => $customerCompany,
)); ?>
