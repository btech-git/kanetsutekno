<table>
	<tr>
		<td>
			<?php echo CHtml::checkBox("Admin[roles][administrator]", CHtml::resolveValue($model, "roles[administrator]"), array('id'=>'Admin_roles_' . $counter, 'value'=>'administrator')); ?>
			<?php echo CHtml::label('Administrator', 'Admin_roles_' . $counter++, array('style'=>'display: inline')); ?>
		</td>
		<td>
			<?php echo CHtml::checkBox("Admin[roles][master]", CHtml::resolveValue($model, "roles[master]"), array('id'=>'Admin_roles_' . $counter, 'value'=>'master')); ?>
			<?php echo CHtml::label('Master', 'Admin_roles_' . $counter++, array('style'=>'display: inline')); ?>
		</td>
                <td>
			<?php echo CHtml::checkBox("Admin[roles][production]", CHtml::resolveValue($model, "roles[production]"), array('id'=>'Admin_roles_' . $counter, 'value'=>'production')); ?>
			<?php echo CHtml::label('All Production', 'Admin_roles_' . $counter++, array('style'=>'display: inline')); ?>
		</td>
                <td>
			<?php echo CHtml::checkBox("Admin[roles][sale]", CHtml::resolveValue($model, "roles[sale]"), array('id'=>'Admin_roles_' . $counter, 'value'=>'sale')); ?>
			<?php echo CHtml::label('All Sale', 'Admin_roles_' . $counter++, array('style'=>'display: inline')); ?>
		</td>
                <td>
			<?php echo CHtml::checkBox("Admin[roles][accounting]", CHtml::resolveValue($model, "roles[accounting]"), array('id'=>'Admin_roles_' . $counter, 'value'=>'accounting')); ?>
			<?php echo CHtml::label('All Accounting', 'Admin_roles_' . $counter++, array('style'=>'display: inline')); ?>
		</td>                
	</tr>
</table>

<table>
	<tr>
		<th style="text-align: center; width: 50%">Production</th>
		<th style="text-align: center">Create</th>
		<th style="text-align: center">Report</th>
		<th style="text-align: center">Edit</th>
	</tr>
	<tr>
		<td>Order Sheet</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][saleOrderCreate]", CHtml::resolveValue($model, "roles[saleOrderCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'saleOrderCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][saleOrderReport]", CHtml::resolveValue($model, "roles[saleOrderReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'saleOrderReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][saleOrderEdit]", CHtml::resolveValue($model, "roles[saleOrderEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'saleOrderEdit')); ?></td>
	</tr>
	<tr>
		<td>Perintah Kerja</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][workOrderCreate]", CHtml::resolveValue($model, "roles[workOrderCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'workOrderCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][workOrderReport]", CHtml::resolveValue($model, "roles[workOrderReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'workOrderReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][workOrderEdit]", CHtml::resolveValue($model, "roles[workOrderEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'workOrderEdit')); ?></td>
	</tr>
	<tr>
		<td>Certificate</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][certificateCreate]", CHtml::resolveValue($model, "roles[certificateCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'certificateCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][certificateReport]", CHtml::resolveValue($model, "roles[certificateReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'certificateReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][certificateEdit]", CHtml::resolveValue($model, "roles[certificateEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'certificateEdit')); ?></td>
	</tr>
</table>

<table>
	<tr>
		<th style="text-align: center; width: 50%">Penjualan</th>
		<th style="text-align: center">Create</th>
		<th style="text-align: center">Report</th>
		<th style="text-align: center">Edit</th>
	</tr>
	<tr>
		<td>Transaction Order</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][transactionOrderCreate]", CHtml::resolveValue($model, "roles[transactionOrderCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'transactionOrderCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][transactionOrderReport]", CHtml::resolveValue($model, "roles[transactionOrderReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'transactionOrderReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][transactionOrderEdit]", CHtml::resolveValue($model, "roles[transactionOrderEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'transactionOrderEdit')); ?></td>
	</tr>        
	<tr>
		<td>Delivery Transaction</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][deliveryTransactionCreate]", CHtml::resolveValue($model, "roles[deliveryTransactionCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'deliveryTransactionCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][deliveryTransactionReport]", CHtml::resolveValue($model, "roles[deliveryTransactionReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'deliveryTransactionReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][deliveryTransactionEdit]", CHtml::resolveValue($model, "roles[deliveryTransactionEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'deliveryTransactionEdit')); ?></td>
	</tr>
	<tr>
		<td>Sale Invoice</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][saleInvoiceCreate]", CHtml::resolveValue($model, "roles[saleInvoiceCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'saleInvoiceCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][saleInvoiceReport]", CHtml::resolveValue($model, "roles[saleInvoiceReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'saleInvoiceReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][saleInvoiceEdit]", CHtml::resolveValue($model, "roles[saleInvoiceEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'saleInvoiceEdit')); ?></td>
	</tr>      
	<tr>
		<td>Purchase Order</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][purchaseOrderCreate]", CHtml::resolveValue($model, "roles[purchaseOrderCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'purchaseOrderCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][purchaseOrderReport]", CHtml::resolveValue($model, "roles[purchaseOrderReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'purchaseOrderReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][purchaseOrderEdit]", CHtml::resolveValue($model, "roles[purchaseOrderEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'purchaseOrderEdit')); ?></td>
	</tr>
	<tr>
		<td>Receive</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][receiveCreate]", CHtml::resolveValue($model, "roles[receiveCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'receiveCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][receiveReport]", CHtml::resolveValue($model, "roles[receiveReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'receiveReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][receiveEdit]", CHtml::resolveValue($model, "roles[receiveEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'receiveEdit')); ?></td>
	</tr>
	<tr>
		<td>Purchase Invoice</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][purchaseInvoiceCreate]", CHtml::resolveValue($model, "roles[purchaseInvoiceCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'purchaseInvoiceCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][purchaseInvoiceReport]", CHtml::resolveValue($model, "roles[purchaseInvoiceReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'purchaseInvoiceReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][purchaseInvoiceEdit]", CHtml::resolveValue($model, "roles[purchaseInvoiceEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'purchaseInvoiceEdit')); ?></td>
	</tr>
	<tr>
		<td>Purchase Payment</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][purchasePaymentCreate]", CHtml::resolveValue($model, "roles[purchasePaymentCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'purchasePaymentCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][purchasePaymentReport]", CHtml::resolveValue($model, "roles[purchasePaymentReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'purchasePaymentReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][purchasePaymentEdit]", CHtml::resolveValue($model, "roles[purchasePaymentEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'purchasePaymentEdit')); ?></td>
	</tr>        
</table>

<table>
	<tr>
		<th style="text-align: center; width: 50%">Finance</th>
		<th style="text-align: center">Create</th>
		<th style="text-align: center">Report</th>
		<th style="text-align: center">Edit</th>
	</tr>
	<tr>
		<td>Pengeluaran Kas / Bank</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][expenseCreate]", CHtml::resolveValue($model, "roles[expenseCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'expenseCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][expenseReport]", CHtml::resolveValue($model, "roles[expenseReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'expenseReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][expenseEdit]", CHtml::resolveValue($model, "roles[expenseEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'expenseEdit')); ?></td>
	</tr>
        <tr>
		<td>Penerimaan Kas / Bank</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][depositCreate]", CHtml::resolveValue($model, "roles[depositCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'depositCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][depositReport]", CHtml::resolveValue($model, "roles[depositReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'depositReport')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][depositEdit]", CHtml::resolveValue($model, "roles[depositEdit]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'depositEdit')); ?></td>
	</tr>
        <tr>
		<td>Jurnal Penyesuaian</td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][journalVoucherCreate]", CHtml::resolveValue($model, "roles[journalVoucherCreate]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'journalVoucherCreate')); ?></td>
		<td style="text-align: center"><?php echo CHtml::checkBox("Admin[roles][journalVoucherReport]", CHtml::resolveValue($model, "roles[journalVoucherReport]"), array('id'=>'Admin_roles_' . $counter++, 'value'=>'journalVoucherReport')); ?></td>
        <td style="text-align: center">&nbsp;</td>
	</tr>
</table>

