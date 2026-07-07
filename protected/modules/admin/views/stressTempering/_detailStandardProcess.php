<table style="border: 1px solid">
	<tr style="background-color: skyblue">
		<th colspan="4" style="text-align: center">Standard Process</th>
	</tr>
    <tr>
        <td>
            Stress Tempering
        </td>
        <td style="text-align: center">
            <?php echo CHtml::activeTextField($material->header, 'process_temperature'); ?> &#8451;
        </td>
        <td style="text-align: center">
            Waktu
        </td>
        <td style="text-align: center">
            <?php echo CHtml::activeTextField($material->header, 'process_time'); ?>
        </td>
    </tr>
    <tr>
        <td>
            Slow Cooling
        </td>
        <td colspan="3">&nbsp;</td>
	</tr>
</table>
