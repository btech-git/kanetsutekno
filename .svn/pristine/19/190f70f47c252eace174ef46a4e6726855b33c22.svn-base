<table style="border: 1px solid">
    <tr style="background-color: skyblue">
		<th style="text-align: center">Nama Proses</th>
		<th style="text-align: center">Jenis</th>
		<th style="text-align: center">Harga Jual</th>
		<th style="text-align: center">Disc (%)</th>
        <th style="text-align: center; width: 5%"></th>
    </tr>
    <?php foreach ($customerPricingTypeTransaction->customerPricingTypes as $i => $customerPricingType): ?>
        <tr style="background-color: azure">
            <td style="width: auto; text-align: center">
                <?php echo CHtml::activeHiddenField($customerPricingType, "[$i]pricing_type_id"); ?>
                <?php echo CHtml::encode(CHtml::value($customerPricingType, 'pricingType.processType.name')); ?>
                <?php echo CHtml::error($customerPricingType, 'pricing_type_id'); ?>
            </td>
            
            <td style="width: auto; text-align: center">
                <?php echo CHtml::encode(CHtml::value($customerPricingType, 'pricingType.name')); ?>
            </td>
			
			 <td style="width: auto; text-align: center">
                <?php echo CHtml::activeTextField($customerPricingType, "[$i]selling_price"); ?>
                <?php echo CHtml::error($customerPricingType, 'selling_price'); ?>
            </td>
            
			 <td style="width: auto; text-align: center">
                <?php echo CHtml::activeTextField($customerPricingType, "[$i]discount"); ?>
                <?php echo CHtml::error($customerPricingType, 'discount'); ?>
            </td>
            
            <td>
                <?php if ($customerPricingType->isNewRecord): ?>
                    <?php echo CHtml::button('Delete', array(
                        'onclick' => CHtml::ajax(array(
                            'type' => 'POST',
                            'url' => CController::createUrl('ajaxHtmlRemoveMaterial', array('id' => $customerPricingTypeTransaction->customer->id, 'index' => $i)),
                            'update' => '#material_div',
                        )),
                    )); ?>
                <?php else: ?>
                    <?php echo CHtml::activeDropDownList($customerPricingType, "[$i]is_inactive", array(
                        ActiveRecord::ACTIVE => 'Active', 
                        ActiveRecord::INACTIVE => 'Inactive'
                    )); ?>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
