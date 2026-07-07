<?php
$this->breadcrumbs = array(
    'Delivery' => array('admin'),
    'Create',
);
?>

<h1>Pengiriman</h1>

<?php echo $this->renderPartial('_form', array(
    'deliveryHeader' => $deliveryHeader,
//    'certificateHeader' => $certificateHeader,
//    'certificateHeaderDataProvider' => $certificateHeaderDataProvider,
//    'cnOrdinal' => $cnOrdinal,
//    'cnMonth' => $cnMonth,
//    'cnYear' => $cnYear,
)); ?>
