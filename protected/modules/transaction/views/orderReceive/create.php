<?php
	//$materialReceive as object of MaterialReceive componen model
	//$product as object of Product model
	//$productData $product->search();
	//$supplier as object of Supplier model
?>

<h2>Penerimaan Material</h2>

<?php echo $this->renderPartial('_form',array(
    'orderReceive' => $orderReceive,
    'customer' => $customer,
    'customerDataProvider' => $customerDataProvider,
));
