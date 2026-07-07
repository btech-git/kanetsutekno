<table style="border: 1px solid">
    <tr style="background-color: skyblue">
        <th style="text-align: center; width:20%">Nama Barang</th>
        <th style="text-align: center">Material</th>
        <th style="text-align: center; width:10%">Proses HT</th>
        <th style="text-align: center; width:10%">HRC</th>
        <th style="text-align: center; width:10%">Certificate #</th>
        <th style="text-align: center; width:10%">Qty (Pcs)</th>
        <th style="text-align: center; width:10%">Berat (Kg)</th>
        <th style="text-align: center; width:10%">Satuan</th>
    </tr>
    <?php foreach ($deliveryHeader->details as $i => $detail): ?>
        <tr style="background-color: azure">
            <td>  
                <?php echo CHtml::activeHiddenField($detail, "[$i]order_transaction_detail_id"); ?>
                <?php echo CHtml::encode(CHtml::value($detail, 'orderTransactionDetail.orderReceiveDetail.item_name')); ?>                   
            </td>    
            
            <td>
                <?php echo CHtml::encode(CHtml::value($detail, 'orderTransactionDetail.orderReceiveDetail.material_name')); ?>
            </td>
            
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($detail, 'orderTransactionDetail.orderReceiveDetail.processType.name')); ?>
            </td>   
            
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($detail, 'orderTransactionDetail.orderReceiveDetail.material_hardness')); ?>
            </td>   
            
            <td style="text-align: center">
                <?php echo CHtml::activeDropDownList($detail, "[$i]certificate_header_id", CHtml::listData(CertificateHeader::model()->findAll(array('order' => 'id DESC', 'limit' => 100)), 'id', 'codeNumber')); ?>
                <?php echo CHtml::error($detail, 'certificate_header_id'); ?>
            </td>   
            <td style="text-align: center;">
                <?php echo CHtml::activeTextField($detail, "[$i]quantity", array('size' => 5, 'maxLength' => 10)); ?>
                <?php echo CHtml::error($detail, 'quantity'); ?>
            </td>            
            
            <td style="text-align: center;">
                <?php echo CHtml::activeTextField($detail, "[$i]weight", array('size' => 5, 'maxLength' => 10)); ?>
                <?php echo CHtml::error($detail, 'weight'); ?>
            </td>     
            
            <td style="text-align: center;">
                <?php echo CHtml::encode(CHtml::value($detail, 'orderTransactionDetail.orderReceiveDetail.unit.name')); ?>
            </td>     
        </tr>
    <?php endforeach; ?>
</table>
