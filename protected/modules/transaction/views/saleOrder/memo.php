<?php
Yii::app()->clientScript->registerScript('memo', '
    $("#header").addClass("hide");
    $("#mainmenu").addClass("hide");
    $(".breadcrumbs").addClass("hide");
    $("#footer").addClass("hide");
');
Yii::app()->clientScript->registerCssFile(Yii::app()->request->baseUrl . '/css/transaction/memo.css');
Yii::app()->clientScript->registerCss('memo', '
	@page {
		size: auto;
		margin: 5px 0px 0px 0px;
	}

	table {
		border-collapse: collapse;
		width: 100%; 
		margin-left: auto;
		margin-right: auto;
	}

	table, td, th {
		border: 1px solid black;
	}

');
?>

<?php foreach (range(1, 2) as $num): ?>
	<div style="display: inline-block; width: 48%; margin: 10px">
		<div style="width: 100%">
			<div style="display: inline-block; width: 49%; text-align: left">
				<?php echo CHtml::image(Yii::app()->baseUrl . '/images/logo.png', "logo"); ?>
			</div>
			<div style="display: inline-block; width: 49%; text-align: right">
				<?php echo CHtml::image(Yii::app()->baseUrl . '/images/logo2.png', "logo"); ?>
			</div>
		</div>

		<div style="width: 100%; text-align: center">
			<h3>ORDER SHEET</h3>
		</div>
		
		<table style="width: 100%">
			<tr>
				<td>Pelanggan</td>
				<td colspan="5"><?php echo CHtml::encode(CHtml::value($saleOrder, 'customer.company')); ?></td>
			</tr>
			<tr>
				<td>No.Doc</td>
				<td colspan="3"><?php echo CHtml::encode(CHtml::value($saleOrder, 'delivery_number_reference')); ?></td>
				<td colspan="2">Tgl <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(CHtml::value($saleOrder, 'date')))); ?></td>
			</tr>
			<tr>
				<td>No.SO</td>
				<td colspan="5"><?php echo CHtml::encode($saleOrder->getCodeNumber(SaleOrder::CN_CONSTANT)); ?></td>
			</tr>
			<tr>
				<td>Material</td>
				<td colspan="5"><?php echo CHtml::encode(CHtml::value($saleOrder, 'materialEquivalent.name')); ?></td>
			</tr>
			<tr>
				<td style="width: 15%">Proses HT</td>
				<td style="width: 20%"><?php echo CHtml::encode(CHtml::value($saleOrder, 'processType.name')); ?></td>
				<td style="width: 20%">Hardness</td>
				<td style="width: 15%"><?php echo CHtml::encode(CHtml::value($saleOrder, 'materialHardness')); ?></td>
				<td style="width: 15%">Depth</td>
				<td style="width: 15%"><?php echo CHtml::encode(CHtml::value($saleOrder, 'nitridingDepth.value')); ?></td>
			</tr>
			<tr>
				<td colspan="2" style="text-align: center">Nama Part</td>
				<td colspan="2" style="text-align: center">Dimensi</td>
				<td style="text-align: center">Quantity</td>
				<td style="text-align: center">Berat (kg)</td>
			</tr>
            <?php foreach ($saleOrder->saleOrderReceives as $saleOrderReceive): ?>
                <tr>
                    <td colspan="2"><?php echo CHtml::encode(CHtml::value($saleOrderReceive, 'orderReceiveDetail.item_name')); ?></td>
                    <td colspan="2"><?php echo CHtml::encode(CHtml::value($saleOrderReceive, 'orderReceiveDetail.dimension')); ?></td>
                    <td style="text-align: center;"><?php echo CHtml::encode(CHtml::value($saleOrderReceive, 'orderReceiveDetail.quantity')); ?></td>
                    <td style="text-align: right;"><?php echo CHtml::encode(CHtml::value($saleOrderReceive, 'orderReceiveDetail.weight')); ?></td>
                </tr>
            <?php endforeach; ?>
			<tr>
				<td colspan="3" rowspan="2">Drawing / Photo
					<?php echo CHtml::image(Yii::app()->baseUrl . '/images/saleOrder/' . $saleOrder->filename, "image", array('width' => '80%')); ?>  
				</td>
				<td colspan="3" style="vertical-align: top">
					<table style="width: 100%">
                        <?php if((int)$saleOrder->process_type_id == 4): ?>      
                            <tr>
                                <td colspan="3" style="text-align: center;">Check list Sebelum Proses</td>
                                <td style="text-align: center;">Ya</td>
                                <td style="text-align: center;">Tdk</td>
                            </tr>
                            <tr>
                                <td colspan="3">Jenis material diragukan</td>
                                <td style="text-align: center;"><?php echo $saleOrder->material_doubtful ? "X" : "" ?></td>
                                <td style="text-align: center;"><?php echo!$saleOrder->material_doubtful ? "X" : "" ?></td>
                            </tr>
                            <tr>
                                <td colspan="3">Design Kritis</td>
                                <td style="text-align: center;"><?php echo $saleOrder->design ? "X" : "" ?></td>
                                <td style="text-align: center;"><?php echo!$saleOrder->design ? "X" : "" ?></td>
                            </tr>        
                            <tr>
                                <td colspan="3">Wire cut</td>
                                <td style="text-align: center;"><?php echo $saleOrder->wire_cut ? "X" : "" ?></td>
                                <td style="text-align: center;"><?php echo!$saleOrder->wire_cut ? "X" : "" ?></td>
                            </tr>
                            <tr>
                                <td colspan="3">Design tidak simetris</td>
                                <td style="text-align: center;"><?php echo $saleOrder->asymmetrical_design ? "X" : "" ?></td>
                                <td style="text-align: center;"><?php echo!$saleOrder->asymmetrical_design ? "X" : "" ?></td>
                            </tr>        
                            <tr>
                                <td colspan="3">Resiko deformasi</td>
                                <td style="text-align: center;"><?php echo $saleOrder->risk ? "X" : "" ?></td>
                                <td style="text-align: center;"><?php echo!$saleOrder->risk ? "X" : "" ?></td>
                            </tr>
                            <tr>
                                <td colspan="3">Sudah pernah <?php echo ((int)$saleOrder->process_type_id == 4) ? 'diKeraskan' : 'diNitriding'; ?></td>
                                <td style="text-align: center;"><?php echo $saleOrder->is_hardness ? "X" : "" ?></td>
                                <td style="text-align: center;"><?php echo!$saleOrder->is_hardness ? "X" : "" ?></td>
                            </tr>      
                            <tr>
                                <td colspan="3">Sudah Flame harden</td>
                                <td style="text-align: center;"><?php echo $saleOrder->is_flame_harden ? "X" : "" ?></td>
                                <td style="text-align: center;"><?php echo!$saleOrder->is_flame_harden ? "X" : "" ?></td>
                            </tr>            
                        <?php else: ?>           
                            <tr>
                                <td colspan="3" style="text-align: center;">
                                    Check list
                                </td>
                                <td style="text-align: center;">Ya</td>
                                <td style="text-align: center;">Tdk</td>
                            </tr>
                            <tr>
                                <td colspan="3">Jenis material diragukan</td>
                                <td style="text-align: center;"><?php echo $saleOrder->material_doubtful ? "X" : "" ?></td>
                                <td style="text-align: center;"><?php echo!$saleOrder->material_doubtful ? "X" : "" ?></td>
                            </tr>
                            <tr>
                                <td colspan="3">Design Kritis</td>
                                <td style="text-align: center;"><?php echo $saleOrder->design ? "X" : "" ?></td>
                                <td style="text-align: center;"><?php echo!$saleOrder->design ? "X" : "" ?></td>
                            </tr>
                            <?php if ((int)$saleOrder->processType->is_using_depth === 0): ?>
                                <tr>
                                    <td colspan="3">Wire cut</td>
                                    <td style="text-align: center;"><?php echo $saleOrder->wire_cut ? "X" : "" ?></td>
                                    <td style="text-align: center;"><?php echo!$saleOrder->wire_cut ? "X" : "" ?></td>
                                </tr>
                                <tr>
                                    <td colspan="3">Design tidak simetris</td>
                                    <td style="text-align: center;"><?php echo $saleOrder->asymmetrical_design ? "X" : "" ?></td>
                                    <td style="text-align: center;"><?php echo!$saleOrder->asymmetrical_design ? "X" : "" ?></td>
                                </tr>
                            <?php endif; ?>
                                <tr>
                                    <td colspan="3">Resiko deformasi</td>
                                    <td style="text-align: center;"><?php echo $saleOrder->risk ? "X" : "" ?></td>
                                    <td style="text-align: center;"><?php echo!$saleOrder->risk ? "X" : "" ?></td>
                                </tr>
                                <tr>
                                    <td colspan="3">Sudah pernah <?php echo ((int)$saleOrder->processType->is_using_depth === 1) ? 'dinitriding' : 'dikeraskan'; ?></td>
                                    <td style="text-align: center;"><?php echo $saleOrder->is_hardness ? "X" : "" ?></td>
                                    <td style="text-align: center;"><?php echo!$saleOrder->is_hardness ? "X" : "" ?></td>
                                </tr>
                            <?php if ((int)$saleOrder->processType->is_using_depth === 0): ?>
                                <tr>
                                    <td colspan="3">Sudah Flame harden</td>
                                    <td style="text-align: center;"><?php echo $saleOrder->is_flame_harden ? "X" : "" ?></td>
                                    <td style="text-align: center;"><?php echo!$saleOrder->is_flame_harden ? "X" : "" ?></td>
                                </tr>
                            <?php endif; ?>
                        <?php endif; ?>
					</table>
				</td>
			</tr>
            <tr>
                <td colspan="3" style="text-align: center">Confirmed By</td>
            </tr>
			<tr>
				<td colspan="3" style="vertical-align: top; height: 80px">
                    Note <br/>
                    <?php echo CHtml::encode(CHtml::value($saleOrder, 'note')); ?>
                </td>
                <td style="vertical-align: top; text-align: center">
                    KTI
                </td>
                <td colspan="2" style="vertical-align: top; text-align: center">
                    Customer
                </td>
			</tr>
		</table>
	</div>       
<?php endforeach; ?>
